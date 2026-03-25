<?php


namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommandeController extends Controller
{
    /**
     * Afficher la liste des commandes de l'utilisateur
     */
    public function index()
    {
        $commandes = Auth::user()
            ->commandes()
            ->with(['articles.variation.produit'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('front.compte.commandes.index', compact('commandes'));
    }

    /**
     * Afficher les détails d'une commande spécifique
     */
    public function show($id)
    {
        // Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            abort(401, 'Vous devez être connecté pour voir cette page.');
        }

        $commande = Auth::user()
            ->commandes()
            ->with([
                'articles.variation.produit',
                'articles.variation.valeursAttribut.attribut',
                'adresseLivraison',
                'paiements'
            ])
            ->findOrFail($id);

        return view('front.compte.commandes.show', compact('commande'));
    }

    /**
     * Annuler une commande (si elle est encore annulable)
     */
    public function annuler(Request $request, Commande $commande)
    {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->utilisateur_id !== Auth::id()) {
            return back()->with('error', 'Action non autorisée.');
        }

        // Vérifier que la commande peut être annulée
        $statutsAnnulables = ['en_attente', 'en_cours'];

        if (!in_array($commande->statut, $statutsAnnulables)) {
            return back()->with('error', 'Cette commande ne peut plus être annulée.');
        }

        try {
            DB::beginTransaction();

            // Mettre à jour le statut de la commande
            $commande->update([
                'statut' => 'annulée',
                'statut_paiement' => 'échoué'
            ]);

            // Essayer de remettre en stock (si possible, mais on ignore les erreurs)
            try {
                foreach ($commande->articles as $article) {
                    if ($article->variation && isset($article->variation->stock)) {
                        $article->variation->increment('stock', $article->quantite);
                    }
                }
            } catch (\Exception $e) {
                // On ignore l'erreur de stock pour ne pas bloquer l'annulation
                Log::warning('Erreur remise en stock: ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->back()->with('success', 'Votre commande a été annulée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Log l'erreur pour debug
            Log::error('Erreur annulation commande: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'annulation.');
        }
    }

    /**
     * Supprimer définitivement une commande de l'historique
     */
    public function destroy(Commande $commande)
    {
        // Vérifier que la commande appartient à l'utilisateur
        if ($commande->utilisateur_id !== Auth::id()) {
            return back()->with('error', 'Action non autorisée.');
        }

        // Vérifier que la commande peut être supprimée (uniquement si annulée ou livrée)
        if (!in_array($commande->statut, ['annulée', 'livrée'])) {
            return back()->with('error', 'Seules les commandes annulées ou livrées peuvent être supprimées.');
        }

        try {
            DB::beginTransaction();

            // Supprimer les articles liés
            $commande->articles()->delete();

            // Supprimer les paiements liés
            $commande->paiements()->delete();

            // Supprimer la commande
            $commande->delete();

            DB::commit();

            return redirect()->route('client.commandes.index')
                ->with('success', 'Commande supprimée de votre historique.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression commande: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}
