<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LogActivite;
use App\Notifications\NouvelInscrit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.inscription');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:utilisateurs',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'accept_cgu' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'est_admin' => false, // Toujours client par défaut
        ]);

        Auth::login($user);


        $admin = User::where('est_admin', true)->first();
if ($admin) {
    $admin->notify(new NouvelInscrit($user));
}

LogActivite::create([
    'type' => 'inscription',
    'reference_id' => $user->id,
    'message' => "Nouvel inscrit : {$user->prenom} {$user->nom}",
    'details' => ['email' => $user->email]
]);


        // 🔥 Redirection vers l'espace client
        return redirect('/compte')->with('success', 'Bienvenue sur Girly\'s Accessory !');
    }
}
