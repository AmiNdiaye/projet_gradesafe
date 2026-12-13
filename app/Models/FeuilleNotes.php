<?php

namespace App\Models;

use App\Enums\StatutFeuille;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class FeuilleNotes extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $table = 'feuilles_notes';

    protected $fillable = [
        'module_id', 'session_examen_id', 'uploader_id',
        'fichier_path', 'fichier_type', 'ocr_confiance',
        'statut', 'ocr_texte_brut', 'erreur',
        'ocr_demarre_a', 'ocr_termine_a',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutFeuille::class,
            'ocr_confiance' => 'integer',
            'ocr_demarre_a' => 'datetime',
            'ocr_termine_a' => 'datetime',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function sessionExamen(): BelongsTo
    {
        return $this->belongsTo(SessionExamen::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'feuille_id');
    }
}
