@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex">
    <!-- Left panel -->
    <div class="hidden lg:flex lg:w-[45%] bg-stagia-700 relative flex-col items-center justify-center p-12 overflow-hidden">
        <!-- Decorative circles -->
        <div class="absolute top-20 left-20 w-64 h-64 rounded-full border border-white/10"></div>
        <div class="absolute top-28 left-28 w-48 h-48 rounded-full border border-white/10"></div>
        <div class="absolute bottom-20 right-20 w-80 h-80 rounded-full border border-white/10"></div>
        
        <div class="relative z-10 text-center">
            <div class="w-16 h-16 rounded-2xl bg-[#e8c4a0] flex items-center justify-center text-stagia-800 font-bold text-2xl mx-auto mb-8">
                S
            </div>
            
            <h2 class="font-serif text-4xl text-white font-medium mb-4">Bienvenue sur STAGIA</h2>
            <p class="text-stagia-200 text-lg max-w-md mx-auto leading-relaxed mb-12">
                La plateforme qui connecte les etudiants de l'UGANC avec les meilleures opportunites professionnelles en Guinee.
            </p>
            
            <div class="flex items-center justify-center gap-8">
                <div class="text-center">
                    <p class="text-3xl font-serif text-[#e8c4a0] font-medium">15K+</p>
                    <p class="text-stagia-200 text-sm mt-1">Offres</p>
                </div>
                <div class="w-px h-12 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-3xl font-serif text-[#e8c4a0] font-medium">8.5K+</p>
                    <p class="text-stagia-200 text-sm mt-1">Placements</p>
                </div>
                <div class="w-px h-12 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-3xl font-serif text-[#e8c4a0] font-medium">95%</p>
                    <p class="text-stagia-200 text-sm mt-1">Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right panel -->
    <div class="flex-1 flex flex-col justify-center items-center p-6 lg:p-12 bg-cream-50">
        <div class="w-full max-w-md">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm text-stone-500 hover:text-stagia-700 mb-8 transition-colors">
                <i class="fas fa-arrow-left text-xs"></i>
                Retour a l'accueil
            </a>
            
            <h1 class="font-serif text-3xl text-stone-800 mb-2">Connexion</h1>
            <p class="text-stone-500 mb-8">Accedez a votre espace personnel</p>
            
            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Email</label>
                    <input type="email" name="email" value="admin@stagia.gn" 
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                           placeholder="votre@email.com" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Mot de passe</label>
                    <div class="relative">
                        <input type="password" name="password" value="password" id="password"
                               class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm pr-10"
                               placeholder="Votre mot de passe" required>
                        <button type="button" onclick="togglePassword('password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-stone-300 text-stagia-600 focus:ring-stagia-500">
                        Se souvenir de moi
                    </label>
                    <a href="#" class="text-sm text-stagia-600 hover:text-stagia-800">Mot de passe oublie ?</a>
                </div>
                
                <button type="submit" class="w-full py-3.5 bg-stagia-700 text-white rounded-full font-medium hover:bg-stagia-800 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    Se connecter
                </button>
            </form>
            
            <p class="text-center text-sm text-stone-500 mt-6">
                Pas encore de compte ? <a href="{{ route('register') }}" class="text-stagia-600 font-medium hover:text-stagia-800">S'inscrire</a>
            </p>
            
            <!-- Demo quick login -->
            <div class="mt-8 pt-6 border-t border-stone-200">
                <p class="text-center text-xs text-stone-400 mb-4">Connexion rapide (demo)</p>
                <div class="grid grid-cols-2 gap-3">
                    <form action="{{ route('demo.login') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="role" value="admin">
                        <button type="submit" class="w-full py-2 bg-[#D4A843] text-white rounded-full text-sm font-medium hover:opacity-90 transition-opacity">
                            Admin
                        </button>
                    </form>
                    <form action="{{ route('demo.login') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="role" value="etudiant">
                        <button type="submit" class="w-full py-2 bg-[#dcede4] text-stagia-700 rounded-full text-sm font-medium hover:opacity-90 transition-opacity">
                            Etudiant
                        </button>
                    </form>
                    <form action="{{ route('demo.login') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="role" value="entreprise">
                        <button type="submit" class="w-full py-2 bg-[#F5C6B8] text-stagia-800 rounded-full text-sm font-medium hover:opacity-90 transition-opacity">
                            Entreprise
                        </button>
                    </form>
                    <form action="{{ route('demo.login') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="role" value="encadreur">
                        <button type="submit" class="w-full py-2 bg-stagia-600 text-white rounded-full text-sm font-medium hover:opacity-90 transition-opacity">
                            Encadreur
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection