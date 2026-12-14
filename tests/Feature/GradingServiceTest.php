<?php

use App\Enums\DecisionJury;
use App\Enums\MentionJury;
use App\Enums\StatutNote;
use App\Enums\TypeSession;
use App\Models\Etudiant;
use App\Models\Module;
use App\Models\Note;
use App\Models\Semestre;
use App\Models\SessionExamen;
use App\Services\Grading\GradingService;

function creerContexte(int $nbModules = 3, ?float $elim = null): array
{
    $semestre = Semestre::factory()->create();
    $etudiant = Etudiant::factory()->create();

    $modules = collect();
    for ($i = 0; $i < $nbModules; $i++) {
        $modules->push(Module::factory()->create([
            'semestre_id' => $semestre->id,
            'coefficient' => 2,
            'poids_cc' => 0.4,
            'poids_exam' => 0.6,
            'note_eliminatoire' => $elim,
        ]));
    }

    return compact('semestre', 'etudiant', 'modules');
}

function ajouterNote(Etudiant $etudiant, Module $module, Semestre $semestre, float $cc, float $exam, StatutNote $statut = StatutNote::Verrouille, TypeSession $type = TypeSession::Normale): Note
{
    $session = SessionExamen::factory()->create([
        'semestre_id' => $semestre->id,
        'type' => $type->value,
    ]);

    return Note::create([
        'etudiant_id' => $etudiant->id,
        'module_id' => $module->id,
        'session_examen_id' => $session->id,
        'note_cc' => $cc,
        'note_exam' => $exam,
        'statut' => $statut,
    ]);
}

it('retourne null quand aucune note disponible', function () {
    $ctx = creerContexte(3);
    $service = new GradingService();

    $r = $service->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBeNull();
    expect($r['raison'])->toBe('Aucune note disponible');
});

it('retourne Admis quand tous les modules sont valides', function () {
    $ctx = creerContexte(3);
    foreach ($ctx['modules'] as $m) {
        ajouterNote($ctx['etudiant'], $m, $ctx['semestre'], 15, 15);
    }

    $r = (new GradingService())->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBe(DecisionJury::Admis);
    expect($r['moyenne'])->toBe(15.0);
    expect($r['mention'])->toBe(MentionJury::Bien);
});

it('retourne Ajourne quand une note eliminatoire est presente', function () {
    $ctx = creerContexte(3, elim: 8.0);
    $modules = $ctx['modules'];
    ajouterNote($ctx['etudiant'], $modules[0], $ctx['semestre'], 18, 18);
    ajouterNote($ctx['etudiant'], $modules[1], $ctx['semestre'], 18, 18);
    ajouterNote($ctx['etudiant'], $modules[2], $ctx['semestre'], 2, 2); // < elim 8

    $r = (new GradingService())->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBe(DecisionJury::Ajourne);
    expect($r['raison'])->toContain('éliminatoire');
});

it('retourne AdmisCompensation avec moyenne superieure a 10 et un module compensable', function () {
    $ctx = creerContexte(3);
    $modules = $ctx['modules'];
    ajouterNote($ctx['etudiant'], $modules[0], $ctx['semestre'], 15, 15); // 15 valide
    ajouterNote($ctx['etudiant'], $modules[1], $ctx['semestre'], 15, 15); // 15 valide
    ajouterNote($ctx['etudiant'], $modules[2], $ctx['semestre'], 8, 8); // 8 compensable

    $r = (new GradingService())->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBe(DecisionJury::AdmisCompensation);
});

it('retourne Ajourne si moyenne inferieure a 10', function () {
    $ctx = creerContexte(2);
    $modules = $ctx['modules'];
    ajouterNote($ctx['etudiant'], $modules[0], $ctx['semestre'], 8, 8);
    ajouterNote($ctx['etudiant'], $modules[1], $ctx['semestre'], 8, 8);

    $r = (new GradingService())->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBe(DecisionJury::Ajourne);
    expect($r['moyenne'])->toBeLessThan(10.0);
});

it('garde la meilleure note entre session normale et rattrapage', function () {
    $ctx = creerContexte(1);
    $module = $ctx['modules']->first();
    ajouterNote($ctx['etudiant'], $module, $ctx['semestre'], 5, 5, StatutNote::Verrouille, TypeSession::Normale);
    ajouterNote($ctx['etudiant'], $module, $ctx['semestre'], 15, 15, StatutNote::Verrouille, TypeSession::Rattrapage);

    $service = new GradingService();
    $note = $service->noteRetenueParModule($ctx['etudiant'], $module, $ctx['semestre']);

    expect($note)->toBe(15.0);
});

it('calcule une moyenne ponderee par coefficient', function () {
    $semestre = Semestre::factory()->create();
    $etudiant = Etudiant::factory()->create();
    $m1 = Module::factory()->create(['semestre_id' => $semestre->id, 'coefficient' => 1, 'poids_cc' => 0.4, 'poids_exam' => 0.6]);
    $m2 = Module::factory()->create(['semestre_id' => $semestre->id, 'coefficient' => 3, 'poids_cc' => 0.4, 'poids_exam' => 0.6]);

    ajouterNote($etudiant, $m1, $semestre, 10, 10); // moyenne module = 10, coeff 1
    ajouterNote($etudiant, $m2, $semestre, 18, 18); // moyenne module = 18, coeff 3

    $moy = (new GradingService())->moyenneSemestre($etudiant, $semestre, collect([$m1, $m2]));

    // (10*1 + 18*3) / (1+3) = (10+54)/4 = 16
    expect($moy)->toBe(16.0);
});

it('signale des notes incompletes si des modules manquent', function () {
    $ctx = creerContexte(3);
    ajouterNote($ctx['etudiant'], $ctx['modules']->first(), $ctx['semestre'], 15, 15);

    $r = (new GradingService())->decision($ctx['etudiant'], $ctx['semestre'], $ctx['modules']);

    expect($r['decision'])->toBeNull();
    expect($r['raison'])->toContain('incomplètes');
});
