<?php

use App\Http\Controllers\ApiLetterController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.token')->group(function (): void {
    Route::get('letters', [ApiLetterController::class, 'index']);
    Route::get('letters/{letter}', [ApiLetterController::class, 'show']);
});
