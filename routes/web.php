<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

// Halaman utama = User Panel 
Route::get('/', [WebController::class, 'index']);

// Admin panel - kelola data
Route::get('/admin', [WebController::class, 'admin']);
Route::post('/admin/products', [WebController::class, 'storeProduct']);
Route::put('/admin/products/{id}', [WebController::class, 'updateProduct']);
Route::delete('/admin/products/{id}', [WebController::class, 'destroyProduct']);
Route::post('/admin/categories', [WebController::class, 'storeCategory']);
Route::delete('/admin/categories/{id}', [WebController::class, 'destroyCategory']);
Route::post('/admin/update-stock', [WebController::class, 'updateStock']);

// API Documentation
Route::get('/apidocs', [WebController::class, 'docs']);
