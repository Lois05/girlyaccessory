<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Adresse;
use Illuminate\Http\Request;

class AdresseController extends Controller
{
    public function index()
    {
        $adresses = auth()->user()->adresses()->orderBy('est_defaut', 'desc')->get();
        return view('front.compte.adresses.index', compact('adresses'));
    }

    public function create()
    {
        return view('front.compte.adresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:livraison,facturation',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'adresse_ligne1' => 'required|string|max:255',
            'adresse_ligne2' => 'nullable|string|max:255',
            'code_postal' => 'required|string|max:20',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'est_defaut' => 'boolean'
        ]);

        // Si c'est la première adresse ou si est_defaut est true
        if ($request->has('est_defaut') || auth()->user()->adresses()->count() == 0) {
            // Retirer le statut par défaut des autres adresses
            auth()->user()->adresses()->update(['est_defaut' => false]);
            $validated['est_defaut'] = true;
        }

        $validated['utilisateur_id'] = auth()->id();
        
        Adresse::create($validated);

        return redirect()->route('client.adresses.index')
            ->with('success', 'Adresse ajoutée avec succès');
    }

    public function edit(Adresse $adresse)
    {
        $this->authorize('update', $adresse);
        return view('front.compte.adresses.edit', compact('adresse'));
    }

    public function update(Request $request, Adresse $adresse)
    {
        $this->authorize('update', $adresse);

        $validated = $request->validate([
            'type' => 'required|in:livraison,facturation',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'adresse_ligne1' => 'required|string|max:255',
            'adresse_ligne2' => 'nullable|string|max:255',
            'code_postal' => 'required|string|max:20',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'est_defaut' => 'boolean'
        ]);

        if ($request->has('est_defaut')) {
            auth()->user()->adresses()->where('id', '!=', $adresse->id)->update(['est_defaut' => false]);
            $validated['est_defaut'] = true;
        }

        $adresse->update($validated);

        return redirect()->route('client.adresses.index')
            ->with('success', 'Adresse mise à jour avec succès');
    }

    public function destroy(Adresse $adresse)
    {
        $this->authorize('delete', $adresse);
        
        $adresse->delete();

        // Si c'était l'adresse par défaut, définir une autre comme défaut
        if ($adresse->est_defaut) {
            $premiere = auth()->user()->adresses()->first();
            if ($premiere) {
                $premiere->update(['est_defaut' => true]);
            }
        }

        return redirect()->route('client.adresses.index')
            ->with('success', 'Adresse supprimée avec succès');
    }

    public function setDefault(Adresse $adresse)
    {
        $this->authorize('update', $adresse);

        auth()->user()->adresses()->update(['est_defaut' => false]);
        $adresse->update(['est_defaut' => true]);

        return back()->with('success', 'Adresse par défaut mise à jour');
    }
}