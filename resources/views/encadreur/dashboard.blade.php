@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Tableau de bord</h1>
    <p class="text-gray-400 mt-1">Bienvenue, {{ auth()->user()->nom_complet }}</p>
</div>

<div class="grid md:grid-cols-2 gap-5 mb-8">
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center mb-4"><i class="fas fa-graduation-cap text-purple-400"></i></div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stagesEncadres->count() }}</p>
        <p class="text-sm text-gray-400 mt-1">Stages encadres</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-4"><i class="fas fa-check-circle text-emerald-400"></i></div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stagesEncadres->where('statut', 'termine')->count() }}</p>
        <p class="text-sm text-gray-400 mt-1">Stages termines</p>
    </div>
</div>

<div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
    <h3 class="text-white font-medium mb-4">Mes stages</h3>
    <div class="space-y-4">
        @foreach($stagesEncadres as $stage)
        <div class="flex items-center justify-between p-4 bg-dark-900/30 rounded-xl">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-stone-600 flex items-center justify-center"><i class="fas fa-user text-stone-400"></i></div>
                <div>
                    <p class="text-sm text-white font-medium">{{ $stage->etudiant->user->nom_complet ?? 'Etudiant' }}</p>
                    <p class="text-xs text-gray-400">{{ $stage->titre }} - {{ $stage->entreprise->nom ?? '' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                {!! $stage->statut_badge !!}
                <a href="{{ route('stages.show', $stage) }}" class="text-stagia-400 hover:text-stagia-300 text-sm"><i class="fas fa-eye"></i></a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection