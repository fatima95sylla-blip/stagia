<?php

namespace App\Http\Controllers;

use App\Models\Convention;
use App\Models\Stage;
use App\Models\BlockchainRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ConventionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $conventions = Convention::with(['stage', 'etudiant.user', 'entreprise'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            $hashes = BlockchainRecord::count();
            
            return view('admin.conventions', compact('conventions', 'hashes'));
        }

        if ($user->isEtudiant()) {
            $conventions = Convention::where('etudiant_id', $user->etudiant->id ?? 0)
                ->with(['stage', 'entreprise'])
                ->get();
            return view('etudiant.conventions', compact('conventions'));
        }

        if ($user->isEntreprise()) {
            $conventions = Convention::where('entreprise_id', $user->entreprise->id ?? 0)
                ->with(['stage', 'etudiant.user'])
                ->get();
            return view('entreprise.conventions', compact('conventions'));
        }

        return redirect()->route('dashboard');
    }

    public function show(Convention $convention)
    {
        $convention->load(['stage', 'etudiant.user', 'entreprise', 'blockchainRecord']);
        
        if (Auth::user()->isAdmin()) {
            return view('admin.convention_show', compact('convention'));
        }
        
        return view('conventions.show', compact('convention'));
    }

    public function generate(Request $request, Stage $stage)
    {
        $this->authorize('create', Convention::class);

        $existing = Convention::where('stage_id', $stage->id)->first();
        if ($existing) {
            return redirect()->route('conventions.show', $existing)->with('info', 'Convention existe deja');
        }

        $numero = 'CONV-' . date('Y') . '-' . str_pad(Convention::count() + 1, 3, '0', STR_PAD_LEFT);

        $convention = Convention::create([
            'numero' => $numero,
            'stage_id' => $stage->id,
            'etudiant_id' => $stage->etudiant_id,
            'entreprise_id' => $stage->entreprise_id,
            'contenu' => $this->generateConventionContent($stage),
            'statut' => 'en_attente',
        ]);

        return redirect()->route('conventions.show', $convention)->with('success', 'Convention generee');
    }

    public function signer(Request $request, Convention $convention)
    {
        $user = Auth::user();
        $field = null;

        if ($user->isEtudiant() && $convention->etudiant_id === $user->etudiant->id) {
            $field = 'signe_etudiant';
        } elseif ($user->isEntreprise() && $convention->entreprise_id === $user->entreprise->id) {
            $field = 'signe_entreprise';
        } elseif ($user->isAdmin()) {
            $field = $request->input('type_signature');
        }

        if (!$field) {
            return back()->with('error', 'Vous n\'etes pas autorise a signer cette convention');
        }

        $update = [
            $field => true,
            'date_' . str_replace('signe_', 'signature_', $field) => now(),
        ];

        $convention->update($update);

        if ($convention->signe_etudiant && $convention->signe_entreprise && $convention->signe_universite) {
            $convention->update(['statut' => 'signee']);
            $this->createBlockchainRecord($convention);
        }

        return back()->with('success', 'Convention signee avec succes');
    }

    public function valider(Convention $convention)
    {
        $this->authorize('admin', Convention::class);
        
        $convention->update([
            'statut' => 'validee',
            'signe_universite' => true,
            'date_signature_universite' => now(),
        ]);

        if (!$convention->hash_blockchain) {
            $this->createBlockchainRecord($convention);
        }

        return back()->with('success', 'Convention validee et enregistree sur la blockchain');
    }

    protected function createBlockchainRecord(Convention $convention)
    {
        $data = [
            'convention_id' => $convention->id,
            'numero' => $convention->numero,
            'etudiant' => $convention->etudiant->user->nom_complet,
            'entreprise' => $convention->entreprise->nom,
            'date_signatures' => [
                'etudiant' => $convention->date_signature_etudiant,
                'entreprise' => $convention->date_signature_entreprise,
                'universite' => $convention->date_signature_universite,
            ],
        ];

        $previousRecord = BlockchainRecord::latest()->first();
        $hash = BlockchainRecord::generateHash($data);
        $nonce = BlockchainRecord::generateNonce();

        $record = BlockchainRecord::create([
            'hash_sha256' => $hash,
            'hash_precedent' => $previousRecord ? $previousRecord->hash_sha256 : str_repeat('0', 64),
            'signature' => 'SHA256WITHRSA',
            'nonce' => $nonce,
            'merkle_root' => hash('sha256', $hash . ($previousRecord ? $previousRecord->hash_sha256 : '')),
            'recordable_type' => Convention::class,
            'recordable_id' => $convention->id,
            'type' => 'convention',
            'date_horodatage' => now(),
            'statut' => 'valide',
        ]);

        $convention->update([
            'hash_blockchain' => $hash,
            'date_hash' => now(),
        ]);

        return $record;
    }

    protected function generateConventionContent(Stage $stage): string
    {
        return "Convention de stage entre {$stage->entreprise->nom} et {$stage->etudiant->user->nom_complet} pour le poste de {$stage->offre->titre}.";
    }
}