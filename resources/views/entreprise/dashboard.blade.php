@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Tableau de bord</h1>
    <p class="text-gray-400 mt-1">Bienvenue, {{ auth()->user()->nom_complet }}</p>
</div>

<div class="grid md:grid-cols-3 gap-5 mb-8">
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center mb-4"><i class="fas fa-briefcase text-amber-400"></i></div>
        <p class="text-3xl font-serif text-white font-medium">{{ $mesOffres->count() }}</p>
        <p class="text-sm text-gray-400 mt-1">Mes offres</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-stagia-500/20 flex items-center justify-center mb-4"><i class="fas fa-clipboard-list text-stagia-400"></i></div>
        <p class="text-3xl font-serif text-white font-medium">{{ $candidaturesRecues->count() }}</p>
        <p class="text-sm text-gray-400 mt-1">Candidatures recues</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-4"><i class="fas fa-check-circle text-emerald-400"></i></div>
        <p class="text-3xl font-serif text-white font-medium">{{ $candidaturesRecues->where('statut', 'acceptee')->count() }}</p>
        <p class="text-sm text-gray-400 mt-1">Candidatures acceptees</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-4">Mes offres recentes</h3>
        <div class="space-y-3">
            @foreach($mesOffres->take(5) as $offre)
            <div class="flex items-center justify-between p-3 bg-dark-900/30 rounded-xl">
                <div>
                    <p class="text-sm text-white font-medium">{{ $offre->titre }}</p>
                    <p class="text-xs text-gray-400">{{ $offre->candidatures_count ?? 0 }} candidatures</p>
                </div>
                {!! $offre->statut_badge !!}
            </div>
            @endforeach
        </div>
        <a href="{{ route('entreprise.offres.create') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-stagia-400 hover:text-stagia-300 transition-colors">
            <i class="fas fa-plus"></i> Nouvelle offre
        </a>
    </div>
    
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-4">Dernieres candidatures</h3>
        <div class="space-y-3">
            @foreach($candidaturesRecues->take(5) as $cand)
            <div class="flex items-center gap-3 p-3 bg-dark-900/30 rounded-xl">
                <div class="w-10 h-10 rounded-full bg-stone-600 flex items-center justify-center text-white text-sm">{{ strtoupper(substr($cand->etudiant->user->nom_complet ?? 'U', 0, 2)) }}</div>
                <div class="flex-1">
                    <p class="text-sm text-white">{{ $cand->etudiant->user->nom_complet ?? 'Etudiant' }}</p>
                    <p class="text-xs text-gray-400">{{ $cand->offre->titre }}</p>
                </div>
                {!! $cand->statut_badge !!}
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection