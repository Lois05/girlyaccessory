<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index()
    {
        $avis = Avis::with(['utilisateur', 'produit'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalAvis = Avis::count();
        $avisApprouves = Avis::where('est_approuve', true)->count();
        $avisEnAttente = Avis::where('est_approuve', false)->count();
        $noteMoyenne = Avis::avg('note');

        return view('admin.avis.index', compact('avis', 'totalAvis', 'avisApprouves', 'avisEnAttente', 'noteMoyenne'));
    }

    public function create()
    {
        $clients = User::where('est_admin', false)->get();
        $produits = Produit::all();
        return view('admin.avis.create', compact('clients', 'produits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
            'produit_id' => 'required|exists:produits,id',
            'note' => 'required|integer|min:1|max:5',
            'titre' => 'nullable|string|max:255',
            'commentaire' => 'required|string',
            'est_approuve' => 'boolean'
        ]);

        $validated['est_approuve'] = $request->has('est_approuve');

        Avis::create($validated);

        return redirect()->route('admin.avis.index')
            ->with('success', 'Avis créé avec succès');
    }

    public function show(Avis $avi)
    {
        $avi->load('utilisateur', 'produit');
        return view('admin.avis.show', compact('avi'));
    }

    public function edit(Avis $avi)
    {
        return view('admin.avis.edit', compact('avi'));
    }

    public function update(Request $request, Avis $avi)
    {
        $validated = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'titre' => 'nullable|string|max:255',
            'commentaire' => 'required|string',
            'est_approuve' => 'boolean'
        ]);

        $validated['est_approuve'] = $request->has('est_approuve');

        $avi->update($validated);

        return redirect()->route('admin.avis.show', $avi->id)
            ->with('success', 'Avis mis à jour avec succès');
    }

    public function destroy(Avis $avi)
    {
        $avi->delete();
        return redirect()->route('admin.avis.index')
            ->with('success', 'Avis supprimé avec succès');
    }

    public function approuver(Avis $avi)
    {
        $avi->update(['est_approuve' => true]);
        return back()->with('success', 'Avis approuvé avec succès');
    }

    public function rejeter(Avis $avi)
    {
        $avi->update(['est_approuve' => false]);
        return back()->with('success', 'Avis rejeté');
    }
}
