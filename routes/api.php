<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Shopify webhooks moved to web.php

// WooCommerce Webhooks
Route::post('/woo-webhook/{id}/order-created', [\App\Http\Controllers\WordPressController::class, 'handleOrderCreatedWebhook']);
Route::post('/woo-webhook/{id}/order-updated', [\App\Http\Controllers\WordPressController::class, 'handleOrderUpdatedWebhook']);
