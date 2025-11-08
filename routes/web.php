<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockOverviewController;
use App\Http\Controllers\StockMovementController as HistoryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\MessageController;

// PWA/static routes supprimés pour éviter des comportements inattendus côté client

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Alternative GET logout to éviter 419 sur certains environnements
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

Route::middleware(['auth','locale'])->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('tableau-de-bord');

    // Admin-only: gestion des utilisateurs, fournisseurs, clients, lots, historique
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show']);
        // Fournisseurs
        Route::resource('fournisseurs', SupplierController::class);
        // Alternative delete endpoint using POST to avoid method spoof issues
        Route::post('fournisseurs/{fournisseur}/delete', [SupplierController::class, 'destroy'])->name('fournisseurs.delete');
        // Clients
        Route::resource('clients', ClientController::class);
        Route::post('clients/{client}/delete', [ClientController::class, 'destroy'])->name('clients.delete');
        // Lots
        Route::resource('lots', LotController::class);
        // Historique détaillé
        Route::get('historique', [HistoryController::class, 'index'])->name('historique.index');
    });

    // Produits (accessible aux authentifiés; on pourra affiner par rôle)
    Route::resource('produits', ProductController::class);
    Route::post('produits/{produit}/delete', [ProductController::class, 'destroy'])->name('produits.delete');
    // Fallback POST route for update (avoid PUT issues)
    Route::post('produits/{produit}/update', [ProductController::class, 'update'])->name('produits.update.post');

    // Téléchargement sécurisé des pièces jointes produits
    Route::get('produits/files/{file}', [ProductController::class, 'downloadFile'])->name('produits.files.download');
    Route::post('produits/files/{file}/delete', [ProductController::class, 'deleteFile'])->name('produits.files.delete');

    // Mouvements de stock
    Route::resource('mouvements', StockMovementController::class);
    Route::post('mouvements/{mouvement}/delete', [StockMovementController::class, 'destroy'])->name('mouvements.delete');

    // Vue générale du stock
    Route::get('stock', [StockOverviewController::class, 'index'])->name('stock.overview');
    Route::get('stock/export/csv', [StockOverviewController::class, 'exportCsv'])->name('stock.export.csv');

    // Historique accessible admin-only (déplacé ci-dessus)

    // Changement de langue
    Route::post('locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

    // Exports CSV
    Route::get('exports/produits.csv', [ProductController::class, 'exportCsv'])->name('exports.produits');
    Route::get('exports/lots.csv', [LotController::class, 'exportCsv'])->name('exports.lots');
    // Exports (deux URLs pour compatibilite)
    Route::get('exports/mouvements', [StockMovementController::class, 'exportCsv'])->name('exports.mouvements');
    Route::get('mouvements/export', [StockMovementController::class, 'exportCsv'])->name('mouvements.export');

    // Messages internes
    Route::resource('messages', MessageController::class)->only(['index','create','store','show','destroy']);

    // Téléchargement sécurisé des brochures fournisseurs
    Route::get('fournisseurs/files/{file}', [SupplierController::class, 'downloadFile'])->name('fournisseurs.files.download');
    // Téléchargement sécurisé des documents clients
    Route::get('clients/files/{file}', [ClientController::class, 'downloadFile'])->name('clients.files.download');
});
