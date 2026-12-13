<?php

namespace App\Models;

use App\Enums\Genre;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class Etudiant extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'user_id', 'matricule', 'nom', 'prenom',
        'date_naissance', 'lieu_naissance', 'genre', 'email', 'telephone',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'genre' => Genre::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    public function inscriptionActive(): ?Inscription
    {
        return $this->inscriptions()
            ->where('statut', 'inscrit')
            ->whereHas('promotion.anneeAcademique', fn ($q) => $q->where('est_active', true))
            ->latest('id')
            ->first();
    }

    protected function nomComplet(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->prenom.' '.$this->nom),
        );
    }

    public function initials(): string
    {
        return strtoupper(mb_substr($this->prenom, 0, 1).mb_substr($this->nom, 0, 1));
    }
}
