<div>
    @php
        $kpis = [
            ['label' => 'Étudiants inscrits', 'value' => $etudiantsCount, 'icon' => 'groups', 'tint' => 'blue'],
            ['label' => 'Modules actifs', 'value' => $modulesCount, 'icon' => 'view_module', 'tint' => 'indigo'],
            ['label' => 'Feuilles OCR en cours', 'value' => $feuillesEnCours, 'icon' => 'document_scanner', 'tint' => 'amber'],
            ['label' => 'Notes verrouillées', 'value' => $notesVerrouillees . ' / ' . $notesTotal, 'icon' => 'lock', 'tint' => 'green'],
        ];
    @endphp

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4 mb-6">
        @foreach ($kpis as $kpi)
            @php
                $tintClass = match ($kpi['tint']) {
                    'blue' => 'bg-blue-50 text-blue-600',
                    'indigo' => 'bg-indigo-50 text-indigo-600',
                    'amber' => 'bg-amber-50 text-amber-600',
                    'green' => 'bg-green-50 text-green-600',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp
            <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-5 shadow-sm flex items-center gap-4">
                <div class="flex items-center justify-center size-12 rounded-xl {{ $tintClass }}">
                    <span class="material-symbols-outlined">{{ $kpi['icon'] }}</span>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-muted-light">{{ $kpi['label'] }}</p>
                    <p class="text-2xl font-bold mt-1">{{ $kpi['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 shadow-sm">
            <h3 class="font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">bar_chart</span>
                Répartition des notes par statut
            </h3>
            @if ($notesTotal === 0)
                <p class="text-sm text-muted-light">Aucune note enregistrée.</p>
            @else
                <div class="space-y-3">
                    @foreach ($statutLabels as $value => $meta)
                        @php
                            $count = $notesParStatut[$value] ?? 0;
                            $pct = $notesTotal > 0 ? round($count * 100 / $notesTotal, 1) : 0;
                            $barColor = match ($meta['color']) {
                                'green' => 'bg-green-500',
                                'red' => 'bg-red-500',
                                'amber' => 'bg-amber-500',
                                'blue' => 'bg-blue-500',
                                'orange' => 'bg-orange-500',
                                default => 'bg-slate-400',
                            };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="text-muted-light">{{ $meta['label'] }}</span>
                                <span class="font-semibold">{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="{{ $barColor }} h-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 shadow-sm">
            <h3 class="font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">gavel</span>
                Décisions jury
            </h3>
            @if ($decisionsCount->sum() === 0)
                <p class="text-sm text-muted-light">Aucune délibération.</p>
            @else
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($decisionLabels as $value => $meta)
                        @php
                            $count = $decisionsCount[$value] ?? 0;
                            $cls = match ($meta['color']) {
                                'green' => 'bg-green-50 text-green-700',
                                'blue' => 'bg-blue-50 text-blue-700',
                                'amber' => 'bg-amber-50 text-amber-700',
                                'orange' => 'bg-orange-50 text-orange-700',
                                'red' => 'bg-red-50 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <div class="rounded-lg {{ $cls }} p-3">
                            <p class="text-xs">{{ $meta['label'] }}</p>
                            <p class="text-2xl font-bold">{{ $count }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 shadow-sm lg:col-span-2">
            <h3 class="font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">history</span>
                Délibérations récentes
            </h3>
            @if ($deliberationsRecentes->isEmpty())
                <p class="text-sm text-muted-light">Pas encore de délibération.</p>
            @else
                <table class="w-full text-sm">
                    <thead class="text-xs text-muted-light border-b border-border-light dark:border-border-dark">
                        <tr>
                            <th class="py-2 text-left font-semibold">Étudiant</th>
                            <th class="py-2 text-left font-semibold">Promotion</th>
                            <th class="py-2 text-center font-semibold">Moyenne</th>
                            <th class="py-2 text-left font-semibold">Décision</th>
                            <th class="py-2 text-right font-semibold">Délibérée</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light dark:divide-border-dark">
                        @foreach ($deliberationsRecentes as $d)
                            @php
                                $cls = match ($d->decision?->color()) {
                                    'green' => 'bg-green-50 text-green-700',
                                    'blue' => 'bg-blue-50 text-blue-700',
                                    'amber' => 'bg-amber-50 text-amber-700',
                                    'orange' => 'bg-orange-50 text-orange-700',
                                    'red' => 'bg-red-50 text-red-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <tr class="hover:bg-primary/5">
                                <td class="py-2">
                                    <p class="font-semibold">{{ $d->etudiant?->nomComplet }}</p>
                                    <p class="text-xs text-muted-light font-mono">{{ $d->etudiant?->matricule }}</p>
                                </td>
                                <td class="py-2 text-xs text-muted-light">{{ $d->promotion?->filiere?->code }}</td>
                                <td class="py-2 text-center font-bold">{{ $d->moyenne !== null ? number_format((float) $d->moyenne, 2) : '—' }}</td>
                                <td class="py-2"><span class="inline-flex items-center rounded-full {{ $cls }} px-2 py-1 text-xs font-medium">{{ $d->decision?->label() }}</span></td>
                                <td class="py-2 text-right text-xs text-muted-light">{{ $d->delibere_le?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
