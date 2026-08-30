<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('shop.index');
});


// Catalogue
Route::get('/shop', [ProduitController::class, 'index'])
    ->name('shop.index');


// Detail produit
Route::get('/shop/{slug}-{id}', [ProduitController::class, 'show'])
    ->where([
        'slug' => '[a-z0-9-]+',
        'id' => '[0-9]+',
    ])
    ->name('shop.show');


// Administration
Route::middleware('admin')
    ->prefix('admin/produits')
    ->name('admin.produits.')
    ->group(function () {

        Route::get('/', [ProduitController::class, 'adminIndex'])
            ->name('index');

        Route::get('/create', [ProduitController::class, 'create'])
            ->name('create');

        Route::post('/', [ProduitController::class, 'store'])
            ->name('store');

        Route::get('/{produit}/edit', [ProduitController::class, 'edit'])
            ->name('edit');

        Route::put('/{produit}', [ProduitController::class, 'update'])
            ->name('update');

        Route::delete('/{produit}', [ProduitController::class, 'destroy'])
            ->name('destroy');
    });