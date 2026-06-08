@extends('layouts.app')

@section('title', 'Blockchain')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Enregistrements blockchain</h1>
</div>

<div class="space-y-6">
    @foreach($records as $record)
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-900/50 flex items-center justify-center">
                    <i class="fas fa-link text-blue-400"></i>
                </div>
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        {!! $record->type_badge !!}
                        <span class="text-xs text-gray-500"><i class="far fa-clock mr-1"></i>{{ $record->date_horodatage->format('d/m/Y H:i:s') }}</span>
                    </div>
                    {!! $record->statut_badge !!}
                </div>
            </div>
        </div>
        
        <!-- Hash -->
        <div class="mb-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-fingerprint text-blue-400 text-xs"></i>
                <span class="text-xs text-blue-400">Hash SHA-256</span>
            </div>
            <p class="text-sm text-white font-mono break-all bg-dark-900/50 rounded-lg px-3 py-2">{{ $record->hash_sha256 }}</p>
        </div>
        
        <!-- Details grid -->
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="bg-dark-900/50 rounded-lg p-3">
                <p class="text-xs text-gray-500 mb-1">Hash precedent</p>
                <p class="text-sm text-white font-mono truncate">{{ $record->hash_precedent }}</p>
            </div>
            <div class="bg-dark-900/50 rounded-lg p-3">
                <p class="text-xs text-gray-500 mb-1">Signature</p>
                <p class="text-sm text-white font-mono">{{ $record->signature }}</p>
            </div>
            <div class="bg-dark-900/50 rounded-lg p-3">
                <p class="text-xs text-gray-500 mb-1">Nonce</p>
                <p class="text-sm text-white font-mono">{{ $record->nonce }}</p>
            </div>
        </div>
        
        <!-- Merkle Root -->
        @if($record->merkle_root)
        <div class="bg-amber-900/20 rounded-lg p-3 flex items-center gap-3">
            <i class="fas fa-lock text-amber-400"></i>
            <div>
                <p class="text-xs text-amber-400 mb-1">Merkle Root</p>
                <p class="text-sm text-amber-200 font-mono">{{ $record->merkle_root }}</p>
            </div>
        </div>
        @endif
    </div>
    @endforeach
</div>

<!-- How it works -->
<div class="mt-10">
    <h3 class="text-white font-medium text-lg mb-6">Comment ca marche</h3>
    <div class="grid md:grid-cols-4 gap-6">
        @php
        $steps = [
            ['icon' => 'file-alt', 'titre' => 'Generation', 'desc' => 'Un hash SHA-256 unique est genere pour chaque document.'],
            ['icon' => 'clock', 'titre' => 'Horodatage', 'desc' => 'Le hash est horodate et enregistre de maniere immuable.'],
            ['icon' => 'shield-alt', 'titre' => 'Verification', 'desc' => 'Toute modification du document invalide le hash original.'],
            ['icon' => 'link', 'titre' => 'Chainage', 'desc' => 'Chaque enregistrement est chaine au precedent pour garantir l\'integrite.'],
        ];
        @endphp
        @foreach($steps as $step)
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-white/5 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-{{ $step['icon'] }} text-xl text-stagia-400"></i>
            </div>
            <h4 class="text-white font-medium mb-2">{{ $step['titre'] }}</h4>
            <p class="text-sm text-gray-400">{{ $step['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection