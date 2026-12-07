<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimplexController;

Route::get('/', [SimplexController::class, 'index'])->name('simplex.index');

Route::post('/resolver', [SimplexController::class, 'resolver'])->name('simplex.resolver');

Route::get('/resolver', fn() => redirect()->route('simplex.index'));

Route::get('/simplex/limpar', [SimplexController::class, 'limpar'])->name('simplex.limpar');
