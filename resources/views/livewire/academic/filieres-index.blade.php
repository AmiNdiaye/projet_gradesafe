<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Configuration Académique</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Filières rattachées aux départements.</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openCreate"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary-600 transition">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Nouvelle filière
            </button>
        </div>
    </div>

    @include('academic._tabs')

    <div class="flex items-center gap-3 mb-4">
        <label class="relative flex-1 max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-muted-light">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par code ou nom..."
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark pl-10 pr-4 py-2 text-sm focus:border-primary focus:ring-primary">
        </label>
        <select wire:model.live="departement_filter" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les départements</option>
            @foreach ($departements as $d)
                <option value="{{ $d->id }}">{{ $d->code }} — {{ $d->nom }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light w-[80px]">Code</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Nom</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Département</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Chef</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Modules</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Promotions</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($filieres as $f)
                    <tr class="hover:bg-primary/5 transition">
                        <td class="px-6 py-4 font-mono font-semibold">{{ $f->code }}</td>
                        <td class="px-6 py-4 font-medium">{{ $f->nom }}</td>
                        <td class="px-6 py-4 text-muted-light">{{ $f->departement?->code }}</td>
                        <td class="px-6 py-4 text-muted-light">{{ $f->chef?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-muted-light">{{ $f->modules_count }}</td>
                        <td class="px-6 py-4 text-muted-light">{{ $f->promotions_count }}</td>
                        <td class="px-6 py-4 text-right">
                            <button wire:click="openEdit({{ $f->id }})" class="text-muted-light hover:text-primary px-2" title="Modifier">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <button wire:click="delete({{ $f->id }})" wire:confirm="Supprimer cette filière ?" class="text-muted-light hover:text-red-600 px-2" title="Supprimer">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-muted-light">Aucune filière.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $filieres->links() }}
        </div>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" wire:click.self="$set('showForm', false)">
            <div class="w-full max-w-lg bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-lg font-bold">{{ $editingId ? 'Modifier' : 'Nouvelle' }} filière</h3>
                    <button wire:click="$set('showForm', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="save" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Code</label>
                            <input wire:model="code" type="text" maxlength="16"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Département</label>
                            <select wire:model="departement_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="">—</option>
                                @foreach ($departements as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }}</option>
                                @endforeach
                            </select>
                            @error('departement_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nom</label>
                        <input wire:model="nom" type="text"
                               class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('nom') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Chef de filière</label>
                        <select wire:model="chef_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            <option value="">— Aucun —</option>
                            @foreach ($chefs as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('chef_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 rounded-lg border border-border-light dark:border-border-dark text-sm">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary-600">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
