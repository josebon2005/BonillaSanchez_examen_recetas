<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetasController;

Route::get('/', [RecetasController::class, 'index']);
Route::get('/chefs-recetas', [RecetasController::class, 'chefRecetas']);
Route::get('/recipes', [RecetasController::class, 'recipes']);
