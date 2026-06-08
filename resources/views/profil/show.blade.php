@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl text-white font-medium">Mon profil</h1>
        <p class="text-gray-400 mt-1">Gerez vos informations personnelles</p>
    </div>
    
    <!-- Profile header -->
    <div class="bg-dark-800/50 rounded-2xl p-6 border border-white/5 mb-6">
        <div class="flex items-center gap-6">
            <div class="relative">
                <img src="{{ $user->avatar_url }}" alt="" class="w-20 h-20 rounded-2xl object-cover border-2 border-white/10">
                <form action="{{ route('profil.avatar') }}" method="POST" enctype="multipart/form-data" class="absolute -bottom-2 -right-2">
                    @csrf
                    <label class="w-8 h-8 rounded-lg bg-stagia-600 flex items-center justify-center cursor-pointer hover:bg-stagia-500 transition-colors">
                        <i class="fas fa-camera text-white text-xs"></i>
                        <input type="file" name="avatar" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <h2 class="text-xl font-medium text-white">{{ $user->nom_complet }}</h2>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->role_color }}">
                        {{ $user->role_badge }}
                    </span>
                </div>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
                <div class="flex items-center gap-4 mt-2 text-sm text-gray-500">
                    @if($user->etudiant && $user->etudiant->university)
                        <span><i class="fas fa-university mr-1"></i>{{ $user->etudiant->university->sigle ?? $user->etudiant->university->nom }}</span>
                    @endif
                    @if($user->etudiant && $user->etudiant->filiere)
                        <span><i class="fas fa-graduation-cap mr-1"></i>{{ $user->etudiant->filiere->nom }}</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 text-emerald-400 text-sm">
                <i class="fas fa-check-circle"></i>
                <span>Profil verifie</span>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div x-data="{ activeTab: 'informations' }" class="bg-dark-800/50 rounded-2xl border border-white/5">
        <div class="flex items-center gap-1 p-2 border-b border-white/5">
            <button @click="activeTab = 'informations'" 
                    :class="activeTab === 'informations' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <i class="fas fa-user"></i> Informations
            </button>
            <button @click="activeTab = 'securite'" 
                    :class="activeTab === 'securite' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <i class="fas fa-shield-alt"></i> Securite
            </button>
            <button @click="activeTab = 'notifications'" 
                    :class="activeTab === 'notifications' ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <i class="fas fa-bell"></i> Notifications
            </button>
        </div>
        
        <!-- Informations tab -->
        <div x-show="activeTab === 'informations'" class="p-6" x-transition>
            <h3 class="text-white font-medium mb-6">Informations personnelles</h3>
            <form action="{{ route('profil.update') }}" method="POST" class="grid md:grid-cols-2 gap-5">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Nom complet</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="nom_complet" value="{{ $user->nom_complet }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="email" name="email" value="{{ $user->email }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Telephone</label>
                    <div class="relative">
                        <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="tel" name="telephone" value="{{ $user->telephone }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Adresse</label>
                    <div class="relative">
                        <i class="fas fa-map-marker-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="adresse" value="{{ $user->adresse }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none"
                               placeholder="Votre adresse">
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-400 mb-2">Bio</label>
                    <textarea name="bio" rows="3" 
                              class="w-full px-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white placeholder-gray-500 focus:border-stagia-500/50 focus:outline-none resize-none">{{ $user->bio }}</textarea>
                </div>
                
                <div class="md:col-span-2">
                    <button type="submit" class="px-6 py-2.5 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Security tab -->
        <div x-show="activeTab === 'securite'" class="p-6" x-transition>
            <h3 class="text-white font-medium mb-6">Modifier le mot de passe</h3>
            <form action="{{ route('profil.password') }}" method="POST" class="max-w-md space-y-5">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" 
                           class="w-full px-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none"
                           placeholder="Votre mot de passe actuel" required>
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Nouveau mot de passe</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none"
                           placeholder="Min. 8 caracteres" required>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">Confirmer le nouveau mot de passe</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-4 py-2.5 bg-dark-900/50 border border-white/5 rounded-xl text-sm text-white focus:border-stagia-500/50 focus:outline-none"
                           placeholder="Confirmez" required>
                </div>
                
                <button type="submit" class="px-6 py-2.5 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors">
                    Modifier le mot de passe
                </button>
            </form>
        </div>
        
        <!-- Notifications tab -->
        <div x-show="activeTab === 'notifications'" class="p-6" x-transition>
            <h3 class="text-white font-medium mb-6">Preferences de notifications</h3>
            <form action="{{ route('profil.notifications') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                @php
                $notifs = [
                    'notif_email_candidature' => 'Nouvelle candidature sur mes offres',
                    'notif_email_message' => 'Nouveau message recu',
                    'notif_email_rappel' => 'Rappels de dates importantes',
                    'notif_push_candidature' => 'Notifications push pour les candidatures',
                    'notif_push_message' => 'Notifications push pour les messages',
                ];
                @endphp
                
                @foreach($notifs as $key => $label)
                <label class="flex items-center gap-3 p-3 bg-dark-900/30 rounded-xl cursor-pointer hover:bg-dark-900/50 transition-colors">
                    <input type="checkbox" name="{{ $key }}" value="1" 
                           {{ \App\Models\Setting::get('user_' . $user->id . '_' . $key, '1') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-white/20 bg-dark-900 text-stagia-600 focus:ring-stagia-500">
                    <span class="text-sm text-gray-300">{{ $label }}</span>
                </label>
                @endforeach
                
                <button type="submit" class="px-6 py-2.5 bg-stagia-600 hover:bg-stagia-500 text-white rounded-xl text-sm font-medium transition-colors mt-4">
                    Enregistrer les preferences
                </button>
            </form>
        </div>
    </div>
</div>
@endsection