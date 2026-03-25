<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    // Supprime le constructeur avec middleware
    // Les middlewares sont déjà appliqués dans routes/admin.php

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('admin.profil.index', compact('user'));
    }

    public function settings()
    {
        /** @var User $user */
        $user = auth()->user();
        return view('admin.profil.settings', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Vérification du mot de passe actuel
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect']);
            }
            $user->password = Hash::make($request->new_password);
        }

        // Upload de la photo
        if ($request->hasFile('photo')) {
            // Supprime l'ancienne photo si elle existe
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Stocke la nouvelle photo
            $path = $request->file('photo')->store('photos/utilisateurs', 'public');
            $user->photo = $path;
        }

        // Met à jour les informations
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->save();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil mis à jour avec succès');
    }

    public function activity()
    {
        /** @var User $user */
        $user = auth()->user();

        // Récupérer l'activité récente (à adapter selon ta structure)
        $activities = collect([
            (object)[
                'type' => 'connexion',
                'description' => 'Connexion à votre compte',
                'created_at' => now()->subHours(2),
                'ip' => request()->ip()
            ],
            (object)[
                'type' => 'action',
                'description' => 'Modification du profil',
                'created_at' => now()->subDays(1),
                'ip' => request()->ip()
            ],
            (object)[
                'type' => 'action',
                'description' => 'Consultation du tableau de bord',
                'created_at' => now()->subDays(2),
                'ip' => request()->ip()
            ],
        ]);

        return view('admin.profil.activity', compact('user', 'activities'));
    }
}