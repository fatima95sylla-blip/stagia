@extends('layouts.guest')

@section('title', 'Accueil')

@section('content')
<!-- Navigation -->
<nav class="fixed w-full z-50 bg-cream-50/80 backdrop-blur-md border-b border-stone-200/50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-stagia-700 flex items-center justify-center text-[#e8c4a0] font-bold text-sm">S</div>
            <span class="text-lg font-bold text-stagia-800 tracking-tight">STAGIA</span>
        </div>
        <div class="hidden md:flex items-center gap-8 text-sm text-stone-600">
            <a href="#" class="hover:text-stagia-700 transition-colors">Comment ca marche</a>
            <a href="#" class="hover:text-stagia-700 transition-colors">Offres</a>
            <a href="#" class="hover:text-stagia-700 transition-colors">Temoignages</a>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-medium text-stone-600 bg-stone-200/50 rounded-full hover:bg-stone-200 transition-colors">
                Connexion
            </a>
            <a href="{{ route('register') }}" class="px-5 py-2 text-sm font-medium text-white bg-stagia-700 rounded-full hover:bg-stagia-800 transition-colors">
                S'inscrire
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="pt-32 pb-20 px-6">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
        <div class="animate-fade-in">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-stagia-100/50 rounded-full text-stagia-700 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-stagia-500 animate-pulse"></span>
                156+ offres disponibles
            </div>
            
            <h1 class="font-serif text-5xl lg:text-6xl font-medium text-stone-800 leading-tight mb-6">
                Trouvez votre stage en quelques clics
            </h1>
            
            <p class="text-lg text-stone-500 mb-8 max-w-lg leading-relaxed">
                La plateforme qui connecte les etudiants avec les meilleures opportunites professionnelles en Guinee.
            </p>
            
            <div class="flex items-center gap-4 mb-10">
                <a href="{{ route('offres.index') }}" class="px-6 py-3 bg-stagia-700 text-white rounded-full text-sm font-medium hover:bg-stagia-800 transition-colors inline-flex items-center gap-2">
                    Trouver un stage
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-stone-200/50 text-stone-700 rounded-full text-sm font-medium hover:bg-stone-200 transition-colors">
                    Creer un compte
                </a>
            </div>
            
            <div class="flex items-center gap-6 text-sm text-stone-500">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-stagia-500"></i>
                    100% gratuit
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-stagia-500"></i>
                    Verifie par l'UGANC
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-stagia-500"></i>
                    +1200 entreprises
                </div>
            </div>
        </div>
        
        <div class="relative hidden lg:block">
            <!-- Stylized tree/network illustration -->
            <svg viewBox="0 0 400 400" class="w-full h-auto">
                <!-- Main trunk -->
                <line x1="200" y1="380" x2="200" y2="200" stroke="#5a8f7b" stroke-width="8" stroke-linecap="round"/>
                
                <!-- Branches -->
                <line x1="200" y1="280" x2="100" y2="180" stroke="#5a8f7b" stroke-width="5" stroke-linecap="round"/>
                <line x1="200" y1="250" x2="300" y2="150" stroke="#5a8f7b" stroke-width="5" stroke-linecap="round"/>
                <line x1="200" y1="220" x2="80" y2="100" stroke="#5a8f7b" stroke-width="4" stroke-linecap="round"/>
                <line x1="200" y1="200" x2="320" y2="80" stroke="#5a8f7b" stroke-width="4" stroke-linecap="round"/>
                <line x1="200" y1="300" x2="150" y2="220" stroke="#5a8f7b" stroke-width="4" stroke-linecap="round"/>
                <line x1="200" y1="320" x2="280" y2="240" stroke="#5a8f7b" stroke-width="4" stroke-linecap="round"/>
                
                <!-- Nodes/Circles -->
                <circle cx="100" cy="180" r="30" fill="#5a8f7b" opacity="0.9"/>
                <circle cx="300" cy="150" r="25" fill="#7DB9A8" opacity="0.8"/>
                <circle cx="80" cy="100" r="35" fill="#5a8f7b" opacity="0.7"/>
                <circle cx="320" cy="80" r="28" fill="#7DB9A8" opacity="0.8"/>
                <circle cx="150" cy="220" r="20" fill="#5a8f7b" opacity="0.6"/>
                <circle cx="280" cy="240" r="22" fill="#7DB9A8" opacity="0.6"/>
                
                <!-- Student icons in nodes -->
                <circle cx="95" cy="175" r="8" fill="#e8c4a0"/>
                <circle cx="95" cy="165" r="5" fill="#e8c4a0" opacity="0.5"/>
                
                <circle cx="298" cy="148" r="6" fill="#f5f2eb"/>
                <circle cx="298" cy="140" r="4" fill="#f5f2eb" opacity="0.5"/>
                
                <circle cx="76" cy="96" r="8" fill="#e8c4a0"/>
                <circle cx="76" cy="86" r="5" fill="#e8c4a0" opacity="0.5"/>
                
                <circle cx="318" cy="78" r="7" fill="#f5f2eb"/>
                <circle cx="318" cy="70" r="4" fill="#f5f2eb" opacity="0.5"/>
                
                <!-- Decorative circles -->
                <circle cx="350" cy="50" r="15" fill="#e8c4a0" opacity="0.2"/>
                <circle cx="50" cy="280" r="20" fill="#7DB9A8" opacity="0.15"/>
            </svg>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white border-y border-stone-200/50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <p class="font-serif text-4xl font-medium text-stagia-700 mb-1">156+</p>
                <p class="text-sm text-stone-500">Offres de stages</p>
            </div>
            <div class="text-center">
                <p class="font-serif text-4xl font-medium text-stagia-700 mb-1">892+</p>
                <p class="text-sm text-stone-500">Etudiants places</p>
            </div>
            <div class="text-center">
                <p class="font-serif text-4xl font-medium text-stagia-700 mb-1">128+</p>
                <p class="text-sm text-stone-500">Entreprises partenaires</p>
            </div>
            <div class="text-center">
                <p class="font-serif text-4xl font-medium text-stagia-700 mb-1">95%</p>
                <p class="text-sm text-stone-500">Taux de satisfaction</p>
            </div>
        </div>
    </div>
</section>

<!-- Offres récentes -->
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="font-serif text-3xl font-medium text-stone-800 mb-10 text-center">Offres recentes</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($offresRecentes as $offre)
            <div class="bg-white rounded-2xl p-6 border border-stone-200/50 card-hover">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg {{ $offre->entreprise->initials_bg }} flex items-center justify-center text-white font-medium text-sm">
                            {{ $offre->entreprise->initials }}
                        </div>
                        <div>
                            <h3 class="font-medium text-stone-800 text-sm">{{ $offre->titre }}</h3>
                            <p class="text-xs text-stone-500">{{ $offre->entreprise->nom }}</p>
                        </div>
                    </div>
                    {!! $offre->statut_badge !!}
                </div>
                <div class="flex flex-wrap gap-2 mb-4">
                    {!! $offre->type_badge !!}
                    {!! $offre->domaine_badge !!}
                </div>
                <div class="flex items-center gap-4 text-xs text-stone-500 mb-4">
                    <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $offre->lieu }}</span>
                    <span><i class="fas fa-calendar mr-1"></i>{{ $offre->duree }} mois</span>
                    <span><i class="fas fa-money-bill-wave mr-1"></i>{{ $offre->remuneration_formatee }}</span>
                </div>
                <p class="text-sm text-stone-500 line-clamp-2 mb-4">{{ $offre->short_description }}</p>
                <a href="{{ route('offres.show', $offre) }}" class="text-stagia-600 text-sm font-medium hover:text-stagia-800 transition-colors">
                    Voir l'offre <i class="fas fa-arrow-right text-xs ml-1"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-stagia-900 text-white py-12 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center gap-2 mb-6">
            <div class="w-8 h-8 rounded-lg bg-[#e8c4a0] flex items-center justify-center text-stagia-900 font-bold text-sm">S</div>
            <span class="text-lg font-bold tracking-tight">STAGIA</span>
        </div>
        <p class="text-stagia-300 text-sm">La plateforme qui connecte les etudiants avec les meilleures opportunites professionnelles en Guinee.</p>
        <div class="border-t border-white/10 mt-8 pt-8 text-center text-stagia-300 text-sm">
            &copy; {{ date('Y') }} STAGIA. Tous droits reserves.
        </div>
    </div>
</footer>
@endsection