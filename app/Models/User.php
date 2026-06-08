<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nom_complet',
        'email',
        'password',
        'telephone',
        'role',
        'avatar',
        'adresse',
        'bio',
        'statut',
        'profil_complete',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'profil_complete' => 'boolean',
        ];
    }

    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class);
    }

    public function entreprise(): HasOne
    {
        return $this->hasOne(Entreprise::class);
    }

    public function encadreur(): HasOne
    {
        return $this->hasOne(Encadreur::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'evaluateur_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function isEntreprise(): bool
    {
        return $this->role === 'entreprise';
    }

    public function isEncadreur(): bool
    {
        return $this->role === 'encadreur';
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : asset('images/default-avatar.png');
    }

    public function getRoleBadgeAttribute(): string
    {
        return match($this->role) {
            'admin' => ' Administrateur ',
            'etudiant' => ' Étudiant ',
            'entreprise' => ' Entreprise ',
            'encadreur' => ' Encadreur ',
            default => ' Utilisateur ',
        };
    }

    public function getRoleColorAttribute(): string
    {
        return match($this->role) {
            'admin' => 'bg-amber-200 text-amber-800',
            'etudiant' => 'bg-emerald-100 text-emerald-800',
            'entreprise' => 'bg-orange-100 text-orange-800',
            'encadreur' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->nom_complet);
        $initials = '';
        foreach ($parts as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        return substr($initials, 0, 2);
    }
}