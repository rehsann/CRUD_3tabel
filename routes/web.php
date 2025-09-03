<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ExpenseController;

Route::get('/', function() {
    return redirect()->route('destinations.index');
});

Route::resource('destinations', DestinationController::class);
Route::resource('trips', TripController::class);
Route::resource('expenses', ExpenseController::class);
