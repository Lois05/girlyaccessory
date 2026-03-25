<?php
// app/Services/PanierService.php

namespace App\Services;

use App\Models\Panier;
use App\Models\ArticlePanier;
use App\Models\Variation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PanierService
{
    /**
     * Récupérer le panier complet avec une structure standardisée
     */
    public function getPanier()
    {
        $panier = $this->getOuCreerPanier();
        
        $items = [];
        $total = 0;

        foreach ($panier->articles as $article) {
            // S'assurer que la variation existe
            if (!$article->variation) {
                continue;
            }

            $prix = $article->prix_unitaire;
            $totalLigne = $prix * $article->quantite;
            $total += $totalLigne;

            // Structure STANDARDISÉE des items
            $items[$article->id] = [
                'id' => $article->id,
                'panier_id' => $article->panier_id,
                'variation_id' => $article->variation_id,
                'quantite' => $article->quantite,
                'prix_unitaire' => $prix,
                'total_ligne' => $totalLigne,
                'variation' => $article->variation,
                'produit' => $article->variation->produit,
                'nom' => $article->variation->produit->nom ?? 'Produit',
                'image' => $article->variation->produit->image ?? null,
                'sku' => $article->variation->produit->sku ?? '',
                'categorie' => $article->variation->produit->categorie->nom ?? 'Accessoire',
                'attributs' => $article->variation->valeursAttribut ?? collect()
            ];
        }

        return [
            'count' => $panier->articles->count(),
            'total' => $total,
            'items' => $items,
            'panier' => $panier
        ];
    }

    /**
     * Récupère ou crée un panier pour l'utilisateur
     */
    private function getOuCreerPanier()
    {
        $panier = Panier::with([
                'articles.variation.produit.categorie', 
                'articles.variation.valeursAttribut.attribut'
            ])
            ->where('utilisateur_id', Auth::id())
            ->where('statut', 'actif')
            ->first();

        if (!$panier) {
            $panier = Panier::create([
                'utilisateur_id' => Auth::id(),
                'statut' => 'actif'
            ]);
            
            // Recharger avec les relations
            $panier = Panier::with([
                    'articles.variation.produit.categorie', 
                    'articles.variation.valeursAttribut.attribut'
                ])
                ->find($panier->id);
        }

        return $panier;
    }

    /**
     * Obtenir le nombre d'articles
     */
    public function getCount()
    {
        $panier = $this->getPanier();
        return $panier['count'] ?? 0;
    }

    /**
     * Obtenir le total
     */
    public function getTotal()
    {
        $panier = $this->getPanier();
        return $panier['total'] ?? 0;
    }

    /**
     * Obtenir les items
     */
    public function getItems()
    {
        $panier = $this->getPanier();
        return $panier['items'] ?? [];
    }

    /**
     * Ajouter un article au panier
     */
    public function ajouter($variationId, $quantite = 1)
    {
        $panier = $this->getOuCreerPanier();
        
        // Vérifier si l'article existe déjà
        $articleExistant = ArticlePanier::where('panier_id', $panier->id)
            ->where('variation_id', $variationId)
            ->first();

        // Récupérer le prix
        $variation = Variation::with('produit')->findOrFail($variationId);
        $prix = $variation->prix ?? $variation->produit->prix ?? 0;

        if ($articleExistant) {
            // Mettre à jour la quantité
            $articleExistant->quantite += $quantite;
            $articleExistant->save();
        } else {
            // Créer le nouvel article
            ArticlePanier::create([
                'panier_id' => $panier->id,
                'variation_id' => $variationId,
                'quantite' => $quantite,
                'prix_unitaire' => $prix
            ]);
        }

        return true;
    }

    /**
     * Mettre à jour la quantité
     */
    public function mettreAJour($itemId, $quantite)
    {
        $article = ArticlePanier::findOrFail($itemId);
        
        // Vérifier que l'article appartient à l'utilisateur
        if ($article->panier->utilisateur_id !== Auth::id()) {
            throw new \Exception('Action non autorisée');
        }

        if ($quantite <= 0) {
            return $this->supprimer($itemId);
        }

        $article->quantite = $quantite;
        $article->save();

        return true;
    }

    /**
     * Supprimer un article
     */
    public function supprimer($itemId)
    {
        $article = ArticlePanier::findOrFail($itemId);
        
        if ($article->panier->utilisateur_id !== Auth::id()) {
            throw new \Exception('Action non autorisée');
        }

        $article->delete();
        
        // Si le panier est vide, on le supprime
        $panier = $article->panier;
        if ($panier->articles()->count() === 0) {
            $panier->delete();
        }

        return true;
    }

    /**
     * Vider le panier
     */
    public function vider()
    {
        $panier = Panier::where('utilisateur_id', Auth::id())
            ->where('statut', 'actif')
            ->first();

        if ($panier) {
            $panier->articles()->delete();
            $panier->delete();
            return true;
        }

        return false;
    }
}