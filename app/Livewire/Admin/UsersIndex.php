<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UsersIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $recherche = '';

    #[Url(as: 'role', keep: true)]
    public string $filtre_role = '';

    public ?int $edit_id = null;

    public string $form_name = '';

    public string $form_email = '';

    public string $form_telephone = '';

    public string $form_role = '';

    public bool $form_actif = true;

    public string $form_password = '';

    public function updating(): void
    {
        $this->resetPage();
    }

    public function ouvrirNouveau(): void
    {
        $this->edit_id = 0;
        $this->form_name = '';
        $this->form_email = '';
        $this->form_telephone = '';
        $this->form_role = Role::Etudiant->value;
        $this->form_actif = true;
        $this->form_password = '';
        $this->resetErrorBag();
    }

    public function ouvrirEdition(int $id): void
    {
        $user = User::findOrFail($id);
        $this->edit_id = $user->id;
        $this->form_name = $user->name;
        $this->form_email = $user->email;
        $this->form_telephone = $user->telephone ?? '';
        $this->form_role = $user->roles->first()?->name ?? '';
        $this->form_actif = (bool) $user->actif;
        $this->form_password = '';
        $this->resetErrorBag();
    }

    public function fermer(): void
    {
        $this->edit_id = null;
    }

    public function enregistrer(): void
    {
        $rules = [
            'form_name' => ['required', 'string', 'min:2', 'max:255'],
            'form_email' => ['required', 'email', 'max:255', 'unique:users,email,'.($this->edit_id ?: 'NULL').',id'],
            'form_telephone' => ['nullable', 'string', 'max:50'],
            'form_role' => ['required', 'in:'.implode(',', Role::values())],
            'form_actif' => ['boolean'],
        ];

        if ($this->edit_id === 0) {
            $rules['form_password'] = ['required', 'string', 'min:8'];
        } else {
            $rules['form_password'] = ['nullable', 'string', 'min:8'];
        }

        $this->validate($rules);

        $data = [
            'name' => $this->form_name,
            'email' => $this->form_email,
            'telephone' => $this->form_telephone ?: null,
            'actif' => $this->form_actif,
        ];

        if ($this->form_password) {
            $data['password'] = Hash::make($this->form_password);
        }

        if ($this->edit_id === 0) {
            $user = User::create($data);
        } else {
            $user = User::findOrFail($this->edit_id);
            $user->update($data);
        }

        $user->syncRoles([$this->form_role]);

        $this->dispatch('toast', message: 'Utilisateur enregistré.');
        $this->fermer();
    }

    public function basculerActif(int $id): void
    {
        $user = User::findOrFail($id);
        $user->actif = ! $user->actif;
        $user->save();
        $this->dispatch('toast', message: $user->actif ? 'Utilisateur activé.' : 'Utilisateur désactivé.');
    }

    public function render(): View
    {
        $users = User::with('roles')
            ->when($this->recherche !== '', fn ($q) => $q->where(function ($qq) {
                $qq->where('name', 'like', '%'.$this->recherche.'%')
                    ->orWhere('email', 'like', '%'.$this->recherche.'%');
            }))
            ->when($this->filtre_role !== '', fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $this->filtre_role)))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.admin.users-index', [
            'users' => $users,
            'roles' => Role::cases(),
        ])->layout('layouts.app');
    }
}
