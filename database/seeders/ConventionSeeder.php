<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Convention;

class ConventionSeeder extends Seeder
{
    public function run(): void
    {
        Convention::create([
            'numero' => 'CONV-2025-001',
            'stage_id' => 1,
            'etudiant_id' => 2,
            'entreprise_id' => 3,
            'contenu' => 'Convention de stage entre Orange Guinee et Fatou Camara...',
            'signe_etudiant' => true,
            'date_signature_etudiant' => '2025-05-25 14:30:00',
            'signe_entreprise' => true,
            'date_signature_entreprise' => '2025-05-26 09:00:00',
            'signe_universite' => false,
            'statut' => 'en_attente',
            'hash_blockchain' => 'a1b2c3d4e5f6789012345678901234567890abcdef1234567890abcdef123456',
        ]);
    }
}