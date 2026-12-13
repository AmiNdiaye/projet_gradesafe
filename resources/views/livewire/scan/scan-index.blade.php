<div>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Importation & Scan</h1>
            <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Déposez une feuille de notes (PDF, image, ou TXT/CSV démo), l'OCR tourne en arrière-plan.</p>
        </div>
    </div>

    <form wire:submit="uploader" class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6 mb-6">
        <div class="grid md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Module</label>
                <select wire:model="module_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                    <option value="">—</option>
                    @foreach ($modules as $m)
                        <option value="{{ $m->id }}">{{ $m->code }} — {{ $m->intitule }}</option>
                    @endforeach
                </select>
                @error('module_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Session d'examen</label>
                <select wire:model="session_examen_id" class="form-select w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                    <option value="">—</option>
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->promotion->filiere->code }} {{ $s->promotion->niveau->code }} · {{ $s->semestre?->code }} · {{ ucfirst($s->type->value) }}
                        </option>
                    @endforeach
                </select>
                @error('session_examen_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary text-white px-4 py-2.5 text-sm font-semibold hover:bg-primary-600 transition" wire:loading.attr="disabled">
                    <span class="material-symbols-outlined text-[18px]">upload</span>
                    <span wire:loading.remove>Envoyer</span>
                    <span wire:loading>Upload…</span>
                </button>
            </div>
        </div>

        <label class="block">
            <div class="border-2 border-dashed border-border-light dark:border-border-dark rounded-xl p-8 text-center bg-background-light/40 dark:bg-slate-800/40 hover:border-primary transition cursor-pointer">
                <span class="material-symbols-outlined text-[36px] text-primary">cloud_upload</span>
                <p class="text-sm font-medium mt-2">Glissez un fichier ou cliquez pour parcourir</p>
                <p class="text-xs text-muted-light mt-1">PDF, JPG, PNG, TXT ou CSV · 25 Mo max</p>
                @if ($fichier)
                    <p class="mt-3 text-xs font-mono text-primary">{{ $fichier->getClientOriginalName() }}</p>
                @endif
                <input wire:model="fichier" type="file" accept=".pdf,.jpg,.jpeg,.png,.txt,.csv" class="hidden">
            </div>
        </label>
        @error('fichier') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror

        <p class="mt-3 text-xs text-muted-light">
            <strong>Mode démo</strong> : si Tesseract n'est pas installé, uploadez un TXT/CSV au format
            <code class="font-mono">MATRICULE;CC;EXAM</code> (une ligne par étudiant) — le parseur l'ingère comme s'il venait d'un OCR réel.
        </p>
    </form>

    <div class="flex items-center gap-3 mb-4">
        <select wire:model.live="filtre_module" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les modules</option>
            @foreach ($modules as $m)
                <option value="{{ $m->id }}">{{ $m->code }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtre_statut" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les statuts</option>
            <option value="uploaded">En attente</option>
            <option value="processing">OCR en cours</option>
            <option value="ocr_done">OCR terminé</option>
            <option value="correction_needed">Correction requise</option>
            <option value="ready">Prêt</option>
            <option value="error">Erreur</option>
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light">Fichier</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Module / Session</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Notes extraites</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Confiance</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Statut</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($feuilles as $f)
                    <tr class="hover:bg-primary/5 transition">
                        <td class="px-6 py-4">
                            <p class="font-mono text-xs text-muted-light">{{ basename($f->fichier_path) }}</p>
                            <p class="text-xs text-muted-light">{{ $f->uploader?->name }} · {{ $f->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold">{{ $f->module?->code }}</p>
                            <p class="text-xs text-muted-light">{{ $f->sessionExamen?->semestre?->code }} · {{ ucfirst($f->sessionExamen?->type?->value ?? '') }}</p>
                        </td>
                        <td class="px-6 py-4 text-muted-light">{{ $f->notes_count }}</td>
                        <td class="px-6 py-4 text-muted-light">
                            @if ($f->ocr_confiance !== null)
                                {{ $f->ocr_confiance }}%
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $color = match($f->statut?->color()) {
                                    'green' => 'bg-green-50 text-green-700',
                                    'red' => 'bg-red-50 text-red-700',
                                    'amber' => 'bg-amber-50 text-amber-700',
                                    'blue' => 'bg-blue-50 text-blue-700',
                                    'indigo' => 'bg-indigo-50 text-indigo-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="inline-flex items-center rounded-full {{ $color }} px-2 py-1 text-xs font-medium">
                                {{ $f->statut?->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            @if (in_array($f->statut?->value, ['ocr_done', 'correction_needed', 'ready']))
                                <a href="{{ route('scan.correct', $f) }}" class="text-primary hover:underline text-xs font-semibold px-2">Corriger</a>
                            @endif
                            @if ($f->statut?->value === 'error' || $f->statut?->value === 'uploaded')
                                <button wire:click="relancer({{ $f->id }})" class="text-muted-light hover:text-primary px-2" title="Relancer"><span class="material-symbols-outlined text-[18px]">refresh</span></button>
                            @endif
                            <button wire:click="supprimer({{ $f->id }})" wire:confirm="Supprimer cette feuille ?" class="text-muted-light hover:text-red-600 px-2" title="Supprimer"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-muted-light">Aucune feuille.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">
            {{ $feuilles->links() }}
        </div>
    </div>
</div>
