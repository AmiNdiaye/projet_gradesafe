@php
    // En Phase 0, menu statique. Phase 1 : visibilité par rôle Spatie.
    $items = [
        ['label' => 'Tableau de bord', 'icon' => 'dashboard', 'route' => 'dashboard'],
        ['label' => 'Importation / Scan', 'icon' => 'document_scanner', 'route' => null],
        ['label' => 'Consultation & Validation', 'icon' => 'fact_check', 'route' => null],
        ['label' => 'Gestion académique', 'icon' => 'school', 'route' => null],
        ['label' => 'Étudiants', 'icon' => 'groups', 'route' => null],
        ['label' => 'Utilisateurs & Rôles', 'icon' => 'manage_accounts', 'route' => null],
        ['label' => 'Exports & Rapports', 'icon' => 'download', 'route' => null],
        ['label' => 'Archives', 'icon' => 'inventory_2', 'route' => null],
        ['label' => 'Paramètres', 'icon' => 'settings', 'route' => null],
    ];
@endphp

<aside class="hidden md:flex flex-col w-64 h-full bg-surface-light dark:bg-surface-dark border-r border-border-light dark:border-border-dark p-4 justify-between transition-colors duration-200">
    <div class="flex flex-col gap-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2">
            <div class="flex items-center justify-center size-10 rounded-xl bg-primary text-white">
                <span class="material-symbols-outlined icon-filled">verified_user</span>
            </div>
            <div class="flex flex-col">
                <h1 class="text-lg font-bold leading-none tracking-tight">GradeSafe</h1>
                <p class="text-muted-light dark:text-muted-dark text-xs font-normal mt-1">Plateforme académique</p>
            </div>
        </a>

        <nav class="flex flex-col gap-1">
            @foreach ($items as $item)
                @php
                    $url = $item['route'] ? route($item['route']) : '#';
                    $active = $item['route'] && request()->routeIs($item['route']);
                @endphp
                <a href="{{ $url }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ $active
                                ? 'bg-primary/10 text-primary font-semibold'
                                : 'text-muted-light dark:text-muted-dark hover:bg-background-light dark:hover:bg-gray-800 hover:text-ink-light dark:hover:text-ink-dark' }}">
                    <span class="material-symbols-outlined {{ $active ? 'icon-filled' : '' }} text-[22px]">{{ $item['icon'] }}</span>
                    <span class="text-sm leading-normal">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="flex flex-col gap-2">
        <div class="p-4 rounded-xl bg-gradient-to-br from-primary to-blue-600 text-white shadow-lg">
            <div class="flex items-start justify-between mb-2">
                <span class="material-symbols-outlined">cloud_upload</span>
            </div>
            <p class="text-sm font-semibold mb-1">Stockage local</p>
            <div class="w-full bg-white/20 rounded-full h-1.5 mb-2">
                <div class="bg-white h-1.5 rounded-full w-[12%]"></div>
            </div>
            <p class="text-xs text-white/80">Projet local — démo</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors mt-2">
                <span class="material-symbols-outlined text-[22px]">logout</span>
                <span class="text-sm font-medium">Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
