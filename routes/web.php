<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Профиль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Списки
    Route::get('/lists', [ShoppingListController::class, 'index'])->name('lists.index');
    Route::post('/lists', [ShoppingListController::class, 'store'])->name('lists.store');
    Route::get('/lists/join-form', [ShoppingListController::class, 'joinForm'])->name('lists.join.form');
    Route::post('/lists/join-post', [ShoppingListController::class, 'joinByLink'])->name('lists.join.post');
    Route::get('/lists/join/{token}', [ShoppingListController::class, 'join'])->name('lists.join');
    Route::get('/lists/{shoppingList}', [ShoppingListController::class, 'show'])->name('lists.show');
    Route::delete('/lists/{shoppingList}', [ShoppingListController::class, 'destroy'])->name('lists.destroy');

    // Товары
    Route::post('/lists/{shoppingList}/items', [ItemController::class, 'store'])->name('items.store');
    Route::patch('/items/{item}/toggle', [ItemController::class, 'toggle'])->name('items.toggle');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    // Админ
    Route::get('/admin/lists', [ShoppingListController::class, 'adminIndex'])->name('admin.lists');
    Route::post('/toggle-admin-view', [ShoppingListController::class, 'toggleAdminView'])->name('admin.toggle');
});

require __DIR__.'/auth.php';