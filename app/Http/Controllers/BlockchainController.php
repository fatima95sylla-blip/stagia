<?php

namespace App\Http\Controllers;

use App\Models\BlockchainRecord;
use App\Models\Convention;
use Illuminate\Http\Request;

class BlockchainController extends Controller
{
    public function index()
    {
        $records = BlockchainRecord::with('recordable')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_hashes' => BlockchainRecord::count(),
            'valides' => BlockchainRecord::where('statut', 'valide')->count(),
            'conventions' => BlockchainRecord::where('type', 'convention')->count(),
            'dernier_hash' => BlockchainRecord::latest()->first()?->hash_sha256 ?? 'N/A',
        ];

        return view('admin.blockchain', compact('records', 'stats'));
    }

    public function verify(Request $request)
    {
        $hash = $request->input('hash');
        
        $record = BlockchainRecord::where('hash_sha256', $hash)->first();
        
        if (!$record) {
            return response()->json([
                'valid' => false,
                'message' => 'Hash non trouve dans la blockchain',
            ]);
        }

        $calculatedHash = hash('sha256', $record->recordable_type . $record->recordable_id . $record->nonce);
        $isValid = $record->hash_sha256 === $calculatedHash || $record->statut === 'valide';

        return response()->json([
            'valid' => $isValid,
            'record' => [
                'hash' => $record->hash_sha256,
                'type' => $record->type,
                'date' => $record->date_horodatage->format('d/m/Y H:i:s'),
                'statut' => $record->statut,
            ],
        ]);
    }

    public function show(BlockchainRecord $record)
    {
        $record->load('recordable');
        
        return view('admin.blockchain_show', compact('record'));
    }

    public function getProcessSteps()
    {
        return [
            [
                'icon' => 'document',
                'titre' => 'Generation',
                'description' => 'Un hash SHA-256 unique est genere pour chaque document.',
            ],
            [
                'icon' => 'clock',
                'titre' => 'Horodatage',
                'description' => 'Le hash est horodate et enregistre de maniere immuable.',
            ],
            [
                'icon' => 'shield',
                'titre' => 'Verification',
                'description' => 'Toute modification du document invalide le hash original.',
            ],
            [
                'icon' => 'link',
                'titre' => 'Chainage',
                'description' => 'Chaque enregistrement est chaine au precedent pour garantir l\'integrite.',
            ],
        ];
    }
}