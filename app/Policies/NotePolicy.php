<?php

namespace App\Policies;

use App\Enums\StatutNote;
use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function submit(User $user, Note $note): bool
    {
        if (! $user->can('notes.submit')) {
            return false;
        }

        return in_array($note->statut, [
            StatutNote::Brouillon,
            StatutNote::EnCorrection,
            StatutNote::Rejete,
        ], true);
    }

    public function validateFiliere(User $user, Note $note): bool
    {
        return $user->can('notes.validate-filiere')
            && $note->statut === StatutNote::Soumis;
    }

    public function reject(User $user, Note $note): bool
    {
        return $user->can('notes.reject')
            && in_array($note->statut, [StatutNote::Soumis, StatutNote::ValideFiliere], true);
    }

    public function sendBackForCorrection(User $user, Note $note): bool
    {
        return $user->can('notes.reject')
            && $note->statut === StatutNote::Soumis;
    }

    public function lock(User $user, Note $note): bool
    {
        return $user->can('notes.lock')
            && $note->statut === StatutNote::ValideFiliere;
    }
}
