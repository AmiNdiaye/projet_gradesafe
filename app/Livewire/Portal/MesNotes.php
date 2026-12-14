<?php

namespace App\Livewire\Portal;

use App\Models\Deliberation;
use App\Models\Etudiant;
use App\Models\Note;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class MesNotes extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $etudiant = Etudiant::where('user_id', $user->id)->first();

        if (! $etudiant) {
            return view('livewire.portal.mes-notes', [
                'etudiant' => null,
                'notes' => collect(),
                'deliberations' => collect(),
            ])->layout('layouts.app');
        }

        $notes = Note::where('etudiant_id', $etudiant->id)
            ->where('statut', 'verrouille')
            ->with(['module', 'sessionExamen.semestre'])
            ->orderBy('module_id')
            ->get();

        $deliberations = Deliberation::where('etudiant_id', $etudiant->id)
            ->with(['semestre', 'anneeAcademique', 'promotion.filiere'])
            ->orderByDesc('delibere_le')
            ->get();

        return view('livewire.portal.mes-notes', [
            'etudiant' => $etudiant,
            'notes' => $notes,
            'deliberations' => $deliberations,
        ])->layout('layouts.app');
    }
}
