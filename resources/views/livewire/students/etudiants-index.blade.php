<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Étudiants</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Gestion des étudiants et de leurs inscriptions (année active).</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openImport" class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-sm font-semibold hover:bg-background-light dark:hover:bg-slate-800 transition">
                <span class="material-symbols-outlined text-[18px]">upload_file</span>
                Importer CSV
            </button>
            <button wire:click="openCreate" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary-600 transition">
                <span class="material-symbols-outlined text-[18px]">person_add</span>
                Nouvel étudiant
            </button>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <label class="relative flex-1 min-w-[260px] max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-muted-light">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Matricule, nom, prénom, email..."
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark pl-10 pr-4 py-2 text-sm focus:border-primary focus:ring-primary">
        </label>
        <select wire:model.live="promotion_filter" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Toutes les promotions</option>
            @foreach ($promotions as $p)
                <option value="{{ $p->id }}">{{ $p->filiere->code }} {{ $p->niveau->code }} — {{ $p->anneeAcademique->libelle }}</option>
            @endforeach
        </select>
        <select wire:model.live="groupe_filter" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les groupes</option>
            <option value="A">Groupe A</option>
            <option value="B">Groupe B</option>
            <option value="C">Groupe C</option>
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-muted-light w-[140px]">Matricule</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Étudiant</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Promotion</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Groupe</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                        <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                    @forelse ($etudiants as $e)
                        @php $insc = $e->inscriptions->first(); @endphp
                        <tr class="hover:bg-primary/5 transition">
                            <td class="px-6 py-4 font-mono font-medium text-muted-light">{{ $e->matricule }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center size-8 rounded-full bg-primary/10 text-primary text-xs font-bold">
                                        {{ $e->initials() }}
                                    </div>
                                    <div>
                                        <p class="font-semibold">{{ $e->prenom }} {{ $e->nom }}</p>
                                        <p class="text-xs text-muted-light">{{ $e->email ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-muted-light">
                                @if ($insc)
                                    {{ $insc->promotion->filiere->code }} {{ $insc->promotion->niveau->code }}
                                @else
                                    <span class="text-xs">Aucune inscription active</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($insc?->groupe)
                                    <span class="inline-flex items-center rounded-md bg-background-light dark:bg-slate-800 px-2 py-1 text-xs font-medium ring-1 ring-inset ring-border-light dark:ring-border-dark">
                                        Groupe {{ $insc->groupe }}
                                    </span>
                                @else
                                    <span class="text-xs text-muted-light">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($insc)
                                    @php
                                        $color = match($insc->statut->value) {
                                            'inscrit' => 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400',
                                            'demissionnaire' => 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400',
                                            'diplome' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-full {{ $color }} px-2 py-1 text-xs font-medium">
                                        {{ $insc->statut->label() }}
                                    </span>
                                @else
                                    <span class="text-xs text-muted-light">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <button wire:click="openEdit({{ $e->id }})" class="text-muted-light hover:text-primary px-2" title="Modifier">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button wire:click="delete({{ $e->id }})" wire:confirm="Supprimer cet étudiant et ses inscriptions ?" class="text-muted-light hover:text-red-600 px-2" title="Supprimer">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-muted-light">Aucun étudiant.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $etudiants->links() }}
        </div>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" wire:click.self="$set('showForm', false)">
            <div class="w-full max-w-2xl bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl border border-border-light dark:border-border-dark max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-lg font-bold">{{ $editingId ? 'Modifier' : 'Nouvel' }} étudiant</h3>
                    <button wire:click="$set('showForm', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="save" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Matricule</label>
                            <input wire:model="matricule" type="text" maxlength="32"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('matricule') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Genre</label>
                            <select wire:model="genre" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="">—</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Prénom</label>
                            <input wire:model="prenom" type="text"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('prenom') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Nom</label>
                            <input wire:model="nom" type="text"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('nom') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Date de naissance</label>
                            <input wire:model="date_naissance" type="date"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('date_naissance') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Lieu de naissance</label>
                            <input wire:model="lieu_naissance" type="text"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input wire:model="email" type="email"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Téléphone</label>
                            <input wire:model="telephone" type="tel"
                                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        </div>
                    </div>

                    <div class="border-t border-border-light dark:border-border-dark pt-4 mt-2">
                        <h4 class="text-sm font-bold mb-3 text-muted-light uppercase tracking-wide">Inscription (année active)</h4>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium mb-1">Promotion</label>
                                <select wire:model="promotion_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                    <option value="">— Aucune —</option>
                                    @foreach ($promotions as $p)
                                        <option value="{{ $p->id }}">{{ $p->filiere->code }} {{ $p->niveau->code }} — {{ $p->anneeAcademique->libelle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Groupe</label>
                                <input wire:model="groupe" type="text" maxlength="8" placeholder="A, B..."
                                       class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium mb-1">Statut</label>
                            <select wire:model="statut" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                                <option value="inscrit">Inscrit</option>
                                <option value="demissionnaire">Démissionnaire</option>
                                <option value="diplome">Diplômé</option>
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
                    <h3 class="text-lg font-bold">Importer un CSV d'étudiants</h3>
                    <button wire:click="$set('showImport', false)" class="text-muted-light hover:text-ink-light"><span class="material-symbols-outlined">close</span></button>
                </div>
                <form wire:submit="importCsv" class="p-6 space-y-4">
                    <p class="text-xs text-muted-light">
                        Colonnes requises : <code class="font-mono">matricule, nom, prenom, email, genre, date_naissance, filiere_code, niveau_code</code> (optionnel : <code>groupe</code>).
                        Promotion résolue dans l'année académique active.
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
