<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PanierService;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(PanierService::class, function ($app) {
            return new PanierService();
        });
    }

    public function boot()
    {
        // Partager le compteur du panier avec toutes les vues
        View::composer('*', function ($view) {
            $panierService = app(PanierService::class);
           $panier = $panierService->getPanier();
$view->with('panierCount', $panier['count'] ?? 0);
        });
    }
}