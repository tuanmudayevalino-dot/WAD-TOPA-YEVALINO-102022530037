<?php

use App\Http\Controllers\ArtikelSolusiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('artikel-solusi.index');
});

Route::resource('artikel-solusi', ArtikelSolusiController::class);
