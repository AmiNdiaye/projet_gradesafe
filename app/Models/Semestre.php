<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semestre extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'niveau_id', 'ordre'];

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function sessionsExamen(): HasMany
    {
        return $this->hasMany(SessionExamen::class);
    }
}
