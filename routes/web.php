<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin', [AdminController::class, 'store']);

Route::put('/admin/{id}', [AdminController::class, 'update']);

Route::delete('/admin/{id}', [AdminController::class, 'destroy']);