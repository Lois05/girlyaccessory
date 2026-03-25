<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribut;
use Illuminate\Http\Request;

class AttributController extends Controller
{
    public function index()
    {
        $attributs = Attribut::with('valeurs')->get();
        return view('admin.attributs.index', compact('attributs'));
    }

    public function create()
    {
        return view('admin.attributs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:texte,nombre,selection,couleur'
        ]);

        Attribut::create($validated);

        return redirect()->route('admin.attributs.index')
            ->with('success', 'Attribut créé avec succès');
    }

    public function show(Attribut $attribut)
    {
        return view('admin.attributs.show', compact('attribut'));
    }

    public function edit(Attribut $attribut)
    {
        return view('admin.attributs.edit', compact('attribut'));
    }

    public function update(Request $request, Attribut $attribut)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:texte,nombre,selection,couleur'
        ]);

        $attribut->update($validated);

        return redirect()->route('admin.attributs.index')
            ->with('success', 'Attribut mis à jour avec succès');
    }

    public function destroy(Attribut $attribut)
    {
        $attribut->delete();
        return redirect()->route('admin.attributs.index')
            ->with('success', 'Attribut supprimé avec succès');
    }
}
