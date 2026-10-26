<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimplexController;

 
Route::get('/simplex', [SimplexController::class, 'index'])->name('simplex.index');
Route::post('/simplex/resolver', [SimplexController::class, 'resolver'])->name('simplex.resolver');
Route::get('/', function () {
    return view('welcome');
});
