<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlockchainRecord;
use App\Models\Convention;

class BlockchainRecordSeeder extends Seeder
{
    public function run(): void
    {
        $convention = Convention::first();
        if ($convention) {
            BlockchainRecord::create([
                'hash_sha256' => 'a1b2c3d4e5f6789012345678901234567890abcdef1234567890abcdef123456',
                'hash_precedent' => '0000000000000000000000000000000000000000000000000000000000000000',
                'signature' => 'SHA256WITHRSA',
                'nonce' => 12345,
                'merkle_root' => 'f6e0a1e2c8e5f7d3b4a9c8d7e6f5a4b3c2d1e0f9a8b7c6d5e4f3a2b1c0d9e8f',
                'recordable_type' => Convention::class,
                'recordable_id' => $convention->id,
                'type' => 'convention',
                'date_horodatage' => '2025-05-15 10:30:00',
                'statut' => 'valide',
            ]);
        }
    }
}