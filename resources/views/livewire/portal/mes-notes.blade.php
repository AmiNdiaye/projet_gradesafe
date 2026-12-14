<div>
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Mes notes</h1>
        <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Notes verrouillées, délibérations et bulletins téléchargeables.</p>
    </div>

    @if (! $etudiant)
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-6 text-sm text-amber-800 flex items-start gap-3">
            <span class="material-symbols-outlined">warning</span>
            <p>Votre compte n'est pas encore rattaché à un dossier étudiant. Contactez la scolarité.</p>
        </div>
    @else
        <div class="rounded-xl bg-primary/5 border border-primary/20 p-4 mb-6 flex items-center gap-3">
            <div class="size-12 rounded-xl bg-primary text-white flex items-center justify-center font-bold">{{ $etudiant->initials() }}</div>
            <div>
                <p class="font-bold">{{ $etudiant->nomComplet }}</p>
                <p class="text-xs text-muted-light font-mono">{{ $etudiant->matricule }}</p>
            </div>
        </div>

        @if ($deliberations->isNotEmpty())
            <div class="mb-8">
                <h2 class="font-bold mb-3 text-lg">Délibérations</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach ($deliberations as $d)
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
                        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-5 shadow-sm">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="text-xs uppercase text-muted-light tracking-wide">{{ $d->promotion->filiere->code }} · {{ $d->semestre?->code }} · {{ $d->anneeAcademique?->libelle }}</p>
                                    <p class="text-3xl font-bold mt-1">{{ $d->moyenne !== null ? number_format((float) $d->moyenne, 2) : '—' }} <span class="text-sm text-muted-light">/ 20</span></p>
                                </div>
                                <span class="inline-flex rounded-full {{ $cls }} px-2 py-1 text-xs font-medium">{{ $d->decision?->label() }}</span>
                            </div>
                            <p class="text-xs text-muted-light">Mention : <strong>{{ $d->mention?->label() ?? '—' }}</strong></p>
                            @can('bulletins.download-own')
                                <a href="{{ route('exports.bulletin', $d) }}" target="_blank" class="inline-flex items-center gap-1 text-primary hover:underline text-xs font-semibold mt-3">
                                    <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                                    Télécharger mon bulletin
                                </a>
                            @endcan
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <h2 class="font-bold mb-3 text-lg">Notes verrouillées</h2>
            @if ($notes->isEmpty())
                <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 text-sm text-muted-light text-center">
                    Aucune note verrouillée pour le moment.
                </div>
            @else
                <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                            <tr>
                                <th class="px-6 py-3 font-semibold text-muted-light">Module</th>
                                <th class="px-6 py-3 font-semibold text-muted-light">Semestre</th>
                                <th class="px-6 py-3 font-semibold text-muted-light text-center">CC</th>
                                <th class="px-6 py-3 font-semibold text-muted-light text-center">Exam</th>
                                <th class="px-6 py-3 font-semibold text-muted-light text-center">Moyenne</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-light dark:divide-border-dark">
                            @foreach ($notes as $n)
                                <tr>
                                    <td class="px-6 py-3">
                                        <p class="font-semibold">{{ $n->module?->intitule }}</p>
                                        <p class="text-xs text-muted-light font-mono">{{ $n->module?->code }}</p>
                                    </td>
                                    <td class="px-6 py-3 text-xs text-muted-light">{{ $n->sessionExamen?->semestre?->code }}</td>
                                    <td class="px-6 py-3 text-center">{{ $n->note_cc !== null ? number_format((float) $n->note_cc, 2) : '—' }}</td>
                                    <td class="px-6 py-3 text-center">{{ $n->note_exam !== null ? number_format((float) $n->note_exam, 2) : '—' }}</td>
                                    <td class="px-6 py-3 text-center font-bold">{{ $n->moyenne !== null ? number_format((float) $n->moyenne, 2) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>
