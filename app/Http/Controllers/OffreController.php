<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    public function index(Request $request)
    {
        $query = Offre::with('entreprise')->where('statut', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('entreprise', function($eq) use ($search) {
                      $eq->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('domaine')) {
            $query->where('domaine', $request->domaine);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('lieu')) {
            $query->where('lieu', $request->lieu);
        }

        $offres = $query->orderBy('created_at', 'desc')->paginate(12);
        $domaines = Offre::distinct()->pluck('domaine');
        $types = Offre::distinct()->pluck('type');
        $lieux = Offre::distinct()->pluck('lieu');

        return view('offres.index', compact('offres', 'domaines', 'types', 'lieux'));
    }

    public function show(Offre $offre)
    {
        $offre->load('entreprise');
        $offre->increment('vues');
        
        $dejaPostule = false;
        if (Auth::check() && Auth::user()->isEtudiant()) {
            $dejaPostule = \App\Models\Candidature::where('etudiant_id', Auth::user()->etudiant->id)
                ->where('offre_id', $offre->id)
                ->exists();
        }

        $offresSimilaires = Offre::where('domaine', $offre->domaine)
            ->where('id', '!=', $offre->id)
            ->where('statut', 'active')
            ->limit(3)
            ->get();

        return view('offres.show', compact('offre', 'dejaPostule', 'offresSimilaires'));
    }

    public function create()
    {
        $this->authorize('create', Offre::class);
        return view('offres.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Offre::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'missions' => 'nullable|string',
            'profil_recherche' => 'nullable|string',
            'lieu' => 'required|string',
            'type' => 'required|in:stage,alternance,emploi',
            'domaine' => 'required|string',
            'duree' => 'required|integer|min:1|max:24',
            'remuneration' => 'nullable|integer|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'date_limite' => 'required|date|after_or_equal:today',
            'nombre_postes' => 'integer|min:1',
            'competences_requises' => 'nullable|array',
            'niveau_requis' => 'nullable|string',
        ]);

        $entreprise = Auth::user()->entreprise;
        $validated['entreprise_id'] = $entreprise->id;
        $validated['competences_requises'] = $request->competences_requises ? json_encode($request->competences_requises) : null;

        Offre::create($validated);

        return redirect()->route('entreprise.dashboard')->with('success', 'Offre creee avec succes');
    }

    public function edit(Offre $offre)
    {
        $this->authorize('update', $offre);
        return view('offres.edit', compact('offre'));
    }

    public function update(Request $request, Offre $offre)
    {
        $this->authorize('update', $offre);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'lieu' => 'required|string',
            'type' => 'required|in:stage,alternance,emploi',
            'domaine' => 'required|string',
            'duree' => 'required|integer',
            'remuneration' => 'nullable|integer',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'date_limite' => 'required|date',
            'statut' => 'required|in:active,expiree,pourvue,en_pause',
        ]);

        $offre->update($validated);

        return redirect()->route('entreprise.dashboard')->with('success', 'Offre mise a jour');
    }

    public function destroy(Offre $offre)
    {
        $this->authorize('delete', $offre);
        $offre->delete();
        return redirect()->back()->with('success', 'Offre supprimee');
    }
}