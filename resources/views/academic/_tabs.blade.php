@php
    $tabs = [
        ['route' => 'academique.modules', 'icon' => 'view_module', 'label' => 'Modules', 'perm' => 'modules.manage'],
        ['route' => 'academique.filieres', 'icon' => 'schema', 'label' => 'Filières', 'perm' => 'filieres.manage'],
        ['route' => 'academique.departements', 'icon' => 'apartment', 'label' => 'Départements', 'perm' => 'departements.manage'],
        ['route' => 'academique.annees', 'icon' => 'calendar_month', 'label' => 'Années académiques', 'perm' => 'annees.manage'],
    ];
@endphp

<div class="mb-6 border-b border-border-light dark:border-border-dark">
    <div class="flex gap-6 overflow-x-auto">
        @foreach ($tabs as $tab)
            @if (auth()->user()?->can($tab['perm']))
                @php $isActive = request()->routeIs($tab['route']); @endphp
                <a href="{{ route($tab['route']) }}"
                   class="relative flex items-center gap-2 pb-3 text-sm whitespace-nowrap {{ $isActive ? 'font-bold text-primary' : 'font-medium text-muted-light dark:text-muted-dark hover:text-primary transition-colors' }}">
                    <span class="material-symbols-outlined text-[20px]">{{ $tab['icon'] }}</span>
                    {{ $tab['label'] }}
                    @if ($isActive)
                        <span class="absolute bottom-0 left-0 h-0.5 w-full bg-primary"></span>
                    @endif
                </a>
            @endif
        @endforeach
    </div>
</div>
