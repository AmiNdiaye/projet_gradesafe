<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="w-full">
    <h1 class="text-2xl font-bold text-ink-light dark:text-ink-dark mb-1">Nouveau mot de passe</h1>
    <p class="text-sm text-muted-light dark:text-muted-dark mb-6">
        Choisissez un nouveau mot de passe pour votre compte.
    </p>

    <form wire:submit="resetPassword" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input wire:model="email" id="email" name="email" type="email" required autofocus autocomplete="username"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
            <input wire:model="password" id="password" name="password" type="password" required autocomplete="new-password"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirmer</label>
            <input wire:model="password_confirmation" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-600 transition">
            Réinitialiser le mot de passe
        </button>
    </form>
</div>
