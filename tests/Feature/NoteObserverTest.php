<?php

use App\Enums\StatutNote;
use App\Enums\TypeSession;
use App\Models\Etudiant;
use App\Models\Module;
use App\Models\Note;
use App\Models\SessionExamen;

function creerNote(array $attributs = []): Note
{
    $module = Module::factory()->create(['poids_cc' => 0.4, 'poids_exam' => 0.6]);
    $etudiant = Etudiant::factory()->create();
    $session = SessionExamen::factory()->create(['semestre_id' => $module->semestre_id, 'type' => TypeSession::Normale->value]);

    return Note::create(array_merge([
        'etudiant_id' => $etudiant->id,
        'module_id' => $module->id,
        'session_examen_id' => $session->id,
        'note_cc' => 10,
        'note_exam' => 12,
        'statut' => StatutNote::Brouillon,
    ], $attributs));
}

it('calcule la moyenne automatiquement a la creation', function () {
    $note = creerNote(['note_cc' => 15, 'note_exam' => 10]);

    // 15 * 0.4 + 10 * 0.6 = 6 + 6 = 12
    expect((float) $note->fresh()->moyenne)->toBe(12.0);
});

it('recalcule la moyenne quand une note change', function () {
    $note = creerNote();
    $note->note_cc = 20;
    $note->note_exam = 20;
    $note->save();

    expect((float) $note->fresh()->moyenne)->toBe(20.0);
});

it('empeche toute modification d une note verrouillee', function () {
    $note = creerNote(['statut' => StatutNote::Verrouille]);

    $note->note_cc = 15;
    expect(fn () => $note->save())->toThrow(RuntimeException::class, 'verrouillée');
});

it('empeche aussi la suppression d une note verrouillee', function () {
    $note = creerNote(['statut' => StatutNote::Verrouille]);

    expect(fn () => $note->delete())->toThrow(RuntimeException::class, 'verrouillée');
});

it('autorise la modification d une note brouillon', function () {
    $note = creerNote();
    $note->note_cc = 14;
    $note->save();

    expect((float) $note->fresh()->note_cc)->toBe(14.0);
});

it('autorise la suppression d une note non verrouillee', function () {
    $note = creerNote(['statut' => StatutNote::Soumis]);
    $id = $note->id;

    $note->delete();

    expect(Note::find($id))->toBeNull();
});

it('respecte un poids module personnalise', function () {
    $module = Module::factory()->create(['poids_cc' => 0.3, 'poids_exam' => 0.7]);
    $etudiant = Etudiant::factory()->create();
    $session = SessionExamen::factory()->create(['semestre_id' => $module->semestre_id]);

    $note = Note::create([
        'etudiant_id' => $etudiant->id,
        'module_id' => $module->id,
        'session_examen_id' => $session->id,
        'note_cc' => 10,
        'note_exam' => 20,
        'statut' => StatutNote::Brouillon,
    ]);

    // 10 * 0.3 + 20 * 0.7 = 3 + 14 = 17
    expect((float) $note->fresh()->moyenne)->toBe(17.0);
});
