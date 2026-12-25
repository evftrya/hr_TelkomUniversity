<?php

use App\Http\Controllers\BlastEmailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// routes/api.php (atau web.php sesuai setup)
Route::post('/webhooks/email-bounce', [BlastEmailController::class, 'bounceWebhook']);


