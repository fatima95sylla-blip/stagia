<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $stages = Stage::with(['etudiant.user', 'entreprise', 'offre', 'encadreur.user'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            $onglet = $request->get('tab', 'stages');
            
            return view('admin.stages', compact('stages', 'onglet'));
        }

        if ($user->isEtudiant()) {
            $stages = Stage::where('etudiant_id', $user->etudiant->id ?? 0)
                ->with(['entreprise', 'offre', 'encadreur.user'])
                ->get();
            return view('etudiant.stages', compact('stages'));
        }

        if ($user->isEncadreur()) {
            $stages = Stage::where('encadreur_id', $user->encadreur->id ?? 0)
                ->with(['etudiant.user', 'entreprise', 'offre'])
                ->get();
            return view('encadreur.stages', compact('stages'));
        }

        return redirect()->route('dashboard');
    }

    public function show(Stage $stage)
    {
        $stage->load(['etudiant.user', 'entreprise', 'offre', 'encadreur.user', 'convention', 'evaluations']);
        return view('stages.show', compact('stage'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Stage::class);
        
        $candidature = Candidature::findOrFail($request->candidature_id);
        return view('stages.create', compact('candidature'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Stage::class);

        $validated = $request->validate([
            'candidature_id' => 'required|exists:candidatures,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'objectifs' => 'nullable|string',
            'taches' => 'nullable|string',
            'encadreur_id' => 'nullable|exists:encadreurs,id',
        ]);

        $candidature = Candidature::findOrFail($validated['candidature_id']);
        
        $stage = Stage::create([
            'candidature_id' => $candidature->id,
            'etudiant_id' => $candidature->etudiant_id,
            'entreprise_id' => $candidature->offre->entreprise_id,
            'offre_id' => $candidature->offre_id,
            'encadreur_id' => $validated['encadreur_id'] ?? null,
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'statut' => 'en_attente',
            'objectifs' => $validated['objectifs'],
            'taches' => $validated['taches'],
        ]);

        $candidature->update(['statut' => 'acceptee', 'etape_actuelle' => 4]);

        return redirect()->route('stages.index')->with('success', 'Stage cree avec succes');
    }

    public function updateProgression(Request $request, Stage $stage)
    {
        $this->authorize('update', $stage);

        $validated = $request->validate([
            'progression' => 'required|integer|min:0|max:100',
            'statut' => 'nullable|in:en_attente,en_cours,termine,annule',
        ]);

        $stage->update($validated);

        return back()->with('success', 'Progression mise a jour');
    }

    public function valider(Stage $stage)
    {
        $this->authorize('update', $stage);
        
        $stage->update([
            'statut' => 'en_cours',
            'progression' => $stage->progression > 0 ? $stage->progression : 1,
        ]);

        return back()->with('success', 'Stage valide et en cours');
    }
}