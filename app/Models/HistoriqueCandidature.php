<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueCandidature extends Model
{
    use HasFactory;

    protected $table = 'historique_candidatures';

    protected $fillable = [
        'candidature_id',
        'user_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
    ];

    public function candidature(): BelongsTo
    {
        return $this->belongsTo(Candidature::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->nouveau_statut) {
            'soumise' => 'Candidature soumise',
            'en_revue' => 'Profil sélectionné pour examen',
            'entretien' => 'Entretien programmé',
            'acceptee' => 'Candidature acceptée',
            'refusee' => 'Candidature refusée',
            'retiree' => 'Candidature retirée',
            default => 'Statut mis à jour',
        };
    }
}