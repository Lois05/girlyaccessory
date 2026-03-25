<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\ArticleBlog;
use App\Models\Avis;
use Illuminate\Support\Facades\DB;

class AccueilController extends Controller
{
    public function index()
    {
        // Récupérer les catégories principales actives
$categories = Categorie::whereNull('categorie_parent_id')
    ->where('est_active', true)
    ->orderBy('ordre')
    ->get()
    ->map(function ($categorie) {
        // Compter tous les produits de cette catégorie et de ses sous-catégories
        $categorie->total_produits = $this->countTotalProduits($categorie->id);
        return $categorie;
    })
    ->filter(function ($categorie) {
        // Garder uniquement celles qui ont des produits
        return $categorie->total_produits > 0;
    })
    ->take(4); // Prendre les 4 premières (dans l'ordre défini)

        // Récupérer les derniers produits (nouveautés)
        $nouveautes = Produit::with('categorie')
            ->where('est_active', true)
            ->latest()
            ->take(8)
            ->get();

        // Récupérer les produits mis en avant (meilleures ventes simulées)
        $meilleuresVentes = Produit::with('categorie')
            ->where('est_active', true)
            ->inRandomOrder()
            ->take(8)
            ->get();

        // Récupérer les derniers articles de blog
        $articles = ArticleBlog::where('est_publie', true)
            ->latest()
            ->take(3)
            ->get();

        // Récupérer les avis approuvés
        $avis = Avis::with('utilisateur')
            ->where('est_approuve', true)
            ->latest()
            ->take(6)
            ->get();

        // Statistiques pour la hero section
        $totalClients = \App\Models\User::where('est_admin', false)->count();
        $totalProduits = Produit::where('est_active', true)->count();
        $noteMoyenne = Avis::where('est_approuve', true)->avg('note') ?? 4.8;

        return view('front.accueil.index', compact(
            'categories',
            'nouveautes',
            'meilleuresVentes',
            'articles',
            'avis',
            'totalClients',
            'totalProduits',
            'noteMoyenne'
        ));
    }

    /**
     * Compter tous les produits d'une catégorie et de ses sous-catégories
     */
    private function countTotalProduits($categorieId)
    {
        // Récupérer tous les IDs des sous-catégories
        $ids = [$categorieId];
        $this->getChildrenIds($categorieId, $ids);

        // Compter les produits actifs dans toutes ces catégories
        return Produit::where('est_active', true)
            ->whereIn('categorie_id', $ids)
            ->count();
    }

    /**
     * Récupérer récursivement tous les IDs des sous-catégories
     */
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
