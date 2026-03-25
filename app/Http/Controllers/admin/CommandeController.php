<?php

namespace App\Http\Controllers\Admin;
use App\Models\Parametre;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\User; // Remplacer Client par User
use App\Models\Produit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\PaiementRecu;
use App\Models\LogActivite;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('utilisateur')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.commandes.index', compact('commandes'));
    }

    public function create()
    {
        $clients = User::where('est_admin', false)->get(); // Correction ici
        $produits = Produit::all();
        return view('admin.commandes.create', compact('clients', 'produits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
            'numero_commande' => 'nullable|string|unique:commandes',
            'adresse_livraison_id' => 'nullable|exists:adresses,id',
            'adresse_facturation_id' => 'nullable|exists:adresses,id',
            'sous_total' => 'required|numeric',
            'taxe' => 'required|numeric',
            'frais_livraison' => 'required|numeric',
            'total' => 'required|numeric',
            'statut' => 'required|in:en_attente,en_cours,expédiée,livrée,annulée',
            'statut_paiement' => 'required|in:en_attente,payé,échoué',
            'notes' => 'nullable|string',
        ]);

        if (empty($validated['numero_commande'])) {
            $validated['numero_commande'] = 'CMD-' . date('Ymd') . '-' . rand(1000, 9999);
        }

        $commande = Commande::create($validated);

        // Enregistrer les articles
        if ($request->has('articles')) {
            foreach ($request->articles as $article) {
                $commande->articles()->create([
                    'produit_id' => $article['produit_id'],
                    'quantite' => $article['quantite'],
                    'prix_unitaire' => $article['prix_unitaire'],
                    'total_ligne' => $article['prix_unitaire'] * $article['quantite'],
                ]);
            }
        }

        return redirect()->route('admin.commandes.show', $commande->id)
            ->with('success', 'Commande créée avec succès');
    }

   public function show(Commande $commande)
{
    $commande->load([
        'utilisateur',
        'articles.variation.produit', // Correction ici : variation.produit au lieu de produit
        'adresseLivraison',
        'adresseFacturation'
    ]);
    return view('admin.commandes.show', compact('commande'));
}

    public function edit(Commande $commande)
    {
        $commande->load('articles');
        return view('admin.commandes.edit', compact('commande'));
    }

    public function update(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'statut' => 'required|in:en_attente,en_cours,expédiée,livrée,annulée',
            'statut_paiement' => 'required|in:en_attente,payé,échoué',
            'frais_livraison' => 'numeric',
            'taxe' => 'numeric',
            'notes' => 'nullable|string',
        ]);

        $commande->update($validated);

        return redirect()->route('admin.commandes.show', $commande->id)
            ->with('success', 'Commande mise à jour avec succès');
    }

    public function destroy(Commande $commande)
    {
        $commande->articles()->delete();
        $commande->delete();
        return redirect()->route('admin.commandes.index')
            ->with('success', 'Commande supprimée avec succès');
    }

   public function updateStatut(Request $request, Commande $commande)
{
    $request->validate([
        'statut' => 'required|in:en_attente,en_cours,expédiée,livrée,annulée'
    ]);

    $ancienStatut = $commande->statut;
    $commande->update(['statut' => $request->statut]);

    // Si le nouveau statut est 'payé' (à adapter selon ton champ)
    if ($request->statut === 'payé' && $ancienStatut !== 'payé') {
        $admin = User::where('est_admin', true)->first();
        if ($admin) {
            $admin->notify(new PaiementRecu($commande));
        }

        LogActivite::create([
            'type' => 'paiement',
            'reference_id' => $commande->id,
            'message' => "Paiement reçu pour la commande #{$commande->numero_commande}",
            'details' => ['montant' => $commande->total]
        ]);
    }

    return back()->with('success', 'Statut mis à jour');
}
    public function facture(Commande $commande)
{
    $commande->load('utilisateur', 'articles.variation.produit', 'adresseLivraison');

    // Récupérer les paramètres pour les coordonnées
    $parametres = Parametre::pluck('valeur', 'cle')->toArray();

    $pdf = Pdf::loadView('admin.commandes.pdf-facture', compact('commande', 'parametres'));

    return $pdf->download('facture-'.$commande->numero_commande.'.pdf');
}
}
