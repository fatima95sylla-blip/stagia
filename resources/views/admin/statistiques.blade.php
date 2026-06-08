@extends('layouts.app')

@section('title', 'Statistiques')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="font-serif text-3xl text-white font-medium">Statistiques</h1>
        <p class="text-gray-400 mt-1">Analyses et rapports de la plateforme</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.statistiques', ['format' => 'csv']) }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-gray-300 transition-colors flex items-center gap-2">
            <i class="fas fa-download"></i> CSV
        </a>
        <a href="{{ route('admin.statistiques', ['format' => 'excel']) }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-gray-300 transition-colors flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Excel
        </a>
        <a href="{{ route('admin.statistiques', ['format' => 'pdf']) }}" class="px-4 py-2 bg-stagia-600/20 hover:bg-stagia-600/30 rounded-lg text-sm text-stagia-300 transition-colors flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
    </div>
</div>

<!-- KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    @foreach($kpis as $key => $kpi)
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-stagia-500/20 flex items-center justify-center">
                <i class="fas fa-chart-line text-stagia-400"></i>
            </div>
            <span class="text-xs font-medium {{ $kpi['positive'] ? 'text-emerald-400' : 'text-red-400' }} bg-{{ $kpi['positive'] ? 'emerald' : 'red' }}-400/10 px-2 py-1 rounded-full">
                <i class="fas fa-arrow-{{ $kpi['positive'] ? 'up' : 'down' }} mr-1"></i>{{ $kpi['growth'] }}
            </span>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $kpi['valeur'] }}</p>
        <p class="text-sm text-gray-400 mt-1">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
    </div>
    @endforeach
</div>

<!-- Charts Row 1 -->
<div class="grid lg:grid-cols-2 gap-5 mb-8">
    <!-- Evolution with comparison -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-6">Evolution des stages</h3>
        <div class="h-64">
            <canvas id="evolutionCompareChart"></canvas>
        </div>
    </div>
    
    <!-- Domain distribution -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-6">Repartition par domaine</h3>
        <div class="flex items-center gap-6">
            <div class="h-48 w-48 flex-shrink-0">
                <canvas id="domaineDonut"></canvas>
            </div>
            <div class="flex-1 space-y-2">
                @foreach($repartitionDomaine['labels'] as $i => $label)
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded" style="background: {{ $repartitionDomaine['colors'][$i] }}"></span>
                        <span class="text-gray-400">{{ $label }}</span>
                    </div>
                    <span class="text-white font-medium">{{ $repartitionDomaine['data'][$i] }}%</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="grid lg:grid-cols-2 gap-5 mb-8">
    <!-- Candidatures par statut -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-6">Candidatures par statut</h3>
        <div class="h-56">
            <canvas id="candidaturesBarChart"></canvas>
        </div>
    </div>
    
    <!-- Satisfaction -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
        <h3 class="text-white font-medium mb-6">Satisfaction des etudiants</h3>
        <div class="flex items-center gap-6">
            <div class="h-40 w-40 flex-shrink-0">
                <canvas id="satisfactionDonut"></canvas>
            </div>
            <div class="flex-1 space-y-2">
                @foreach($satisfaction['labels'] as $i => $label)
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded" style="background: {{ $satisfaction['colors'][$i] }}"></span>
                        <span class="text-gray-400">{{ $label }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Top entreprises -->
<div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5">
    <h3 class="text-white font-medium mb-6">Top entreprises partenaires</h3>
    <div class="space-y-4">
        @foreach($topEntreprises as $entreprise)
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500 w-6">{{ $entreprise['rang'] }}</span>
            <div class="flex-1">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm text-white font-medium">{{ $entreprise['nom'] }}</span>
                    <span class="text-sm text-gray-400">{{ $entreprise['stages'] }} stages</span>
                </div>
                <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                    <div class="h-full bg-stagia-500 rounded-full progress-bar" style="width: {{ ($entreprise['stages'] / 45) * 100 }}%"></div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Evolution comparison chart
    const evoCtx = document.getElementById('evolutionCompareChart').getContext('2d');
    new Chart(evoCtx, {
        type: 'line',
        data: {
            labels: @json($evolutionStages['labels']),
            datasets: [
                {
                    label: @json($evolutionStages['label1']),
                    data: @json($evolutionStages['annee1']),
                    borderColor: '#5a8f7b',
                    backgroundColor: 'rgba(90, 143, 123, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#1a1d1e',
                    pointBorderColor: '#5a8f7b',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                },
                {
                    label: @json($evolutionStages['label2']),
                    data: @json($evolutionStages['annee2']),
                    borderColor: '#D4A843',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: false,
                    pointBackgroundColor: '#1a1d1e',
                    pointBorderColor: '#D4A843',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: '#9ca3af', usePointStyle: true }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 11 } } },
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#6b7280', font: { size: 11 } } }
            }
        }
    });

    // Domaine donut
    const domCtx = document.getElementById('domaineDonut').getContext('2d');
    new Chart(domCtx, {
        type: 'doughnut',
        data: {
            labels: @json($repartitionDomaine['labels']),
            datasets: [{
                data: @json($repartitionDomaine['data']),
                backgroundColor: @json($repartitionDomaine['colors']),
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: { legend: { display: false } }
        }
    });

    // Candidatures bar chart
    const candCtx = document.getElementById('candidaturesBarChart').getContext('2d');
    new Chart(candCtx, {
        type: 'bar',
        data: {
            labels: @json($candidaturesParStatut['labels']),
            datasets: [{
                data: @json($candidaturesParStatut['data']),
                backgroundColor: ['#5A8F7B', '#7DB9A8', '#D4A843', '#E8D5B5', '#F5C6B8'],
                borderRadius: 6,
                barThickness: 50,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 11 } } },
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#6b7280', font: { size: 11 } } }
            }
        }
    });

    // Satisfaction donut
    const satCtx = document.getElementById('satisfactionDonut').getContext('2d');
    new Chart(satCtx, {
        type: 'doughnut',
        data: {
            labels: @json($satisfaction['labels']),
            datasets: [{
                data: @json($satisfaction['data']),
                backgroundColor: @json($satisfaction['colors']),
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endsection