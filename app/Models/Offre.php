<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offre extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titre',
        'description',
        'missions',
        'profil_recherche',
        'entreprise_id',
        'lieu',
        'type',
        'domaine',
        'duree',
        'remuneration',
        'date_debut',
        'date_fin',
        'date_limite',
        'nombre_postes',
        'statut',
        'competences_requises',
        'niveau_requis',
        'vues',
    ];

    protected function casts(): array
    {
        return [
            'competences_requises' => 'array',
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_limite' => 'date',
            'remuneration' => 'decimal:0',
        ];
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }

    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'active' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">active</span>',
            'expiree' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">expirée</span>',
            'pourvue' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800">pourvue</span>',
            'en_pause' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">en pause</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">' . $this->statut . '</span>',
        };
    }

    public function getShortDescriptionAttribute(): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->description), 150);
    }

    public function getTypeBadgeAttribute(): string
    {
        return '<span class="px-2 py-1 text-xs font-medium rounded-full bg-stone-200 text-stone-700">' . $this->type . '</span>';
    }

    public function getDomaineBadgeAttribute(): string
    {
        return '<span class="px-2 py-1 text-xs font-medium rounded-full bg-stone-200 text-stone-700">' . $this->domaine . '</span>';
    }

    public function getRemunerationFormateeAttribute(): string
    {
        return $this->remuneration ? number_format($this->remuneration, 0, ',', ' ') . ' GNF/mois' : 'Non rémunéré';
    }
}