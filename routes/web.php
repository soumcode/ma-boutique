<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('produits', ProduitController::class)
    ->middleware(['auth', 'admin'])
    ->only(['create', 'store', 'edit', 'update', 'destroy']);

Route::resource('produits', ProduitController::class)
    ->only(['index', 'show']);

Route::get('/etudiants', [EtudiantController::class, 'index'])
    ->name('etudiants.index');

Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/panier/{produit}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
    Route::patch('/panier/{produit}', [PanierController::class, 'modifier'])->name('panier.modifier');
    Route::delete('/panier/{produit}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
    Route::delete('/panier', [PanierController::class, 'vider'])->name('panier.vider');
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::view('/espace-user', 'dashboard')->name('espace-user');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
});

// Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])
//    ->can('delete', 'produit');
//

Route::get('/test-email', [UserController::class, 'welcome'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/notification', [NotificationController::class, 'index'])->name('notifications.index');
});

Route::middleware('auth')->group(function () {
    Route::get(
        '/notifications/{notification}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read');

    Route::post(
        '/notifications/read-all',
        [NotificationController::class, 'markAllAsRead']
    )->name('notifications.readAll');
});

require __DIR__.'/auth.php';
