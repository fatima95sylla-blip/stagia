<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entreprise extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'secteur',
        'taille',
        'description',
        'site_web',
        'logo',
        'adresse',
        'ville',
        'pays',
        'telephone',
        'email_contact',
        'rccm',
        'nif',
        'verifiee',
    ];

    protected function casts(): array
    {
        return [
            'verifiee' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class);
    }

    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class);
    }

    public function encadreurs(): HasMany
    {
        return $this->hasMany(Encadreur::class);
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo ? asset('storage/' . $this->logo) : '';
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->nom);
        $initials = '';
        foreach ($parts as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        return substr($initials, 0, 2);
    }

    public function getInitialsBgAttribute(): string
    {
        $colors = ['bg-emerald-700', 'bg-blue-700', 'bg-amber-600', 'bg-rose-600', 'bg-purple-700', 'bg-teal-700'];
        $hash = array_sum(array_map('ord', str_split($this->nom)));
        return $colors[$hash % count($colors)];
    }
}