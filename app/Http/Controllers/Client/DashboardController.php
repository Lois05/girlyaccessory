<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Charger les relations
        $user->load(['commandes' => function($q) {
            $q->latest()->limit(3);
        }, 'favoris.produit', 'avis.produit']);
        
        $totalCommandes = $user->commandes()->count();
        $totalDepense = $user->commandes()->sum('total');
        $totalFavoris = $user->favoris()->count();
        
        return view('front.compte.dashboard.index', compact(
            'user',
            'totalCommandes',
            'totalDepense',
            'totalFavoris'
        ));
    }
}