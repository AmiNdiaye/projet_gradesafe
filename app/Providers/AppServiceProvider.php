<?php

namespace App\Providers;

use App\Models\Note;
use App\Observers\NoteObserver;
use App\Policies\NotePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination::tailwind');

        Note::observe(NoteObserver::class);

        Gate::policy(Note::class, NotePolicy::class);
    }
}
