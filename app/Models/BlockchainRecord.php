<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BlockchainRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'hash_sha256',
        'hash_precedent',
        'signature',
        'nonce',
        'merkle_root',
        'recordable_type',
        'recordable_id',
        'type',
        'date_horodatage',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_horodatage' => 'datetime',
            'nonce' => 'integer',
        ];
    }

    public function recordable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getHashDisplayAttribute(): string
    {
        return substr($this->hash_sha256, 0, 56) . '...';
    }

    public function getHashCourtAttribute(): string
    {
        return substr($this->hash_sha256, 0, 16) . '...';
    }

    public function getTypeBadgeAttribute(): string
    {
        return '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-900 text-blue-300">' . $this->type . '</span>';
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'valide' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">Validé</span>',
            'corrompu' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Corrompu</span>',
            'en_attente' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800">En attente</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">' . $this->statut . '</span>',
        };
    }

    public static function generateHash($data): string
    {
        return hash('sha256', json_encode($data) . time() . rand(1000, 9999));
    }

    public static function generateNonce(): int
    {
        return rand(10000, 99999);
    }
}