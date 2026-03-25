<?php
// app/Http/Controllers/Public/ProduitController.php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Avis;
use App\Models\Variation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProduitController extends Controller
{
    /**
     * Afficher les détails d'un produit
     */
    public function show($slug)
    {
        $produit = Produit::with([
            'categorie',
            'images',
            'variations' => function($query) {
                $query->with('valeursAttribut.attribut');
            }
        ])
        ->where('slug', $slug)
        ->where('est_active', true)
        ->firstOrFail();

        if ($produit->variations->count() == 0) {
            $this->creerVariationParDefaut($produit);
            $produit->load('variations.valeursAttribut.attribut');
        }

        $similaires = Produit::with(['categorie', 'images'])
            ->where('categorie_id', $produit->categorie_id)
            ->where('id', '!=', $produit->id)
            ->where('est_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        $avis = Avis::with('utilisateur')
            ->where('produit_id', $produit->id)
            ->where('est_approuve', true)
            ->latest()
            ->get();

        $noteMoyenne = $avis->avg('note') ?? 0;
        $repartitionNotes = [
            5 => $avis->where('note', 5)->count(),
            4 => $avis->where('note', 4)->count(),
            3 => $avis->where('note', 3)->count(),
            2 => $avis->where('note', 2)->count(),
            1 => $avis->where('note', 1)->count(),
        ];

        return view('front.produit.show', compact(
            'produit', 'similaires', 'avis', 'noteMoyenne', 'repartitionNotes'
        ));
    }

    /**
     * Aperçu rapide du produit (AJAX)
     */
    public function quickView($id)
    {
        try {
            Log::info('🔍 Quick view appelé pour produit ID: ' . $id);
            $produit = Produit::with([
                'categorie',
                'images',
                'variations' => function($query) {
                    $query->with('valeursAttribut.attribut');
                }
            ])
            ->where('id', $id)
            ->where('est_active', true)
            ->first();

            if (!$produit) {
                Log::error('❌ Produit non trouvé pour ID: ' . $id);
                return response()->json(['error' => 'Produit non trouvé'], 404);
            }

            if ($produit->variations->count() == 0) {
                $this->creerVariationParDefaut($produit);
                $produit->load('variations.valeursAttribut.attribut');
            }

            Log::info('✅ Produit trouvé: ' . $produit->nom);
            return view('front.produit.quick-view', compact('produit'))->render();

        } catch (\Exception $e) {
            Log::error('❌ Erreur quick view: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du chargement du produit', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Vérifier les variations d'un produit (AJAX)
     */
    public function checkVariations($id)
    {
        try {
            Log::info('🔍 Check variations pour produit ID: ' . $id);
            $produit = Produit::with(['variations' => function($query) {
                $query->with('valeursAttribut.attribut');
            }])->find($id);

            if (!$produit) {
                Log::error('❌ Produit non trouvé pour ID: ' . $id);
                return response()->json(['success' => false, 'message' => 'Produit non trouvé'], 404);
            }

            if ($produit->variations->count() == 0) {
                $variation = $this->creerVariationParDefaut($produit);
                $variations = collect([$variation]);
            } else {
                $variations = $produit->variations;
            }

            Log::info('✅ ' . $variations->count() . ' variations trouvées');
            return response()->json([
                'success' => true,
                'has_variations' => $variations->count() > 0,
                'needs_selection' => $variations->count() > 1,
                'variations' => $variations->map(function($v) {
                    return [
                        'id' => $v->id,
                        'sku' => $v->sku,
                        'prix' => $v->prix,
                        'stock' => $v->stock,
                        'attributs' => $v->valeursAttribut->map(function($va) {
                            return [
                                'attribut' => $va->attribut->nom ?? null,
                                'valeur' => $va->valeur
                            ];
                        })
                    ];
                }),
                'default_variation' => $variations->first(),
                'product_name' => $produit->nom,
                'product_image' => $produit->image ? asset('storage/'.$produit->image) : null
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur check variations: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Créer une variation par défaut pour un produit
     */
    private function creerVariationParDefaut($produit)
    {
        return Variation::firstOrCreate(
            [
                'produit_id' => $produit->id,
                'sku' => $produit->sku . '-DEFAULT'
            ],
            [
                'prix' => $produit->prix,
                'stock' => $produit->stock ?? 100,
            ]
        );
    }

    /**
     * Ajouter un avis sur le produit (formulaire classique)
     */
    public function addReview(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:10|max:1000'
        ]);

        $produit = Produit::findOrFail($id);

        $avis = new Avis();
        $avis->utilisateur_id = auth()->user()->id;
        $avis->produit_id = $produit->id;
        $avis->note = $request->note;
        $avis->commentaire = $request->commentaire;
        $avis->est_approuve = false;
        $avis->save();

        return back()->with('success', 'Votre avis a été soumis et sera publié après validation.');
    }

    /**
     * Obtenir les avis du produit (AJAX pour chargement infini)
     */
    public function getReviews($id, Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = 5;

        $avis = Avis::with('utilisateur')
            ->where('produit_id', $id)
            ->where('est_approuve', true)
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'items' => $avis->items(),
            'hasMore' => $avis->hasMorePages(),
            'nextPage' => $avis->currentPage() + 1
        ]);
    }

    /**
     * Vérifier si l'utilisateur peut ajouter un avis (AJAX)
     */
    public function canReview($id)
    {
        if (!auth()->check()) {
            return response()->json(['can_review' => false, 'message' => 'Connectez-vous pour donner votre avis']);
        }

        $produit = Produit::findOrFail($id);
        $user = Auth::user();

        $aAchete = $user->commandes()
            ->where('statut_paiement', 'payé')
            ->whereHas('articles.variation.produit', function($q) use ($id) {
                $q->where('id', $id);
            })
            ->exists();

        $dejaAvis = Avis::where('utilisateur_id', $user->id)
            ->where('produit_id', $id)
            ->exists();

        return response()->json([
            'can_review' => $aAchete && !$dejaAvis,
            'has_purchased' => $aAchete,
            'already_reviewed' => $dejaAvis,
            'message' => !$aAchete ? 'Vous devez acheter ce produit pour donner un avis' :
                        ($dejaAvis ? 'Vous avez déjà donné votre avis' : '')
        ]);
    }
}
