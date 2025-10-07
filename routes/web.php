<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\CocktailController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cocktails', [
    CocktailController::class, 
    'list'
]);
