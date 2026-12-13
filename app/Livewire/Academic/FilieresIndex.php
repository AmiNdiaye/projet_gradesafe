<?php

namespace App\Livewire\Academic;

use App\Enums\Role;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Filières')]
class FilieresIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $departement_filter = null;
    public ?int $editingId = null;
    public bool $showForm = false;

    public string $code = '';
    public string $nom = '';
    public ?int $departement_id = null;
    public ?int $chef_id = null;

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:16', 'unique:filieres,code,'.($this->editingId ?? 'NULL').',id'],
            'nom' => ['required', 'string', 'max:255'],
            'departement_id' => ['required', 'integer', 'exists:departements,id'],
            'chef_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDepartementFilter(): void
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
        $f = Filiere::findOrFail($id);
        $this->editingId = $f->id;
        $this->code = $f->code;
        $this->nom = $f->nom;
        $this->departement_id = $f->departement_id;
        $this->chef_id = $f->chef_id;
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        Filiere::updateOrCreate(['id' => $this->editingId], $data);
        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('toast', message: 'Filière enregistrée.');
    }

    public function delete(int $id): void
    {
        $f = Filiere::findOrFail($id);
        if ($f->modules()->exists() || $f->promotions()->exists()) {
            $this->dispatch('toast', message: 'Impossible : modules ou promotions rattachés.', type: 'error');

            return;
        }
        $f->delete();
        $this->dispatch('toast', message: 'Filière supprimée.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->code = '';
        $this->nom = '';
        $this->departement_id = null;
        $this->chef_id = null;
        $this->resetErrorBag();
    }

    public function render()
    {
        $filieres = Filiere::query()
            ->with(['departement:id,code,nom', 'chef:id,name'])
            ->withCount(['modules', 'promotions'])
            ->when($this->search, fn ($q) => $q->where(function ($s) {
                $s->where('code', 'like', '%'.$this->search.'%')
                  ->orWhere('nom', 'like', '%'.$this->search.'%');
            }))
            ->when($this->departement_filter, fn ($q) => $q->where('departement_id', $this->departement_filter))
            ->orderBy('code')
            ->paginate(10);

        $departements = Departement::orderBy('code')->get(['id', 'code', 'nom']);
        $chefs = User::role([Role::Admin->value, Role::ChefFiliere->value])
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.academic.filieres-index', compact('filieres', 'departements', 'chefs'));
    }
}
