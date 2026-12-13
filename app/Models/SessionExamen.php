<?php

namespace App\Models;

use App\Enums\TypeSession;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionExamen extends Model
{
    use HasFactory;

    protected $table = 'sessions_examen';

    protected $fillable = ['promotion_id', 'semestre_id', 'type', 'date_debut', 'date_fin'];

    protected function casts(): array
    {
        return [
            'type' => TypeSession::class,
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }
}
