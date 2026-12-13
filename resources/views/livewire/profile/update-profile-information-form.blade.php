<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public ?string $telephone = null;

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->telephone = Auth::user()->telephone;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'telephone' => ['nullable', 'string', 'max:32'],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header class="mb-5">
        <h2 class="text-lg font-bold text-ink-light dark:text-ink-dark">Informations personnelles</h2>
        <p class="mt-1 text-sm text-muted-light dark:text-muted-dark">
            Mettez à jour votre nom, votre email et votre téléphone.
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nom complet</label>
            <input wire:model="name" id="name" name="name" type="text" required autofocus autocomplete="name"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input wire:model="email" id="email" name="email" type="email" required autocomplete="username"
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="mt-2 text-sm">
                    <p class="text-muted-light">
                        Votre email n'est pas vérifié.
                        <button wire:click.prevent="sendVerification" type="button" class="underline text-primary hover:no-underline">
                            Renvoyer le lien de vérification
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1 text-xs text-green-600">Un nouveau lien a été envoyé à votre adresse email.</p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <label for="telephone" class="block text-sm font-medium mb-1">Téléphone</label>
            <input wire:model="telephone" id="telephone" name="telephone" type="tel" autocomplete="tel"
                   placeholder="+221 ..."
                   class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-gray-800 px-3 py-2 text-sm focus:border-primary focus:ring-primary" />
            @error('telephone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-600 transition">
                Enregistrer
            </button>
            <x-action-message class="text-sm text-green-600" on="profile-updated">
                Enregistré.
            </x-action-message>
        </div>
    </form>
</section>
