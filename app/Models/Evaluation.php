<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id',
        'etudiant_id',
        'evaluateur_id',
        'type_evaluateur',
        'note_finale',
        'commentaire_general',
        'points_forts',
        'points_ameliorer',
        'appreciation_generale',
    ];

    protected function casts(): array
    {
        return [
            'note_finale' => 'decimal:2',
            'appreciation_generale' => 'boolean',
        ];
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluateur_id');
    }

    public function criteres(): HasMany
    {
        return $this->hasMany(EvaluationCritere::class);
    }

    public function getNoteSur20Attribute(): float
    {
        return $this->note_finale ? min($this->note_finale, 20) : 0;
    }

    public function getTypeEvaluateurBadgeAttribute(): string
    {
        return match($this->type_evaluateur) {
            'encadreur' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">encadreur</span>',
            'entreprise' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">entreprise</span>',
            'universite' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">université</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">' . $this->type_evaluateur . '</span>',
        };
    }
}