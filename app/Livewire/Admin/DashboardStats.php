<?php

namespace App\Livewire\Admin;

use App\Enums\DecisionJury;
use App\Enums\StatutFeuille;
use App\Enums\StatutNote;
use App\Models\Deliberation;
use App\Models\Etudiant;
use App\Models\FeuilleNotes;
use App\Models\Module;
use App\Models\Note;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DashboardStats extends Component
{
    public function render(): View
    {
        $notesParStatut = Note::selectRaw('statut, count(*) as n')->groupBy('statut')->pluck('n', 'statut');
        $feuillesEnCours = FeuilleNotes::whereIn('statut', [
            StatutFeuille::Uploaded->value,
            StatutFeuille::Processing->value,
            StatutFeuille::CorrectionNeeded->value,
        ])->count();

        $deliberationsRecentes = Deliberation::with(['etudiant', 'promotion.filiere'])
            ->orderByDesc('delibere_le')
            ->limit(5)
            ->get();

        $decisionsCount = Deliberation::selectRaw('decision, count(*) as n')
            ->groupBy('decision')
            ->pluck('n', 'decision');

        return view('livewire.admin.dashboard-stats', [
            'etudiantsCount' => Etudiant::count(),
            'modulesCount' => Module::where('actif', true)->count(),
            'feuillesEnCours' => $feuillesEnCours,
            'notesVerrouillees' => $notesParStatut[StatutNote::Verrouille->value] ?? 0,
            'notesTotal' => $notesParStatut->sum(),
            'notesParStatut' => $notesParStatut,
            'deliberationsRecentes' => $deliberationsRecentes,
            'decisionsCount' => $decisionsCount,
            'statutLabels' => collect(StatutNote::cases())->mapWithKeys(fn ($c) => [$c->value => ['label' => $c->label(), 'color' => $c->color()]]),
            'decisionLabels' => collect(DecisionJury::cases())->mapWithKeys(fn ($c) => [$c->value => ['label' => $c->label(), 'color' => $c->color()]]),
        ]);
    }
}
