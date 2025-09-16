<?php

use App\Http\Controllers\eskulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/eskul', [eskulController::class, 'index']);
