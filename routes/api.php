<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

Route::get('/test', function () {
    return response()->json(['message' => 'API route works!']);
});

Route::post('/ai-process', [AIController::class, 'processMessage']);
