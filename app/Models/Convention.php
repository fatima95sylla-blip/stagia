<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Convention extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'stage_id',
        'etudiant_id',
        'entreprise_id',
        'contenu',
        'signe_etudiant',
        'date_signature_etudiant',
        'signe_entreprise',
        'date_signature_entreprise',
        'signe_universite',
        'date_signature_universite',
        'statut',
        'hash_blockchain',
        'date_hash',
        'document',
    ];

    protected function casts(): array
    {
        return [
            'signe_etudiant' => 'boolean',
            'date_signature_etudiant' => 'datetime',
            'signe_entreprise' => 'boolean',
            'date_signature_entreprise' => 'datetime',
            'signe_universite' => 'boolean',
            'date_signature_universite' => 'datetime',
            'date_hash' => 'datetime',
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

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function blockchainRecord(): MorphOne
    {
        return $this->morphOne(BlockchainRecord::class, 'recordable');
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'validee' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">Validée</span>',
            'signee' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Signée</span>',
            'en_attente' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800">En attente</span>',
            'refusee' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Refusée</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">' . $this->statut . '</span>',
        };
    }

    public function getSignaturesProgressAttribute(): int
    {
        $count = 0;
        if ($this->signe_etudiant) $count++;
        if ($this->signe_entreprise) $count++;
        if ($this->signe_universite) $count++;
        return $count;
    }

    public function getHashDisplayAttribute(): string
    {
        return $this->hash_blockchain ? substr($this->hash_blockchain, 0, 32) . '...' : 'Non hashé';
    }
}