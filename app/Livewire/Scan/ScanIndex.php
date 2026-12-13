<?php

namespace App\Livewire\Scan;

use App\Enums\StatutFeuille;
use App\Jobs\ProcessOcrJob;
use App\Models\FeuilleNotes;
use App\Models\Module;
use App\Models\SessionExamen;
use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Importation & Scan')]
class ScanIndex extends Component
{
    use WithFileUploads, WithPagination;

    public ?int $module_id = null;
    public ?int $session_examen_id = null;
    public $fichier = null;

    public ?int $filtre_module = null;
    public ?string $filtre_statut = null;

    protected function rules(): array
    {
        return [
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'session_examen_id' => ['required', 'integer', 'exists:sessions_examen,id'],
            'fichier' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,txt,csv', 'max:25600'], // 25 Mo
        ];
    }

    public function updatingFiltreModule(): void
    {
        $this->resetPage();
    }

    public function updatingFiltreStatut(): void
    {
        $this->resetPage();
    }

    public function uploader(): void
    {
        $data = $this->validate();
        /** @var UploadedFile $file */
        $file = $this->fichier;

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $type = match ($ext) {
            'pdf' => 'pdf',
            'jpg', 'jpeg' => 'jpg',
            'png' => 'png',
            default => 'txt',
        };

        $path = $file->store('scans', 'local');

        $feuille = FeuilleNotes::create([
            'module_id' => $data['module_id'],
            'session_examen_id' => $data['session_examen_id'],
            'uploader_id' => auth()->id(),
            'fichier_path' => $path,
            'fichier_type' => $type,
            'statut' => StatutFeuille::Uploaded->value,
        ]);

        ProcessOcrJob::dispatch($feuille->id);

        $this->reset(['fichier', 'module_id', 'session_examen_id']);
        $this->dispatch('toast', message: 'Feuille mise en file d\'OCR. Lance `php artisan queue:work` si le worker n\'est pas actif.');
    }

    public function relancer(int $id): void
    {
        $feuille = FeuilleNotes::findOrFail($id);
        $feuille->update([
            'statut' => StatutFeuille::Uploaded->value,
            'erreur' => null,
            'ocr_termine_a' => null,
        ]);
        ProcessOcrJob::dispatch($feuille->id);
        $this->dispatch('toast', message: 'OCR relancé.');
    }

    public function supprimer(int $id): void
    {
        $feuille = FeuilleNotes::findOrFail($id);
        if ($feuille->uploader_id !== auth()->id() && ! auth()->user()->can('etudiants.manage')) {
            abort(403);
        }
        \Illuminate\Support\Facades\Storage::disk('local')->delete($feuille->fichier_path);
        $feuille->delete();
        $this->dispatch('toast', message: 'Feuille supprimée.');
    }

    public function render()
    {
        $user = auth()->user();

        $feuilles = FeuilleNotes::query()
            ->with(['module:id,code,intitule', 'sessionExamen:id,type,semestre_id', 'sessionExamen.semestre:id,code', 'uploader:id,name'])
            ->withCount('notes')
            ->when(
                ! $user->can('etudiants.manage'),
                fn ($q) => $q->where('uploader_id', $user->id),
            )
            ->when($this->filtre_module, fn ($q) => $q->where('module_id', $this->filtre_module))
            ->when($this->filtre_statut, fn ($q) => $q->where('statut', $this->filtre_statut))
            ->latest()
            ->paginate(10);

        $modules = Module::actif()
            ->when(
                $user->hasRole('Enseignant') && ! $user->can('etudiants.manage'),
                fn ($q) => $q->where('responsable_id', $user->id),
            )
            ->orderBy('code')
            ->get(['id', 'code', 'intitule']);

        $sessions = SessionExamen::with(['semestre:id,code', 'promotion.filiere:id,code', 'promotion.niveau:id,code'])
            ->whereHas('promotion.anneeAcademique', fn ($q) => $q->where('est_active', true))
            ->get();

        return view('livewire.scan.scan-index', compact('feuilles', 'modules', 'sessions'));
    }
}
