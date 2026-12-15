<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark px-6 py-4 z-10">
    <div class="flex items-center gap-4">
        <h2 class="text-ink-light dark:text-ink-dark text-xl font-bold leading-tight tracking-tight hidden sm:block">
            {{ $header ?? '' }}
        </h2>
    </div>

    <div class="flex items-center gap-4 sm:gap-8">
        @can('etudiants.manage')
            <form method="GET" action="{{ route('etudiants.index') }}" class="hidden md:flex flex-col min-w-40 !h-10 max-w-64">
                <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                    <div class="text-muted-light flex border-none bg-background-light dark:bg-gray-800 items-center justify-center pl-4 rounded-l-lg border-r-0">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                    </div>
                    <input name="search" value="{{ request()->routeIs('etudiants.index') ? request()->query('search', '') : '' }}"
                           class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-ink-light dark:text-ink-dark focus:outline-0 focus:ring-0 border-none bg-background-light dark:bg-gray-800 focus:border-none h-full placeholder:text-muted-light px-4 rounded-l-none border-l-0 pl-2 text-sm font-normal leading-normal"
                           placeholder="Rechercher un étudiant..." type="search" />
                </div>
            </form>
        @endcan

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-3 pl-1">
                <div class="flex items-center justify-center size-9 rounded-full bg-primary/10 text-primary font-semibold text-sm">
                    {{ strtoupper(mb_substr(auth()->user()->name ?? '?', 0, 1)) }}
                </div>
                <div class="hidden lg:flex flex-col">
                    <p class="text-sm font-bold text-ink-light dark:text-ink-dark leading-none">
                        {{ auth()->user()->name ?? 'Invité' }}
                    </p>
                    <p class="text-xs text-muted-light mt-1 leading-none">
                        {{ auth()->user()?->getRoleNames()->first() ?? 'Utilisateur' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</header>
