<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use OwenIt\Auditing\Models\Audit;

class AuditsIndex extends Component
{
    use WithPagination;

    #[Url(as: 'model', keep: true)]
    public string $filtre_modele = '';

    #[Url(as: 'event', keep: true)]
    public string $filtre_event = '';

    public ?int $audit_courant = null;

    public function updating(): void
    {
        $this->resetPage();
    }

    public function voir(int $id): void
    {
        $this->audit_courant = $id;
    }

    public function fermer(): void
    {
        $this->audit_courant = null;
    }

    public function render(): View
    {
        $query = Audit::query()
            ->with('user')
            ->when($this->filtre_modele !== '', fn ($q) => $q->where('auditable_type', $this->filtre_modele))
            ->when($this->filtre_event !== '', fn ($q) => $q->where('event', $this->filtre_event))
            ->orderByDesc('created_at');

        $modeles = DB::table('audits')->selectRaw('DISTINCT auditable_type')->pluck('auditable_type');

        $courant = $this->audit_courant ? Audit::with('user')->find($this->audit_courant) : null;

        return view('livewire.admin.audits-index', [
            'audits' => $query->paginate(25),
            'modeles' => $modeles,
            'events' => ['created', 'updated', 'deleted', 'restored'],
            'courant' => $courant,
        ])->layout('layouts.app');
    }
}
