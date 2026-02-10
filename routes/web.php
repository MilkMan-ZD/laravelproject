<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = ['banan', 'yabloko', 'chebyrek', 'maslo', 'pelmeni'];
    return view('welcome', compact('products'));
});


Route::get('/second', [MainController::class, 'showl1']);
