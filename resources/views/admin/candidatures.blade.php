@extends('layouts.app')

@section('title', 'Candidatures')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Candidatures</h1>
    <p class="text-gray-400 mt-1">{{ $candidatures->count() }} candidatures</p>
</div>

<!-- Filters -->
<div class="flex items-center gap-4 mb-6">
    <div class="flex-1 relative">
        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" placeholder="Rechercher..." 
               class="w-full pl-11 pr-4 py-2.5 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none">
    </div>
    <select class="px-4 py-2.5 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-gray-300 focus:border-stagia-500/50 focus:outline-none">
        <option value="">Tous les statuts</option>
        <option value="soumise">Soumise</option>
        <option value="en_revue">En revue</option>
        <option value="entretien">Entretien</option>
        <option value="acceptee">Acceptee</option>
        <option value="refusee">Refusee</option>
    </select>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Candidatures list -->
    <div class="lg:col-span-2 space-y-4">
        @foreach($candidatures as $candidature)
        <div class="bg-dark-800/50 rounded-2xl p-5 border border-white/5 card-hover cursor-pointer" 
             onclick="showDetails({{ $candidature->id }})">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-stone-700 flex items-center justify-center text-white font-medium">
                        {{ strtoupper(substr($candidature->etudiant->user->nom_complet ?? 'U', 0, 2)) }}
                    </div>
                    <div>
                        <h3 class="text-white font-medium">{{ $candidature->offre->titre }}</h3>
                        <p class="text-sm text-gray-400">{{ $candidature->etudiant->user->nom_complet ?? 'Utilisateur' }}</p>
                        <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                            <span><i class="far fa-clock mr-1"></i>{{ $candidature->created_at->format('d/m/Y') }}</span>
                            <span><i class="far fa-file-alt mr-1"></i>CV joint</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    {!! $candidature->statut_badge !!}
                    <i class="fas fa-chevron-right text-gray-600"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Details panel -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5 h-fit sticky top-6" id="details-panel">
        <h3 class="text-white font-medium mb-6">Details</h3>
        
        <!-- Pipeline -->
        <div class="mb-6">
            <p class="text-sm text-gray-400 mb-4">Progression</p>
            <div class="space-y-4">
                @php $steps = ['Soumise', 'En revue', 'Entretien', 'Acceptee']; @endphp
                @foreach($steps as $i => $step)
                @php $stepNum = $i + 1; @endphp
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-medium
                        {{ $stepNum <= 2 ? 'bg-stagia-500 text-white' : ($stepNum == 3 ? 'bg-white/10 text-gray-500' : 'bg-white/10 text-gray-500') }}">
                        @if($stepNum <= 2)
                            <i class="fas fa-check"></i>
                        @elseif($stepNum == 3)
                            <i class="fas fa-clock"></i>
                        @else
                            {{ $stepNum }}
                        @endif
                    </div>
                    <span class="text-sm {{ $stepNum <= 2 ? 'text-white' : 'text-gray-500' }}">{{ $stepart }}</span>
                </div>
                @if($i < count($steps) - 1)
                <div class="ml-4 w-px h-4 bg-white/10"></div>
                @endif
                @endforeach
            </div>
        </div>
        
        <!-- Info -->
        <div class="space-y-3 mb-6">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Offre</span>
                <span class="text-white font-medium">Developpeur Full Stack</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Entreprise</span>
                <span class="text-white">Orange Guinee</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Date de soumission</span>
                <span class="text-white font-medium">02/05/2025</span>
            </div>
        </div>
        
        <!-- History -->
        <div class="mb-6">
            <p class="text-sm text-gray-400 mb-3">Historique</p>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-stone-600 mt-1.5"></div>
                    <div>
                        <p class="text-sm text-white">Candidature soumise</p>
                        <p class="text-xs text-gray-500">Fatou Camara - 02/05/2025</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-stagia-500 mt-1.5"></div>
                    <div>
                        <p class="text-sm text-white">Profil selectionne pour examen</p>
                        <p class="text-xs text-gray-500">Systeme - 03/05/2025</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <button class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-sm font-medium transition-colors flex items-center justify-center gap-2">
            <i class="far fa-clock"></i>
            Programmer entretien
        </button>
    </div>
</div>

<script>
function showDetails(id) {
    // In a real app, this would fetch and display the selected candidature details
    document.getElementById('details-panel').scrollIntoView({ behavior: 'smooth' });
}
</script>
@endsection