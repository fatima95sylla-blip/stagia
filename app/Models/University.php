<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory;

    protected $table = 'universities';

    protected $fillable = [
        'nom',
        'sigle',
        'ville',
        'pays',
        'adresse',
        'telephone',
        'email',
        'site_web',
        'logo',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }

    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class);
    }

    public function encadreurs(): HasMany
    {
        return $this->hasMany(Encadreur::class);
    }
}