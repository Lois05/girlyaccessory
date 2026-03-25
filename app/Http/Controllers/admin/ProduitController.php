<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Variation;
use App\Models\Attribut;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::with(['categorie', 'variations'])->get();
        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        $attributs = Attribut::with('valeurs')->get();
        return view('admin.produits.create', compact('categories', 'attributs'));
    }

    // ===========================================
    // GÉNÉRATEURS DE SLUG ET SKU
    // ===========================================

    /**
     * Génère un slug unique pour un produit.
     */
    private function genererSlugUnique($nom, $excludeId = null)
    {
        $slug = Str::slug($nom);
        $original = $slug;
        $i = 1;
        $query = Produit::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        while ($query->exists()) {
            $slug = $original . '-' . $i;
            $query = Produit::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            $i++;
        }
        return $slug;
    }

    /**
     * Génère un SKU unique pour un produit.
     */
    private function genererSkuProduit($categorieId, $nom)
    {
        $categorie = Categorie::find($categorieId);
        $prefix = strtoupper(substr($categorie->nom, 0, 3)); // ex: TOP, CHA, SAC
        $base = $prefix . '-' . date('Ymd') . '-' . substr(preg_replace('/[^a-zA-Z0-9]/', '', Str::upper($nom)), 0, 5);
        $sku = $base;
        $i = 1;
        while (Produit::where('sku', $sku)->exists()) {
            $sku = $base . '-' . $i;
            $i++;
        }
        return $sku;
    }

    /**
     * Génère un SKU unique pour une variation.
     */
    private function genererSkuVariation(Produit $produit, $index)
    {
        $base = $produit->sku . '-' . ($index + 1);
        $sku = $base;
        $i = 1;
        while (Variation::where('sku', $sku)->exists()) {
            $sku = $produit->sku . '-' . ($index + 1 + $i);
            $i++;
        }
        return $sku;
    }

    // ===========================================
    // CRUD
    // ===========================================

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|max:255',
                'categorie_id' => 'required|exists:categories,id',
                'description' => 'nullable',
                'prix' => 'required|numeric|min:0',
                'prix_comparaison' => 'nullable|numeric|min:0',
                'image' => 'required|image|max:10240',
                'est_active' => 'sometimes|boolean',
                'stock' => 'required|integer|min:0',
                // Variations optionnelles
                'variations' => 'nullable|array',
                'variations.*.attributs' => 'nullable|array',
                'variations.*.attributs.*' => 'exists:valeurs_attribut,id',
                'variations.*.image' => 'nullable|image|max:10240',
            ]);

            DB::beginTransaction();

            $sku = $this->genererSkuProduit($validated['categorie_id'], $validated['nom']);
            $slug = $this->genererSlugUnique($validated['nom']);

            $produit = Produit::create([
                'nom' => $validated['nom'],
                'sku' => $sku,
                'slug' => $slug,
                'categorie_id' => $validated['categorie_id'],
                'description' => $validated['description'],
                'prix' => $validated['prix'],
                'prix_comparaison' => $validated['prix_comparaison'] ?? null,
                'est_active' => $request->has('est_active'),
                'stock' => $validated['stock'],
            ]);

            // Upload image principale
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('produits', 'public');
                $produit->image = $path;
                $produit->save();
            }

            // Créer les variations si présentes
            if ($request->has('variations') && is_array($request->variations) && count($request->variations) > 0) {
                foreach ($request->variations as $index => $variationData) {
                    $skuVar = $this->genererSkuVariation($produit, $index);
                    $variation = Variation::create([
                        'produit_id' => $produit->id,
                        'sku' => $skuVar,
                    ]);

                    if (!empty($variationData['attributs'])) {
                        $variation->valeursAttribut()->sync($variationData['attributs']);
                    }

                    if (isset($variationData['image']) && $variationData['image'] instanceof UploadedFile) {
                        $path = $variationData['image']->store('variations', 'public');
                        $variation->image = $path;
                        $variation->save();
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit créé avec succès !');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création produit: ' . $e->getMessage(), $e->getTrace());
            return back()->with('error', 'Erreur : ' . $e->getMessage())->withInput();
        }
    }

    public function show(Produit $produit)
    {
        $produit->load(['categorie', 'variations.valeursAttribut.attribut']);
        return view('admin.produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        $attributs = Attribut::with('valeurs')->get();
        $produit->load('variations.valeursAttribut');
        return view('admin.produits.edit', compact('produit', 'categories', 'attributs'));
    }

    public function update(Request $request, Produit $produit)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|max:255',
                'categorie_id' => 'required|exists:categories,id',
                'description' => 'required',
                'prix' => 'required|numeric|min:0',
                'prix_comparaison' => 'nullable|numeric|min:0',
                'image' => 'nullable|image|max:2048',
                'est_active' => 'sometimes|boolean',
                'stock' => 'required|integer|min:0',
                'variations' => 'nullable|array', // variations optionnelles
                'variations.*.attributs' => 'nullable|array',
                'variations.*.attributs.*' => 'exists:valeurs_attribut,id',
                'variations.*.image' => 'nullable|image|max:2048',
            ]);

            DB::beginTransaction();

            // Générer un nouveau slug si le nom a changé
            $slug = $produit->slug;
            if ($validated['nom'] !== $produit->nom) {
                $slug = $this->genererSlugUnique($validated['nom'], $produit->id);
            }

            $produit->update([
                'nom' => $validated['nom'],
                'slug' => $slug,
                'categorie_id' => $validated['categorie_id'],
                'description' => $validated['description'],
                'prix' => $validated['prix'],
                'prix_comparaison' => $validated['prix_comparaison'] ?? null,
                'est_active' => $request->has('est_active'),
                'stock' => $validated['stock'],
            ]);

            // Upload nouvelle image principale
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('produits', 'public');
                $produit->image = $path;
                $produit->save();
            }

            // Gestion des variations
            $existingVariationIds = $produit->variations->pluck('id')->toArray();
            $updatedVariationIds = [];

            if ($request->has('variations') && is_array($request->variations) && count($request->variations) > 0) {
                foreach ($request->variations as $index => $variationData) {
                    if (isset($variationData['id'])) {
                        $variation = Variation::find($variationData['id']);
                        if ($variation && $variation->produit_id == $produit->id) {
                            if (isset($variationData['attributs'])) {
                                $variation->valeursAttribut()->sync($variationData['attributs']);
                            }
                            if (isset($variationData['image']) && $variationData['image'] instanceof UploadedFile) {
                                $path = $variationData['image']->store('variations', 'public');
                                $variation->image = $path;
                                $variation->save();
                            }
                            $updatedVariationIds[] = $variation->id;
                        }
                    } else {
                        $sku = $this->genererSkuVariation($produit, $index);
                        $variation = Variation::create([
                            'produit_id' => $produit->id,
                            'sku' => $sku,
                        ]);
                        if (!empty($variationData['attributs'])) {
                            $variation->valeursAttribut()->sync($variationData['attributs']);
                        }
                        if (isset($variationData['image']) && $variationData['image'] instanceof UploadedFile) {
                            $path = $variationData['image']->store('variations', 'public');
                            $variation->image = $path;
                            $variation->save();
                        }
                        $updatedVariationIds[] = $variation->id;
                    }
                }
            }

            // Supprimer les variations absentes
            $toDelete = array_diff($existingVariationIds, $updatedVariationIds);
            if (!empty($toDelete)) {
                Variation::whereIn('id', $toDelete)->delete();
            }

            DB::commit();

            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit mis à jour avec succès !');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Produit $produit)
    {
        try {
            DB::beginTransaction();
            $produit->variations()->delete();
            $produit->delete();
            DB::commit();
            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit supprimé !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}
