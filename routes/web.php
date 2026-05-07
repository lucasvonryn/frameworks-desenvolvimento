<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ItemController::class, 'index'])->name('items.index');

Route::resource('items', ItemController::class)
    ->except(['index', 'show'])
    ->middleware(['auth']);

// Detalhes do item (depois das rotas fixas como /items/create e /items/{item}/edit)
Route::get('/items/{item}', [ItemController::class, 'show'])
    ->whereNumber('item')
    ->name('items.show');

Route::post('/items/{item}/comments', [CommentController::class, 'store'])
    ->middleware(['auth'])
    ->whereNumber('item')
    ->name('items.comments.store');

Route::post('/items/{item}/claims', [ClaimController::class, 'store'])
    ->middleware(['auth'])
    ->whereNumber('item')
    ->name('items.claims.store');

Route::put('/admin/items/{item}/status', [ItemController::class, 'updateStatus'])
    ->middleware(['auth', 'admin'])
    ->whereNumber('item')
    ->name('admin.items.status.update');

Route::post('/admin/items/{item}/claims/{claim}/approve', [ClaimController::class, 'approve'])
    ->middleware(['auth', 'admin'])
    ->whereNumber('item')
    ->whereNumber('claim')
    ->name('admin.claims.approve');

Route::post('/admin/items/{item}/claims/{claim}/reject', [ClaimController::class, 'reject'])
    ->middleware(['auth', 'admin'])
    ->whereNumber('item')
    ->whereNumber('claim')
    ->name('admin.claims.reject');

// "home" deve ser a home real do sistema (lista pública)
Route::get('/home', [ItemController::class, 'index'])->name('home');

require __DIR__.'/auth.php';
