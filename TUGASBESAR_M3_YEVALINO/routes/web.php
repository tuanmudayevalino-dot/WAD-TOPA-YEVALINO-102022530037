<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;

Route::get('/', function () {
    return redirect()->route('artikel.index');
});


Route::resource('artikel', ArtikelController::class);