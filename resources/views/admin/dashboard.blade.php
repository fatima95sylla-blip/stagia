@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<!-- Header -->
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="font-serif text-3xl text-white font-medium">Tableau de bord</h1>
        <p class="text-gray-400 mt-1">Bienvenue, Admin STAGIA. Voici les dernieres activites.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.statistiques') }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-gray-300 transition-colors flex items-center gap-2">
            <i class="fas fa-chart-line text-stagia-400"></i>
            Rapports
        </a>
        <a href="{{ route('admin.utilisateurs') }}" class="px-4 py-2 bg-stagia-600/20 hover:bg-stagia-600/30 rounded-lg text-sm text-stagia-300 transition-colors flex items-center gap-2">
            <i class="fas fa-users-cog"></i>
            Gerer les utilisateurs
        </a>
    </div>
</div>

<!-- Stats cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                <i class="fas fa-users text-emerald-400"></i>
            </div>
            <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-full">{{ $stats['utilisateurs_growth'] }}</span>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['utilisateurs'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Utilisateurs</p>
    </div>
    
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center">
                <i class="fas fa-briefcase text-amber-400"></i>
            </div>
            <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-full">{{ $stats['offres_growth'] }}</span>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['offres_actives'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Offres actives</p>
    </div>
    
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-rose-500/20 flex items-center justify-center">
                <i class="fas fa-clipboard-list text-rose-400"></i>
            </div>
            <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-full">{{ $stats['candidatures_growth'] }}</span>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['candidatures'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Candidatures</p>
    </div>
    
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center">
                <i class="fas fa-building text-blue-400"></i>
            </div>
            <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-full">{{ $stats['entreprises_growth'] }}</span>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['entreprises'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Entreprises</p>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="grid lg:grid-cols-3 gap-5 mb-8">
    <!-- Line chart -->
    <div class="lg:col-span-2 bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <div class="flex items-center gap-2 mb-6">
            <i class="fas fa-chart-line text-stagia-400"></i>
            <h3 class="text-white font-medium">Evolution des stages</h3>
        </div>
        <div class="h-64">
            <canvas id="evolutionChart"></canvas>
        </div>
    </div>
    
    <!-- Donut chart -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <div class="flex items-center gap-2 mb-6">
            <i class="fas fa-clipboard-list text-stagia-400"></i>
            <h3 class="text-white font-medium">Candidatures par statut</h3>
        </div>
        <div class="h-48">
            <canvas id="statutDonut"></canvas>
        </div>
        <div class="mt-4 space-y-2">
            @foreach(['Soumises', 'En revue', 'Entretien', 'Acceptees', 'Refusees'] as $i => $label)
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full" style="background: {{ $candidaturesParStatut['colors'][$i] }}"></span>
                    <span class="text-gray-400">{{ $label }}</span>
                </div>
                <span class="text-white font-medium">{{ $candidaturesParStatut['data'][$i] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Charts Row 2 + Activity -->
<div class="grid lg:grid-cols-3 gap-5">
    <!-- Bar chart -->
    <div class="lg:col-span-2 bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <div class="flex items-center gap-2 mb-6">
            <i class="fas fa-chart-bar text-stagia-400"></i>
            <h3 class="text-white font-medium">Top entreprises partenaires</h3>
        </div>
        <div class="h-48">
            <canvas id="topEntreprisesChart"></canvas>
        </div>
    </div>
    
    <!-- Recent activity -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <div class="flex items-center gap-2 mb-6">
            <i class="fas fa-shield-alt text-stagia-400"></i>
            <h3 class="text-white font-medium">Activite recente</h3>
        </div>
        <div class="space-y-4">
            @foreach($activites as $activite)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-{{ $activite['color'] }}-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <span class="w-2 h-2 rounded-full bg-{{ $activite['color'] }}-400"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium">{{ $activite['titre'] }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $activite['description'] }}</p>
                </div>
                <span class="text-xs text-gray-500 flex-shrink-0">{{ $activite['temps'] }}</span>
            </div>
            @endforeach
        </div>
        <a href="#" class="inline-flex items-center gap-2 text-sm text-stagia-400 hover:text-stagia-300 mt-6 transition-colors">
            Voir tout l'historique
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Line chart - Evolution des stages
    const evolutionCtx = document.getElementById('evolutionChart').getContext('2d');
    new Chart(evolutionCtx, {
        type: 'line',
        data: {
            labels: @json($evolutionStages['labels']),
            datasets: [{
                label: 'Stages',
                data: @json($evolutionStages['data']),
                borderColor: '#5a8f7b',
                backgroundColor: 'rgba(90, 143, 123, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#1a1d1e',
                pointBorderColor: '#e8d5b5',
                pointBorderWidth: 2,
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#6b7280', font: { size: 11 } }
                },
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#6b7280', font: { size: 11 } }
                }
            }
        }
    });

    // Donut chart - Candidatures par statut
    const donutCtx = document.getElementById('statutDonut').getContext('2d');
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: @json($candidaturesParStatut['labels']),
            datasets: [{
                data: @json($candidaturesParStatut['data']),
                backgroundColor: @json($candidaturesParStatut['colors']),
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Bar chart - Top entreprises
    const barCtx = document.getElementById('topEntreprisesChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: @json($topEntreprisesChart['labels']),
            datasets: [{
                label: 'Stages',
                data: @json($topEntreprisesChart['data']),
                backgroundColor: '#5a8f7b',
                borderRadius: 6,
                barThickness: 40,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#6b7280', font: { size: 11 } }
                },
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#6b7280', font: { size: 11 } }
                }
            }
        }
    });
});
</script>
@endsection