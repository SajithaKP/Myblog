<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {

    Route::resource('blogs', BlogController::class);
        // // Create
        // Route::post('/bloges', [BlogController::class, 'store']);

        // // Read
        // Route::get('/bloges', [BlogController::class, 'index']); // Display list of bloges
        // Route::get('/bloges/{bloge}', [BlogController::class, 'show']); // Display a specific blog by ID

        // // Update
        // Route::patch('/bloges/{bloge}', [BlogController::class, 'update']);

        // // Delete
        // Route::delete('/bloges/{bloge}', [BlogController::class, 'destroy']);
    });