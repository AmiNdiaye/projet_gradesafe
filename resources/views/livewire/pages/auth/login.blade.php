<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full">
    <h1 class="text-2xl font-bold text-ink-light dark:text-ink-dark mb-1">Connexion</h1>
    <p class="text-sm text-muted-light dark:text-muted-dark mb-6">
        Accédez à votre espace GradeSafe.
    </p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 p-3 text-sm text-green-700 dark:text-green-300">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="login" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input wire:model="form.email" id="email" name="email" type="email" required autofocus autocomplete="username"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('form.email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Mot de passe</label>
            <input wire:model="form.password" id="password" name="password" type="password" required autocomplete="current-password"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('form.password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center text-sm text-muted-light">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember"
                       class="rounded border-border-light dark:border-border-dark text-primary focus:ring-primary">
                <span class="ms-2">Se souvenir de moi</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="text-sm text-muted-light hover:text-primary">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-600 transition">
            Se connecter
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-muted-light pt-2">
                Pas encore de compte ?
                <a href="{{ route('register') }}" wire:navigate class="text-primary font-semibold hover:underline">Créer un compte étudiant</a>
            </p>
        @endif
    </form>
</div>
