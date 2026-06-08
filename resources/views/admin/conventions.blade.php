@extends('layouts.app')

@section('title', 'Conventions')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Conventions</h1>
    <p class="text-gray-400 mt-1">Gerez et signez vos conventions de stage</p>
</div>

<!-- Blockchain banner -->
<div class="bg-gradient-to-r from-stagia-800/50 to-stagia-700/30 rounded-2xl p-6 border border-stagia-500/20 mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-stagia-500/20 flex items-center justify-center">
                <i class="fas fa-shield-alt text-stagia-400 text-xl"></i>
            </div>
            <div>
                <h3 class="text-white font-medium">Protection Blockchain</h3>
                <p class="text-sm text-stagia-300">Toutes les conventions sont horodatees et immuables grace a notre systeme blockchain hybride.</p>
            </div>
        </div>
        <a href="{{ route('admin.blockchain') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm text-white transition-colors flex items-center gap-2">
            <i class="fas fa-qrcode"></i>
            Verifier
        </a>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Conventions list -->
    <div class="lg:col-span-2 space-y-4">
        @foreach($conventions as $convention)
        <div class="bg-dark-800/50 rounded-2xl p-5 border border-white/5 card-hover">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-stone-700 flex items-center justify-center">
                        <i class="fas fa-file-contract text-stone-400"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-medium">Convention {{ $convention->numero }}</h3>
                        <p class="text-sm text-gray-400">{{ $convention->stage->titre ?? 'Stage' }}</p>
                    </div>
                </div>
                {!! $convention->statut_badge !!}
            </div>
            
            <!-- Signatures progress -->
            <div class="flex items-center gap-6 mb-4 text-sm">
                <div class="flex items-center gap-2 {{ $convention->signe_etudiant ? 'text-emerald-400' : 'text-gray-500' }}">
                    <i class="fas {{ $convention->signe_etudiant ? 'fa-check-circle' : 'fa-circle' }}"></i>
                    Etudiant
                </div>
                <div class="flex items-center gap-2 {{ $convention->signe_entreprise ? 'text-emerald-400' : 'text-gray-500' }}">
                    <i class="fas {{ $convention->signe_entreprise ? 'fa-check-circle' : 'far fa-circle' }}"></i>
                    Entreprise
                </div>
                <div class="flex items-center gap-2 {{ $convention->signe_universite ? 'text-emerald-400' : 'text-amber-400' }}">
                    <i class="fas {{ $convention->signe_universite ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                    Universite
                </div>
            </div>
            
            @if($convention->hash_blockchain)
            <div class="bg-dark-900/50 rounded-lg px-3 py-2 mb-4">
                <p class="text-xs text-gray-500 font-mono truncate">{{ $convention->hash_blockchain }}</p>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    
    <!-- Empty details panel -->
    <div class="bg-dark-800/50 rounded-2xl border border-white/5 flex flex-col items-center justify-center p-12 text-center min-h-[400px]">
        <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center mb-4">
            <i class="fas fa-file-contract text-3xl text-stone-600"></i>
        </div>
        <p class="text-gray-400 text-sm">Selectionnez une convention pour voir les details.</p>
    </div>
</div>
@endsection