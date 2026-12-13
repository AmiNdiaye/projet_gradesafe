<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Consultation & Validation</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Pilotez le cycle de vie des notes : soumission, validation filière, verrouillage.</p>
        </div>
    </div>

    <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-4 mb-6 grid md:grid-cols-4 gap-3">
        <select wire:model.live="filtre_filiere" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Toutes les filières</option>
            @foreach ($filieres as $f)
                <option value="{{ $f->id }}">{{ $f->code }} — {{ $f->intitule }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtre_module" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les modules</option>
            @foreach ($modules as $m)
                <option value="{{ $m->id }}">{{ $m->code }} — {{ $m->intitule }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtre_session" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Toutes les sessions</option>
            @foreach ($sessions as $s)
                <option value="{{ $s->id }}">{{ $s->promotion->filiere->code }} {{ $s->promotion->niveau->code }} · {{ $s->semestre?->code }} · {{ ucfirst($s->type->value) }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtre_statut" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les statuts</option>
            @foreach ($statuts as $s)
                <option value="{{ $s->value }}">{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light">Étudiant</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Module</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Session</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-center">CC</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-center">Exam</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-center">Moy.</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($notes as $n)
                    @php
                        $color = match ($n->statut?->color()) {
                            'green' => 'bg-green-50 text-green-700',
                            'red' => 'bg-red-50 text-red-700',
                            'amber' => 'bg-amber-50 text-amber-700',
                            'blue' => 'bg-blue-50 text-blue-700',
                            'orange' => 'bg-orange-50 text-orange-700',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <tr class="hover:bg-primary/5 transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold">{{ $n->etudiant?->nomComplet ?? '—' }}</p>
                            <p class="text-xs text-muted-light font-mono">{{ $n->etudiant?->matricule }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-mono text-xs">{{ $n->module?->code }}</p>
                            <p class="text-xs text-muted-light">{{ $n->module?->filiere?->code }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs text-muted-light">
                            {{ $n->sessionExamen?->semestre?->code }}
                            · {{ ucfirst($n->sessionExamen?->type?->value ?? '') }}
                        </td>
                        <td class="px-6 py-4 text-center">{{ $n->note_cc !== null ? number_format((float) $n->note_cc, 2) : '—' }}</td>
                        <td class="px-6 py-4 text-center">{{ $n->note_exam !== null ? number_format((float) $n->note_exam, 2) : '—' }}</td>
                        <td class="px-6 py-4 text-center font-bold">{{ $n->moyenne !== null ? number_format((float) $n->moyenne, 2) : '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full {{ $color }} px-2 py-1 text-xs font-medium">
                                {{ $n->statut?->label() }}
                            </span>
                            @if ($n->statut?->value === 'rejete' && $n->raison_rejet)
                                <p class="text-[10px] text-red-600 mt-1 italic">{{ \Illuminate\Support\Str::limit($n->raison_rejet, 40) }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                            @can('submit', $n)
                                <button wire:click="soumettre({{ $n->id }})" title="Soumettre" class="text-primary hover:underline text-xs font-semibold px-1">Soumettre</button>
                            @endcan
                            @can('validateFiliere', $n)
                                <button wire:click="valider({{ $n->id }})" title="Valider filière" class="text-blue-600 hover:underline text-xs font-semibold px-1">Valider</button>
                            @endcan
                            @can('sendBackForCorrection', $n)
                                <button wire:click="renvoyerCorrection({{ $n->id }})" title="Renvoyer en correction" class="text-orange-600 hover:underline text-xs font-semibold px-1">Corriger</button>
                            @endcan
                            @can('reject', $n)
                                <button wire:click="ouvrirRejet({{ $n->id }})" title="Rejeter" class="text-red-600 hover:underline text-xs font-semibold px-1">Rejeter</button>
                            @endcan
                            @can('lock', $n)
                                <button wire:click="verrouiller({{ $n->id }})" wire:confirm="Verrouiller définitivement cette note ?" title="Verrouiller" class="text-green-700 hover:underline text-xs font-semibold px-1">Verrouiller</button>
                            @endcan
                            @if ($n->statut?->value === 'verrouille')
                                <span class="material-symbols-outlined text-[16px] text-green-700 align-middle" title="Immuable">lock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-muted-light">Aucune note à afficher.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $notes->links() }}
        </div>
    </div>

    @if ($note_courante !== null)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:click.self="fermerRejet">
            <div class="w-full max-w-md rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-xl p-6">
                <h3 class="text-lg font-bold mb-2">Motif de rejet</h3>
                <p class="text-xs text-muted-light mb-4">Le motif sera visible par l'enseignant pour correction.</p>
                <textarea wire:model="raison_rejet" rows="4"
                          class="form-textarea w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary"
                          placeholder="Ex. incohérence avec la copie, double saisie…"></textarea>
                @error('raison_rejet') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                <div class="flex items-center justify-end gap-2 mt-4">
                    <button wire:click="fermerRejet" class="rounded-lg border border-border-light dark:border-border-dark px-4 py-2 text-sm font-semibold">Annuler</button>
                    <button wire:click="rejeter" class="rounded-lg bg-red-600 text-white px-4 py-2 text-sm font-semibold hover:bg-red-700">Rejeter</button>
                </div>
            </div>
        </div>
    @endif
</div>
