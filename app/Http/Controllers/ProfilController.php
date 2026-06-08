<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $user->load(['etudiant.university', 'etudiant.filiere', 'entreprise', 'encadreur']);
        
        return view('profil.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil mis a jour avec succes');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);
        }

        return back()->with('success', 'Photo de profil mise a jour');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Mot de passe modifie avec succes');
    }

    public function updateNotifications(Request $request)
    {
        $user = Auth::user();
        
        $settings = $request->only([
            'notif_email_candidature',
            'notif_email_message',
            'notif_email_rappel',
            'notif_push_candidature',
            'notif_push_message',
        ]);

        foreach ($settings as $key => $value) {
            \App\Models\Setting::set('user_' . $user->id . '_' . $key, $value ? '1' : '0');
        }

        return back()->with('success', 'Preferences de notifications mises a jour');
    }
}