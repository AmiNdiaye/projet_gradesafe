<x-app-layout>
    <x-slot name="header">Mon profil</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6 flex items-center gap-4">
            <div class="flex items-center justify-center size-16 rounded-full bg-primary/10 text-primary text-xl font-bold">
                {{ auth()->user()->initials() }}
            </div>
            <div class="flex-1">
                <h2 class="text-lg font-bold">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-muted-light dark:text-muted-dark">{{ auth()->user()->email }}</p>
                <span class="inline-flex items-center gap-1 mt-2 rounded-full bg-primary/10 text-primary text-xs font-semibold px-2.5 py-1">
                    <span class="material-symbols-outlined text-[14px]">badge</span>
                    {{ auth()->user()->primaryRoleLabel() }}
                </span>
            </div>
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6">
            <livewire:profile.update-profile-information-form />
        </div>

        <div class="rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm p-6">
            <livewire:profile.update-password-form />
        </div>
    </div>
</x-app-layout>
