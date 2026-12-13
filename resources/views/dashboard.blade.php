<x-app-layout>
    <x-slot name="header">Tableau de bord</x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="col-span-full rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <span class="material-symbols-outlined icon-filled text-primary">verified_user</span>
                <h3 class="text-lg font-bold">Bienvenue sur GradeSafe</h3>
            </div>
            <p class="text-sm text-muted-light dark:text-muted-dark">
                Phase 0 terminée : Laravel, Breeze/Livewire, Tailwind, Spatie Permission, Auditing et Pest sont installés.
                Les KPI et les alertes s'ajouteront à la Phase 8.
            </p>
        </div>

        @foreach ([
            ['label' => 'Feuilles scannées', 'value' => '—', 'icon' => 'document_scanner'],
            ['label' => 'Validations requises', 'value' => '—', 'icon' => 'fact_check'],
            ['label' => 'Modules actifs', 'value' => '—', 'icon' => 'view_module'],
        ] as $kpi)
            <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark p-5 shadow-sm flex items-center gap-4">
                <div class="flex items-center justify-center size-12 rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined">{{ $kpi['icon'] }}</span>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-muted-light">{{ $kpi['label'] }}</p>
                    <p class="text-2xl font-bold mt-1">{{ $kpi['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
