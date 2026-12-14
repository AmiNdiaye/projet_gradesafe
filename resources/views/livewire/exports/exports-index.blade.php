<div>
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Exports & Rapports</h1>
        <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Bulletins individuels, PV de délibération, feuilles de notes au format Excel.</p>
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
            <p>Sélectionne une promotion et un semestre pour générer les exports disponibles.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            @can('exports.bulletins')
                <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="size-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <div>
                            <h3 class="font-bold">PV de délibération</h3>
                            <p class="text-xs text-muted-light">PDF paysage, tout le jury sur une page</p>
                        </div>
                    </div>
                    <a href="{{ route('exports.pv', [$promotion_id, $semestre_id]) }}" target="_blank"
                       class="inline-flex items-center gap-2 rounded-lg bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-600 transition">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Télécharger le PV
                    </a>
                </div>
            @endcan

            @can('exports.raw-data')
                <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="size-10 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">table_view</span>
                        </div>
                        <div>
                            <h3 class="font-bold">Notes brutes (Excel)</h3>
                            <p class="text-xs text-muted-light">Matrice étudiants × modules, moyennes incluses</p>
                        </div>
                    </div>
                    <a href="{{ route('exports.notes-brutes', [$promotion_id, $semestre_id]) }}" target="_blank"
                       class="inline-flex items-center gap-2 rounded-lg bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-600 transition">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Télécharger Excel
                    </a>
                </div>
            @endcan
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex items-center justify-between">
                <h3 class="font-bold">Bulletins individuels ({{ $deliberations->count() }})</h3>
                <p class="text-xs text-muted-light">Seuls les étudiants délibérés ont un bulletin téléchargeable.</p>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-muted-light">Matricule</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Étudiant</th>
                        <th class="px-6 py-3 font-semibold text-muted-light text-center">Moyenne</th>
                        <th class="px-6 py-3 font-semibold text-muted-light">Décision</th>
                        <th class="px-6 py-3 font-semibold text-muted-light text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                    @forelse ($deliberations as $d)
                        @php
                            $color = match ($d->decision?->color()) {
                                'green' => 'bg-green-50 text-green-700',
                                'blue' => 'bg-blue-50 text-blue-700',
                                'amber' => 'bg-amber-50 text-amber-700',
                                'orange' => 'bg-orange-50 text-orange-700',
                                'red' => 'bg-red-50 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-primary/5 transition">
                            <td class="px-6 py-3 text-xs font-mono">{{ $d->etudiant->matricule }}</td>
                            <td class="px-6 py-3 font-semibold">{{ $d->etudiant->nomComplet }}</td>
                            <td class="px-6 py-3 text-center font-bold">{{ $d->moyenne !== null ? number_format((float) $d->moyenne, 2) : '—' }}</td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center rounded-full {{ $color }} px-2 py-1 text-xs font-medium">
                                    {{ $d->decision?->label() ?? '—' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('exports.bulletin', $d) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-primary hover:underline text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                                    Bulletin PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-muted-light">Aucune délibération pour cette promotion / semestre. Passe par <a href="{{ route('jurys.index') }}" class="text-primary hover:underline">Jurys & Délibération</a> d'abord.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
