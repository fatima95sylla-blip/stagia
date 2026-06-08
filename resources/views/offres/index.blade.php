@extends('layouts.app')

@section('title', 'Offres de stages')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Offres de stages</h1>
    <p class="text-gray-400 mt-1">{{ $offres->total() }} offres disponibles</p>
</div>

<!-- Search bar -->
<div class="mb-8">
    <form action="{{ route('offres.index') }}" method="GET" class="relative">
        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="Rechercher par titre, entreprise, description..."
               class="w-full pl-11 pr-4 py-3 bg-dark-800/50 border border-white/5 rounded-2xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none focus:ring-2 focus:ring-stagia-500/20">
    </form>
</div>

<!-- Filters -->
<div class="flex flex-wrap items-center gap-3 mb-6">
    <select name="domaine" onchange="this.form.submit()" 
            class="px-4 py-2 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-gray-300 focus:border-stagia-500/50 focus:outline-none">
        <option value="">Tous les domaines</option>
        @foreach($domaines as $d)
            <option value="{{ $d }}" {{ request('domaine') == $d ? 'selected' : '' }}>{{ $d }}</option>
        @endforeach
    </select>
    <select name="type" onchange="this.form.submit()"
            class="px-4 py-2 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-gray-300 focus:border-stagia-500/50 focus:outline-none">
        <option value="">Tous les types</option>
        @foreach($types as $t)
            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
        @endforeach
    </select>
    <select name="lieu" onchange="this.form.submit()"
            class="px-4 py-2 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-gray-300 focus:border-stagia-500/50 focus:outline-none">
        <option value="">Toutes les localisations</option>
        @foreach($lieux as $l)
            <option value="{{ $l }}" {{ request('lieu') == $l ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>

<!-- Offres grid -->
<div class="grid md:grid-cols-2 gap-5">
    @foreach($offres as $offre)
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5 card-hover">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl {{ $offre->entreprise->initials_bg }} flex items-center justify-center text-white font-medium">
                    {{ $offre->entreprise->initials }}
                </div>
                <div>
                    <h3 class="text-white font-medium">{{ $offre->titre }}</h3>
                    <p class="text-sm text-gray-400">{{ $offre->entreprise->nom }}</p>
                </div>
            </div>
            {!! $offre->statut_badge !!}
        </div>
        
        <div class="flex flex-wrap gap-2 mb-4">
            {!! $offre->type_badge !!}
            {!! $offre->domaine_badge !!}
        </div>
        
        <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
            <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $offre->lieu }}</span>
            <span><i class="far fa-calendar mr-1"></i>{{ $offre->duree }} mois</span>
            <span><i class="fas fa-money-bill-wave mr-1"></i>{{ $offre->remuneration_formatee }}</span>
        </div>
        
        <p class="text-sm text-gray-400 line-clamp-2 mb-4">{{ $offre->short_description }}</p>
        
        <!-- Candidate avatars -->
        <div class="flex items-center justify-between">
            <div class="flex -space-x-2">
                @for($i = 0; $i < min(3, $offre->candidatures_count ?? rand(1,5)); $i++)
                    <div class="w-7 h-7 rounded-full bg-stone-600 border-2 border-dark-800 flex items-center justify-center text-xs text-white">
                        {{ chr(65 + $i) }}
                    </div>
                @endfor
                @if(($offre->candidatures_count ?? 0) > 3)
                    <div class="w-7 h-7 rounded-full bg-stone-700 border-2 border-dark-800 flex items-center justify-center text-xs text-gray-300">
                        +{{ ($offre->candidatures_count ?? 5) - 3 }}
                    </div>
                @endif
                <span class="ml-3 text-xs text-gray-500">{{ $offre->candidatures_count ?? rand(5,20) }} candidats</span>
            </div>
            
            @auth
                @if(auth()->user()->isEtudiant())
                    @if(!\App\Models\Candidature::where('etudiant_id', auth()->user()->etudiant->id ?? 0)->where('offre_id', $offre->id)->exists())
                    <a href="{{ route('offres.show', $offre) }}" class="px-4 py-2 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors flex items-center gap-2">
                        Postuler
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                    @else
                    <span class="px-4 py-2 bg-emerald-600/20 text-emerald-400 rounded-xl text-sm font-medium">
                        <i class="fas fa-check mr-1"></i> Deja postule
                    </span>
                    @endif
                @endif
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors flex items-center gap-2">
                    Postuler
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            @endauth
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $offres->links() }}
</div>
@endsection