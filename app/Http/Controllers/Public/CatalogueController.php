<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with('categorie')->where('est_active', true);

        // ===========================================
        // FILTRE PAR CATÉGORIE (la partie importante !)
        // ===========================================
        if ($request->has('categorie') && $request->categorie != '') {
            $categorieId = $request->categorie;
            
            // Récupérer tous les IDs de la catégorie et ses sous-catégories
            $ids = [$categorieId];
            $this->getChildrenIds($categorieId, $ids);
            
            // Filtrer les produits dans toutes ces catégories
            $query->whereIn('categorie_id', $ids);
        }

        // Filtre par prix
        if ($request->has('prix_min') && $request->prix_min != '') {
            $query->where('prix', '>=', $request->prix_min);
        }
        if ($request->has('prix_max') && $request->prix_max != '') {
            $query->where('prix', '<=', $request->prix_max);
        }

        // Filtre en stock
        if ($request->has('en_stock') && $request->en_stock) {
            $query->where('stock', '>', 0);
        }

        // Filtre en promotion
        if ($request->has('en_promo') && $request->en_promo) {
            $query->whereNotNull('prix_comparaison')
                  ->where('prix_comparaison', '>', 'prix');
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
            case 'popularite':
                $query->orderBy('vues', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $produits = $query->paginate(12);
        
        // Récupérer toutes les catégories avec leur nombre de produits
        $categories = Categorie::where('est_active', true)
            ->withCount('produits')
            ->orderBy('nom')
            ->get();

        return view('front.boutique.index', compact('produits', 'categories'));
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

    public function recherche(Request $request)
    {
        $query = $request->get('q');
        
        $produits = Produit::with('categorie')
            ->where('est_active', true)
            ->where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->paginate(12);

        $categoriesTrouvees = Categorie::where('est_active', true)
            ->where('nom', 'like', "%{$query}%")
            ->withCount('produits')
            ->get();

        $suggestions = Produit::where('est_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('front.recherche.index', compact('produits', 'query', 'categoriesTrouvees', 'suggestions'));
    }
}