<?php

use Illuminate\Support\Facades\Route;

// Catch-all route: serves the Vue.js SPA for all non-API routes
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');
