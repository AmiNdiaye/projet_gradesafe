<?php

namespace App\Models;

use App\Enums\DecisionJury;
use App\Enums\MentionJury;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Deliberation extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'etudiant_id', 'promotion_id', 'semestre_id', 'annee_academique_id',
        'moyenne', 'mention', 'decision', 'commentaire',
        'delibere_par', 'delibere_le',
    ];

    protected function casts(): array
    {
        return [
            'moyenne' => 'decimal:2',
            'mention' => MentionJury::class,
            'decision' => DecisionJury::class,
            'delibere_le' => 'datetime',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    public function anneeAcademique(): BelongsTo
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function deliberePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delibere_par');
    }
}
