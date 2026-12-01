<?php

use App\Http\Controllers\Api\VoitureController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return ['status' => 'API OK'];
});

Route::apiResource('voitures', VoitureController::class);
