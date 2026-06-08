@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-white font-medium">Utilisateurs</h1>
    <p class="text-gray-400 mt-1">Gerez les comptes utilisateurs</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-users text-emerald-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['total'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Total</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-stagia-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-user-graduate text-stagia-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['etudiants'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Etudiants</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-building text-amber-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['entreprises'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Entreprises</p>
    </div>
    <div class="stat-card rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center mb-4">
            <i class="fas fa-chalkboard-teacher text-purple-400"></i>
        </div>
        <p class="text-3xl font-serif text-white font-medium">{{ $stats['encadreurs'] }}</p>
        <p class="text-sm text-gray-400 mt-1">Encadreurs</p>
    </div>
</div>

<!-- Search and filters -->
<div class="flex flex-wrap items-center gap-4 mb-6">
    <div class="flex-1 min-w-[200px] relative">
        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" name="search" placeholder="Rechercher un utilisateur..." value="{{ request('search') }}"
               class="w-full pl-11 pr-4 py-2.5 bg-dark-800/50 border border-white/5 rounded-xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none"
               onkeypress="if(event.key==='Enter') this.form.submit()">
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.utilisateurs', ['role' => '']) }}" class="px-4 py-2 rounded-full text-sm {{ !$role ? 'bg-stagia-600 text-white' : 'bg-white/5 text-gray-300 hover:bg-white/10' }} transition-colors">Tous</a>
        <a href="{{ route('admin.utilisateurs', ['role' => 'etudiant']) }}" class="px-4 py-2 rounded-full text-sm {{ $role === 'etudiant' ? 'bg-stagia-600 text-white' : 'bg-white/5 text-gray-300 hover:bg-white/10' }} transition-colors">Etudiant</a>
        <a href="{{ route('admin.utilisateurs', ['role' => 'entreprise']) }}" class="px-4 py-2 rounded-full text-sm {{ $role === 'entreprise' ? 'bg-stagia-600 text-white' : 'bg-white/5 text-gray-300 hover:bg-white/10' }} transition-colors">Entreprise</a>
        <a href="{{ route('admin.utilisateurs', ['role' => 'encadreur']) }}" class="px-4 py-2 rounded-full text-sm {{ $role === 'encadreur' ? 'bg-stagia-600 text-white' : 'bg-white/5 text-gray-300 hover:bg-white/10' }} transition-colors">Encadreur</a>
        <a href="{{ route('admin.utilisateurs', ['role' => 'admin']) }}" class="px-4 py-2 rounded-full text-sm {{ $role === 'admin' ? 'bg-stagia-600 text-white' : 'bg-white/5 text-gray-300 hover:bg-white/10' }} transition-colors">Admin</a>
    </div>
</div>

<!-- Table -->
<div class="bg-dark-800/50 rounded-2xl border border-white/5 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/5">
                <th class="text-left px-6 py-4 text-xs font-medium text-gray-400 uppercase tracking-wider">Utilisateur</th>
                <th class="text-left px-6 py-4 text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                <th class="text-left px-6 py-4 text-xs font-medium text-gray-400 uppercase tracking-wider">Contact</th>
                <th class="text-left px-6 py-4 text-xs font-medium text-gray-400 uppercase tracking-wider">Statut</th>
                <th class="text-right px-6 py-4 text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($utilisateurs as $user)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatar_url }}" alt="" class="w-9 h-9 rounded-full object-cover border border-white/10">
                        <div>
                            <p class="text-sm font-medium text-white">{{ $user->nom_complet }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $user->role_color }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ $user->telephone ?? '-' }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $user->statut === 'actif' ? 'bg-emerald-500' : ($user->statut === 'suspendu' ? 'bg-red-500' : 'bg-amber-500') }}"></span>
                        <span class="text-sm text-gray-300">{{ ucfirst($user->statut) }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.utilisateurs.show', $user) }}" class="w-8 h-8 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-stagia-400 transition-colors">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <a href="{{ route('admin.utilisateurs.show', $user) }}" class="w-8 h-8 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fas fa-pen text-xs"></i>
                        </a>
                        <form action="{{ route('admin.utilisateurs.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg bg-white/5 hover:bg-red-500/20 flex items-center justify-center text-gray-400 hover:text-red-400 transition-colors">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection