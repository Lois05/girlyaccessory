<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribut;
use App\Models\ValeurAttribut;
use Illuminate\Http\Request;

class ValeurAttributController extends Controller
{
    public function index(Attribut $attribut)
    {
        $valeurs = $attribut->valeurs()->orderBy('ordre')->get();
        return view('admin.valeurs_attribut.index', compact('attribut', 'valeurs'));
    }

    public function create(Attribut $attribut)
    {
        return view('admin.valeurs_attribut.create', compact('attribut'));
    }

    public function store(Request $request, Attribut $attribut)
    {
        $validated = $request->validate([
            'valeur' => 'required|string|max:255',
            'code_couleur' => 'nullable|string|max:7',
            'ordre' => 'integer'
        ]);

        $validated['attribut_id'] = $attribut->id;
        ValeurAttribut::create($validated);

        return redirect()->route('admin.valeurs-attribut.index', $attribut->id)
            ->with('success', 'Valeur ajoutée avec succès');
    }

    public function show(Attribut $attribut, ValeurAttribut $valeur)
    {
        return view('admin.valeurs_attribut.show', compact('attribut', 'valeur'));
    }

    public function edit(Attribut $attribut, ValeurAttribut $valeur)
    {
        return view('admin.valeurs_attribut.edit', compact('attribut', 'valeur'));
    }

    public function update(Request $request, Attribut $attribut, ValeurAttribut $valeur)
    {
        $validated = $request->validate([
            'valeur' => 'required|string|max:255',
            'code_couleur' => 'nullable|string|max:7',
            'ordre' => 'integer'
        ]);

        $valeur->update($validated);

        return redirect()->route('admin.valeurs-attribut.index', $attribut->id)
            ->with('success', 'Valeur mise à jour avec succès');
    }

    public function destroy(Attribut $attribut, ValeurAttribut $valeur)
    {
        $valeur->delete();
        return redirect()->route('admin.valeurs-attribut.index', $attribut->id)
            ->with('success', 'Valeur supprimée avec succès');
    }
}
