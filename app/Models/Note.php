<?php

namespace App\Models;

use App\Enums\StatutNote;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Note extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'feuille_id', 'etudiant_id', 'module_id', 'session_examen_id',
        'note_cc', 'note_exam', 'moyenne', 'statut',
        'raison_rejet', 'submitted_by', 'validated_by', 'locked_by',
        'submitted_at', 'validated_at', 'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'note_cc' => 'decimal:2',
            'note_exam' => 'decimal:2',
            'moyenne' => 'decimal:2',
            'statut' => StatutNote::class,
            'submitted_at' => 'datetime',
            'validated_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    public function feuille(): BelongsTo
    {
        return $this->belongsTo(FeuilleNotes::class, 'feuille_id');
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function sessionExamen(): BelongsTo
    {
        return $this->belongsTo(SessionExamen::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function locker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function recomputeMoyenne(): void
    {
        if ($this->note_cc === null && $this->note_exam === null) {
            $this->moyenne = null;

            return;
        }
        $module = $this->module ?? $this->module()->first();
        $cc = (float) ($this->note_cc ?? 0);
        $exam = (float) ($this->note_exam ?? 0);
        $poidsCc = (float) ($module?->poids_cc ?? 0.40);
        $poidsExam = (float) ($module?->poids_exam ?? 0.60);
        $this->moyenne = round($cc * $poidsCc + $exam * $poidsExam, 2);
    }

    public function scopeBrouillon($query)
    {
        return $query->where('statut', StatutNote::Brouillon->value);
    }
}
