<?php

namespace App\Livewire\Jurys;

use App\Models\Deliberation;
use App\Models\Inscription;
use App\Models\Module;
use App\Models\Promotion;
use App\Models\Semestre;
use App\Services\Grading\GradingService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class JurysIndex extends Component
{
    #[Url(as: 'promotion', keep: true)]
    public string $promotion_id = '';

    #[Url(as: 'semestre', keep: true)]
    public string $semestre_id = '';

    public function updatingPromotionId(): void
    {
        $this->semestre_id = '';
    }

    public function deliberer(int $etudiantId): void
    {
        abort_unless(auth()->user()?->can('jurys.start'), 403);

        if ($this->promotion_id === '' || $this->semestre_id === '') {
            return;
        }

        $promotion = Promotion::findOrFail((int) $this->promotion_id);
        $semestre = Semestre::findOrFail((int) $this->semestre_id);
        $etudiant = $promotion->inscriptions()->where('etudiant_id', $etudiantId)->firstOrFail()->etudiant;

        $modules = Module::where('filiere_id', $promotion->filiere_id)
            ->where('semestre_id', $semestre->id)
            ->get();

        $result = app(GradingService::class)->decision($etudiant, $semestre, $modules);

        if ($result['decision'] === null) {
            $this->dispatch('toast', message: 'Aucune note disponible pour délibérer.', type: 'error');

            return;
        }

        Deliberation::updateOrCreate(
            [
                'etudiant_id' => $etudiantId,
                'semestre_id' => $semestre->id,
                'annee_academique_id' => $promotion->annee_academique_id,
            ],
            [
                'promotion_id' => $promotion->id,
                'moyenne' => $result['moyenne'],
                'mention' => $result['mention']?->value,
                'decision' => $result['decision']->value,
                'commentaire' => $result['raison'],
                'delibere_par' => auth()->id(),
                'delibere_le' => now(),
            ]
        );

        $this->dispatch('toast', message: 'Délibération enregistrée.');
    }

    public function delibererTout(): void
    {
        abort_unless(auth()->user()?->can('jurys.start'), 403);

        if ($this->promotion_id === '' || $this->semestre_id === '') {
            return;
        }

        $inscriptions = Inscription::where('promotion_id', (int) $this->promotion_id)->pluck('etudiant_id');
        foreach ($inscriptions as $etudiantId) {
            $this->deliberer((int) $etudiantId);
        }
    }

    public function render(): View
    {
        $promotions = Promotion::with(['filiere', 'niveau', 'anneeAcademique'])->get();

        $rows = collect();
        $modules = collect();
        $deliberations = collect();
        $semestresDispo = collect();

        if ($this->promotion_id !== '') {
            $promotion = Promotion::with(['filiere', 'niveau', 'anneeAcademique'])
                ->find((int) $this->promotion_id);

            if ($promotion) {
                $semestresDispo = Semestre::whereHas('modules', fn ($q) => $q->where('filiere_id', $promotion->filiere_id))
                    ->orderBy('code')->get();

                if ($this->semestre_id !== '') {
                    $semestre = Semestre::find((int) $this->semestre_id);
                    $modules = Module::where('filiere_id', $promotion->filiere_id)
                        ->where('semestre_id', $semestre->id)
                        ->orderBy('code')
                        ->get();

                    $inscriptions = Inscription::where('promotion_id', $promotion->id)
                        ->with('etudiant')
                        ->get();

                    $deliberations = Deliberation::where('semestre_id', $semestre->id)
                        ->where('annee_academique_id', $promotion->annee_academique_id)
                        ->whereIn('etudiant_id', $inscriptions->pluck('etudiant_id'))
                        ->get()
                        ->keyBy('etudiant_id');

                    $service = app(GradingService::class);

                    $rows = $inscriptions->map(function ($inscription) use ($service, $semestre, $modules) {
                        $etudiant = $inscription->etudiant;
                        $notes = [];
                        foreach ($modules as $module) {
                            $notes[$module->id] = $service->noteRetenueParModule($etudiant, $module, $semestre);
                        }
                        $result = $service->decision($etudiant, $semestre, $modules);

                        return (object) [
                            'etudiant' => $etudiant,
                            'notes' => $notes,
                            'moyenne' => $result['moyenne'],
                            'decision' => $result['decision'],
                            'mention' => $result['mention'],
                            'raison' => $result['raison'],
                        ];
                    });
                }
            }
        }

        return view('livewire.jurys.jurys-index', [
            'promotions' => $promotions,
            'semestres' => $semestresDispo,
            'modules' => $modules,
            'rows' => $rows,
            'deliberations' => $deliberations,
        ])->layout('layouts.app');
    }
}
