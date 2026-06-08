<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Offre;
use App\Models\Candidature;
use App\Models\Stage;
use App\Models\Entreprise;
use App\Models\Convention;
use App\Models\Evaluation;
use App\Models\BlockchainRecord;
use App\Models\HistoriqueCandidature;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'utilisateurs' => User::count(),
            'utilisateurs_growth' => '+12%',
            'offres_actives' => Offre::where('statut', 'active')->count(),
            'offres_growth' => '+5%',
            'candidatures' => Candidature::count(),
            'candidatures_growth' => '+18%',
            'entreprises' => Entreprise::count(),
            'entreprises_growth' => '+8%',
        ];

        // Evolution des stages par mois
        $evolutionStages = $this->getEvolutionStages();
        
        // Candidatures par statut (donut chart)
        $candidaturesParStatut = $this->getCandidaturesParStatut();
        
        // Top entreprises
        $topEntreprises = $this->getTopEntreprises();
        
        // Activité récente
        $activites = $this->getActivitesRecentes();

        // Top entreprises partenaires (bar chart)
        $topEntreprisesChart = $this->getTopEntreprisesChart();

        return view('admin.dashboard', compact(
            'stats', 
            'evolutionStages', 
            'candidaturesParStatut', 
            'topEntreprises',
            'activites',
            'topEntreprisesChart'
        ));
    }

    public function etudiant()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant;
        
        $offres = Offre::where('statut', 'active')
            ->where('date_limite', '>=', now())
            ->with('entreprise')
            ->orderBy('created_at', 'desc')
            ->get();

        $mesCandidatures = Candidature::where('etudiant_id', $etudiant->id ?? 0)
            ->with('offre.entreprise')
            ->get();

        $mesStages = Stage::where('etudiant_id', $etudiant->id ?? 0)
            ->with(['entreprise', 'offre'])
            ->get();

        return view('etudiant.dashboard', compact('offres', 'mesCandidatures', 'mesStages'));
    }

    public function entreprise()
    {
        $entreprise = Auth::user()->entreprise;
        
        $mesOffres = Offre::where('entreprise_id', $entreprise->id ?? 0)
            ->withCount('candidatures')
            ->get();

        $candidaturesRecues = Candidature::whereHas('offre', function($q) use ($entreprise) {
            $q->where('entreprise_id', $entreprise->id ?? 0);
        })->with(['etudiant.user', 'offre'])->get();

        return view('entreprise.dashboard', compact('mesOffres', 'candidaturesRecues'));
    }

    public function encadreur()
    {
        $encadreur = Auth::user()->encadreur;
        
        $stagesEncadres = Stage::where('encadreur_id', $encadreur->id ?? 0)
            ->with(['etudiant.user', 'entreprise'])
            ->get();

        return view('encadreur.dashboard', compact('stagesEncadres'));
    }

    private function getEvolutionStages()
    {
        $mois = ['Jan', 'Fev', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aout', 'Sep', 'Oct', 'Nov', 'Dec'];
        $data = [45, 52, 70, 75, 90, 120, 98, 85, 78, 63, 55, 70];
        
        return [
            'labels' => $mois,
            'data' => $data,
        ];
    }

    private function getCandidaturesParStatut()
    {
        return [
            'labels' => ['Soumises', 'En revue', 'Entretien', 'Acceptees', 'Refusees'],
            'data' => [450, 320, 180, 890, 520],
            'colors' => ['#5A8F7B', '#7DB9A8', '#D4A843', '#E8D5B5', '#F5C6B8'],
        ];
    }

    private function getTopEntreprises()
    {
        return [
            ['nom' => 'Orange Guinee', 'stages' => 45],
            ['nom' => 'Guinee Tech', 'stages' => 38],
            ['nom' => 'SMG', 'stages' => 32],
            ['nom' => 'BNG', 'stages' => 28],
            ['nom' => 'AgroGuinee', 'stages' => 22],
        ];
    }

    private function getTopEntreprisesChart()
    {
        $entreprises = $this->getTopEntreprises();
        return [
            'labels' => array_column($entreprises, 'nom'),
            'data' => array_column($entreprises, 'stages'),
        ];
    }

    private function getActivitesRecentes()
    {
        return [
            ['type' => 'candidature', 'titre' => 'Nouvelle candidature', 'description' => 'Fatou C. a postule a Developpeur Full Stack', 'temps' => 'Il y a 5 min', 'icon' => 'document', 'color' => 'blue'],
            ['type' => 'convention', 'titre' => 'Convention signee', 'description' => 'Convention CONV-2025-001 signee par l\'etudiant', 'temps' => 'Il y a 15 min', 'icon' => 'shield', 'color' => 'emerald'],
            ['type' => 'offre', 'titre' => 'Nouvelle offre', 'description' => 'Orange Guinee a publie une offre Data Scientist', 'temps' => 'Il y a 30 min', 'icon' => 'briefcase', 'color' => 'purple'],
            ['type' => 'evaluation', 'titre' => 'Evaluation soumise', 'description' => 'Dr. Kaba a evalue le stage de Fatou C.', 'temps' => 'Il y a 1h', 'icon' => 'chart', 'color' => 'amber'],
            ['type' => 'inscription', 'titre' => 'Inscription', 'description' => 'Mariam S. a cree un compte etudiant', 'temps' => 'Il y a 2h', 'icon' => 'user', 'color' => 'blue'],
        ];
    }
}