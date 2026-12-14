<div>
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Journal d'audit</h1>
        <p class="text-muted-light dark:text-muted-dark mt-1 text-sm">Historique immuable des actions sur les données critiques.</p>
    </div>

    <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-4 mb-6 grid md:grid-cols-2 gap-3">
        <select wire:model.live="filtre_modele" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les modèles</option>
            @foreach ($modeles as $m)
                <option value="{{ $m }}">{{ class_basename($m) }}</option>
            @endforeach
        </select>
        <select wire:model.live="filtre_event" class="form-select rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
            <option value="">Tous les événements</option>
            @foreach ($events as $e)
                <option value="{{ $e }}">{{ ucfirst($e) }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-border-light dark:border-border-dark bg-background-light/50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-muted-light">Date</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Utilisateur</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Modèle</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">Événement</th>
                    <th class="px-6 py-3 font-semibold text-muted-light">URL</th>
                    <th class="px-6 py-3 font-semibold text-muted-light text-right"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse ($audits as $a)
                    @php
                        $eventColor = match ($a->event) {
                            'created' => 'bg-green-50 text-green-700',
                            'updated' => 'bg-blue-50 text-blue-700',
                            'deleted' => 'bg-red-50 text-red-700',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <tr class="hover:bg-primary/5">
                        <td class="px-6 py-3 text-xs text-muted-light">{{ $a->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-3">{{ $a->user?->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs font-mono">{{ class_basename($a->auditable_type) }} #{{ $a->auditable_id }}</td>
                        <td class="px-6 py-3"><span class="inline-flex rounded-full {{ $eventColor }} px-2 py-0.5 text-xs font-medium">{{ $a->event }}</span></td>
                        <td class="px-6 py-3 text-xs text-muted-light truncate max-w-[200px]">{{ $a->url }}</td>
                        <td class="px-6 py-3 text-right"><button wire:click="voir({{ $a->id }})" class="text-primary hover:underline text-xs">Détails</button></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-muted-light">Aucun audit.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-border-light dark:border-border-dark">{{ $audits->links() }}</div>
    </div>

    @if ($courant)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:click.self="fermer">
            <div class="w-full max-w-2xl rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-xl p-6 max-h-[80vh] overflow-y-auto">
                <h3 class="text-lg font-bold mb-2">{{ class_basename($courant->auditable_type) }} #{{ $courant->auditable_id }} · {{ $courant->event }}</h3>
                <p class="text-xs text-muted-light mb-4">
                    Par {{ $courant->user?->name ?? 'système' }} le {{ $courant->created_at?->format('d/m/Y à H:i:s') }}
                    · IP {{ $courant->ip_address ?? '—' }}
                </p>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-xs font-bold uppercase text-muted-light mb-2">Avant</h4>
                        <pre class="text-xs bg-background-light dark:bg-slate-800 rounded-lg p-3 font-mono overflow-auto">{{ json_encode($courant->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase text-muted-light mb-2">Après</h4>
                        <pre class="text-xs bg-primary/5 rounded-lg p-3 font-mono overflow-auto">{{ json_encode($courant->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button wire:click="fermer" class="rounded-lg border border-border-light dark:border-border-dark px-4 py-2 text-sm font-semibold">Fermer</button>
                </div>
            </div>
        </div>
    @endif
</div>
