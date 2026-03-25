<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use App\Models\Avis;
use App\Models\Categorie;
use App\Models\Visite;
use App\Models\LogActivite;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ===========================================
        // STATISTIQUES GÉNÉRALES
        // ===========================================
        $totalCommandes = Commande::count();
        $totalProduits = Produit::count();
        $totalClients = User::where('est_admin', false)->count();
        $totalAvis = Avis::count();

        $chiffreAffaires = Commande::where('statut_paiement', 'payé')->sum('total');

        $commandesRecentes = Commande::with('utilisateur')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $produitsRupture = Produit::where('stock', 0)->count();
        $produitsFaibleStock = Produit::where('stock', '>', 0)->where('stock', '<', 5)->count();
        $produitsBienStockes = Produit::where('stock', '>=', 5)->count();

        $avisEnAttente = Avis::where('est_approuve', false)->count();
        $noteMoyenne = Avis::avg('note') ?? 0;

        // ===========================================
        // STATISTIQUES MENSUELLES (graphiques)
        // ===========================================
        $commandesParMois = $this->getCommandesParMois();
        $caParMois = $this->getCAParMois();

        // ===========================================
        // TOP PRODUITS & CATÉGORIES
        // ===========================================
        $topProduits = $this->getTopProduits(5);
        $categoriesRepartition = $this->getCategoriesRepartition();

        // ===========================================
        // DERNIERS AVIS
        // ===========================================
        $derniersAvis = Avis::with(['utilisateur', 'produit'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ===========================================
        // CLIENTS ACTIFS
        // ===========================================
        $clientsActifs = User::where('est_admin', false)
            ->withCount('commandes')
            ->having('commandes_count', '>', 0)
            ->orderBy('commandes_count', 'desc')
            ->limit(5)
            ->get();

        // ===========================================
        // STATISTIQUES DE TRAFIC
        // ===========================================
        $visiteursAujourdhui = Visite::whereDate('visited_at', today())
            ->distinct('session_id')
            ->count('session_id');

        $visiteursSemaine = Visite::whereBetween('visited_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->distinct('session_id')
            ->count('session_id');

        $visiteursMois = Visite::whereMonth('visited_at', now()->month)
            ->whereYear('visited_at', now()->year)
            ->distinct('session_id')
            ->count('session_id');

        $pagesPopulaires = Visite::whereDate('visited_at', today())
            ->select('page', DB::raw('count(*) as total'))
            ->groupBy('page')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $visiteursParJour = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Visite::whereDate('visited_at', $date)
                ->distinct('session_id')
                ->count('session_id');
            $visiteursParJour->push([
                'date' => $date->format('d/m'),
                'count' => $count
            ]);
        }

        $totalSessions = Visite::whereDate('visited_at', today())
            ->distinct('session_id')
            ->count('session_id');
        $sessionsUnePage = Visite::whereDate('visited_at', today())
            ->select('session_id')
            ->groupBy('session_id')
            ->havingRaw('COUNT(*) = 1')
            ->get()
            ->count();
        $tauxRebond = $totalSessions > 0 ? round(($sessionsUnePage / $totalSessions) * 100, 1) : 0;

        // ===========================================
        // LOGS D'ACTIVITÉ EN DIRECT
        // ===========================================
        $logsRecents = LogActivite::latest()->limit(10)->get();

        // ===========================================
        // TAUX DE CONVERSION & OBJECTIFS
        // ===========================================
        $conversions = Commande::whereDate('created_at', today())->count();
        $tauxConversion = $visiteursAujourdhui > 0 ? round(($conversions / $visiteursAujourdhui) * 100, 1) : 0;

        $objectifMensuel = 5000000; // 5 millions FCFA
        $atteintMensuel = Commande::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('statut_paiement', 'payé')
            ->sum('total');
        $pourcentageAtteint = $objectifMensuel > 0 ? round(($atteintMensuel / $objectifMensuel) * 100, 1) : 0;

        $evolutionCommandes = $this->calculerEvolution('commande');
        $evolutionCA = $this->calculerEvolution('ca');
        $evolutionClients = $this->calculerEvolution('client');
        $evolutionVisites = $this->calculerEvolution('visite');

        $panierMoyen = $totalCommandes > 0 ? round($chiffreAffaires / $totalCommandes) : 0;

        return view('admin.dashboard.index', compact(
            'totalCommandes',
            'totalProduits',
            'totalClients',
            'totalAvis',
            'chiffreAffaires',
            'commandesRecentes',
            'produitsRupture',
            'produitsFaibleStock',
            'produitsBienStockes',
            'avisEnAttente',
            'noteMoyenne',
            'commandesParMois',
            'caParMois',
            'topProduits',
            'categoriesRepartition',
            'derniersAvis',
            'clientsActifs',
            'visiteursAujourdhui',
            'visiteursSemaine',
            'visiteursMois',
            'pagesPopulaires',
            'visiteursParJour',
            'tauxRebond',
            'logsRecents',
            'tauxConversion',
            'conversions',
            'objectifMensuel',
            'atteintMensuel',
            'pourcentageAtteint',
            'evolutionCommandes',
            'evolutionCA',
            'evolutionClients',
            'evolutionVisites',
            'panierMoyen'
        ));
    }

    /**
     * Calculer l'évolution en pourcentage entre le mois dernier et ce mois-ci.
     */
    private function calculerEvolution($type)
    {
        $now = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();

        switch ($type) {
            case 'commande':
                $current = Commande::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count();
                $previous = Commande::whereMonth('created_at', $lastMonth->month)->whereYear('created_at', $lastMonth->year)->count();
                break;
            case 'ca':
                $current = Commande::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->where('statut_paiement', 'payé')->sum('total');
                $previous = Commande::whereMonth('created_at', $lastMonth->month)->whereYear('created_at', $lastMonth->year)->where('statut_paiement', 'payé')->sum('total');
                break;
            case 'client':
                $current = User::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->where('est_admin', false)->count();
                $previous = User::whereMonth('created_at', $lastMonth->month)->whereYear('created_at', $lastMonth->year)->where('est_admin', false)->count();
                break;
            case 'visite':
                $current = Visite::whereMonth('visited_at', $now->month)->whereYear('visited_at', $now->year)->distinct('session_id')->count('session_id');
                $previous = Visite::whereMonth('visited_at', $lastMonth->month)->whereYear('visited_at', $lastMonth->year)->distinct('session_id')->count('session_id');
                break;
            default:
                return rand(3, 15);
        }

        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function getCommandesParMois()
    {
        $mois = collect();
        $counts = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $mois->push($date->format('M Y'));

            $count = Commande::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $counts->push($count);
        }

        return [
            'labels' => $mois,
            'data' => $counts
        ];
    }

    private function getCAParMois()
    {
        $ca = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $montant = Commande::where('statut_paiement', 'payé')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
            $ca->push($montant / 1000); // En milliers
        }

        return $ca;
    }

    private function getTopProduits($limit)
    {
        return DB::table('articles_commande')
            ->join('variations', 'articles_commande.variation_id', '=', 'variations.id')
            ->join('produits', 'variations.produit_id', '=', 'produits.id')
            ->leftJoin('images_produits', function($join) {
                $join->on('produits.id', '=', 'images_produits.produit_id')
                     ->where('images_produits.est_principale', true);
            })
            ->select(
                'produits.id',
                'produits.nom',
                'images_produits.chemin as image',
                DB::raw('SUM(articles_commande.quantite) as total_vendus')
            )
            ->groupBy('produits.id', 'produits.nom', 'images_produits.chemin')
            ->orderBy('total_vendus', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getCategoriesRepartition()
    {
        return Categorie::withCount('produits')
            ->having('produits_count', '>', 0)
            ->orderBy('produits_count', 'desc')
            ->limit(5)
            ->get();
    }
}
