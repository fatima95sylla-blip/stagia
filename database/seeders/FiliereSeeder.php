<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['nom' => 'Genie Logiciel', 'code' => 'GL', 'description' => 'Developpement de logiciels et applications', 'niveau' => 'Licence 3', 'university_id' => 1],
            ['nom' => 'Reseaux et Telecoms', 'code' => 'RT', 'description' => 'Administration reseaux et telecommunications', 'niveau' => 'Licence 3', 'university_id' => 1],
            ['nom' => 'Informatique de Gestion', 'code' => 'IG', 'description' => 'Informatique appliquee a la gestion', 'niveau' => 'Licence 3', 'university_id' => 1],
            ['nom' => 'Data Science', 'code' => 'DS', 'description' => 'Analyse de donnees et intelligence artificielle', 'niveau' => 'Master 1', 'university_id' => 1],
            ['nom' => 'Finance', 'code' => 'FIN', 'description' => 'Finance et comptabilite', 'niveau' => 'Licence 3', 'university_id' => 2],
            ['nom' => 'Genie Minier', 'code' => 'GM', 'description' => 'Exploitation miniere et geologie', 'niveau' => 'Licence 3', 'university_id' => 3],
            ['nom' => 'Marketing Digital', 'code' => 'MD', 'description' => 'Marketing et communication digitale', 'niveau' => 'Licence 3', 'university_id' => 2],
            ['nom' => 'Cybersecurite', 'code' => 'CYB', 'description' => 'Securite informatique et reseaux', 'niveau' => 'Master 1', 'university_id' => 1],
        ];

        foreach ($filieres as $f) {
            Filiere::create($f);
        }
    }
}