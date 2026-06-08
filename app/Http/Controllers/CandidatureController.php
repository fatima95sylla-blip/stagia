<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\HistoriqueCandidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $query = Candidature::with(['etudiant.user', 'offre.entreprise']);
            
            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }
            
            $candidatures = $query->orderBy('created_at', 'desc')->get();
            
            $statistiques = [
                'soumises' => Candidature::where('statut', 'soumise')->count(),
                'en_revue' => Candidature::where('statut', 'en_revue')->count(),
                'entretien' => Candidature::where('statut', 'entretien')->count(),
                'acceptees' => Candidature::where('statut', 'acceptee')->count(),
                'refusees' => Candidature::where('statut', 'refusee')->count(),
            ];

            return view('admin.candidatures', compact('candidatures', 'statistiques'));
        }

        if ($user->isEtudiant()) {
            $candidatures = Candidature::where('etudiant_id', $user->etudiant->id ?? 0)
                ->with('offre.entreprise')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('etudiant.candidatures', compact('candidatures'));
        }

        if ($user->isEntreprise()) {
            $candidatures = Candidature::whereHas('offre', function($q) use ($user) {
                $q->where('entreprise_id', $user->entreprise->id ?? 0);
            })->with(['etudiant.user', 'etudiant.university', 'etudiant.filiere', 'offre'])
              ->orderBy('created_at', 'desc')
              ->get();
            return view('entreprise.candidatures', compact('candidatures'));
        }

        return redirect()->route('dashboard');
    }

    public function show(Candidature $candidature)
    {
        $candidature->load(['etudiant.user', 'offre.entreprise', 'historique.user', 'stage']);
        
        if (Auth::user()->isAdmin()) {
            return view('admin.candidature_show', compact('candidature'));
        }
        
        return view('candidatures.show', compact('candidature'));
    }

    public function store(Request $request, Offre $offre)
    {
        $user = Auth::user();
        
        if (!$user->isEtudiant()) {
            return back()->with('error', 'Seuls les etudiants peuvent postuler');
        }

        $validated = $request->validate([
            'lettre_motivation' => 'required|string',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        } elseif ($user->etudiant->cv) {
            $cvPath = $user->etudiant->cv;
        }

        $candidature = Candidature::create([
            'etudiant_id' => $user->etudiant->id,
            'offre_id' => $offre->id,
            'statut' => 'soumise',
            'lettre_motivation' => $validated['lettre_motivation'],
            'cv' => $cvPath,
            'etape_actuelle' => 1,
        ]);

        HistoriqueCandidature::create([
            'candidature_id' => $candidature->id,
            'user_id' => $user->id,
            'ancien_statut' => null,
            'nouveau_statut' => 'soumise',
            'commentaire' => 'Candidature soumise',
        ]);

        return redirect()->route('candidatures.index')->with('success', 'Candidature envoyee avec succes');
    }

    public function updateStatut(Request $request, Candidature $candidature)
    {
        $this->authorize('update', $candidature);

        $validated = $request->validate([
            'statut' => 'required|in:soumise,en_revue,entretien,acceptee,refusee',
            'commentaire' => 'nullable|string',
            'date_entretien' => 'nullable|date',
            'lieu_entretien' => 'nullable|string',
        ]);

        $ancienStatut = $candidature->statut;
        $etapeMap = ['soumise' => 1, 'en_revue' => 2, 'entretien' => 3, 'acceptee' => 4, 'refusee' => 4];

        $candidature->update([
            'statut' => $validated['statut'],
            'etape_actuelle' => $etapeMap[$validated['statut']],
            'commentaires_entretien' => $validated['commentaire'] ?? $candidature->commentaires_entretien,
            'date_entretien' => $validated['date_entretien'] ?? $candidature->date_entretien,
            'lieu_entretien' => $validated['lieu_entretien'] ?? $candidature->lieu_entretien,
        ]);

        HistoriqueCandidature::create([
            'candidature_id' => $candidature->id,
            'user_id' => Auth::id(),
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $validated['statut'],
            'commentaire' => $validated['commentaire'] ?? 'Statut mis a jour',
        ]);

        return back()->with('success', 'Statut de la candidature mis a jour');
    }

    public function programmerEntretien(Request $request, Candidature $candidature)
    {
        $validated = $request->validate([
            'date_entretien' => 'required|date',
            'lieu_entretien' => 'required|string',
            'commentaire' => 'nullable|string',
        ]);

        $candidature->update([
            'statut' => 'entretien',
            'etape_actuelle' => 3,
            'date_entretien' => $validated['date_entretien'],
            'lieu_entretien' => $validated['lieu_entretien'],
            'commentaires_entretien' => $validated['commentaire'],
        ]);

        HistoriqueCandidature::create([
            'candidature_id' => $candidature->id,
            'user_id' => Auth::id(),
            'ancien_statut' => 'en_revue',
            'nouveau_statut' => 'entretien',
            'commentaire' => 'Entretien programme le ' . $validated['date_entretien'] . ' a ' . $validated['lieu_entretien'],
        ]);

        return back()->with('success', 'Entretien programme avec succes');
    }

    public function destroy(Candidature $candidature)
    {
        $this->authorize('delete', $candidature);
        $candidature->delete();
        return back()->with('success', 'Candidature supprimee');
    }
}