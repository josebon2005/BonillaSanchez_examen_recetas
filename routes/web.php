<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetasController;

Route::get('/', [RecetasController::class, 'index']);
