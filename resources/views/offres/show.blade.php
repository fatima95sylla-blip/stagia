@extends('layouts.app')

@section('title', $offre->titre)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mb-6 transition-colors">
        <i class="fas fa-arrow-left"></i> Retour aux offres
    </a>
    
    <div class="bg-dark-800/50 rounded-2xl p-8 border border-white/5">
        <!-- Header -->
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl {{ $offre->entreprise->initials_bg }} flex items-center justify-center text-white font-medium text-xl">
                    {{ $offre->entreprise->initials }}
                </div>
                <div>
                    <h1 class="text-2xl font-medium text-white">{{ $offre->titre }}</h1>
                    <p class="text-gray-400">{{ $offre->entreprise->nom }}</p>
                </div>
            </div>
            {!! $offre->statut_badge !!}
        </div>
        
        <!-- Tags -->
        <div class="flex flex-wrap gap-2 mb-6">
            {!! $offre->type_badge !!}
            {!! $offre->domaine_badge !!}
        </div>
        
        <!-- Info grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-dark-900/50 rounded-xl p-4 text-center">
                <i class="fas fa-map-marker-alt text-stagia-400 mb-2"></i>
                <p class="text-sm text-gray-400">Lieu</p>
                <p class="text-white font-medium">{{ $offre->lieu }}</p>
            </div>
            <div class="bg-dark-900/50 rounded-xl p-4 text-center">
                <i class="far fa-calendar text-stagia-400 mb-2"></i>
                <p class="text-sm text-gray-400">Duree</p>
                <p class="text-white font-medium">{{ $offre->duree }} mois</p>
            </div>
            <div class="bg-dark-900/50 rounded-xl p-4 text-center">
                <i class="fas fa-money-bill-wave text-stagia-400 mb-2"></i>
                <p class="text-sm text-gray-400">Remuneration</p>
                <p class="text-white font-medium">{{ $offre->remuneration_formatee }}</p>
            </div>
            <div class="bg-dark-900/50 rounded-xl p-4 text-center">
                <i class="far fa-clock text-stagia-400 mb-2"></i>
                <p class="text-sm text-gray-400">Date limite</p>
                <p class="text-white font-medium">{{ $offre->date_limite->format('d/m/Y') }}</p>
            </div>
        </div>
        
        <!-- Description -->
        <div class="mb-8">
            <h3 class="text-white font-medium mb-3">Description</h3>
            <p class="text-gray-300 leading-relaxed">{{ $offre->description }}</p>
        </div>
        
        @if($offre->missions)
        <div class="mb-8">
            <h3 class="text-white font-medium mb-3">Missions</h3>
            <div class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $offre->missions }}</div>
        </div>
        @endif
        
        @if($offre->profil_recherche)
        <div class="mb-8">
            <h3 class="text-white font-medium mb-3">Profil recherche</h3>
            <div class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $offre->profil_recherche }}</div>
        </div>
        @endif
        
        @if($offre->competences_requises)
        <div class="mb-8">
            <h3 class="text-white font-medium mb-3">Competences requises</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(json_decode($offre->competences_requises) as $comp)
                <span class="px-3 py-1 bg-stagia-500/20 text-stagia-300 rounded-full text-sm">{{ $comp }}</span>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Apply button -->
        @auth
            @if(auth()->user()->isEtudiant() && !$dejaPostule)
            <form action="{{ route('candidatures.store', $offre) }}" method="POST" class="border-t border-white/5 pt-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm text-gray-400 mb-2">Lettre de motivation</label>
                    <textarea name="lettre_motivation" rows="4" required
                              class="w-full px-4 py-3 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none resize-none"
                              placeholder="Expliquez pourquous vous etes le candidat ideal..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm text-gray-400 mb-2">CV (optionnel)</label>
                    <input type="file" name="cv" accept=".pdf,.doc,.docx"
                           class="w-full px-4 py-3 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-stagia-600 file:text-white hover:file:bg-stagia-500">
                </div>
                <button type="submit" class="px-8 py-3 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    Postuler maintenant
                </button>
            </form>
            @elseif($dejaPostule)
            <div class="border-t border-white/5 pt-6">
                <div class="flex items-center gap-3 text-emerald-400">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span>Vous avez deja postule a cette offre</span>
                </div>
            </div>
            @endif
        @else
        <div class="border-t border-white/5 pt-6">
            <a href="{{ route('login') }}" class="px-8 py-3 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors inline-flex items-center gap-2">
                <i class="fas fa-sign-in-alt"></i>
                Connectez-vous pour postuler
            </a>
        </div>
        @endauth
    </div>
    
    <!-- Offres similaires -->
    @if($offresSimilaires->count() > 0)
    <div class="mt-8">
        <h3 class="text-white font-medium mb-4">Offres similaires</h3>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($offresSimilaires as $sim)
            <a href="{{ route('offres.show', $sim) }}" class="bg-dark-800/50 rounded-xl p-4 border border-white/5 hover:border-stagia-500/30 transition-colors">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 rounded-lg {{ $sim->entreprise->initials_bg }} flex items-center justify-center text-white text-xs font-medium">
                        {{ $sim->entreprise->initials }}
                    </div>
                    <div>
                        <p class="text-sm text-white font-medium truncate">{{ $sim->titre }}</p>
                        <p class="text-xs text-gray-400">{{ $sim->entreprise->nom }}</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">{{ $sim->lieu }} &bull; {{ $sim->duree }} mois</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection