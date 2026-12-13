<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Module extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'code', 'intitule', 'filiere_id', 'semestre_id',
        'credits_ects', 'coefficient', 'poids_cc', 'poids_exam',
        'note_eliminatoire', 'responsable_id', 'actif',
    ];

    protected function casts(): array
    {
        return [
            'credits_ects' => 'integer',
            'coefficient' => 'integer',
            'poids_cc' => 'decimal:2',
            'poids_exam' => 'decimal:2',
            'note_eliminatoire' => 'decimal:2',
            'actif' => 'boolean',
        ];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}
