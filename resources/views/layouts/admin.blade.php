<div class="flex h-screen overflow-hidden bg-dark-950">
    <!-- Sidebar -->
    <aside 
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#1a3530] border-r border-white/5 transition-transform duration-300 ease-in-out flex flex-col">
        
        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/5">
            <div class="w-8 h-8 rounded-lg bg-[#e8c4a0] flex items-center justify-center text-[#1a3530] font-bold text-sm">S</div>
            <span class="text-xl font-bold text-white tracking-tight">STAGIA</span>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-th-large w-5 text-center"></i>
                Tableau de bord
            </a>
            <a href="{{ route('offres.index') }}" 
               class="sidebar-link {{ request()->routeIs('offres.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-briefcase w-5 text-center"></i>
                Offres
            </a>
            <a href="{{ route('candidatures.index') }}" 
               class="sidebar-link {{ request()->routeIs('candidatures.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-clipboard-list w-5 text-center"></i>
                Candidatures
            </a>
            <a href="{{ route('stages.index') }}" 
               class="sidebar-link {{ request()->routeIs('stages.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-graduation-cap w-5 text-center"></i>
                Stages
            </a>
            <a href="{{ route('conventions.index') }}" 
               class="sidebar-link {{ request()->routeIs('conventions.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-file-signature w-5 text-center"></i>
                Conventions
            </a>
            <a href="{{ route('evaluations.index') }}" 
               class="sidebar-link {{ request()->routeIs('evaluations.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-clipboard-check w-5 text-center"></i>
                Evaluations
            </a>
            <a href="{{ route('admin.utilisateurs') }}" 
               class="sidebar-link {{ request()->routeIs('admin.utilisateurs*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-users w-5 text-center"></i>
                Utilisateurs
            </a>
            <a href="{{ route('entreprise.dashboard') }}" 
               class="sidebar-link {{ request()->routeIs('entreprise.dashboard') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-building w-5 text-center"></i>
                Entreprises
            </a>
            <a href="{{ route('admin.statistiques') }}" 
               class="sidebar-link {{ request()->routeIs('admin.statistiques*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-chart-bar w-5 text-center"></i>
                Statistiques
            </a>
            <a href="{{ route('admin.blockchain') }}" 
               class="sidebar-link {{ request()->routeIs('admin.blockchain*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-shield-alt w-5 text-center"></i>
                Blockchain
            </a>
            <a href="{{ route('profil.show') }}" 
               class="sidebar-link {{ request()->routeIs('profil.*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300">
                <i class="fas fa-user w-5 text-center"></i>
                Profil
            </a>
        </nav>
        
        <!-- User profile -->
        <div class="px-4 py-4 border-t border-white/5">
            <div class="flex items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}" alt="" class="w-9 h-9 rounded-full object-cover border border-white/10">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->nom_complet }}</p>
                    <p class="text-xs text-gray-400">{{ auth()->user()->role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-red-400 transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    
    <!-- Mobile sidebar overlay -->
    <div x-show="sidebarOpen" 
         x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>
    
    <!-- Main content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top bar -->
        <header class="flex items-center justify-between px-6 py-4 bg-dark-900/50 border-b border-white/5">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-400 hover:text-white">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                
                <!-- Back button -->
                @if(request()->routeIs('admin.*') && !request()->routeIs('admin.dashboard'))
                    <a href="{{ url()->previous() }}" class="flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-chevron-left text-xs"></i>
                        Retour
                    </a>
                @endif
                
                <!-- Role badge -->
                <span class="px-3 py-1 text-xs font-medium rounded-full bg-amber-200/20 text-amber-300 border border-amber-200/20">
                    Administrateur
                </span>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Dark mode toggle -->
                <button class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-moon text-sm"></i>
                </button>
                
                <!-- Notifications -->
                <button class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-white transition-colors relative">
                    <i class="fas fa-bell text-sm"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500"></span>
                </button>
                
                <!-- Settings -->
                <a href="{{ route('profil.show') }}" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-cog text-sm"></i>
                </a>
            </div>
        </header>
        
        <!-- Page content -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="animate-fade-in">
                @yield('content')
            </div>
        </main>
    </div>
</div>