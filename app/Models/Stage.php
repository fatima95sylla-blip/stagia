<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidature_id',
        'etudiant_id',
        'entreprise_id',
        'offre_id',
        'encadreur_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'statut',
        'progression',
        'objectifs',
        'taches',
        'rapport',
        'date_soutenance',
        'notes_soutenance',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_soutenance' => 'datetime',
        ];
    }

    public function candidature(): BelongsTo
    {
        return $this->belongsTo(Candidature::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class);
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(Encadreur::class);
    }

    public function convention(): HasOne
    {
        return $this->hasOne(Convention::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'en_cours' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">En cours</span>',
            'en_attente' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800">en_attente</span>',
            'termine' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Terminé</span>',
            'annule' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Annulé</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">' . $this->statut . '</span>',
        };
    }

    public function getProgressionColorAttribute(): string
    {
        if ($this->progression < 30) return 'bg-red-500';
        if ($this->progression < 70) return 'bg-amber-500';
        return 'bg-emerald-500';
    }

    public function getDureeAttribute(): int
    {
        return $this->date_debut->diffInMonths($this->date_fin);
    }
}