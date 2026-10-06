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
Route::post('/woo-webhook/{id}/order-deleted', [\App\Http\Controllers\WordPressController::class, 'handleOrderDeletedWebhook']);
Route::post('/woo-webhook/{id}/order-restored', [\App\Http\Controllers\WordPressController::class, 'handleOrderRestoredWebhook']);

// Developer API Endpoints (Bearer Token Auth)
Route::middleware('api.token')->group(function () {
    Route::post('/order/store', [\App\Http\Controllers\Api\OrderApiController::class, 'store']);
    Route::post('/order/cancel', [\App\Http\Controllers\Api\OrderApiController::class, 'cancel']);
    Route::get('/order/track', [\App\Http\Controllers\Api\OrderApiController::class, 'track']);
});
