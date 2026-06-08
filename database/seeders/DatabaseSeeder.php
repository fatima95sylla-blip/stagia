<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UniversitySeeder::class,
            FiliereSeeder::class,
            UserSeeder::class,
            EntrepriseSeeder::class,
            OffreSeeder::class,
            CandidatureSeeder::class,
            StageSeeder::class,
            ConventionSeeder::class,
            EvaluationSeeder::class,
            BlockchainRecordSeeder::class,
            SettingSeeder::class,
        ]);
    }
}