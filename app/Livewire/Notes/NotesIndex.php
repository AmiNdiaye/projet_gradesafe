<?php

namespace App\Livewire\Notes;

use App\Enums\StatutNote;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Note;
use App\Models\SessionExamen;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class NotesIndex extends Component
{
    use WithPagination;

    #[Url(as: 'module', keep: true)]
    public string $filtre_module = '';

    #[Url(as: 'filiere', keep: true)]
    public string $filtre_filiere = '';

    #[Url(as: 'session', keep: true)]
    public string $filtre_session = '';

    #[Url(as: 'statut', keep: true)]
    public string $filtre_statut = '';

    public ?int $note_courante = null;

    public string $raison_rejet = '';

    protected $queryString = [];

    public function updating(): void
    {
        $this->resetPage();
    }

    public function soumettre(int $id): void
    {
        $note = Note::findOrFail($id);
        if (! Gate::allows('submit', $note)) {
            $this->dispatch('toast', message: 'Transition non autorisée.', type: 'error');

            return;
        }

        $note->statut = StatutNote::Soumis;
        $note->submitted_by = auth()->id();
        $note->submitted_at = now();
        $note->save();
        $this->dispatch('toast', message: 'Note soumise.');
    }

    public function valider(int $id): void
    {
        $note = Note::findOrFail($id);
        if (! Gate::allows('validateFiliere', $note)) {
            $this->dispatch('toast', message: 'Transition non autorisée.', type: 'error');

            return;
        }

        $note->statut = StatutNote::ValideFiliere;
        $note->validated_by = auth()->id();
        $note->validated_at = now();
        $note->save();
        $this->dispatch('toast', message: 'Note validée filière.');
    }

    public function verrouiller(int $id): void
    {
        $note = Note::findOrFail($id);
        if (! Gate::allows('lock', $note)) {
            $this->dispatch('toast', message: 'Transition non autorisée.', type: 'error');

            return;
        }

        $note->statut = StatutNote::Verrouille;
        $note->locked_by = auth()->id();
        $note->locked_at = now();
        $note->save();
        $this->dispatch('toast', message: 'Note verrouillée.');
    }

    public function ouvrirRejet(int $id): void
    {
        $this->note_courante = $id;
        $this->raison_rejet = '';
    }

    public function fermerRejet(): void
    {
        $this->note_courante = null;
        $this->raison_rejet = '';
    }

    public function rejeter(): void
    {
        $this->validate([
            'raison_rejet' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $note = Note::findOrFail($this->note_courante);
        if (! Gate::allows('reject', $note)) {
            $this->dispatch('toast', message: 'Transition non autorisée.', type: 'error');

            return;
        }

        $note->statut = StatutNote::Rejete;
        $note->raison_rejet = $this->raison_rejet;
        $note->save();

        $this->fermerRejet();
        $this->dispatch('toast', message: 'Note rejetée.');
    }

    public function renvoyerCorrection(int $id): void
    {
        $note = Note::findOrFail($id);
        if (! Gate::allows('sendBackForCorrection', $note)) {
            $this->dispatch('toast', message: 'Transition non autorisée.', type: 'error');

            return;
        }

        $note->statut = StatutNote::EnCorrection;
        $note->save();
        $this->dispatch('toast', message: 'Renvoyée pour correction.');
    }

    public function render(): View
    {
        $user = auth()->user();

        $query = Note::query()
            ->with(['etudiant', 'module.filiere', 'sessionExamen.semestre', 'submitter', 'validator', 'locker'])
            ->when($this->filtre_module !== '', fn ($q) => $q->where('module_id', (int) $this->filtre_module))
            ->when($this->filtre_filiere !== '', fn ($q) => $q->whereHas('module', fn ($m) => $m->where('filiere_id', (int) $this->filtre_filiere)))
            ->when($this->filtre_session !== '', fn ($q) => $q->where('session_examen_id', (int) $this->filtre_session))
            ->when($this->filtre_statut !== '', fn ($q) => $q->where('statut', $this->filtre_statut));

        if (! $user->can('notes.lock') && ! $user->can('notes.validate-filiere') && ! $user->can('notes.reject')) {
            $query->where(function ($q) use ($user) {
                $q->where('submitted_by', $user->id)
                    ->orWhere(function ($qq) use ($user) {
                        $qq->whereNull('submitted_by')->whereHas('feuille', fn ($f) => $f->where('uploader_id', $user->id));
                    });
            });
        }

        return view('livewire.notes.notes-index', [
            'notes' => $query->orderByDesc('updated_at')->paginate(25),
            'modules' => Module::orderBy('code')->get(['id', 'code', 'intitule']),
            'filieres' => Filiere::orderBy('code')->get(['id', 'code', 'nom']),
            'sessions' => SessionExamen::with(['promotion.filiere', 'promotion.niveau', 'semestre'])->orderByDesc('id')->get(),
            'statuts' => StatutNote::cases(),
        ])->layout('layouts.app');
    }
}
