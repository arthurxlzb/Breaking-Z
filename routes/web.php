<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimplexController;


Route::get('/', function () {
    return view('simplex.index'); 
})->name('simplex.index');


Route::post('/resolver', [SimplexController::class, 'resolver'])->name('simplex.resolver');
