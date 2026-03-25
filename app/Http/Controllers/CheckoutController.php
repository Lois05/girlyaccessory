<?php
// app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Adresse;
use App\Models\ArticleCommande;
use App\Models\Paiement;
use App\Services\PanierService;
use App\Notifications\NouvelleCommande;
use App\Models\User;
use App\Models\LogActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class CheckoutController extends Controller
{
    protected $panierService;

    public function __construct(PanierService $panierService)
    {
        $this->panierService = $panierService;
    }

    /**
     * Page de connexion/inscription avant checkout
     */
    public function connexion()
    {
        if (Auth::check()) {
            return redirect()->route('checkout.livraison');
        }

        return view('front.checkout.connexion');
    }

    /**
     * Page de sélection de l'adresse de livraison
     */
 public function livraison()
{
    $panier = $this->panierService->getPanier();

    if ($panier['count'] == 0) {
        return redirect()->route('panier.index')
            ->with('error', 'Votre panier est vide');
    }

    $adresses = Auth::user()->adresses;
    $adresseParDefaut = $adresses->where('est_defaut', true)->first();

    $sousTotal = $panier['total']; // ← Ajoutez cette ligne

    return view('front.checkout.livraison', compact('adresses', 'adresseParDefaut', 'sousTotal'));
}

    /**
     * Enregistrer l'adresse de livraison choisie
     */
    public function storeLivraison(Request $request)
    {
        $panier = $this->panierService->getPanier();

        if ($panier['count'] == 0) {
            return redirect()->route('panier.index')
                ->with('error', 'Votre panier est vide');
        }

        $validated = $request->validate([
            'adresse_id' => 'required|exists:adresses,id',
        ]);

        $adresse = Adresse::find($validated['adresse_id']);
        $fraisLivraison = $this->calculerFraisLivraison($adresse->ville);

        session([
            'checkout.adresse_id' => $validated['adresse_id'],
            'checkout.frais_livraison' => $fraisLivraison
        ]);

        return redirect()->route('checkout.paiement');
    }

    /**
     * Page de paiement
     */
    public function paiement()
    {
        $panier = $this->panierService->getPanier();

        if ($panier['count'] == 0) {
            return redirect()->route('panier.index')
                ->with('error', 'Votre panier est vide');
        }

        if (!session('checkout.adresse_id')) {
            return redirect()->route('checkout.livraison');
        }

        $adresse = Adresse::find(session('checkout.adresse_id'));
        $fraisLivraison = session('checkout.frais_livraison', 2500);
        $total = $panier['total'] + $fraisLivraison;

        return view('front.checkout.paiement', compact('adresse', 'panier', 'fraisLivraison', 'total'));
    }

    /**
     * Traitement du paiement et création de la commande
     */
    public function processPaiement(Request $request)
    {
        Log::info('🚀 DÉBUT processPaiement');

        $panier = $this->panierService->getPanier();

        if ($panier['count'] == 0) {
            return redirect()->route('panier.index')
                ->with('error', 'Votre panier est vide');
        }

        $adresseId = session('checkout.adresse_id');

        if (!$adresseId) {
            return redirect()->route('checkout.livraison');
        }

        $validated = $request->validate([
            'mode_paiement' => 'required|in:whatsapp,orange_money,mtn_money',
        ]);

        try {
            DB::beginTransaction();

            $fraisLivraison = session('checkout.frais_livraison', 2500);
            $total = $panier['total'] + $fraisLivraison;

            $numeroCommande = 'CMD-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $commande = Commande::create([
                'utilisateur_id' => Auth::user()->id,
                'numero_commande' => $numeroCommande,
                'adresse_livraison_id' => $adresseId,
                'adresse_facturation_id' => null,
                'sous_total' => $panier['total'],
                'taxe' => 0, // Pas de taxe
                'frais_livraison' => $fraisLivraison,
                'total' => $total,
                'statut' => 'en_attente',
                'statut_paiement' => 'en_attente',
                'notes' => 'Paiement via WhatsApp - ' . now()->format('d/m/Y H:i'),
            ]);

            Log::info('✅ Commande créée', ['id' => $commande->id]);

            // Création des articles
            foreach ($panier['items'] as $item) {
                if (!isset($item['variation_id']) || !$item['variation_id']) {
                    continue;
                }

                ArticleCommande::create([
                    'commande_id' => $commande->id,
                    'variation_id' => $item['variation_id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'total_ligne' => $item['prix_unitaire'] * $item['quantite']
                ]);
            }

            // Création du paiement
            Paiement::create([
                'commande_id' => $commande->id,
                'methode' => $validated['mode_paiement'],
                'transaction_id' => 'WHATSAPP-' . Str::random(10),
                'montant' => $commande->total,
                'statut' => 'en_attente',
            ]);

            DB::commit();

            // Notification à l'admin
            $admin = User::where('est_admin', true)->first();
            if ($admin) {
                $admin->notify(new NouvelleCommande($commande));
            }

            // Journal d'activité
            LogActivite::create([
                'type' => 'commande',
                'reference_id' => $commande->id,
                'message' => "Nouvelle commande #{$commande->numero_commande} de {$commande->utilisateur->prenom}",
                'details' => [
                    'montant' => $commande->total,
                    'client' => $commande->utilisateur->email
                ]
            ]);

            // Vider le panier
            $this->panierService->vider();
            session()->forget('checkout');

            // Redirection
            if (!Route::has('checkout.whatsapp-redirect')) {
                throw new \Exception('La route checkout.whatsapp-redirect n\'existe pas');
            }

            $redirectUrl = route('checkout.whatsapp-redirect', ['commande' => $commande->id]);
            Log::info('URL de redirection', ['url' => $redirectUrl]);

            return redirect()->away($redirectUrl);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ ERREUR: ' . $e->getMessage());

            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Page de confirmation après commande
     */
    public function confirmation($id)
    {
        $commande = Commande::with(['articles.variation.produit', 'articles.variation.valeursAttribut', 'adresseLivraison'])
            ->where('utilisateur_id', Auth::user()?->id)
            ->findOrFail($id);

        return view('front.checkout.confirmation', compact('commande'));
    }

    /**
     * Générer le message WhatsApp
     */
    private function genererMessageWhatsApp($commande)
    {
        $message = "🛍 *NOUVELLE COMMANDE* 🛍\n\n";
        $message .= "📌 *Numéro* : " . $commande->numero_commande . "\n";
        $message .= "👤 *Client* : " . $commande->utilisateur->prenom . " " . $commande->utilisateur->nom . "\n";
        $message .= "📧 *Email* : " . $commande->utilisateur->email . "\n";
        $message .= "📞 *Tél* : " . $commande->utilisateur->telephone . "\n\n";

        $message .= "📦 *ARTICLES COMMANDÉS* 📦\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n";

        foreach ($commande->articles as $article) {
            $produitNom = $article->variation->produit->nom ?? 'Produit';
            $message .= "• " . $produitNom;

            if ($article->variation && $article->variation->valeursAttribut->count() > 0) {
                $variations = [];
                foreach ($article->variation->valeursAttribut as $valeur) {
                    $variations[] = $valeur->valeur;
                }
                $message .= " (" . implode(', ', $variations) . ")";
            }

            $message .= "\n  Quantité: {$article->quantite} × " . number_format($article->prix_unitaire, 0, ',', ' ') . " FCFA";
            $message .= "\n  Total: " . number_format($article->total_ligne, 0, ',', ' ') . " FCFA\n\n";
        }

        $message .= "━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "💰 *RÉCAPITULATIF* 💰\n";
        $message .= "Sous-total: " . number_format($commande->sous_total, 0, ',', ' ') . " FCFA\n";
        $message .= "Livraison: " . number_format($commande->frais_livraison, 0, ',', ' ') . " FCFA\n";
        $message .= "Taxes: " . number_format($commande->taxe, 0, ',', ' ') . " FCFA\n";
        $message .= "*TOTAL: " . number_format($commande->total, 0, ',', ' ') . " FCFA*\n\n";

        $message .= "📍 *ADRESSE DE LIVRAISON* 📍\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n";
        $message .= $commande->adresseLivraison->prenom . " " . $commande->adresseLivraison->nom . "\n";
        $message .= $commande->adresseLivraison->adresse_ligne1 . "\n";
        if ($commande->adresseLivraison->adresse_ligne2) {
            $message .= $commande->adresseLivraison->adresse_ligne2 . "\n";
        }
        $message .= $commande->adresseLivraison->code_postal . " " . $commande->adresseLivraison->ville . "\n";
        $message .= $commande->adresseLivraison->pays . "\n";
        $message .= "📞 Tél: " . $commande->adresseLivraison->telephone . "\n\n";

        $message .= "⏱️ *Date de commande* : " . $commande->created_at->format('d/m/Y à H:i') . "\n\n";

        $message .= "✅ *Commande en attente de confirmation* ✅\n";
        $message .= "Merci de votre confiance ! 💕\n";
        $message .= "Girly's Accessory";

        return $message;
    }

    /**
     * Suivi de commande sans compte
     */
    public function suivi($code)
    {
        $commande = Commande::with(['articles.variation.produit', 'articles.variation.valeursAttribut'])
            ->where('numero_commande', $code)
            ->firstOrFail();

        return view('front.checkout.suivi', compact('commande'));
    }

    /**
     * Page intermédiaire avant redirection WhatsApp
     */
    public function whatsappRedirect($id)
    {
        Log::info('📱 Page whatsapp-redirect atteinte', ['commande_id' => $id]);

        try {
            $commande = Commande::with(['articles.variation.produit', 'adresseLivraison', 'utilisateur'])
                ->where('utilisateur_id', Auth::id())
                ->findOrFail($id);

            return view('front.checkout.whatsapp-redirect', compact('commande'));

        } catch (\Exception $e) {
            Log::error('❌ Erreur dans whatsappRedirect: ' . $e->getMessage());
            return redirect()->route('accueil')->with('error', 'Page non trouvée');
        }
    }

    /**
     * Calcule les frais de livraison en fonction de la ville
     */
    private function calculerFraisLivraison($ville)
    {
        $tarifs = [
            'cotonou' => 1000,
            'calavi' => 1500,
            'porto' => 1500,
            'akpakpa' => 1200,
            'fidjrosse' => 1200,
            // Ajoutez d'autres villes selon vos besoins
        ];

        $ville = strtolower(trim($ville));
        return $tarifs[$ville] ?? 2000; // tarif par défaut
    }
}
