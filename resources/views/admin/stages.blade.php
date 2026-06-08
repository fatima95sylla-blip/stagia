@extends('layouts.app')

@section('title', 'Stages')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Stages</h1>
    <p class="text-gray-400 mt-1">Suivi et gestion des stages</p>
</div>

<!-- Tabs -->
<div class="flex items-center gap-2 mb-6 bg-white/5 p-1 rounded-xl w-fit">
    <button class="px-4 py-2 rounded-lg text-sm font-medium {{ $onglet === 'stages' ? 'bg-dark-800 text-white' : 'text-gray-400 hover:text-white' }}">
        <i class="fas fa-graduation-cap mr-2"></i>Stages
    </button>
    <button class="px-4 py-2 rounded-lg text-sm font-medium {{ $onglet === 'rapports' ? 'bg-dark-800 text-white' : 'text-gray-400 hover:text-white' }}">
        <i class="fas fa-file-alt mr-2"></i>Rapports
    </button>
</div>

<div class="space-y-5">
    @foreach($stages as $stage)
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5 card-hover">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-stone-700 flex items-center justify-center">
                    <i class="fas fa-building text-stone-400"></i>
                </div>
                <div>
                    <h3 class="text-white font-medium">{{ $stage->titre }}</h3>
                    <div class="flex items-center gap-4 mt-1 text-sm text-gray-400">
                        <span><i class="fas fa-user mr-1"></i>{{ $stage->etudiant->user->nom_complet ?? 'N/A' }}</span>
                        <span><i class="fas fa-building mr-1"></i>{{ $stage->entreprise->nom ?? 'N/A' }}</span>
                        <span><i class="far fa-calendar mr-1"></i>{{ $stage->date_debut->format('d/m/Y') }} - {{ $stage->date_fin->format('d/m/Y') }}</span>
                        <span><i class="fas fa-user-tie mr-1"></i>Enc. {{ $stage->encadreur->user->nom_complet ?? 'Non assigne' }}</span>
                    </div>
                </div>
            </div>
            {!! $stage->statut_badge !!}
        </div>
        
        @if($stage->statut === 'en_cours')
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-gray-400">Progression</span>
                <span class="text-sm text-stagia-400 font-medium">{{ $stage->progression }}%</span>
            </div>
            <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                <div class="h-full {{ $stage->progression_color }} rounded-full progress-bar" style="width: {{ $stage->progression }}%"></div>
            </div>
        </div>
        @endif
        
        <div class="flex items-center gap-3">
            <a href="#" class="px-4 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-gray-300 transition-colors flex items-center gap-2">
                <i class="fas fa-file-alt text-stagia-400"></i>
                Rapports
            </a>
            <a href="{{ route('stages.show', $stage) }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-gray-300 transition-colors flex items-center gap-2">
                <i class="fas fa-eye text-stagia-400"></i>
                Details
            </a>
            @if($stage->statut === 'en_attente')
            <form action="{{ route('stages.valider', $stage) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 rounded-lg text-sm transition-colors flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Valider
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection