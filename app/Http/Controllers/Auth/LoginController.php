<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.connexion');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🔥🔥🔥 SOLUTION : Pour les admins, on ignore l'URL intended
            if ($user->est_admin) {
                // Supprimer l'URL intended pour éviter la redirection vers /compte
                $request->session()->forget('url.intended');

                // Rediriger directement vers /admin
                return redirect('/admin');
            } else {
                // Pour les clients, on garde le comportement normal
                return redirect()->intended('/compte');
            }
        }

        return back()->withErrors([
            'email' => 'Ces identifiants ne correspondent pas.',
        ])->onlyInput('email');
    }
}
