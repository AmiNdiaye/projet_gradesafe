<div>
    <div class="mb-6">
        <a href="{{ route('scan.index') }}" class="inline-flex items-center gap-1 text-sm text-muted-light hover:text-primary">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Retour aux feuilles
        </a>
        <h1 class="text-2xl md:text-3xl font-bold tracking-tight mt-2">Correction manuelle</h1>
        <p class="text-muted-light dark:text-muted-dark text-sm mt-1">
            Module <strong>{{ $feuille->module?->code }}</strong> · {{ $feuille->module?->intitule }}
            · Session {{ $feuille->sessionExamen?->semestre?->code }}
            ({{ ucfirst($feuille->sessionExamen?->type?->value ?? '') }})
        </p>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex items-center justify-between">
                <h3 class="font-bold">Fichier source</h3>
                <a href="{{ route('scan.file', $feuille) }}" target="_blank" class="text-xs text-primary hover:underline">Ouvrir</a>
            </div>
            <div class="p-6 bg-background-light/40 dark:bg-slate-800/40 min-h-[400px]">
                @if ($feuille->fichier_type === 'pdf')
                    <iframe src="{{ route('scan.file', $feuille) }}" class="w-full h-[500px] rounded-lg border border-border-light"></iframe>
                @elseif (in_array($feuille->fichier_type, ['jpg', 'png']))
                    <img src="{{ route('scan.file', $feuille) }}" class="w-full rounded-lg border border-border-light" alt="Feuille scannée">
                @else
                    <pre class="text-xs font-mono whitespace-pre-wrap p-4 bg-white dark:bg-slate-900 rounded-lg border border-border-light overflow-auto max-h-[500px]">{{ $feuille->ocr_texte_brut ?? '(pas de texte OCR disponible)' }}</pre>
                @endif
            </div>
            @if ($feuille->ocr_confiance !== null)
                <div class="px-6 py-3 border-t border-border-light dark:border-border-dark text-xs text-muted-light">
                    Confiance OCR : <strong>{{ $feuille->ocr_confiance }}%</strong>
                    @if ($feuille->ocr_confiance < (int) config('ocr.confiance_min', 70))
                        <span class="ml-2 text-amber-600 font-semibold">Vérification humaine requise</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border-light dark:border-border-dark">
                <h3 class="font-bold">Notes (brouillon)</h3>
                <p class="text-xs text-muted-light mt-1">Barème sur 20 · Moyenne = CC × {{ number_format((float) $feuille->module?->poids_cc, 2) }} + Exam × {{ number_format((float) $feuille->module?->poids_exam, 2) }}</p>
            </div>
            <div class="max-h-[500px] overflow-y-auto">
                <table class="w-full text-sm">
                    <thead class="bg-background-light/50 dark:bg-slate-800/50 sticky top-0">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-muted-light text-xs">Matricule</th>
                            <th class="px-4 py-2 text-left font-semibold text-muted-light text-xs">Étudiant</th>
                            <th class="px-4 py-2 text-left font-semibold text-muted-light text-xs w-[90px]">CC /20</th>
                            <th class="px-4 py-2 text-left font-semibold text-muted-light text-xs w-[90px]">Exam /20</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light dark:divide-border-dark">
                        @forelse ($lignes as $i => $row)
                            <tr class="{{ ! empty($row['verrouillee']) ? 'bg-slate-50 dark:bg-slate-900/40' : '' }}">
                                <td class="px-4 py-2 font-mono text-xs">{{ $row['matricule'] }}</td>
                                <td class="px-4 py-2">{{ $row['nom'] }}</td>
                                <td class="px-4 py-2">
                                    <input wire:model="lignes.{{ $i }}.note_cc" type="number" step="0.25" min="0" max="20"
                                           @if (! empty($row['verrouillee'])) disabled @endif
                                           class="form-input w-full rounded-md border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-2 py-1 text-sm focus:border-primary focus:ring-primary">
                                </td>
                                <td class="px-4 py-2">
                                    <input wire:model="lignes.{{ $i }}.note_exam" type="number" step="0.25" min="0" max="20"
                                           @if (! empty($row['verrouillee'])) disabled @endif
                                           class="form-input w-full rounded-md border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-2 py-1 text-sm focus:border-primary focus:ring-primary">
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-muted-light text-xs">Aucun étudiant inscrit sur cette promotion.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-border-light dark:border-border-dark flex justify-end">
                <button wire:click="enregistrer" class="inline-flex items-center justify-center rounded-lg bg-primary text-white px-5 py-2 text-sm font-semibold hover:bg-primary-600 transition">
                    Enregistrer en brouillon
                </button>
            </div>
        </div>
    </div>
</div>
