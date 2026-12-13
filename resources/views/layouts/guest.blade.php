<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GradeSafe') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-display antialiased">
    <div class="min-h-screen bg-background-light dark:bg-background-dark flex flex-col justify-center py-10 px-4">
        <div class="mx-auto w-full max-w-md">
            <a href="/" wire:navigate class="flex items-center justify-center gap-3 mb-8">
                <div class="flex items-center justify-center size-12 rounded-xl bg-primary text-white shadow-lg">
                    <span class="material-symbols-outlined icon-filled">verified_user</span>
                </div>
                <div class="flex flex-col">
                    <h1 class="text-xl font-bold leading-none tracking-tight">GradeSafe</h1>
                    <p class="text-muted-light dark:text-muted-dark text-xs mt-1">Plateforme académique</p>
                </div>
            </a>

            <div class="w-full bg-surface-light dark:bg-surface-dark shadow-sm rounded-xl border border-border-light dark:border-border-dark p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </div>
    @livewireScripts
</body>
</html>
