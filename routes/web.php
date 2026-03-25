<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Public\AccueilController;
use App\Http\Controllers\Public\CatalogueController;
use App\Http\Controllers\Public\ProduitController;
use App\Http\Controllers\Public\CategorieController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\PageStatiqueController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NewsletterController;

// ===========================================
// PAGES PUBLIQUES (visiteurs)
// ===========================================

// Accueil - Page principale du site
Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// Boutique / Catalogue
Route::get('/boutique', [CatalogueController::class, 'index'])->name('boutique');
Route::get('/categorie/{slug}', [CategorieController::class, 'show'])->name('categorie.show');
Route::get('/recherche', [CatalogueController::class, 'recherche'])->name('recherche');

// ===========================================
// PRODUITS (Routes complètes)
// ===========================================
Route::prefix('produit')->name('produit.')->group(function () {
    // Page détail produit
    Route::get('/{slug}', [ProduitController::class, 'show'])->name('show');

    // AJAX - Aperçu rapide
    Route::get('/quick-view/{id}', [ProduitController::class, 'quickView'])->name('quick-view');

    // AJAX - Vérifier les variations d'un produit
    Route::get('/check-variations/{id}', [ProduitController::class, 'checkVariations'])->name('check-variations');

    // Avis sur les produits (protégé)
    Route::middleware(['auth'])->group(function () {
        Route::post('/{id}/review', [ProduitController::class, 'addReview'])->name('review');
        Route::get('/{id}/can-review', [ProduitController::class, 'canReview'])->name('can-review');
    });

    // AJAX - Charger plus d'avis
    Route::get('/{id}/reviews', [ProduitController::class, 'getReviews'])->name('reviews');
});

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [App\Http\Controllers\Public\BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [App\Http\Controllers\Public\BlogController::class, 'show'])->name('show');
});

// ===========================================
// PAGES STATIQUES
// ===========================================
Route::get('/a-propos', [PageStatiqueController::class, 'aPropos'])->name('a-propos');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/mentions-legales', [PageStatiqueController::class, 'mentionsLegales'])->name('mentions-legales');
Route::get('/cgv', [PageStatiqueController::class, 'cgv'])->name('cgv');
Route::get('/faq', [PageStatiqueController::class, 'faq'])->name('faq');

// ===========================================
// PANIER (Routes complètes)
// ===========================================
Route::prefix('panier')->name('panier.')->group(function () {
    // Pages principales
    Route::get('/', [PanierController::class, 'index'])->name('index');

    // Actions sur le panier
    Route::post('/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('ajouter');
    Route::post('/modifier/{ligne}', [PanierController::class, 'modifier'])->name('modifier');
    Route::delete('/supprimer/{ligne}', [PanierController::class, 'supprimer'])->name('supprimer');
    Route::post('/vider', [PanierController::class, 'vider'])->name('vider');

    // AJAX - Récupérer des informations
    Route::get('/count', [PanierController::class, 'getCount'])->name('count');
    Route::get('/contenu', [PanierController::class, 'getContenu'])->name('contenu');
    Route::get('/check-variations/{produit}', [PanierController::class, 'checkVariations'])->name('check-variations');
});

// ===========================================
// CHECKOUT (commandes)
// ===========================================
Route::middleware(['auth'])->prefix('commande')->name('checkout.')->group(function () {
    Route::get('/connexion', [CheckoutController::class, 'connexion'])->name('connexion');
    Route::get('/livraison', [CheckoutController::class, 'livraison'])->name('livraison');
    Route::post('/livraison', [CheckoutController::class, 'storeLivraison'])->name('livraison.store');
    Route::get('/paiement', [CheckoutController::class, 'paiement'])->name('paiement');
    Route::post('/paiement', [CheckoutController::class, 'processPaiement'])->name('paiement.process');

    // Routes pour le flux WhatsApp
    Route::get('/whatsapp-redirect/{commande}', [CheckoutController::class, 'whatsappRedirect'])->name('whatsapp-redirect');
    Route::get('/confirmation/{commande}', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

// Suivi sans compte
Route::get('/suivi-commande/{code}', [CheckoutController::class, 'suivi'])->name('suivi');

// ===========================================
// AUTHENTIFICATION (pages en français)
// ===========================================
Route::get('/connexion', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/connexion', [LoginController::class, 'login']);
Route::get('/inscription', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/inscription', [RegisterController::class, 'register']);
Route::post('/deconnexion', [LogoutController::class, 'logout'])->name('logout');

// ===========================================
// RÉINITIALISATION MOT DE PASSE
// ===========================================
Route::get('/mot-de-passe-oublie', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/mot-de-passe-oublie', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reinitialiser-mot-de-passe', [ResetPasswordController::class, 'reset'])->name('password.update');

// ===========================================
// ESPACE CLIENT (protégé)
// ===========================================
Route::middleware(['auth'])->prefix('compte')->name('client.')->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');

    // Commandes
    Route::prefix('commandes')->name('commandes.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\CommandeController::class, 'index'])->name('index');
        Route::get('/{commande}', [App\Http\Controllers\Client\CommandeController::class, 'show'])->name('show');
        Route::post('/{commande}/annuler', [App\Http\Controllers\Client\CommandeController::class, 'annuler'])->name('annuler');
        Route::delete('/{commande}', [App\Http\Controllers\Client\CommandeController::class, 'destroy'])->name('destroy');
    });

    // Favoris
    Route::prefix('favoris')->name('favoris.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\FavoriController::class, 'index'])->name('index');
        Route::post('/ajouter/{produit}', [App\Http\Controllers\Client\FavoriController::class, 'ajouter'])->name('ajouter');
        Route::delete('/supprimer/{produit}', [App\Http\Controllers\Client\FavoriController::class, 'supprimer'])->name('supprimer');
        Route::get('/check/{produit}', [App\Http\Controllers\Client\FavoriController::class, 'check'])->name('check');
    });

    // Profil
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\ProfilController::class, 'index'])->name('index');
        Route::get('/modifier', [App\Http\Controllers\Client\ProfilController::class, 'edit'])->name('edit');
        Route::put('/modifier', [App\Http\Controllers\Client\ProfilController::class, 'update'])->name('update');
    });

    // Adresses
    Route::resource('adresses', App\Http\Controllers\Client\AdresseController::class)->except(['show']);
    Route::post('/adresses/{adresse}/default', [App\Http\Controllers\Client\AdresseController::class, 'setDefault'])->name('adresses.default');

    // Avis
    Route::prefix('avis')->name('avis.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\AvisController::class, 'index'])->name('index');
        Route::get('/produit/{produit}', [App\Http\Controllers\Client\AvisController::class, 'create'])->name('create');
        Route::post('/produit/{produit}', [App\Http\Controllers\Client\AvisController::class, 'store'])->name('store');
        Route::get('/{avi}/edit', [App\Http\Controllers\Client\AvisController::class, 'edit'])->name('edit');
        Route::put('/{avi}', [App\Http\Controllers\Client\AvisController::class, 'update'])->name('update');
        Route::delete('/{avi}', [App\Http\Controllers\Client\AvisController::class, 'destroy'])->name('destroy');
    });

    // Dans le groupe client (après le middleware auth)
Route::prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [App\Http\Controllers\Client\MessageController::class, 'index'])->name('index');
    Route::post('/send', [App\Http\Controllers\Client\MessageController::class, 'send'])->name('send');
    Route::get('/load-more/{conversation}', [App\Http\Controllers\Client\MessageController::class, 'loadMore'])->name('load-more');
});

    // Paramètres
    Route::get('/parametres', [App\Http\Controllers\Client\ProfilController::class, 'settings'])->name('settings');
});

// ===========================================
// NEWSLETTER
// ===========================================
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/desabonnement/{email}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

// ===========================================
// RECHERCHE
// ===========================================
Route::get('/recherche', [CatalogueController::class, 'recherche'])->name('recherche');

// ===========================================
// 🚀 ROUTES DE DÉBOGAGE ET RÉPARATION (à supprimer en production)
// ===========================================
if (app()->environment('local')) {
    Route::get('/debug/produits', function() {
        $produits = App\Models\Produit::with('variations')->get();
        return view('debug.produits', compact('produits'));
    })->name('debug.produits');

    Route::get('/debug/commande/{numero}', function($numero) {
        $commande = App\Models\Commande::with(['articles.variation.produit', 'adresseLivraison'])
            ->where('numero_commande', $numero)->first();
        return view('debug.commande', compact('commande'));
    })->name('debug.commande');

    Route::get('/debug/panier', function() {
        $panierService = app(App\Services\PanierService::class);
        $panier = $panierService->getPanier();
        return view('debug.panier', compact('panier'));
    })->name('debug.panier');
}

// ===========================================
// ROUTES ADMIN
// ===========================================
require __DIR__ . '/admin.php';
