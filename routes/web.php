<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CarPhotoController;
use App\Http\Controllers\CarSearchController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemPurchaseController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/garagem')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('garagem', [CarController::class, 'index'])->name('garage');
    Route::get('carros/buscar', CarSearchController::class)->name('cars.search');
    Route::post('carros', [CarController::class, 'store'])->name('cars.store');

    Route::prefix('carros/{car}')
        ->name('cars.')
        ->whereNumber(['car', 'item'])
        ->middleware('can:manage,car')
        ->scopeBindings()
        ->group(function () {
            Route::get('/', [CarController::class, 'show'])->name('show');
            Route::patch('/', [CarController::class, 'update'])->name('update');
            Route::delete('/', [CarController::class, 'destroy'])->name('destroy');
            Route::get('foto', [CarPhotoController::class, 'show'])->name('photo.show');
            Route::post('foto', [CarPhotoController::class, 'store'])->name('photo.store');
            Route::delete('foto', [CarPhotoController::class, 'destroy'])->name('photo.destroy');
            Route::post('foto/envio', [CarPhotoController::class, 'upload'])->middleware('throttle:30,1')->name('photo.upload');

            Route::post('itens', [ItemController::class, 'store'])->name('items.store');
            Route::patch('itens/{item}', [ItemController::class, 'update'])->name('items.update');
            Route::delete('itens/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
            Route::post('itens/{item}/compra', [ItemPurchaseController::class, 'store'])->name('items.purchase.store');
            Route::delete('itens/{item}/compra', [ItemPurchaseController::class, 'destroy'])->name('items.purchase.destroy');
        });
});

require __DIR__.'/settings.php';
