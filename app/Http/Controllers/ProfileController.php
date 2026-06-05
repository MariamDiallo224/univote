<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // Afficher le profil
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    // Mettre à jour les infos personnelles
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nom'   => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $user->id,
        ], [
            'nom.required'   => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique'   => 'Cet email est déjà utilisé.',
        ]);

        $user->update([
            'nom'   => $request->nom,
            'email' => $request->email,
        ]);

        return redirect()->route('profile.edit')
                         ->with('success', 'Profil mis à jour avec succès !');
    }

    // Changer le mot de passe
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required'      => 'Le mot de passe actuel est obligatoire.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required'              => 'Le nouveau mot de passe est obligatoire.',
            'password.confirmed'             => 'Les mots de passe ne correspondent pas.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.edit')
                         ->with('success', 'Mot de passe modifié avec succès !');
    }

    // Supprimer le compte
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => 'required|current_password',
        ], [
            'password.required'         => 'Le mot de passe est obligatoire.',
            'password.current_password' => 'Mot de passe incorrect.',
        ]);

        $user = $request->user();

        auth()->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
                         ->with('success', 'Votre compte a été supprimé.');
    }
}