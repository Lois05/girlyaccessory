<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\AttributController;
use App\Http\Controllers\Admin\ValeurAttributController;
use App\Http\Controllers\Admin\CommandeController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\AvisController;
use App\Http\Controllers\Admin\PageStatiqueController;
use App\Http\Controllers\Admin\ParametreController;
use App\Http\Controllers\Admin\ProfilController;

// Toutes les routes admin sont protégées par le middleware 'auth'
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // ===========================================
    // DASHBOARD
    // ===========================================
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ===========================================
    // PRODUITS - CRUD complet
    // ===========================================
    Route::resource('produits', ProduitController::class);
    // Routes supplémentaires pour les images des produits
    Route::post('produits/{produit}/images', [ProduitController::class, 'uploadImage'])->name('produits.images.upload');
    Route::delete('produits/images/{image}', [ProduitController::class, 'destroyImage'])->name('produits.images.destroy');
    Route::post('produits/images/reorder', [ProduitController::class, 'reorderImages'])->name('produits.images.reorder');

    // ===========================================
    // CATÉGORIES - CRUD complet
    // ===========================================
    Route::resource('categories', CategorieController::class);

    // ===========================================
    // ATTRIBUTS - CRUD complet
    // ===========================================
    Route::resource('attributs', AttributController::class);

    // ===========================================
    // VALEURS D'ATTRIBUTS - CRUD complet imbriqué
    // ===========================================
    Route::prefix('attributs/{attribut}/valeurs')->name('valeurs-attribut.')->group(function () {
        Route::get('/', [ValeurAttributController::class, 'index'])->name('index');
        Route::get('/create', [ValeurAttributController::class, 'create'])->name('create');
        Route::post('/', [ValeurAttributController::class, 'store'])->name('store');
        Route::get('/{valeur}', [ValeurAttributController::class, 'show'])->name('show');
        Route::get('/{valeur}/edit', [ValeurAttributController::class, 'edit'])->name('edit');
        Route::put('/{valeur}', [ValeurAttributController::class, 'update'])->name('update');
        Route::delete('/{valeur}', [ValeurAttributController::class, 'destroy'])->name('destroy');
    });

    // ===========================================
    // COMMANDES - CRUD complet
    // ===========================================
    Route::resource('commandes', CommandeController::class);
    Route::post('commandes/{commande}/statut', [CommandeController::class, 'updateStatut'])->name('commandes.statut');
    Route::get('commandes/{commande}/facture', [CommandeController::class, 'facture'])->name('commandes.facture');
    Route::post('commandes/{commande}/email', [CommandeController::class, 'sendEmail'])->name('commandes.email');

    // ===========================================
    // CLIENTS - CRUD complet
    // ===========================================
    Route::resource('clients', ClientController::class);
    Route::post('clients/{user}/toggle-actif', [ClientController::class, 'toggleActif'])->name('clients.toggle-actif');
    Route::get('clients/{user}/email', [ClientController::class, 'showEmailForm'])->name('clients.email.form');
    Route::post('clients/{user}/email', [ClientController::class, 'sendEmail'])->name('clients.email.send');

    // ===========================================
    // AVIS - CRUD complet
    // ===========================================
    Route::resource('avis', AvisController::class);
    Route::post('avis/{avi}/approuver', [AvisController::class, 'approuver'])->name('avis.approuver');
    Route::post('avis/{avi}/rejeter', [AvisController::class, 'rejeter'])->name('avis.rejeter');

    // ===========================================
    // PAGES STATIQUES - CRUD complet
    // ===========================================
    Route::resource('pages', PageStatiqueController::class);

    // ===========================================
    // PARAMÈTRES
    // ===========================================
    Route::get('parametres', [ParametreController::class, 'index'])->name('parametres.index');
    Route::post('parametres', [ParametreController::class, 'update'])->name('parametres.update');

    // ===========================================
    // PROFIL UTILISATEUR
    // ===========================================
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [ProfilController::class, 'index'])->name('index');
        Route::get('/settings', [ProfilController::class, 'settings'])->name('settings');
        Route::post('/settings', [ProfilController::class, 'update'])->name('update');
        Route::get('/activity', [ProfilController::class, 'activity'])->name('activity');
    });

// ===========================================
// NOTIFICATIONS - API (pour AJAX)
// ===========================================
Route::prefix('notifications/api')->name('notifications.api.')->group(function () {
    Route::get('/unread', [App\Http\Controllers\Api\NotificationController::class, 'unread'])->name('unread');
    Route::post('/{id}/read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead'])->name('read-all');
});

// ===========================================
// NOTIFICATIONS - Page d'index et actions classiques
// ===========================================
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('read-all');
});

   // ===========================================
// MESSAGES
// ===========================================
Route::prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\MessageController::class, 'index'])->name('index');
    Route::get('/{conversation}', [App\Http\Controllers\Admin\MessageController::class, 'show'])->name('show');
    Route::post('/{conversation}/reply', [App\Http\Controllers\Admin\MessageController::class, 'reply'])->name('reply');
    Route::post('/{conversation}/close', [App\Http\Controllers\Admin\MessageController::class, 'close'])->name('close');
    Route::get('/api/recent', [App\Http\Controllers\Admin\MessageController::class, 'getRecent'])->name('api.recent');
});

});
