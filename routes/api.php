<?php

use App\Http\Controllers\Api\VoiceEntryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/voice-entry', [VoiceEntryController::class, 'store'])->middleware('auth:sanctum');
