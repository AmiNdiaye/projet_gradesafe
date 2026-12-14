<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GradeSafe') }} — {{ $title ?? 'Tableau de bord' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-display antialiased overflow-hidden">
    <div class="flex h-screen w-full">
        @include('layouts.partials.sidebar')

        <main class="flex flex-col flex-1 h-full overflow-hidden relative">
            @include('layouts.partials.topbar', ['header' => $header ?? ''])

            <section class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </section>
        </main>
    </div>

    @include('layouts.partials.toasts')

    @livewireScripts
</body>
</html>
