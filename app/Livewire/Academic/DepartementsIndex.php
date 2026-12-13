<?php

namespace App\Livewire\Academic;

use App\Enums\Role;
use App\Models\Departement;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Départements')]
class DepartementsIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $editingId = null;
    public bool $showForm = false;

    public string $code = '';
    public string $nom = '';
    public ?int $chef_id = null;

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:16', 'unique:departements,code,'.($this->editingId ?? 'NULL').',id'],
            'nom' => ['required', 'string', 'max:255'],
            'chef_id' => ['nullable', 'integer', 'exists:users,id'],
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
        $d = Departement::findOrFail($id);
        $this->editingId = $d->id;
        $this->code = $d->code;
        $this->nom = $d->nom;
        $this->chef_id = $d->chef_id;
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        Departement::updateOrCreate(['id' => $this->editingId], $data);
        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('toast', message: 'Département enregistré.');
    }

    public function delete(int $id): void
    {
        $d = Departement::findOrFail($id);
        if ($d->filieres()->exists()) {
            $this->dispatch('toast', message: 'Impossible : des filières rattachées.', type: 'error');

            return;
        }
        $d->delete();
        $this->dispatch('toast', message: 'Département supprimé.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->code = '';
        $this->nom = '';
        $this->chef_id = null;
        $this->resetErrorBag();
    }

    public function render()
    {
        $departements = Departement::query()
            ->with('chef:id,name')
            ->withCount('filieres')
            ->when($this->search, fn ($q) => $q->where(function ($s) {
                $s->where('code', 'like', '%'.$this->search.'%')
                  ->orWhere('nom', 'like', '%'.$this->search.'%');
            }))
            ->orderBy('code')
            ->paginate(10);

        $chefs = User::role([Role::Admin->value, Role::ChefDepartement->value])
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.academic.departements-index', compact('departements', 'chefs'));
    }
}
