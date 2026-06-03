<?php

declare(strict_types = 1);

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (): array => [config('app.name')]);

Route::middleware('guest')->group(function(){
    Route::post('/api/resgister', [AuthController::class, 'register']);
    Route::post('/api/login', [AuthController::class, 'login']);
});