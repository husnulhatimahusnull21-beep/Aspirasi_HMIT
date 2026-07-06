<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;

Route::get('/', function () {
    return redirect()->route('aspirasi.index');
});

Route::resource('aspirasi', AspirasiController::class);