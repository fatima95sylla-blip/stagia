@extends('layouts.guest')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen flex" x-data="registerForm()">
    <!-- Left panel -->
    <div class="hidden lg:flex lg:w-[45%] bg-stagia-700 relative flex-col items-center justify-center p-12">
        <div class="absolute top-20 left-20 w-64 h-64 rounded-full border border-white/10"></div>
        <div class="absolute top-28 left-28 w-48 h-48 rounded-full border border-white/10"></div>
        <div class="absolute bottom-20 right-20 w-80 h-80 rounded-full border border-white/10"></div>
        
        <div class="relative z-10 text-center">
            <div class="w-16 h-16 rounded-2xl bg-[#e8c4a0] flex items-center justify-center text-stagia-800 font-bold text-2xl mx-auto mb-8">
                S
            </div>
            <h2 class="font-serif text-4xl text-white font-medium mb-4">Rejoignez STAGIA</h2>
            <p class="text-stagia-200 text-lg max-w-md mx-auto leading-relaxed">
                Creez votre compte en quelques minutes et accedez a des milliers d'opportunites.
            </p>
        </div>
    </div>
    
    <!-- Right panel -->
    <div class="flex-1 flex flex-col justify-center items-center p-6 lg:p-12 bg-cream-50 overflow-y-auto">
        <div class="w-full max-w-lg">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm text-stone-500 hover:text-stagia-700 mb-6 transition-colors">
                <i class="fas fa-arrow-left text-xs"></i>
                Retour
            </a>
            
            <h1 class="font-serif text-3xl text-stone-800 mb-1">Inscription</h1>
            <p class="text-stone-500 mb-8">Creez votre compte STAGIA</p>
            
            <!-- Stepper -->
            <div class="flex items-center gap-4 mb-8">
                <div class="flex items-center gap-2">
                    <div :class="step >= 1 ? 'step-completed' : 'step-pending'" 
                         class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-all">
                        <i x-show="step > 1" class="fas fa-check"></i>
                        <span x-show="step === 1">1</span>
                    </div>
                    <span class="text-sm" :class="step >= 1 ? 'text-stagia-700 font-medium' : 'text-stone-400'">Compte</span>
                </div>
                <div class="flex-1 h-px bg-stone-200" :class="step >= 2 ? 'bg-stagia-500' : ''"></div>
                <div class="flex items-center gap-2">
                    <div :class="step >= 2 ? (step > 2 ? 'step-completed' : 'step-active') : 'step-pending'" 
                         class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-all">
                        <i x-show="step > 2" class="fas fa-check"></i>
                        <span x-show="step <= 2">2</span>
                    </div>
                    <span class="text-sm" :class="step >= 2 ? 'text-stagia-700 font-medium' : 'text-stone-400'">Profil</span>
                </div>
                <div class="flex-1 h-px bg-stone-200" :class="step >= 3 ? 'bg-stagia-500' : ''"></div>
                <div class="flex items-center gap-2">
                    <div :class="step >= 3 ? 'step-active' : 'step-pending'" 
                         class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-all">
                        3
                    </div>
                    <span class="text-sm" :class="step >= 3 ? 'text-stagia-700 font-medium' : 'text-stone-400'">Confirmation</span>
                </div>
            </div>
            
            <!-- Step 1: Account -->
            <div x-show="step === 1" x-transition class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Nom complet <span class="text-red-500">*</span></label>
                    <input type="text" x-model="formData.nom_complet" 
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                           placeholder="Votre nom complet">
                    <p x-show="errors.nom_complet" x-text="errors.nom_complet" class="text-red-500 text-xs mt-1"></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" x-model="formData.email" 
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                           placeholder="votre@email.com">
                    <p x-show="errors.email" x-text="errors.email" class="text-red-500 text-xs mt-1"></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Mot de passe <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" x-model="formData.password" 
                               class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm pr-10"
                               placeholder="Min. 8 caracteres">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600">
                            <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <p x-show="errors.password" x-text="errors.password" class="text-red-500 text-xs mt-1"></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                    <input :type="showPassword ? 'text' : 'password'" x-model="formData.password_confirmation" 
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                           placeholder="Confirmez votre mot de passe">
                </div>
                
                <button @click="nextStep" class="w-full py-3.5 bg-stagia-700 text-white rounded-full font-medium hover:bg-stagia-800 transition-colors mt-6">
                    Continuer
                </button>
                
                <p class="text-center text-sm text-stone-500">
                    Deja un compte ? <a href="{{ route('login') }}" class="text-stagia-600 font-medium hover:text-stagia-800">Se connecter</a>
                </p>
            </div>
            
            <!-- Step 2: Profile -->
            <div x-show="step === 2" x-transition class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Vous etes <span class="text-red-500">*</span></label>
                    <select x-model="formData.role" 
                            class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm">
                        <option value="">Selectionnez votre role</option>
                        <option value="etudiant">Etudiant</option>
                        <option value="entreprise">Entreprise</option>
                        <option value="encadreur">Encadreur</option>
                    </select>
                    <p x-show="errors.role" x-text="errors.role" class="text-red-500 text-xs mt-1"></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Telephone <span class="text-red-500">*</span></label>
                    <input type="tel" x-model="formData.telephone" 
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                           placeholder="+224XXXXXXXXX">
                </div>
                
                <div x-show="formData.role === 'etudiant'" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-2">Universite</label>
                        <select x-model="formData.universite" 
                                class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm">
                            <option value="">Selectionnez votre universite</option>
                            <option value="1">Universite Gamal Abdel Nasser de Conakry</option>
                            <option value="2">Universite Kofi Annan de Guinee</option>
                            <option value="3">Universite General Lansana Conte de Sonfonia</option>
                            <option value="4">Universite Nongo Conakry</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-2">Filiere <span class="text-red-500">*</span></label>
                        <input type="text" x-model="formData.filiere" 
                               class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm"
                               placeholder="Ex: Genie Logiciel">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-2">Niveau <span class="text-red-500">*</span></label>
                        <select x-model="formData.niveau" 
                                class="w-full px-4 py-3 rounded-xl border border-stone-300 bg-white focus:border-stagia-500 focus:ring-2 focus:ring-stagia-200 outline-none transition-all text-sm">
                            <option value="">Selectionnez votre niveau</option>
                            <option value="Licence 1">Licence 1</option>
                            <option value="Licence 2">Licence 2</option>
                            <option value="Licence 3">Licence 3</option>
                            <option value="Master 1">Master 1</option>
                            <option value="Master 2">Master 2</option>
                            <option value="Doctorat">Doctorat</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button @click="step = 1" class="flex-1 py-3.5 border border-stone-300 text-stone-700 rounded-full font-medium hover:bg-stone-100 transition-colors">
                        Retour
                    </button>
                    <button @click="nextStep" class="flex-1 py-3.5 bg-stagia-700 text-white rounded-full font-medium hover:bg-stagia-800 transition-colors">
                        Continuer
                    </button>
                </div>
                
                <p class="text-center text-sm text-stone-500">
                    Deja un compte ? <a href="{{ route('login') }}" class="text-stagia-600 font-medium hover:text-stagia-800">Se connecter</a>
                </p>
            </div>
            
            <!-- Step 3: Confirmation -->
            <div x-show="step === 3" x-transition class="space-y-5">
                <div class="bg-stagia-50 rounded-2xl p-6 border border-stagia-200/50">
                    <h3 class="font-medium text-stone-800 mb-4">Recapitulatif</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-stone-500">Nom</span>
                            <span class="text-stone-800 font-medium" x-text="formData.nom_complet"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-500">Email</span>
                            <span class="text-stone-800 font-medium" x-text="formData.email"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-500">Role</span>
                            <span class="text-stone-800 font-medium capitalize" x-text="formData.role"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-500">Telephone</span>
                            <span class="text-stone-800 font-medium" x-text="formData.telephone"></span>
                        </div>
                        <div x-show="formData.filiere" class="flex justify-between">
                            <span class="text-stone-500">Filiere</span>
                            <span class="text-stone-800 font-medium" x-text="formData.filiere"></span>
                        </div>
                        <div x-show="formData.niveau" class="flex justify-between">
                            <span class="text-stone-500">Niveau</span>
                            <span class="text-stone-800 font-medium" x-text="formData.niveau"></span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-start gap-3">
                    <input type="checkbox" x-model="formData.conditions" id="conditions" class="mt-1 w-4 h-4 rounded border-stone-300 text-stagia-600 focus:ring-stagia-500">
                    <label for="conditions" class="text-sm text-stone-600">
                        J'accepte les <a href="#" class="text-stagia-600 font-medium">conditions d'utilisation</a> et la <a href="#" class="text-stagia-600 font-medium">politique de confidentialite</a> de STAGIA.
                    </label>
                </div>
                <p x-show="errors.conditions" x-text="errors.conditions" class="text-red-500 text-xs"></p>
                
                <div class="flex gap-3 mt-6">
                    <button @click="step = 2" class="flex-1 py-3.5 border border-stone-300 text-stone-700 rounded-full font-medium hover:bg-stone-100 transition-colors">
                        Retour
                    </button>
                    <button @click="submitForm" :disabled="loading" 
                            class="flex-1 py-3.5 bg-stagia-700 text-white rounded-full font-medium hover:bg-stagia-800 transition-colors flex items-center justify-center gap-2 disabled:opacity-50">
                        <i x-show="loading" class="fas fa-spinner fa-spin"></i>
                        <i x-show="!loading" class="fas fa-user-plus"></i>
                        <span x-text="loading ? 'Creation...' : 'Creer mon compte'"></span>
                    </button>
                </div>
                
                <p class="text-center text-sm text-stone-500">
                    Deja un compte ? <a href="{{ route('login') }}" class="text-stagia-600 font-medium hover:text-stagia-800">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function registerForm() {
    return {
        step: 1,
        loading: false,
        showPassword: false,
        formData: {
            nom_complet: 'Fatima-Khadija SYLLA',
            email: 'fatima95sylla@gmail.com',
            password: 'Fatima@123!',
            password_confirmation: 'Fatima@123!',
            role: '',
            telephone: '+224626600095',
            universite: '',
            filiere: '',
            niveau: '',
            conditions: false,
        },
        errors: {},
        
        nextStep() {
            this.errors = {};
            
            if (this.step === 1) {
                if (!this.formData.nom_complet) this.errors.nom_complet = 'Le nom est requis';
                if (!this.formData.email) this.errors.email = 'L\'email est requis';
                if (!this.formData.password || this.formData.password.length < 8) this.errors.password = 'Min. 8 caracteres';
                if (this.formData.password !== this.formData.password_confirmation) this.errors.password = 'Les mots de passe ne correspondent pas';
            }
            
            if (this.step === 2) {
                if (!this.formData.role) this.errors.role = 'Le role est requis';
            }
            
            if (Object.keys(this.errors).length === 0) {
                this.step++;
            }
        },
        
        submitForm() {
            this.errors = {};
            
            if (!this.formData.conditions) {
                this.errors.conditions = 'Vous devez accepter les conditions';
                return;
            }
            
            this.loading = true;
            
            // Submit via fetch
            fetch('{{ route('register.post') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    ...this.formData,
                    step: 3
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    this.errors = data.errors || {};
                    this.loading = false;
                }
            })
            .catch(() => {
                this.loading = false;
                // Fallback: submit form normally
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('register.post') }}';
                
                const csrf = document.createElement('input');
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name=csrf-token]').content;
                form.appendChild(csrf);
                
                Object.keys(this.formData).forEach(key => {
                    const input = document.createElement('input');
                    input.name = key;
                    input.value = this.formData[key];
                    form.appendChild(input);
                });
                
                const stepInput = document.createElement('input');
                stepInput.name = 'step';
                stepInput.value = '3';
                form.appendChild(stepInput);
                
                document.body.appendChild(form);
                form.submit();
            });
        }
    }
}
</script>
@endsection