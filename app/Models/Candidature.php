<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'offre_id',
        'statut',
        'lettre_motivation',
        'cv',
        'notes',
        'date_entretien',
        'lieu_entretien',
        'commentaires_entretien',
        'etape_actuelle',
    ];

    protected function casts(): array
    {
        return [
            'date_entretien' => 'datetime',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class);
    }

    public function stage(): HasOne
    {
        return $this->hasOne(Stage::class);
    }

    public function historique(): HasMany
    {
        return $this->hasMany(HistoriqueCandidature::class);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'soumise' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">Soumise</span>',
            'en_revue' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-700">En révue</span>',
            'entretien' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">Entretien</span>',
            'acceptee' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">Acceptée</span>',
            'refusee' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Refusée</span>',
            'retiree' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">Retirée</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">' . $this->statut . '</span>',
        };
    }

    public function getStatutColorAttribute(): string
    {
        return match($this->statut) {
            'soumise' => 'blue',
            'en_revue' => 'amber',
            'entretien' => 'purple',
            'acceptee' => 'emerald',
            'refusee' => 'red',
            'retiree' => 'gray',
            default => 'gray',
        };
    }

    public function getPipelineStepsAttribute(): array
    {
        return [
            ['id' => 1, 'label' => 'Soumise', 'icon' => 'check', 'completed' => $this->etape_actuelle >= 1, 'active' => $this->etape_actuelle === 1],
            ['id' => 2, 'label' => 'En révue', 'icon' => 'clock', 'completed' => $this->etape_actuelle >= 2, 'active' => $this->etape_actuelle === 2],
            ['id' => 3, 'label' => 'Entretien', 'icon' => 'users', 'completed' => $this->etape_actuelle >= 3, 'active' => $this->etape_actuelle === 3],
            ['id' => 4, 'label' => 'Acceptée', 'icon' => 'check-circle', 'completed' => $this->etape_actuelle >= 4, 'active' => $this->etape_actuelle === 4],
        ];
    }
}