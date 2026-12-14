<?php

namespace App\Livewire\Exports;

use App\Models\Deliberation;
use App\Models\Promotion;
use App\Models\Semestre;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class ExportsIndex extends Component
{
    #[Url(as: 'promotion', keep: true)]
    public string $promotion_id = '';

    #[Url(as: 'semestre', keep: true)]
    public string $semestre_id = '';

    public function updatingPromotionId(): void
    {
        $this->semestre_id = '';
    }

    public function render(): View
    {
        $promotions = Promotion::with(['filiere', 'niveau', 'anneeAcademique'])->get();

        $semestres = collect();
        $deliberations = collect();

        if ($this->promotion_id !== '') {
            $promotion = Promotion::find((int) $this->promotion_id);
            if ($promotion) {
                $semestres = Semestre::whereHas('modules', fn ($q) => $q->where('filiere_id', $promotion->filiere_id))
                    ->orderBy('code')
                    ->get();

                if ($this->semestre_id !== '') {
                    $deliberations = Deliberation::where('promotion_id', $promotion->id)
                        ->where('semestre_id', (int) $this->semestre_id)
                        ->with('etudiant')
                        ->get()
                        ->sortBy('etudiant.nom');
                }
            }
        }

        return view('livewire.exports.exports-index', [
            'promotions' => $promotions,
            'semestres' => $semestres,
            'deliberations' => $deliberations,
        ])->layout('layouts.app');
    }
}
