<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ClientEmail;

class ClientController extends Controller
{
    public function index()
    {
        $clients = User::where('est_admin', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'sexe' => 'nullable|in:homme,femme,autre',
            'photo' => 'nullable|image|max:2048',
            'adresse_ligne1' => 'nullable|string',
            'adresse_ligne2' => 'nullable|string',
            'code_postal' => 'nullable|string',
            'ville' => 'nullable|string',
            'pays' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['est_admin'] = false;

        // Gestion de la photo
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos/utilisateurs', 'public');
            $validated['photo'] = $path;
        }

        $client = User::create($validated);

        // Créer l'adresse si fournie
        if ($request->filled('adresse_ligne1')) {
            $client->adresses()->create([
                'type' => 'livraison',
                'prenom' => $validated['prenom'],
                'nom' => $validated['nom'],
                'adresse_ligne1' => $request->adresse_ligne1,
                'adresse_ligne2' => $request->adresse_ligne2,
                'code_postal' => $request->code_postal,
                'ville' => $request->ville,
                'pays' => $request->pays ?? 'Côte d\'Ivoire',
                'telephone' => $request->telephone,
                'est_defaut' => true,
            ]);
        }

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client créé avec succès');
    }

    public function show(User $client)
    {
        if ($client->est_admin) {
            abort(403, 'Accès non autorisé');
        }

        $client->load('commandes', 'avis', 'adresses');
        return view('admin.clients.show', compact('client'));
    }

    public function edit(User $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, User $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $client->id,
            'password' => 'nullable|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'sexe' => 'nullable|in:homme,femme,autre',
            'photo' => 'nullable|image|max:2048',
            'est_admin' => 'boolean'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Gestion de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($client->photo) {
                Storage::disk('public')->delete($client->photo);
            }
            $path = $request->file('photo')->store('photos/utilisateurs', 'public');
            $validated['photo'] = $path;
        }

        $validated['est_admin'] = $request->has('est_admin');

        $client->update($validated);

        return redirect()->route('admin.clients.show', $client->id)
            ->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(User $client)
    {
        // Supprimer la photo
        if ($client->photo) {
            Storage::disk('public')->delete($client->photo);
        }

        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', 'Client supprimé avec succès');
    }

    public function toggleActif(User $client)
    {
        // À implémenter avec un champ 'actif' dans la table
        return back()->with('success', 'Statut du client modifié');
    }


public function showEmailForm(User $client)
{
    return view('admin.clients.email-form', compact('client'));
}

public function sendEmail(Request $request, User $client)
{
    $validated = $request->validate([
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    try {
        Mail::to($client->email)->send(new ClientEmail(
            $client,
            $validated['subject'],
            $validated['message']
        ));

        return redirect()->route('admin.clients.show', $client->id)
            ->with('success', 'Email envoyé avec succès à ' . $client->prenom . ' ' . $client->nom);

    } catch (\Exception $e) {
        return back()->with('error', 'Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
    }
}
}
