<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', [BlogController::class, 'index']);
Route::get('create', [BlogController::class, 'create'])->name('create');
Route::get('edit/{id}', [BlogController::class, 'edit']);
Route::get('delete/{id}', [BlogController::class, 'destroy']);
Route::post('update', [BlogController::class, 'update']);
Route::post('store', [BlogController::class, 'store']);
