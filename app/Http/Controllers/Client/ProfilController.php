<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
{
    $user = auth()->user();
    $initiales = substr($user->prenom ?? 'C', 0, 1) . substr($user->nom ?? 'L', 0, 1);
    
    return view('front.compte.profil.index', compact('user', 'initiales'));
}

    public function edit()
    {
        $user = auth()->user();
        return view('front.compte.profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'sexe' => 'nullable|in:homme,femme,autre',
            'photo' => 'nullable|image|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect']);
            }
            $user->password = Hash::make($request->new_password);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $path = $request->file('photo')->store('photos/utilisateurs', 'public');
            $user->photo = $path;
        }

        $user->prenom = $request->prenom;
        $user->nom = $request->nom;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->sexe = $request->sexe;
        $user->save();

        return redirect()->route('client.profil.index')
            ->with('success', 'Profil mis à jour avec succès');
    }
}