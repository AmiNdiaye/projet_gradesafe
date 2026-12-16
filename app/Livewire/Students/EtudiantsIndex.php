<?php

namespace App\Livewire\Students;

use App\Enums\Genre;
use App\Enums\StatutInscription;
use App\Models\AnneeAcademique;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\Promotion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Étudiants')]
class EtudiantsIndex extends Component
{
    use WithFileUploads, WithPagination;

    #[Url(as: 'search', keep: true)]
    public string $search = '';
    public ?int $promotion_filter = null;
    public ?string $groupe_filter = null;

    public ?int $editingId = null;
    public bool $showForm = false;

    public string $matricule = '';
    public string $nom = '';
    public string $prenom = '';
    public ?string $date_naissance = null;
    public ?string $lieu_naissance = null;
    public ?string $genre = null;
    public ?string $email = null;
    public ?string $telephone = null;

    public ?int $promotion_id = null;
    public ?string $groupe = null;
    public string $statut = 'inscrit';

    public bool $showImport = false;
    public $csvFile = null;
    public ?string $importResult = null;

    protected function rules(): array
    {
        return [
            'matricule' => ['required', 'string', 'max:32', 'unique:etudiants,matricule,'.($this->editingId ?? 'NULL').',id'],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'lieu_naissance' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'in:M,F'],
            'email' => ['nullable', 'email', 'max:255', 'unique:etudiants,email,'.($this->editingId ?? 'NULL').',id'],
            'telephone' => ['nullable', 'string', 'max:32'],
            'promotion_id' => ['nullable', 'integer', 'exists:promotions,id'],
            'groupe' => ['nullable', 'string', 'max:8'],
            'statut' => ['required', 'in:'.implode(',', StatutInscription::values())],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPromotionFilter(): void
    {
        $this->resetPage();
    }

    public function updatingGroupeFilter(): void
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
        $e = Etudiant::with(['inscriptions.promotion.anneeAcademique'])->findOrFail($id);
        $this->editingId = $e->id;
        $this->matricule = $e->matricule;
        $this->nom = $e->nom;
        $this->prenom = $e->prenom;
        $this->date_naissance = $e->date_naissance?->format('Y-m-d');
        $this->lieu_naissance = $e->lieu_naissance;
        $this->genre = $e->genre?->value;
        $this->email = $e->email;
        $this->telephone = $e->telephone;

        $active = $e->inscriptionActive();
        $this->promotion_id = $active?->promotion_id;
        $this->groupe = $active?->groupe;
        $this->statut = $active?->statut->value ?? 'inscrit';

        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        DB::transaction(function () use ($data) {
            $etudiant = Etudiant::updateOrCreate(['id' => $this->editingId], [
                'matricule' => $data['matricule'],
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'date_naissance' => $data['date_naissance'],
                'lieu_naissance' => $data['lieu_naissance'],
                'genre' => $data['genre'],
                'email' => $data['email'],
                'telephone' => $data['telephone'],
            ]);

            if ($data['promotion_id']) {
                $this->syncInscription($etudiant, $data['promotion_id'], $data['groupe'], $data['statut']);
            }
        });

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('toast', message: 'Étudiant enregistré.');
    }

    private function syncInscription(Etudiant $etudiant, int $promotionId, ?string $groupe, string $statut): void
    {
        $promotion = Promotion::with('anneeAcademique')->findOrFail($promotionId);

        // Un étudiant ne peut pas être dans 2 promotions de la même année : on retire les inscriptions
        // existantes pour cette année avant de créer/mettre à jour celle demandée.
        if ($promotion->anneeAcademique) {
            $etudiant->inscriptions()
                ->whereHas('promotion', fn ($q) => $q->where('annee_academique_id', $promotion->annee_academique_id))
                ->where('promotion_id', '!=', $promotionId)
                ->delete();
        }

        Inscription::updateOrCreate(
            [
                'etudiant_id' => $etudiant->id,
                'promotion_id' => $promotionId,
            ],
            [
                'groupe' => $groupe,
                'statut' => $statut,
            ],
        );
    }

    public function delete(int $id): void
    {
        Etudiant::findOrFail($id)->delete();
        $this->dispatch('toast', message: 'Étudiant supprimé.');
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

        // Détecte le délimiteur sur la 1re ligne (Excel FR sauvegarde en `;`).
        $firstLine = fgets($handle);
        if ($firstLine === false) {
            $this->importResult = 'Fichier CSV vide.';
            fclose($handle);

            return;
        }
        $firstLine = ltrim($firstLine, "\xEF\xBB\xBF"); // BOM UTF-8
        $delimiter = ',';
        foreach ([',', ';', "\t"] as $candidate) {
            if (substr_count($firstLine, $candidate) >= substr_count($firstLine, $delimiter)) {
                $delimiter = $candidate;
            }
        }
        $header = str_getcsv(rtrim($firstLine, "\r\n"), $delimiter);
        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header ?: []);

        $required = ['matricule', 'nom', 'prenom', 'email', 'genre', 'date_naissance', 'filiere_code', 'niveau_code'];
        foreach ($required as $col) {
            if (! in_array($col, $header, true)) {
                $this->importResult = 'En-tête CSV invalide : colonne manquante '.$col;
                fclose($handle);

                return;
            }
        }

        $anneeActive = AnneeAcademique::active()->first();
        if (! $anneeActive) {
            $this->importResult = 'Aucune année académique active. Activez-en une depuis Gestion académique.';
            fclose($handle);

            return;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];
        $line = 1;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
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
            $niveau = Niveau::where('code', $data['niveau_code'])->first();
            if (! $niveau) {
                $skipped++;
                $errors[] = "Ligne $line : niveau '{$data['niveau_code']}' inconnu.";
                continue;
            }
            $promotion = Promotion::firstOrCreate([
                'filiere_id' => $filiere->id,
                'niveau_id' => $niveau->id,
                'annee_academique_id' => $anneeActive->id,
            ]);

            $genre = in_array($data['genre'] ?? '', [Genre::M->value, Genre::F->value], true) ? $data['genre'] : null;

            $etudiant = Etudiant::where('matricule', $data['matricule'])->first();
            $payload = [
                'nom' => strtoupper($data['nom']),
                'prenom' => $data['prenom'],
                'email' => $data['email'] ?: null,
                'genre' => $genre,
                'date_naissance' => $data['date_naissance'] ?: null,
            ];

            if ($etudiant) {
                $etudiant->update($payload);
                $updated++;
            } else {
                $etudiant = Etudiant::create($payload + ['matricule' => $data['matricule']]);
                $created++;
            }

            Inscription::updateOrCreate(
                [
                    'etudiant_id' => $etudiant->id,
                    'promotion_id' => $promotion->id,
                ],
                [
                    'groupe' => $data['groupe'] ?? null,
                    'statut' => StatutInscription::Inscrit->value,
                ],
            );
        }
        fclose($handle);

        $this->importResult = sprintf('Import terminé : %d créés, %d mis à jour, %d ignorés.', $created, $updated, $skipped)
            .(count($errors) ? "\n".implode("\n", array_slice($errors, 0, 5)) : '');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->matricule = '';
        $this->nom = '';
        $this->prenom = '';
        $this->date_naissance = null;
        $this->lieu_naissance = null;
        $this->genre = null;
        $this->email = null;
        $this->telephone = null;
        $this->promotion_id = null;
        $this->groupe = null;
        $this->statut = 'inscrit';
        $this->resetErrorBag();
    }

    public function render()
    {
        $etudiants = Etudiant::query()
            ->with([
                'inscriptions' => fn ($q) => $q->whereHas('promotion.anneeAcademique', fn ($qq) => $qq->where('est_active', true)),
                'inscriptions.promotion.filiere:id,code',
                'inscriptions.promotion.niveau:id,code',
            ])
            ->when($this->search, fn ($q) => $q->where(function ($s) {
                $s->where('matricule', 'like', '%'.$this->search.'%')
                  ->orWhere('nom', 'like', '%'.$this->search.'%')
                  ->orWhere('prenom', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            }))
            ->when($this->promotion_filter, fn ($q) => $q->whereHas('inscriptions', fn ($qq) => $qq->where('promotion_id', $this->promotion_filter)))
            ->when($this->groupe_filter, fn ($q) => $q->whereHas('inscriptions', fn ($qq) => $qq->where('groupe', $this->groupe_filter)))
            ->orderBy('nom')
            ->paginate(15);

        $promotions = Promotion::with(['filiere:id,code', 'niveau:id,code', 'anneeAcademique:id,libelle,est_active'])
            ->whereHas('anneeAcademique', fn ($q) => $q->where('est_active', true))
            ->get()
            ->sortBy(fn ($p) => $p->filiere->code.$p->niveau->code);

        return view('livewire.students.etudiants-index', compact('etudiants', 'promotions'));
    }
}
