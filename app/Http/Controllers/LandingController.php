<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'offres' => Offre::where('statut', 'active')->count() + 156,
            'etudiants_places' => 892,
            'entreprises' => Entreprise::count() + 128,
            'satisfaction' => '95%',
        ];

        $offresRecentes = Offre::where('statut', 'active')
            ->with('entreprise')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('landing', compact('stats', 'offresRecentes'));
    }
}