<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Configuration Académique</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Catalogue des modules et affectation des responsables.</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openImport" class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-sm font-semibold hover:bg-background-light dark:hover:bg-slate-800 transition">
                <span class="material-symbols-outlined text-[18px]">upload_file</span>
                Importer CSV
            </button>
            <button wire:click="openCreate" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary-600 transition">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Nouveau module
            </button>
        </div>
    </div>

    @include('academic._tabs')

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <label class="relative flex-1 min-w-[260px] max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-muted-light">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par code ou intitulé..."
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark pl-10 pr-4 py-2 text-sm focus:border-primary focus:ring-primary">
        </label>
        <select wire:model.live="filiere_filter" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Toutes les filières</option>
            @foreach ($filieres as $f)
                <option value="{{ $f->id }}">{{ $f->code }} — {{ $f->nom }}</option>
            @endforeach
        </select>
        <select wire:model.live="semestre_filter" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les semestres</option>
            @foreach ($semestres as $s)
                <option value="{{ $s->id }}">{{ $s->code }} ({{ $s->niveau?->code }})</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-muted-light w-[100px]">Code</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Module</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Responsable</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Sem.</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Coef / ECTS</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                        <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                    @forelse ($modules as $m)
                        <tr class="hover:bg-primary/5 transition">
                            <td class="px-6 py-4 font-mono font-medium text-muted-light">{{ $m->code }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold">{{ $m->intitule }}</span>
                                    <span class="text-xs text-muted-light">{{ $m->filiere?->nom }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-muted-light">{{ $m->responsable?->name ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-md bg-background-light dark:bg-slate-800 px-2 py-1 text-xs font-medium ring-1 ring-inset ring-border-light dark:ring-border-dark">{{ $m->semestre?->code }}</span>
                            </td>
                            <td class="px-6 py-4 text-muted-light">{{ $m->coefficient }} / {{ $m->credits_ects }}</td>
                            <td class="px-6 py-4">
                                <button wire:click="toggleActif({{ $m->id }})"
                                        class="inline-flex items-center gap-1 rounded-full {{ $m->actif ? 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }} px-2 py-1 text-xs font-medium">
                                    <span class="size-1.5 rounded-full {{ $m->actif ? 'bg-green-600' : 'bg-slate-500' }}"></span>
                                    {{ $m->actif ? 'Actif' : 'Inactif' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <button wire:click="openEdit({{ $m->id }})" class="text-muted-light hover:text-primary px-2" title="Modifier">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button wire:click="delete({{ $m->id }})" wire:confirm="Supprimer ce module ?" class="text-muted-light hover:text-red-600 px-2" title="Supprimer">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-muted-light">Aucun module.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $modules->links() }}
        </div>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" wire:click.self="$set('showForm', false)">
            <div class="w-full max-w-2xl bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl border border-border-light dark:border-border-dark max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-lg font-bold">{{ $editingId ? 'Modifier' : 'Nouveau' }} module</h3>
                    <button wire:click="$set('showForm', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="save" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Code</label>
                            <input wire:model="code" type="text" maxlength="24"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input wire:model="actif" type="checkbox" class="rounded border-border-light text-primary focus:ring-primary">
                                Actif
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Intitulé</label>
                        <input wire:model="intitule" type="text"
                               class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        @error('intitule') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Filière</label>
                            <select wire:model="filiere_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="">—</option>
                                @foreach ($filieres as $f)
                                    <option value="{{ $f->id }}">{{ $f->code }} — {{ $f->nom }}</option>
                                @endforeach
                            </select>
                            @error('filiere_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Semestre</label>
                            <select wire:model="semestre_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="">—</option>
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} ({{ $s->niveau?->code }})</option>
                                @endforeach
                            </select>
                            @error('semestre_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Coef.</label>
                            <input wire:model="coefficient" type="number" min="1" max="10"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">ECTS</label>
                            <input wire:model="credits_ects" type="number" min="1" max="30"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Poids CC</label>
                            <input wire:model="poids_cc" type="number" step="0.05" min="0" max="1"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Poids Exam</label>
                            <input wire:model="poids_exam" type="number" step="0.05" min="0" max="1"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('poids_exam') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Note éliminatoire</label>
                            <input wire:model="note_eliminatoire" type="number" step="0.1" min="0" max="20" placeholder="facultatif"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Responsable</label>
                            <select wire:model="responsable_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="">— Aucun —</option>
                                @foreach ($responsables as $r)
                                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 rounded-lg border border-border-light dark:border-border-dark text-sm">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary-600">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showImport)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" wire:click.self="$set('showImport', false)">
            <div class="w-full max-w-md bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl border border-border-light dark:border-border-dark">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-lg font-bold">Importer un CSV de modules</h3>
                    <button wire:click="$set('showImport', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="importCsv" class="p-6 space-y-4">
                    <p class="text-xs text-muted-light">
                        Colonnes requises : <code class="font-mono">code, intitule, filiere_code, semestre_code, coefficient, credits_ects</code>
                    </p>
                    <input wire:model="csvFile" type="file" accept=".csv,text/csv"
                           class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-primary file:text-white file:font-semibold">
                    @error('csvFile') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                    @if ($importResult)
                        <div class="rounded-lg bg-background-light dark:bg-slate-800 p-3 text-xs whitespace-pre-line">{{ $importResult }}</div>
                    @endif

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showImport', false)" class="px-4 py-2 rounded-lg border border-border-light dark:border-border-dark text-sm">Fermer</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary-600">Importer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
