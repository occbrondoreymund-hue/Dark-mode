<?php

use App\Http\Controllers\FaucetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FaucetController::class, 'index']);
Route::post('/faucet/toggle', [FaucetController::class, 'toggle']);