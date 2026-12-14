@php
    $user = auth()->user();

    $items = [
        [
            'label' => 'Tableau de bord',
            'icon'  => 'dashboard',
            'route' => 'dashboard',
            'any'   => [], // tous les authentifiés
        ],
        [
            'label' => 'Importation / Scan',
            'icon'  => 'document_scanner',
            'route' => 'scan.index',
            'any'   => ['notes.scan', 'notes.import-csv', 'notes.correct-ocr'],
        ],
        [
            'label' => 'Consultation & Validation',
            'icon'  => 'fact_check',
            'route' => 'notes.index',
            'any'   => ['notes.validate-filiere', 'notes.reject', 'notes.lock', 'notes.submit'],
        ],
        [
            'label' => 'Jurys & Délibération',
            'icon'  => 'gavel',
            'route' => 'jurys.index',
            'any'   => ['jurys.start'],
        ],
        [
            'label' => 'Gestion académique',
            'icon'  => 'school',
            'route' => 'academique.index',
            'any'   => ['departements.manage', 'filieres.manage', 'modules.manage', 'annees.manage'],
        ],
        [
            'label' => 'Étudiants',
            'icon'  => 'groups',
            'route' => 'etudiants.index',
            'any'   => ['etudiants.manage'],
        ],
        [
            'label' => 'Utilisateurs & Rôles',
            'icon'  => 'manage_accounts',
            'route' => null,
            'any'   => ['users.manage'],
        ],
        [
            'label' => 'Exports & Rapports',
            'icon'  => 'download',
            'route' => 'exports.index',
            'any'   => ['exports.bulletins', 'exports.raw-data', 'bulletins.download-own'],
        ],
        [
            'label' => 'Mes notes',
            'icon'  => 'grade',
            'route' => null,
            'any'   => ['notes.view-own'],
        ],
        [
            'label' => 'Archives',
            'icon'  => 'inventory_2',
            'route' => null,
            'any'   => [], // visible pour tout authentifié dans un premier temps
        ],
        [
            'label' => 'Paramètres',
            'icon'  => 'settings',
            'route' => null,
            'any'   => ['users.manage'],
        ],
    ];

    $visibleItems = array_values(array_filter($items, function ($item) use ($user) {
        if (empty($item['any'])) {
            return true;
        }
        foreach ($item['any'] as $perm) {
            if ($user?->can($perm)) {
                return true;
            }
        }
        return false;
    }));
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
            @foreach ($visibleItems as $item)
                @php
                    $url = $item['route'] ? route($item['route']) : '#';
                    $active = $item['route'] && (request()->routeIs($item['route']) || ($item['route'] === 'academique.index' && request()->routeIs('academique.*')) || ($item['route'] === 'scan.index' && request()->routeIs('scan.*')));
                    $disabled = ! $item['route'];
                @endphp
                <a href="{{ $url }}"
                   @if ($disabled) aria-disabled="true" title="Disponible prochainement" @endif
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ $active
                                ? 'bg-primary/10 text-primary font-semibold'
                                : ($disabled
                                    ? 'text-muted-light/60 dark:text-muted-dark/60 cursor-default'
                                    : 'text-muted-light dark:text-muted-dark hover:bg-background-light dark:hover:bg-gray-800 hover:text-ink-light dark:hover:text-ink-dark') }}">
                    <span class="material-symbols-outlined {{ $active ? 'icon-filled' : '' }} text-[22px]">{{ $item['icon'] }}</span>
                    <span class="text-sm leading-normal">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="flex flex-col gap-2">
        <a href="{{ route('profile') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-muted-light dark:text-muted-dark hover:bg-background-light dark:hover:bg-gray-800 hover:text-ink-light dark:hover:text-ink-dark transition-colors">
            <span class="material-symbols-outlined text-[22px]">person</span>
            <span class="text-sm">Mon profil</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                <span class="material-symbols-outlined text-[22px]">logout</span>
                <span class="text-sm font-medium">Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
