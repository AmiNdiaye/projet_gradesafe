<?php

namespace App\Observers;

use App\Enums\StatutNote;
use App\Models\Note;
use RuntimeException;

class NoteObserver
{
    public function saving(Note $note): void
    {
        if ($note->exists) {
            $original = $note->getOriginal('statut');
            $originalEnum = $original instanceof StatutNote
                ? $original
                : ($original ? StatutNote::tryFrom((string) $original) : null);

            if ($originalEnum === StatutNote::Verrouille && $note->isDirty()) {
                throw new RuntimeException('Note verrouillée : toute modification est interdite.');
            }
        }

        if ($note->isDirty(['note_cc', 'note_exam']) || ! $note->exists) {
            $note->recomputeMoyenne();
        }
    }

    public function deleting(Note $note): void
    {
        $statut = $note->statut instanceof StatutNote
            ? $note->statut
            : StatutNote::tryFrom((string) $note->statut);

        if ($statut === StatutNote::Verrouille) {
            throw new RuntimeException('Note verrouillée : suppression interdite.');
        }
    }
}
