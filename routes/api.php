<?php

use App\Http\Controllers\FingerspotWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/fingerspot/webhook', [FingerspotWebhookController::class, 'handle'])
    ->name('api.fingerspot.webhook');
