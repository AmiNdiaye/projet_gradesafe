<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Utilisateurs & Rôles</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Créer, modifier, désactiver les comptes et attribuer les rôles.</p>
        </div>
        <button wire:click="ouvrirNouveau" class="inline-flex items-center gap-2 rounded-lg bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-600 transition">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Nouvel utilisateur
        </button>
    </div>

    <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-4 mb-6 grid md:grid-cols-2 gap-3">
        <input wire:model.live.debounce.400ms="recherche" type="text" placeholder="Rechercher par nom ou email"
               class="form-input rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
        <select wire:model.live="filtre_role" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les rôles</option>
            @foreach ($roles as $r)
                <option value="{{ $r->value }}">{{ $r->label() }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light">Nom</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Email</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Rôle</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($users as $u)
                    <tr class="hover:bg-primary/5 transition">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="size-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold">{{ $u->initials() }}</div>
                                <p class="font-semibold">{{ $u->name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-xs text-muted-light">{{ $u->email }}</td>
                        <td class="px-6 py-3 text-xs">
                            @foreach ($u->roles as $role)
                                <span class="inline-flex rounded-full bg-primary/10 text-primary px-2 py-0.5">{{ \App\Enums\Role::from($role->name)->label() }}</span>
                            @endforeach
                        </td>
                        <td class="px-6 py-3">
                            @if ($u->actif)
                                <span class="inline-flex rounded-full bg-green-50 text-green-700 px-2 py-0.5 text-xs font-medium">Actif</span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 text-slate-500 px-2 py-0.5 text-xs font-medium">Inactif</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-right whitespace-nowrap space-x-2">
                            <button wire:click="basculerActif({{ $u->id }})" class="text-muted-light hover:text-primary text-xs font-semibold">{{ $u->actif ? 'Désactiver' : 'Activer' }}</button>
                            <button wire:click="ouvrirEdition({{ $u->id }})" class="text-primary hover:underline text-xs font-semibold">Éditer</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-muted-light">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $users->links() }}
        </div>
    </div>

    @if ($edit_id !== null)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:click.self="fermer">
            <div class="w-full max-w-lg rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-xl p-6">
                <h3 class="text-lg font-bold mb-4">{{ $edit_id === 0 ? 'Nouvel utilisateur' : 'Éditer l\'utilisateur' }}</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Nom complet</label>
                        <input wire:model="form_name" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('form_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Email</label>
                        <input wire:model="form_email" type="email" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('form_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Téléphone (optionnel)</label>
                        <input wire:model="form_telephone" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Rôle</label>
                        <select wire:model="form_role" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @foreach ($roles as $r)
                                <option value="{{ $r->value }}">{{ $r->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">
                            Mot de passe
                            @if ($edit_id !== 0) <span class="text-muted-light">(laisser vide pour ne pas changer)</span> @endif
                        </label>
                        <input wire:model="form_password" type="password" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('form_password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center gap-2">
                        <input wire:model="form_actif" type="checkbox" id="actif" class="rounded border-border-light text-primary focus:ring-primary">
                        <label for="actif" class="text-sm">Compte actif</label>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 mt-6">
                    <button wire:click="fermer" class="rounded-lg border border-border-light dark:border-border-dark px-4 py-2 text-sm font-semibold">Annuler</button>
                    <button wire:click="enregistrer" class="rounded-lg bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-600">Enregistrer</button>
                </div>
            </div>
        </div>
    @endif
</div>
