<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidature;
use App\Models\HistoriqueCandidature;

class CandidatureSeeder extends Seeder
{
    public function run(): void
    {
        $candidatures = [
            ['etudiant_id' => 2, 'offre_id' => 1, 'statut' => 'en_revue', 'etape_actuelle' => 2, 'lettre_motivation' => 'Je suis tres motivee par ce poste...'],
            ['etudiant_id' => 3, 'offre_id' => 3, 'statut' => 'entretien', 'etape_actuelle' => 3, 'lettre_motivation' => 'Passionne par le secteur minier...', 'date_entretien' => '2025-05-20 10:00:00', 'lieu_entretien' => 'Siege SMG, Boke'],
            ['etudiant_id' => 2, 'offre_id' => 2, 'statut' => 'acceptee', 'etape_actuelle' => 4, 'lettre_motivation' => 'La data science est ma passion...'],
            ['etudiant_id' => 3, 'offre_id' => 4, 'statut' => 'soumise', 'etape_actuelle' => 1, 'lettre_motivation' => 'Interesse par la finance...'],
            ['etudiant_id' => 4, 'offre_id' => 1, 'statut' => 'en_revue', 'etape_actuelle' => 2, 'lettre_motivation' => 'Developpeuse passionnee...'],
            ['etudiant_id' => 4, 'offre_id' => 5, 'statut' => 'soumise', 'etape_actuelle' => 1, 'lettre_motivation' => 'La cybersecurite m\'interesse...'],
        ];

        foreach ($candidatures as $c) {
            $candidature = Candidature::create($c);
            
            HistoriqueCandidature::create([
                'candidature_id' => $candidature->id,
                'user_id' => null,
                'ancien_statut' => null,
                'nouveau_statut' => 'soumise',
                'commentaire' => 'Candidature soumise',
            ]);

            if ($c['etape_actuelle'] >= 2) {
                HistoriqueCandidature::create([
                    'candidature_id' => $candidature->id,
                    'user_id' => 1,
                    'ancien_statut' => 'soumise',
                    'nouveau_statut' => 'en_revue',
                    'commentaire' => 'Profil selectionne pour examen',
                ]);
            }

            if ($c['etape_actuelle'] >= 3) {
                HistoriqueCandidature::create([
                    'candidature_id' => $candidature->id,
                    'user_id' => 1,
                    'ancien_statut' => 'en_revue',
                    'nouveau_statut' => 'entretien',
                    'commentaire' => 'Entretien programme',
                ]);
            }

            if ($c['etape_actuelle'] >= 4) {
                HistoriqueCandidature::create([
                    'candidature_id' => $candidature->id,
                    'user_id' => 1,
                    'ancien_statut' => 'entretien',
                    'nouveau_statut' => 'acceptee',
                    'commentaire' => 'Candidature acceptee',
                ]);
            }
        }
    }
}