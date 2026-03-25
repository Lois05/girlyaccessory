<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function show($slug, Request $request)
    {
        $categorie = Categorie::where('slug', $slug)
            ->where('est_active', true)
            ->firstOrFail();

        // Récupérer toutes les sous-catégories
        $sousCategories = Categorie::where('categorie_parent_id', $categorie->id)
            ->where('est_active', true)
            ->withCount('produits')
            ->get();

        // Déterminer quelle sous-catégorie est sélectionnée
        $selectedSousCategorieId = $request->get('sous_categorie');
        
        // Construire la requête des produits
        $query = Produit::with('categorie')->where('est_active', true);

        if ($selectedSousCategorieId) {
            // Si une sous-catégorie est sélectionnée
            $query->where('categorie_id', $selectedSousCategorieId);
            $selectedSousCategorie = Categorie::find($selectedSousCategorieId);
        } else {
            // Sinon, prendre tous les produits de la catégorie et ses sous-catégories
            $ids = [$categorie->id];
            $this->getChildrenIds($categorie->id, $ids);
            $query->whereIn('categorie_id', $ids);
        }

        // Tri
        $tri = $request->get('tri', 'nouveaute');
        switch ($tri) {
            case 'prix_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'nom_asc':
                $query->orderBy('nom', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $produits = $query->paginate(12);

        return view('front.categorie.show', compact(
            'categorie', 
            'produits', 
            'sousCategories',
            'selectedSousCategorieId'
        ));
    }

    private function getChildrenIds($parentId, &$ids)
    {
        $enfants = Categorie::where('categorie_parent_id', $parentId)
            ->where('est_active', true)
            ->pluck('id');
        
        foreach ($enfants as $enfantId) {
            $ids[] = $enfantId;
            $this->getChildrenIds($enfantId, $ids);
        }
    }
}