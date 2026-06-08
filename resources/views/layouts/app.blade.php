<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'STAGIA') - Plateforme de stages</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        stagia: {
                            50: '#f0f7f4',
                            100: '#dcede4',
                            200: '#b9dbc9',
                            300: '#8cc3a8',
                            400: '#5a8f7b',
                            500: '#3d7a64',
                            600: '#2d624f',
                            700: '#254f41',
                            800: '#1f4036',
                            900: '#1a3530',
                        },
                        cream: {
                            50: '#faf9f6',
                            100: '#f5f2eb',
                            200: '#e8e0d0',
                        },
                        dark: {
                            800: '#1a1d1e',
                            900: '#121515',
                            950: '#0d0f10',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        .glass {
            background: rgba(26, 29, 30, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glass-light {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(90, 143, 123, 0.15);
            color: #8cc3a8;
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(26,29,30,0.9) 0%, rgba(31,64,54,0.3) 100%);
            border: 1px solid rgba(90,143,123,0.1);
        }
        .progress-bar {
            transition: width 1s ease-in-out;
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1d1e;
        }
        ::-webkit-scrollbar-thumb {
            background: #3d7a64;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #5a8f7b;
        }
        .step-active {
            background: #5a8f7b;
            color: white;
        }
        .step-completed {
            background: #2d624f;
            color: #8cc3a8;
        }
        .step-pending {
            background: rgba(255,255,255,0.1);
            color: #9ca3af;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-dark-950 text-gray-100 antialiased" x-data="{ sidebarOpen: false }">
    
    @auth
        @if(auth()->user()->isAdmin())
            @include('layouts.admin')
        @elseif(auth()->user()->isEtudiant())
            @include('layouts.etudiant')
        @elseif(auth()->user()->isEntreprise())
            @include('layouts.entreprise')
        @elseif(auth()->user()->isEncadreur())
            @include('layouts.encadreur')
        @endif
    @else
        @yield('content')
    @endauth
    
    <!-- Toast notifications -->
    <div x-data="{ 
        toasts: [], 
        add(message, type = 'success') {
            this.toasts.push({ id: Date.now(), message, type });
            setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== this.toasts[0]?.id), 4000);
        }
    }" 
    x-on:toast.window="add($event.detail.message, $event.detail.type)"
    class="fixed bottom-4 right-4 z-50 space-y-2">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-y-10 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="translate-y-10 opacity-0"
                 :class="toast.type === 'success' ? 'bg-emerald-600' : toast.type === 'error' ? 'bg-red-600' : 'bg-amber-600'"
                 class="px-4 py-3 rounded-lg shadow-lg text-white text-sm font-medium min-w-[280px]">
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>
    
    <script>
        // Flash messages to toast
        @if(session('success'))
            document.addEventListener('alpine:initialized', () => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: '{{ session('success') }}', type: 'success' }}));
            });
        @endif
        @if(session('error'))
            document.addEventListener('alpine:initialized', () => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: '{{ session('error') }}', type: 'error' }}));
            });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>