<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Offre;
use App\Models\Candidature;
use App\Models\Stage;
use App\Models\Entreprise;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function index()
    {
        // KPIs principaux
        $kpis = [
            'taux_placement' => [
                'valeur' => '87%',
                'growth' => '+5%',
                'positive' => true,
            ],
            'satisfaction' => [
                'valeur' => '95%',
                'growth' => '+2%',
                'positive' => true,
            ],
            'offres_actives' => [
                'valeur' => Offre::where('statut', 'active')->count(),
                'growth' => '+12%',
                'positive' => true,
            ],
            'duree_moyenne' => [
                'valeur' => '4.2 mois',
                'growth' => '-3%',
                'positive' => false,
            ],
        ];

        // Evolution des stages (comparaison 2023 vs 2024)
        $evolutionStages = [
            'labels' => ['Jan', 'Fev', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aout', 'Sep', 'Oct', 'Nov', 'Dec'],
            'annee1' => [45, 42, 55, 60, 70, 95, 80, 68, 55, 48, 42, 55],
            'annee2' => [45, 52, 70, 75, 90, 120, 98, 85, 78, 63, 55, 70],
            'label1' => '2024',
            'label2' => '2023',
        ];

        // Repartition par domaine
        $repartitionDomaine = [
            'labels' => ['Informatique', 'Finance', 'Mines', 'Marketing', 'Data Science', 'Autres'],
            'data' => [35, 20, 18, 12, 10, 5],
            'colors' => ['#5A8F7B', '#7DB9A8', '#D4A843', '#F5C6B8', '#E8D5B5', '#9CA3AF'],
        ];

        // Candidatures par statut
        $candidaturesParStatut = [
            'labels' => ['Soumises', 'En revue', 'Entretien', 'Acceptees', 'Refusees'],
            'data' => [450, 320, 180, 890, 520],
        ];

        // Satisfaction des etudiants
        $satisfaction = [
            'labels' => ['Tres satisfait', 'Satisfait', 'Neutre', 'Insatisfait'],
            'data' => [55, 30, 10, 5],
            'colors' => ['#5A8F7B', '#7DB9A8', '#D4A843', '#F5C6B8'],
        ];

        // Top entreprises
        $topEntreprises = [
            ['rang' => 1, 'nom' => 'Orange Guinee', 'stages' => 45, 'bar' => 'w-full'],
            ['rang' => 2, 'nom' => 'Guinee Tech', 'stages' => 38, 'bar' => 'w-[85%]'],
            ['rang' => 3, 'nom' => 'SMG', 'stages' => 32, 'bar' => 'w-[71%]'],
            ['rang' => 4, 'nom' => 'BNG', 'stages' => 28, 'bar' => 'w-[62%]'],
            ['rang' => 5, 'nom' => 'AgroGuinee', 'stages' => 22, 'bar' => 'w-[49%]'],
        ];

        return view('admin.statistiques', compact(
            'kpis',
            'evolutionStages',
            'repartitionDomaine',
            'candidaturesParStatut',
            'satisfaction',
            'topEntreprises'
        ));
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        switch ($format) {
            case 'csv':
                return $this->exportCSV();
            case 'excel':
                return $this->exportExcel();
            case 'pdf':
                return $this->exportPDF();
            default:
                return back()->with('error', 'Format non supporte');
        }
    }

    protected function exportCSV()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="stagia-stats-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Metrique', 'Valeur']);
            fputcsv($file, ['Utilisateurs', User::count()]);
            fputcsv($file, ['Offres actives', Offre::where('statut', 'active')->count()]);
            fputcsv($file, ['Candidatures', Candidature::count()]);
            fputcsv($file, ['Stages', Stage::count()]);
            fputcsv($file, ['Entreprises', Entreprise::count()]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function exportExcel()
    {
        return $this->exportCSV();
    }

    protected function exportPDF()
    {
        $stats = [
            ['label' => 'Utilisateurs', 'value' => User::count(), 'icon' => 'users'],
            ['label' => 'Offres actives', 'value' => Offre::where('statut', 'active')->count(), 'icon' => 'briefcase'],
            ['label' => 'Candidatures', 'value' => Candidature::count(), 'icon' => 'document'],
            ['label' => 'Stages', 'value' => Stage::count(), 'icon' => 'academic'],
            ['label' => 'Entreprises', 'value' => Entreprise::count(), 'icon' => 'building'],
            ['label' => 'Evaluations', 'value' => Evaluation::count(), 'icon' => 'star'],
        ];

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.statistiques', compact('stats'));
        
        return $pdf->download('stagia-rapport-' . date('Y-m-d') . '.pdf');
    }
}