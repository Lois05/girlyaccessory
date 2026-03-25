<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FavoriController extends Controller
{
    public function index()
    {
        $favoris = auth()->user()
            ->favoris()
            ->with('produit.categorie')
            ->paginate(12);

        return view('front.compte.favoris.index', compact('favoris'));
    }

    public function ajouter(Produit $produit)
    {
        try {
            $favori = auth()->user()->favoris()->firstOrCreate([
                'produit_id' => $produit->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté aux favoris',
                'count' => auth()->user()->favoris()->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur ajout favori: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout aux favoris'
            ], 500);
        }
    }

    public function supprimer(Produit $produit)
    {
        try {
            auth()->user()->favoris()
                ->where('produit_id', $produit->id)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produit retiré des favoris',
                'count' => auth()->user()->favoris()->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait des favoris'
            ], 500);
        }
    }

    public function check(Produit $produit)
{
    $exists = auth()->user()->favoris()
        ->where('produit_id', $produit->id)
        ->exists();

    return response()->json([
        'exists' => $exists
    ]);
}
}