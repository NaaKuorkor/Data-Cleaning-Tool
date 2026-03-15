<?php

use App\Http\Controllers\DataCleaningController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/clean-data', [DataCleaningController::class, 'clean'])
    ->name('data.clean');
