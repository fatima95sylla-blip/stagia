<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evaluation;
use App\Models\EvaluationCritere;
use App\Models\EvaluationGrille;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        // Grille d'évaluation par défaut
        $grilles = [
            ['critere' => 'Autonomie', 'categorie' => 'general', 'poids_defaut' => 25.00, 'description' => 'Capacite a travailler de maniere autonome'],
            ['critere' => 'Competences techniques', 'categorie' => 'technique', 'poids_defaut' => 30.00, 'description' => 'Maitrise des outils et technologies'],
            ['critere' => 'Communication', 'categorie' => 'soft skills', 'poids_defaut' => 20.00, 'description' => 'Capacite de communication orale et ecrite'],
            ['critere' => 'Assiduite', 'categorie' => 'general', 'poids_defaut' => 25.00, 'description' => 'Ponctualite et regularite'],
        ];

        foreach ($grilles as $g) {
            EvaluationGrille::create($g);
        }

        // Evaluation de Fatou Camara
        $evaluation = Evaluation::create([
            'stage_id' => 1,
            'etudiant_id' => 2,
            'evaluateur_id' => 7,
            'type_evaluateur' => 'encadreur',
            'note_finale' => 16.50,
            'commentaire_general' => 'Excellent travail, tres autonome et proactive.',
            'points_forts' => 'Autonomie, rigueur, capacite d\'analyse',
            'points_ameliorer' => 'Communication orale en presentations',
            'appreciation_generale' => true,
        ]);

        $criteres = [
            ['evaluation_id' => $evaluation->id, 'critere' => 'Autonomie', 'note' => 18.00, 'poids' => 25.00, 'commentaire' => 'Travaille de maniere tres autonome'],
            ['evaluation_id' => $evaluation->id, 'critere' => 'Competences techniques', 'note' => 16.00, 'poids' => 30.00, 'commentaire' => 'Bonne maitrise technique'],
            ['evaluation_id' => $evaluation->id, 'critere' => 'Communication', 'note' => 17.00, 'poids' => 20.00, 'commentaire' => 'Communique bien avec l\'equipe'],
            ['evaluation_id' => $evaluation->id, 'critere' => 'Assiduite', 'note' => 15.00, 'poids' => 25.00, 'commentaire' => 'Toujours ponctuelle'],
        ];

        foreach ($criteres as $c) {
            EvaluationCritere::create($c);
        }
    }
}