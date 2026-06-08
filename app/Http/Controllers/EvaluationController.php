<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Stage;
use App\Models\EvaluationCritere;
use App\Models\EvaluationGrille;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isEncadreur()) {
            $evaluations = Evaluation::with(['etudiant.user', 'stage', 'evaluateur'])
                ->orderBy('created_at', 'desc')
                ->get();

            $stats = [
                'total' => Evaluation::count(),
                'note_moyenne' => Evaluation::avg('note_finale') ?? 0,
                'meilleure_note' => Evaluation::max('note_finale') ?? 0,
                'etudiants_evalues' => Evaluation::distinct('etudiant_id')->count(),
            ];

            $grille = EvaluationGrille::where('active', true)->get();

            return view('admin.evaluations', compact('evaluations', 'stats', 'grille'));
        }

        if ($user->isEtudiant()) {
            $evaluations = Evaluation::where('etudiant_id', $user->etudiant->id ?? 0)
                ->with(['stage', 'evaluateur'])
                ->get();
            return view('etudiant.evaluations', compact('evaluations'));
        }

        return redirect()->route('dashboard');
    }

    public function create(Stage $stage)
    {
        $this->authorize('create', Evaluation::class);
        
        $grille = EvaluationGrille::where('active', true)->get();
        
        return view('evaluations.create', compact('stage', 'grille'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Evaluation::class);

        $validated = $request->validate([
            'stage_id' => 'required|exists:stages,id',
            'etudiant_id' => 'required|exists:etudiants,id',
            'type_evaluateur' => 'required|in:encadreur,entreprise,universite',
            'commentaire_general' => 'nullable|string',
            'points_forts' => 'nullable|string',
            'points_ameliorer' => 'nullable|string',
            'appreciation_generale' => 'nullable|boolean',
            'criteres' => 'required|array',
            'criteres.*.critere' => 'required|string',
            'criteres.*.note' => 'required|numeric|min:0|max:20',
            'criteres.*.poids' => 'required|numeric|min:0|max:100',
            'criteres.*.commentaire' => 'nullable|string',
        ]);

        $noteFinale = 0;
        $totalPoids = 0;
        foreach ($validated['criteres'] as $critere) {
            $noteFinale += ($critere['note'] * $critere['poids'] / 100);
            $totalPoids += $critere['poids'];
        }

        if ($totalPoids > 0) {
            $noteFinale = ($noteFinale / $totalPoids) * 100;
            $noteFinale = min($noteFinale, 20);
        }

        $evaluation = Evaluation::create([
            'stage_id' => $validated['stage_id'],
            'etudiant_id' => $validated['etudiant_id'],
            'evaluateur_id' => Auth::id(),
            'type_evaluateur' => $validated['type_evaluateur'],
            'note_finale' => $noteFinale,
            'commentaire_general' => $validated['commentaire_general'],
            'points_forts' => $validated['points_forts'],
            'points_ameliorer' => $validated['points_ameliorer'],
            'appreciation_generale' => $validated['appreciation_generale'],
        ]);

        foreach ($validated['criteres'] as $critere) {
            EvaluationCritere::create([
                'evaluation_id' => $evaluation->id,
                'critere' => $critere['critere'],
                'note' => $critere['note'],
                'poids' => $critere['poids'],
                'commentaire' => $critere['commentaire'],
            ]);
        }

        return redirect()->route('evaluations.index')->with('success', 'Evaluation creee avec succes');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load(['etudiant.user', 'stage', 'evaluateur', 'criteres']);
        
        if (Auth::user()->isAdmin() || Auth::user()->isEncadreur()) {
            return view('admin.evaluation_show', compact('evaluation'));
        }
        
        return view('evaluations.show', compact('evaluation'));
    }
}