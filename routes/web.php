<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('id/{id}', function (string $id) {
    return 'log'.$id;
});

Route::get('/user', [UserController::class, 'index']);

Route::get('/index', [CategorieController::class, 'index']);

Route::get('/liste', [CategorieController::class, 'list']);

Route::post('/store', [CategorieController::class, 'store'])->name('store');
