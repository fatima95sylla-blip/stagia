<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'remember' => ['boolean'],
        ]);

        $remember = $request->boolean('remember', false);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            
            activity()
                ->causedBy(Auth::user())
                ->log('Connexion reussie');

            return $this->redirectBasedOnRole();
        }

        return back()->withErrors([
            'email' => 'Les identifiants sont incorrects.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $step = $request->input('step', 1);

        if ($step == 1) {
            $validated = $request->validate([
                'nom_complet' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
            ]);

            Session::put('register_step1', $validated);
            return response()->json(['success' => true, 'step' => 2]);
        }

        if ($step == 2) {
            $validated = $request->validate([
                'role' => ['required', 'in:etudiant,entreprise,encadreur'],
                'telephone' => ['required', 'string'],
                'universite' => ['nullable', 'string'],
                'filiere' => ['nullable', 'string'],
                'niveau' => ['nullable', 'string'],
            ]);

            Session::put('register_step2', $validated);
            
            $step1 = Session::get('register_step1');
            $step2 = Session::get('register_step2');
            
            return response()->json([
                'success' => true, 
                'step' => 3,
                'data' => [
                    'nom' => $step1['nom_complet'],
                    'email' => $step1['email'],
                    'role' => $step2['role'],
                    'telephone' => $step2['telephone'],
                    'filiere' => $step2['filiere'] ?? null,
                    'niveau' => $step2['niveau'] ?? null,
                ]
            ]);
        }

        if ($step == 3) {
            $request->validate(['conditions' => 'accepted']);
            
            $step1 = Session::get('register_step1');
            $step2 = Session::get('register_step2');

            $user = User::create([
                'nom_complet' => $step1['nom_complet'],
                'email' => $step1['email'],
                'password' => Hash::make($step1['password']),
                'telephone' => $step2['telephone'],
                'role' => $step2['role'],
                'profil_complete' => true,
            ]);

            if ($step2['role'] === 'etudiant') {
                Etudiant::create([
                    'user_id' => $user->id,
                    'university_id' => $step2['universite'] ?? null,
                    'filiere_id' => $step2['filiere'] ?? null,
                    'niveau' => $step2['niveau'] ?? 'Licence 3',
                ]);
            }

            Session::forget(['register_step1', 'register_step2']);
            
            activity()
                ->causedBy($user)
                ->log('Inscription reussie - ' . $step2['role']);

            Auth::login($user);

            return response()->json(['success' => true, 'redirect' => route('dashboard')]);
        }

        return response()->json(['success' => false, 'message' => 'Etape invalide'], 400);
    }

    public function demoLogin(Request $request)
    {
        $role = $request->input('role', 'admin');
        
        $emails = [
            'admin' => 'admin@stagia.gn',
            'etudiant' => 'fatima95sylla@gmail.com',
            'entreprise' => 'contact@guineetech.gn',
            'encadreur' => 'kaba@uganc.edu.gn',
        ];

        $user = User::where('email', $emails[$role] ?? $emails['admin'])->first();
        
        if ($user) {
            Auth::login($user);
            activity()->causedBy($user)->log('Connexion demo - ' . $role);
            return $this->redirectBasedOnRole();
        }

        return redirect()->route('login')->with('error', 'Compte demo non disponible');
    }

    public function logout(Request $request)
    {
        activity()->causedBy(Auth::user())->log('Deconnexion');
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectBasedOnRole()
    {
        $user = Auth::user();
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'etudiant' => redirect()->route('etudiant.dashboard'),
            'entreprise' => redirect()->route('entreprise.dashboard'),
            'encadreur' => redirect()->route('encadreur.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }
}