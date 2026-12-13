<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Jurys & Délibération</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Moyennes semestre, décisions et mentions calculées à partir des notes verrouillées.</p>
        </div>
        @can('jurys.start')
            @if ($promotion_id !== '' && $semestre_id !== '' && $rows->isNotEmpty())
                <button wire:click="delibererTout" wire:confirm="Enregistrer la délibération pour tous les étudiants ?"
                        class="inline-flex items-center gap-2 rounded-lg bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-600 transition">
                    <span class="material-symbols-outlined text-[18px]">gavel</span>
                    Délibérer la promotion
                </button>
            @endif
        @endcan
    </div>

    <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-4 mb-6 grid md:grid-cols-2 gap-3">
        <select wire:model.live="promotion_id" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">— Choisir une promotion —</option>
            @foreach ($promotions as $p)
                <option value="{{ $p->id }}">{{ $p->filiere?->code }} {{ $p->niveau?->code }} · {{ $p->anneeAcademique?->libelle }}</option>
            @endforeach
        </select>
        <select wire:model.live="semestre_id" @if ($promotion_id === '') disabled @endif class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary disabled:opacity-50">
            <option value="">— Choisir un semestre —</option>
            @foreach ($semestres as $s)
                <option value="{{ $s->id }}">{{ $s->code }}</option>
            @endforeach
        </select>
    </div>

    @if ($promotion_id === '' || $semestre_id === '')
        <div class="rounded-xl bg-primary/5 border border-primary/20 p-6 text-sm text-primary flex items-start gap-3">
            <span class="material-symbols-outlined">info</span>
            <p>Sélectionne une promotion puis un semestre pour afficher la grille de délibération.</p>
        </div>
    @elseif ($rows->isEmpty())
        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 text-sm text-muted-light text-center">
            Aucun étudiant inscrit sur cette promotion.
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-muted-light sticky left-0 bg-background-light/50 dark:bg-slate-800/50">Étudiant</th>
                        @foreach ($modules as $m)
                            <th class="px-3 py-3 font-semibold text-muted-light text-center" title="{{ $m->intitule }} (coeff {{ $m->coefficient }})">
                                {{ $m->code }}
                                <p class="text-[10px] font-normal">coeff {{ $m->coefficient }}</p>
                            </th>
                        @endforeach
                        <th class="px-4 py-3 font-semibold text-muted-light text-center bg-primary/5">Moyenne</th>
                        <th class="px-4 py-3 font-semibold text-muted-light text-center">Mention</th>
                        <th class="px-4 py-3 font-semibold text-muted-light">Décision</th>
                        <th class="px-4 py-3 font-semibold text-muted-light text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                    @foreach ($rows as $row)
                        @php
                            $delib = $deliberations->get($row->etudiant->id);
                            $decision = $row->decision;
                            $color = match ($decision?->color()) {
                                'green' => 'bg-green-50 text-green-700',
                                'blue' => 'bg-blue-50 text-blue-700',
                                'amber' => 'bg-amber-50 text-amber-700',
                                'orange' => 'bg-orange-50 text-orange-700',
                                'red' => 'bg-red-50 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-primary/5 transition">
                            <td class="px-4 py-3 sticky left-0 bg-surface-light dark:bg-surface-dark">
                                <p class="font-semibold">{{ $row->etudiant->nomComplet }}</p>
                                <p class="text-xs font-mono text-muted-light">{{ $row->etudiant->matricule }}</p>
                            </td>
                            @foreach ($modules as $m)
                                @php $n = $row->notes[$m->id] ?? null; @endphp
                                <td class="px-3 py-3 text-center">
                                    @if ($n === null)
                                        <span class="text-muted-light">—</span>
                                    @else
                                        @php
                                            $nf = (float) $n;
                                            $elim = $m->note_eliminatoire !== null ? (float) $m->note_eliminatoire : null;
                                            $cls = $elim !== null && $nf < $elim ? 'text-red-600 font-bold' : ($nf >= 10 ? 'text-green-700 font-semibold' : ($nf >= 7 ? 'text-amber-700' : 'text-red-600'));
                                        @endphp
                                        <span class="{{ $cls }}">{{ number_format($nf, 2) }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-center bg-primary/5 font-bold">
                                {{ $row->moyenne !== null ? number_format((float) $row->moyenne, 2) : '—' }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs">{{ $row->mention?->label() ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($decision)
                                    <span class="inline-flex items-center rounded-full {{ $color }} px-2 py-1 text-xs font-medium">{{ $decision->label() }}</span>
                                    <p class="text-[10px] text-muted-light italic mt-1">{{ $row->raison }}</p>
                                @else
                                    <span class="text-xs text-muted-light italic">{{ $row->raison }}</span>
                                @endif
                                @if ($delib)
                                    <p class="text-[10px] text-primary mt-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">verified</span>
                                        Délibérée le {{ $delib->delibere_le?->format('d/m/Y') }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('jurys.start')
                                    @if ($decision)
                                        <button wire:click="deliberer({{ $row->etudiant->id }})"
                                                class="text-primary hover:underline text-xs font-semibold">
                                            {{ $delib ? 'Re-délibérer' : 'Délibérer' }}
                                        </button>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-xs text-muted-light italic">
            Règles : module validé si moyenne ≥ 10 ; compensation entre 7 et 10 avec moyenne semestre ≥ 10 ; dette si un seul module non validé.
            Mentions : Passable (10), AB (12), B (14), TB (16).
        </div>
    @endif
</div>
