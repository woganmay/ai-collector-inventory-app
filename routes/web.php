<?php

use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/conversation', function () {
    return view('conversation');
})->name('conversation');

Route::get('/dashboard', function () {
    return redirect()->route('inventory.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/inventory', [InventoryItemController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryItemController::class, 'store'])->name('inventory.store');
    Route::post('/inventory/{inventoryItem}/increment', [InventoryItemController::class, 'increment'])->name('inventory.increment');
    Route::post('/inventory/{inventoryItem}/decrement', [InventoryItemController::class, 'decrement'])->name('inventory.decrement');
    Route::delete('/inventory/{inventoryItem}', [InventoryItemController::class, 'destroy'])->name('inventory.destroy');
});

require __DIR__.'/auth.php';
