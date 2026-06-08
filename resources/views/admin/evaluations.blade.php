@extends('layouts.app')

@section('title', 'Evaluations')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="font-serif text-3xl text-white font-medium">Evaluations</h1>
        <p class="text-gray-400 mt-1">Grilles d'evaluation et notation</p>
    </div>
    <a href="#" class="px-4 py-2 bg-stagia-600/20 hover:bg-stagia-600/30 text-stagia-300 rounded-lg text-sm transition-colors flex items-center gap-2">
        <i class="fas fa-plus"></i>
        Nouvelle evaluation
    </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-stagia-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-award text-stagia-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['total'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Evaluations</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-star text-amber-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ number_format($stats['note_moyenne'], 1) }}</p>
        <p class="text-sm text-gray-400 mt-1">Note moyenne</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-trophy text-emerald-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ number_format($stats['meilleure_note'], 1) }}</p>
        <p class="text-sm text-gray-400 mt-1">Meilleure note</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-user-graduate text-blue-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['etudiants_evalues'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Etudiantes evalues</p>
    </div>
</div>

<!-- Evaluations list -->
<div class="space-y-5">
    @foreach($evaluations as $evaluation)
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5 card-hover">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-stone-700 flex items-center justify-center">
                    <i class="fas fa-user text-stone-400"></i>
                </div>
                <div>
                    <h3 class="text-white font-medium">{{ $evaluation->etudiant->user->nom_complet ?? 'Etudiant' }}</h3>
                    <p class="text-sm text-gray-400">{{ $evaluation->stage->titre ?? 'Stage' }}</p>
                    <p class="text-sm text-stone-500 italic mt-1">"{{ $evaluation->commentaire_general }}"</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-2xl font-serif text-stagia-400 font-medium">{{ number_format($evaluation->note_sur_20, 1) }}<span class="text-sm text-gray-500">/20</span></p>
                <span class="inline-block mt-1 px-2 py-0.5 bg-white/10 rounded-full text-xs text-gray-300">{{ $evaluation->type_evaluateur }}</span>
            </div>
        </div>
        
        <!-- Criteria bars -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($evaluation->criteres as $critere)
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm text-white">{{ $critere->critere }}</span>
                    <span class="text-sm text-gray-400">{{ $critere->note }}</span>
                </div>
                <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                    <div class="h-full {{ $critere->bar_color }} rounded-full progress-bar" style="width: {{ ($critere->note / 20) * 100 }}%"></div>
                </div>
                <p class="text-xs text-gray-500 mt-1">Poids: {{ $critere->poids }}%</p>
            </div>
            @endforeach
        </div>
        
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/5">
            <p class="text-xs text-gray-500">Evalue par le {{ $evaluation->created_at->format('d/m/Y') }}</p>
            <a href="{{ route('evaluations.show', $evaluation) }}" class="text-sm text-stagia-400 hover:text-stagia-300 flex items-center gap-1 transition-colors">
                <i class="fas fa-eye"></i> Details
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection