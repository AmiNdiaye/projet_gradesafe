<?php

namespace App\Livewire\Academic;

use App\Enums\Role;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Semestre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Modules')]
class ModulesIndex extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public ?int $filiere_filter = null;
    public ?int $semestre_filter = null;

    public ?int $editingId = null;
    public bool $showForm = false;

    public string $code = '';
    public string $intitule = '';
    public ?int $filiere_id = null;
    public ?int $semestre_id = null;
    public int $credits_ects = 3;
    public int $coefficient = 1;
    public string $poids_cc = '0.40';
    public string $poids_exam = '0.60';
    public ?string $note_eliminatoire = null;
    public ?int $responsable_id = null;
    public bool $actif = true;

    public bool $showImport = false;
    public $csvFile = null;
    public ?string $importResult = null;

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:24', 'unique:modules,code,'.($this->editingId ?? 'NULL').',id'],
            'intitule' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'semestre_id' => ['required', 'integer', 'exists:semestres,id'],
            'credits_ects' => ['required', 'integer', 'min:1', 'max:30'],
            'coefficient' => ['required', 'integer', 'min:1', 'max:10'],
            'poids_cc' => ['required', 'numeric', 'between:0,1'],
            'poids_exam' => ['required', 'numeric', 'between:0,1'],
            'note_eliminatoire' => ['nullable', 'numeric', 'between:0,20'],
            'responsable_id' => ['nullable', 'integer', 'exists:users,id'],
            'actif' => ['boolean'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFiliereFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSemestreFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $m = Module::findOrFail($id);
        $this->editingId = $m->id;
        $this->code = $m->code;
        $this->intitule = $m->intitule;
        $this->filiere_id = $m->filiere_id;
        $this->semestre_id = $m->semestre_id;
        $this->credits_ects = $m->credits_ects;
        $this->coefficient = $m->coefficient;
        $this->poids_cc = (string) $m->poids_cc;
        $this->poids_exam = (string) $m->poids_exam;
        $this->note_eliminatoire = $m->note_eliminatoire !== null ? (string) $m->note_eliminatoire : null;
        $this->responsable_id = $m->responsable_id;
        $this->actif = $m->actif;
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        if (abs(((float) $data['poids_cc']) + ((float) $data['poids_exam']) - 1.0) > 0.01) {
            $this->addError('poids_exam', 'La somme poids CC + poids Exam doit être égale à 1.');

            return;
        }
        Module::updateOrCreate(['id' => $this->editingId], $data);
        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('toast', message: 'Module enregistré.');
    }

    public function delete(int $id): void
    {
        Module::findOrFail($id)->delete();
        $this->dispatch('toast', message: 'Module supprimé.');
    }

    public function toggleActif(int $id): void
    {
        $m = Module::findOrFail($id);
        $m->actif = ! $m->actif;
        $m->save();
    }

    public function openImport(): void
    {
        $this->showImport = true;
        $this->csvFile = null;
        $this->importResult = null;
    }

    public function importCsv(): void
    {
        $this->validate([
            'csvFile' => ['required', 'file', 'mimetypes:text/plain,text/csv,application/csv', 'max:2048'],
        ]);

        /** @var UploadedFile $file */
        $file = $this->csvFile;
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            $this->importResult = 'Impossible d\'ouvrir le fichier.';

            return;
        }

        $header = fgetcsv($handle, 0, ',');
        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header ?: []);

        $required = ['code', 'intitule', 'filiere_code', 'semestre_code', 'coefficient', 'credits_ects'];
        foreach ($required as $col) {
            if (! in_array($col, $header, true)) {
                $this->importResult = 'En-tête CSV invalide : colonne manquante '.$col;
                fclose($handle);

                return;
            }
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];
        $line = 1;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $line++;
            if (count($row) !== count($header)) {
                $skipped++;
                $errors[] = "Ligne $line : nombre de colonnes incorrect.";
                continue;
            }
            $data = array_combine($header, array_map('trim', $row));
            $filiere = Filiere::where('code', $data['filiere_code'])->first();
            if (! $filiere) {
                $skipped++;
                $errors[] = "Ligne $line : filière '{$data['filiere_code']}' inconnue.";
                continue;
            }
            $semestre = Semestre::where('code', $data['semestre_code'])
                ->whereHas('niveau', fn ($q) => true)
                ->first();
            if (! $semestre) {
                $skipped++;
                $errors[] = "Ligne $line : semestre '{$data['semestre_code']}' inconnu.";
                continue;
            }
            $payload = [
                'intitule' => $data['intitule'],
                'filiere_id' => $filiere->id,
                'semestre_id' => $semestre->id,
                'coefficient' => (int) $data['coefficient'],
                'credits_ects' => (int) $data['credits_ects'],
                'poids_cc' => 0.40,
                'poids_exam' => 0.60,
                'actif' => true,
            ];
            $existing = Module::where('code', $data['code'])->first();
            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                Module::create($payload + ['code' => $data['code']]);
                $created++;
            }
        }
        fclose($handle);

        $this->importResult = sprintf('Import terminé : %d créés, %d mis à jour, %d ignorés.', $created, $updated, $skipped)
            .(count($errors) ? "\n".implode("\n", array_slice($errors, 0, 5)) : '');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->code = '';
        $this->intitule = '';
        $this->filiere_id = null;
        $this->semestre_id = null;
        $this->credits_ects = 3;
        $this->coefficient = 1;
        $this->poids_cc = '0.40';
        $this->poids_exam = '0.60';
        $this->note_eliminatoire = null;
        $this->responsable_id = null;
        $this->actif = true;
        $this->resetErrorBag();
    }

    public function render()
    {
        $modules = Module::query()
            ->with(['filiere:id,code,nom', 'semestre:id,code', 'responsable:id,name'])
            ->when($this->search, fn ($q) => $q->where(function ($s) {
                $s->where('code', 'like', '%'.$this->search.'%')
                  ->orWhere('intitule', 'like', '%'.$this->search.'%');
            }))
            ->when($this->filiere_filter, fn ($q) => $q->where('filiere_id', $this->filiere_filter))
            ->when($this->semestre_filter, fn ($q) => $q->where('semestre_id', $this->semestre_filter))
            ->orderBy('code')
            ->paginate(10);

        $filieres = Filiere::orderBy('code')->get(['id', 'code', 'nom']);
        $semestres = Semestre::with('niveau:id,code')->orderBy('code')->get();
        $responsables = User::role([Role::Enseignant->value, Role::Admin->value])
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.academic.modules-index', compact('modules', 'filieres', 'semestres', 'responsables'));
    }
}
