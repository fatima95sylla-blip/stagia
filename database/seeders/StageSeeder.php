<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stage;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        Stage::create([
            'candidature_id' => 3,
            'etudiant_id' => 2,
            'entreprise_id' => 3,
            'offre_id' => 2,
            'encadreur_id' => 1,
            'titre' => 'Stage Data Science - Orange Guinee',
            'description' => 'Stage en analyse de donnees et machine learning',
            'date_debut' => '2025-06-01',
            'date_fin' => '2025-09-30',
            'statut' => 'en_cours',
            'progression' => 45,
            'objectifs' => "- Creer un modele predictif de churn\n- Analyser les comportements clients\n- Automatiser les rapports",
            'taches' => "- Collecte et nettoyage des donnees\n- Feature engineering\n- Entrainement des modeles\n- Presentation des resultats",
        ]);

        Stage::create([
            'candidature_id' => 2,
            'etudiant_id' => 3,
            'entreprise_id' => 2,
            'offre_id' => 3,
            'encadreur_id' => 2,
            'titre' => 'Stage Ingenieur Minier - SMG',
            'description' => 'Stage en ingenierie miniere',
            'date_debut' => '2025-06-15',
            'date_fin' => '2025-12-15',
            'statut' => 'en_attente',
            'progression' => 0,
            'objectifs' => "- Optimiser les processus d'extraction\n- Analyser la productivite\n- Proposer des ameliorations",
        ]);
    }
}