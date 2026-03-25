<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::with('parent')
            ->orderBy('ordre')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $categories = Categorie::whereNull('categorie_parent_id')->get();
        return view('admin.categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:categories',
            'description' => 'nullable|string',
            'categorie_parent_id' => 'nullable|exists:categories,id',
            'est_active' => 'boolean',
            'ordre' => 'integer'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nom']);
        }

        $validated['est_active'] = $request->has('est_active');

        Categorie::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès');
    }

    public function show(Categorie $categorie)
    {
        return view('admin.categories.show', compact('categorie'));
    }
public function edit(Categorie $categorie)
{
    $categories = Categorie::whereNull('categorie_parent_id')
        ->where('id', '!=', $categorie->id)
        ->get();

    // Vérifie que $categorie existe bien
    return view('admin.categories.edit', compact('categorie', 'categories'));
}

    public function update(Request $request, Categorie $categorie)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:categories,slug,' . $categorie->id,
            'description' => 'nullable|string',
            'categorie_parent_id' => 'nullable|exists:categories,id',
            'est_active' => 'boolean',
            'ordre' => 'integer'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nom']);
        }

        $validated['est_active'] = $request->has('est_active');

        $categorie->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->produits()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une catégorie qui contient des produits');
        }

        $categorie->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès');
    }
}
