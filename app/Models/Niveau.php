<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Niveau extends Model
{
    use HasFactory;

    protected $table = 'niveaux';

    protected $fillable = ['code', 'libelle', 'ordre'];

    public function semestres(): HasMany
    {
        return $this->hasMany(Semestre::class)->orderBy('ordre');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }
}
