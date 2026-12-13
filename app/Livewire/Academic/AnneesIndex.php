<?php

namespace App\Livewire\Academic;

use App\Models\AnneeAcademique;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Années académiques')]
class AnneesIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $editingId = null;
    public bool $showForm = false;

    public string $libelle = '';
    public string $date_debut = '';
    public string $date_fin = '';
    public bool $est_active = false;

    protected function rules(): array
    {
        return [
            'libelle' => ['required', 'string', 'max:32', 'unique:annees_academiques,libelle,'.($this->editingId ?? 'NULL').',id'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'est_active' => ['boolean'],
        ];
    }

    public function updatingSearch(): void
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
        $annee = AnneeAcademique::findOrFail($id);
        $this->editingId = $annee->id;
        $this->libelle = $annee->libelle;
        $this->date_debut = $annee->date_debut->format('Y-m-d');
        $this->date_fin = $annee->date_fin->format('Y-m-d');
        $this->est_active = $annee->est_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        DB::transaction(function () use ($data) {
            if ($data['est_active']) {
                AnneeAcademique::where('est_active', true)
                    ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                    ->update(['est_active' => false]);
            }

            AnneeAcademique::updateOrCreate(['id' => $this->editingId], $data);
        });

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('toast', message: 'Année enregistrée.');
    }

    public function delete(int $id): void
    {
        $annee = AnneeAcademique::findOrFail($id);
        if ($annee->promotions()->exists()) {
            $this->dispatch('toast', message: 'Impossible : des promotions dépendent de cette année.', type: 'error');

            return;
        }
        $annee->delete();
        $this->dispatch('toast', message: 'Année supprimée.');
    }

    public function toggleActive(int $id): void
    {
        DB::transaction(function () use ($id) {
            AnneeAcademique::where('est_active', true)->update(['est_active' => false]);
            AnneeAcademique::where('id', $id)->update(['est_active' => true]);
        });
        $this->dispatch('toast', message: 'Année active mise à jour.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->libelle = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->est_active = false;
        $this->resetErrorBag();
    }

    public function render()
    {
        $annees = AnneeAcademique::query()
            ->when($this->search, fn ($q) => $q->where('libelle', 'like', '%'.$this->search.'%'))
            ->orderByDesc('date_debut')
            ->paginate(10);

        return view('livewire.academic.annees-index', compact('annees'));
    }
}
