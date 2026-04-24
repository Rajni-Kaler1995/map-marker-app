<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MarkerController;

// Blade view
Route::get('/', function () {
    return view('map');
});


