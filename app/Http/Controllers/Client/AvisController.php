<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Avis;
use App\Models\LogActivite;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\NouvelAvis;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AvisController extends Controller
{
    use AuthorizesRequests;

    // Supprimer le constructeur qui appelle $this->middleware
    // Les middlewares seront gérés dans les routes

    public function index()
    {
        $avis = auth()->user()->avis()
            ->with('produit')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('front.compte.avis.index', compact('avis'));
    }

    public function create(Produit $produit)
    {
        // Vérifier si l'utilisateur a déjà donné un avis
        $dejaAvis = auth()->user()->avis()->where('produit_id', $produit->id)->exists();

        if ($dejaAvis) {
            return redirect()->route('produit.show', $produit->slug)
                ->with('error', 'Vous avez déjà donné un avis sur ce produit');
        }

        // Vérifier si l'utilisateur a acheté ce produit
        $aAchete = auth()->user()
            ->commandes()
            ->whereHas('articles.variation.produit', function($q) use ($produit) {
                $q->where('id', $produit->id);
            })
            ->exists();

        return view('front.compte.avis.create', compact('produit', 'aAchete'));
    }

    public function store(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'titre' => 'nullable|string|max:255',
            'commentaire' => 'required|string|min:10|max:1000',
        ]);

        // Vérifier si déjà avis
        $dejaAvis = auth()->user()->avis()->where('produit_id', $produit->id)->exists();
        if ($dejaAvis) {
            return response()->json(['success' => false, 'message' => 'Vous avez déjà donné un avis.'], 400);
        }

        // Vérifier si l'utilisateur a acheté le produit
        $aAchete = auth()->user()
            ->commandes()
            ->where('statut_paiement', 'payé')
            ->whereHas('articles.variation.produit', function($q) use ($produit) {
                $q->where('id', $produit->id);
            })
            ->exists();

        if (!$aAchete) {
            return response()->json(['success' => false, 'message' => 'Vous devez avoir acheté ce produit pour donner un avis.'], 403);
        }

        $avis = Avis::create([
            'utilisateur_id' => auth()->id(),
            'produit_id' => $produit->id,
            'note' => $validated['note'],
            'titre' => $validated['titre'],
            'commentaire' => $validated['commentaire'],
            'est_approuve' => false,
        ]);

        // Notifier l'admin
        $admin = User::where('est_admin', true)->first();
        if ($admin) {
            $admin->notify(new NouvelAvis($avis));
        }

        LogActivite::create([
            'type' => 'avis',
            'reference_id' => $avis->id,
            'message' => "Nouvel avis {$avis->note}/5 sur {$produit->nom}",
            'details' => ['note' => $avis->note, 'produit' => $produit->nom]
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Avis soumis avec succès.']);
        }

        return redirect()->route('produit.show', $produit->slug)
            ->with('success', 'Votre avis a été soumis et sera visible après modération.');
    }

    public function edit(Avis $avi)
    {
        $this->authorize('update', $avi);
        return view('front.compte.avis.edit', compact('avi'));
    }

    public function update(Request $request, Avis $avi)
    {
        $this->authorize('update', $avi);

        $validated = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'titre' => 'nullable|string|max:255',
            'commentaire' => 'required|string',
        ]);

        $avi->update($validated + ['est_approuve' => false]);

        return redirect()->route('client.avis.index')
            ->with('success', 'Votre avis a été mis à jour');
    }

    public function destroy(Avis $avi)
    {
        $this->authorize('delete', $avi);
        $avi->delete();

        return back()->with('success', 'Avis supprimé avec succès');
    }
}
