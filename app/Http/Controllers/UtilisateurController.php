<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Entreprise;
use App\Models\Encadreur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', '');
        $search = $request->get('search', '');

        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nom_complet', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        $utilisateurs = $query->orderBy('created_at', 'desc')->get();

        $stats = [
            'total' => User::count(),
            'etudiants' => User::where('role', 'etudiant')->count(),
            'entreprises' => User::where('role', 'entreprise')->count(),
            'encadreurs' => User::where('role', 'encadreur')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        return view('admin.utilisateurs', compact('utilisateurs', 'stats', 'role'));
    }

    public function show(User $user)
    {
        $user->load(['etudiant.university', 'etudiant.filiere', 'entreprise', 'encadreur']);
        return view('admin.utilisateur_show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
            'bio' => 'nullable|string',
            'statut' => 'required|in:actif,inactif,suspendu',
        ]);

        $user->update($validated);

        return back()->with('success', 'Utilisateur mis a jour');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,etudiant,entreprise,encadreur',
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Role mis a jour');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }

        $user->delete();
        return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur supprime');
    }

    public function toggleStatus(User $user)
    {
        $newStatus = $user->statut === 'actif' ? 'suspendu' : 'actif';
        $user->update(['statut' => $newStatus]);
        
        return back()->with('success', 'Statut mis a jour');
    }
}