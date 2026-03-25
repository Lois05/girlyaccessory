<?php
// app/Http/Controllers/PanierController.php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Variation;
use App\Services\PanierService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PanierController extends Controller
{
    protected $panierService;

    public function __construct(PanierService $panierService)
    {
        $this->panierService = $panierService;
    }

    /**
     * Afficher le panier
     */
    public function index()
    {
        $panierData = $this->panierService->getPanier();

        return view('front.panier.index', [
            'items' => $panierData['items'] ?? [],
            'total' => $panierData['total'] ?? 0,
            'count' => $panierData['count'] ?? 0
        ]);
    }

    /**
     * Ajouter un produit au panier (intelligent)
     */
 public function ajouter(Request $request, Produit $produit)
{
    try {
        $request->validate([
            'quantite' => 'required|integer|min:1',
            'variation_id' => 'nullable|exists:variations,id',
        ]);

        $quantite = $request->quantite;
        $variationId = $request->variation_id;

        // Si une variation est spécifiée, on l'utilise
        if ($variationId) {
            $variation = Variation::find($variationId);
        } else {
            // Sinon, on cherche une variation avec stock > 0
            $variation = $produit->variations()
                ->where('stock', '>', 0)
                ->first();

            // Si aucune variation n'a de stock, on crée une variation par défaut
            if (!$variation) {
                $variation = $this->creerVariationParDefaut($produit);
            }
        }

        if (!$variation) {
            throw new \Exception('Ce produit n\'a pas de variation disponible');
        }

        // Vérifier le stock
        if ($variation->stock < $quantite) {
            return response()->json([
                'success' => false,
                'message' => 'Stock insuffisant. Il ne reste que ' . $variation->stock . ' article(s).'
            ], 400);
        }

        // Ajouter au panier
        $this->panierService->ajouter($variation->id, $quantite);

        // Réponse
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Produit ajouté au panier',
                'count' => $this->panierService->getCount(),
                'total' => $this->panierService->getTotal()
            ]);
        }

        return redirect()->route('panier.index')->with('success', 'Produit ajouté au panier');

    } catch (\Exception $e) {
        \Log::error('Erreur ajout panier: ' . $e->getMessage(), ['product_id' => $produit->id]);
        $error = '❌ ' . $e->getMessage();
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => $error], 500);
        }
        return back()->with('error', $error);
    }
}

    /**
     * Vérifier si un produit a des variations
     */
    public function checkVariations(Produit $produit)
    {
        $variations = $produit->variations()->with('valeursAttribut.attribut')->get();

        return response()->json([
            'has_variations' => $variations->count() > 0,
            'variations' => $variations,
            'default_variation' => $variations->first(),
            'needs_selection' => $variations->count() > 1
        ]);
    }

    /**
     * Modifier la quantité d'un article
     */
    public function modifier(Request $request, $itemId)
    {
        try {
            $request->validate(['quantite' => 'required|integer|min:0']);

            if ($request->quantite == 0) {
                return $this->supprimer($request, $itemId);
            }

            $this->panierService->mettreAJour($itemId, $request->quantite);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Panier mis à jour',
                    'count' => $this->panierService->getCount(),
                    'total' => $this->panierService->getTotal(),
                    'item_total' => $this->getItemTotal($itemId)
                ]);
            }

            return redirect()->route('panier.index')->with('success', 'Panier mis à jour');

        } catch (\Exception $e) {
            Log::error('Erreur modification panier: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un article
     */
    public function supprimer(Request $request, $itemId)
    {
        try {
            $this->panierService->supprimer($itemId);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Article retiré',
                    'count' => $this->panierService->getCount(),
                    'total' => $this->panierService->getTotal()
                ]);
            }

            return redirect()->route('panier.index')->with('success', 'Article retiré');

        } catch (\Exception $e) {
            Log::error('Erreur suppression: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vider le panier
     */
    public function vider(Request $request)
    {
        try {
            $this->panierService->vider();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Panier vidé',
                    'count' => 0,
                    'total' => 0
                ]);
            }

            return redirect()->route('panier.index')->with('success', 'Panier vidé');

        } catch (\Exception $e) {
            Log::error('Erreur vidage panier: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir le nombre d'articles
     */
    public function getCount()
    {
        return response()->json(['count' => $this->panierService->getCount()]);
    }

    /**
     * Obtenir le contenu du panier (AJAX)
     */
    public function getContenu()
    {
        return response()->json([
            'items' => $this->panierService->getItems(),
            'total' => $this->panierService->getTotal(),
            'count' => $this->panierService->getCount(),
            'html' => $this->getCartPreview()
        ]);
    }

    /**
     * Créer une variation par défaut pour un produit sans variation
     */
 private function creerVariationParDefaut(Produit $produit)
{
    $defaultStock = $produit->stock > 0 ? $produit->stock : 100;

    $variation = Variation::firstOrNew([
        'produit_id' => $produit->id,
        'sku' => $produit->sku . '-DEFAULT'
    ]);

    if (!$variation->exists) {
        $variation->fill([
            'prix' => $produit->prix,
            'stock' => $defaultStock,
            'est_active' => true
        ])->save();
    } elseif ($variation->stock == 0) {
        $variation->update(['stock' => $defaultStock]);
    }

    return $variation;
}

    /**
     * Obtenir le total d'un item spécifique
     */
    private function getItemTotal($itemId)
    {
        $panier = $this->panierService->getPanier();
        foreach ($panier['items'] as $id => $item) {
            if ($id == $itemId) {
                return $item['prix_unitaire'] * $item['quantite'];
            }
        }
        return 0;
    }

    /**
     * Générer un aperçu HTML du panier pour AJAX
     */
    private function getCartPreview()
    {
        $panier = $this->panierService->getPanier();

        if ($panier['count'] == 0) {
            return '<div class="text-center p-4">Votre panier est vide</div>';
        }

        $html = '<div class="cart-preview">';
        foreach ($panier['items'] as $item) {
            $html .= '<div class="cart-item d-flex align-items-center gap-3 p-3 border-bottom">';
            $html .= '<img src="' . asset('storage/' . ($item['produit']->image ?? '')) . '" width="50" height="50" style="object-fit: cover; border-radius: 10px;">';
            $html .= '<div class="flex-grow-1">';
            $html .= '<h6 class="mb-1">' . $item['produit']->nom . '</h6>';
            $html .= '<small class="text-muted">Qté: ' . $item['quantite'] . '</small>';
            $html .= '</div>';
            $html .= '<div class="fw-bold">' . number_format($item['prix_unitaire'] * $item['quantite'], 0, ',', ' ') . ' FCFA</div>';
            $html .= '</div>';
        }
        $html .= '<div class="p-3 d-flex justify-content-between fw-bold">';
        $html .= '<span>Total:</span>';
        $html .= '<span>' . number_format($panier['total'], 0, ',', ' ') . ' FCFA</span>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
