<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Configuration Académique</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Gérez les années académiques, départements, filières et modules.</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openCreate"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary-600 transition">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Nouvelle année
            </button>
        </div>
    </div>

    @include('academic._tabs')

    <div class="flex items-center gap-3 mb-4">
        <label class="relative flex-1 max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-muted-light">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par libellé..."
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark pl-10 pr-4 py-2 text-sm focus:border-primary focus:ring-primary">
        </label>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light">Libellé</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Période</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($annees as $annee)
                    <tr class="hover:bg-primary/5 transition">
                        <td class="px-6 py-4 font-mono font-semibold">{{ $annee->libelle }}</td>
                        <td class="px-6 py-4 text-muted-light">
                            {{ $annee->date_debut->format('d/m/Y') }} → {{ $annee->date_fin->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($annee->est_active)
                                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 dark:bg-green-900/20 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400">
                                    <span class="size-1.5 rounded-full bg-green-600"></span> Active
                                </span>
                            @else
                                <button wire:click="toggleActive({{ $annee->id }})" class="text-xs text-muted-light hover:text-primary">Activer</button>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button wire:click="openEdit({{ $annee->id }})" class="text-muted-light hover:text-primary px-2" title="Modifier">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <button wire:click="delete({{ $annee->id }})" wire:confirm="Supprimer cette année ?" class="text-muted-light hover:text-red-600 px-2" title="Supprimer">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-muted-light">Aucune année.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $annees->links() }}
        </div>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" wire:click.self="$set('showForm', false)">
            <div class="w-full max-w-md bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-lg font-bold">{{ $editingId ? 'Modifier' : 'Nouvelle' }} année académique</h3>
                    <button wire:click="$set('showForm', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="save" class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Libellé</label>
                        <input wire:model="libelle" type="text" placeholder="ex. 2026-2027"
                               class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('libelle') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Début</label>
                            <input wire:model="date_debut" type="date"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('date_debut') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Fin</label>
                            <input wire:model="date_fin" type="date"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('date_fin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input wire:model="est_active" type="checkbox" class="rounded border-border-light text-primary focus:ring-primary">
                        Année active (désactive les autres)
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 rounded-lg border border-border-light dark:border-border-dark text-sm">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary-600">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
