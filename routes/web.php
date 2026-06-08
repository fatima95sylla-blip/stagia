<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\ConventionController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\BlockchainController;
use App\Http\Controllers\ProfilController;

// Landing page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.post');
    Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
});

// Logout
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard routes
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'etudiant' => redirect()->route('etudiant.dashboard'),
            'entreprise' => redirect()->route('entreprise.dashboard'),
            'encadreur' => redirect()->route('encadreur.dashboard'),
            default => redirect()->route('landing'),
        };
    })->name('dashboard');

    // Offres (public)
    Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
    Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');

    // Profil
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/avatar', [ProfilController::class, 'updateAvatar'])->name('profil.avatar');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
    Route::put('/profil/notifications', [ProfilController::class, 'updateNotifications'])->name('profil.notifications');

    // Candidatures
    Route::get('/candidatures', [CandidatureController::class, 'index'])->name('candidatures.index');
    Route::get('/candidatures/{candidature}', [CandidatureController::class, 'show'])->name('candidatures.show');
    Route::post('/offres/{offre}/postuler', [CandidatureController::class, 'store'])->name('candidatures.store');
    Route::put('/candidatures/{candidature}/statut', [CandidatureController::class, 'updateStatut'])->name('candidatures.statut');
    Route::post('/candidatures/{candidature}/entretien', [CandidatureController::class, 'programmerEntretien'])->name('candidatures.entretien');
    Route::delete('/candidatures/{candidature}', [CandidatureController::class, 'destroy'])->name('candidatures.destroy');

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/tableau-de-bord', [DashboardController::class, 'admin'])->name('dashboard');
        
        Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs');
        Route::get('/utilisateurs/{user}', [UtilisateurController::class, 'show'])->name('utilisateurs.show');
        Route::put('/utilisateurs/{user}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
        Route::put('/utilisateurs/{user}/role', [UtilisateurController::class, 'updateRole'])->name('utilisateurs.role');
        Route::delete('/utilisateurs/{user}', [UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');
        Route::post('/utilisateurs/{user}/toggle-status', [UtilisateurController::class, 'toggleStatus'])->name('utilisateurs.toggle');
        
        Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques');
        Route::get('/statistiques/export', [StatistiqueController::class, 'export'])->name('statistiques.export');
        
        Route::get('/blockchain', [BlockchainController::class, 'index'])->name('blockchain');
        Route::get('/blockchain/verify', [BlockchainController::class, 'verify'])->name('blockchain.verify');
    });

    // Etudiant routes
    Route::middleware(['role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
        Route::get('/tableau-de-bord', [DashboardController::class, 'etudiant'])->name('dashboard');
    });

    // Entreprise routes
    Route::middleware(['role:entreprise'])->prefix('entreprise')->name('entreprise.')->group(function () {
        Route::get('/tableau-de-bord', [DashboardController::class, 'entreprise'])->name('dashboard');
        Route::get('/offres/creer', [OffreController::class, 'create'])->name('offres.create');
        Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
        Route::get('/offres/{offre}/modifier', [OffreController::class, 'edit'])->name('offres.edit');
        Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update');
    });

    // Encadreur routes
    Route::middleware(['role:encadreur'])->prefix('encadreur')->name('encadreur.')->group(function () {
        Route::get('/tableau-de-bord', [DashboardController::class, 'encadreur'])->name('dashboard');
    });

    // Stages
    Route::get('/stages', [StageController::class, 'index'])->name('stages.index');
    Route::get('/stages/{stage}', [StageController::class, 'show'])->name('stages.show');
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/stages/creer', [StageController::class, 'create'])->name('stages.create');
        Route::post('/stages', [StageController::class, 'store'])->name('stages.store');
        Route::put('/stages/{stage}/progression', [StageController::class, 'updateProgression'])->name('stages.progression');
        Route::post('/stages/{stage}/valider', [StageController::class, 'valider'])->name('stages.valider');
    });

    // Conventions
    Route::get('/conventions', [ConventionController::class, 'index'])->name('conventions.index');
    Route::get('/conventions/{convention}', [ConventionController::class, 'show'])->name('conventions.show');
    Route::post('/conventions/{convention}/signer', [ConventionController::class, 'signer'])->name('conventions.signer');
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/stages/{stage}/convention', [ConventionController::class, 'generate'])->name('conventions.generate');
        Route::post('/conventions/{convention}/valider', [ConventionController::class, 'valider'])->name('conventions.valider');
    });

    // Evaluations
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluations/{evaluation}', [EvaluationController::class, 'show'])->name('evaluations.show');
    Route::middleware(['role:admin,encadreur'])->group(function () {
        Route::get('/stages/{stage}/evaluation/creer', [EvaluationController::class, 'create'])->name('evaluations.create');
        Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');
    });
});