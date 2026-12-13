<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class Promotion extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = ['filiere_id', 'niveau_id', 'annee_academique_id'];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function anneeAcademique(): BelongsTo
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function sessionsExamen(): HasMany
    {
        return $this->hasMany(SessionExamen::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    protected function libelle(): Attribute
    {
        return Attribute::make(
            get: fn () => sprintf(
                '%s %s — %s',
                $this->filiere?->code ?? '?',
                $this->niveau?->code ?? '?',
                $this->anneeAcademique?->libelle ?? '?',
            ),
        );
    }
}
