<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\CourierOrderController;
use App\Http\Controllers\Admin\XpressbeeController;
use App\Http\Controllers\ShopifyController;
use App\Http\Controllers\WordPressController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('frontend.index');
// });
Route::get('/', [HomeController::class,'userDashboard'])->name('userDashboard');
Route::get('/steps', function() { return redirect('/#steps'); })->name('steps');
Route::get('/privacy-policy', [HomeController::class,'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-conditions', [HomeController::class,'termsConditions'])->name('terms-conditions');
Route::get('/cancellation-refund', [HomeController::class,'cancellationRefund'])->name('cancellation-refund');
Route::get('/shipping-delivery', [HomeController::class,'shippingDelivery'])->name('shipping-delivery');
Route::get('/about-us', [HomeController::class,'aboutUs'])->name('about-us');
Route::get('/contact-us', [HomeController::class,'contactUs'])->name('contact-us');
Route::get('/userlogin', [HomeController::class,'userlogin'])->name('userlogin');
Route::get('/userlogout', [HomeController::class,'userLogout'])->name('userlogout');
Route::get('/adminLogout', [HomeController::class,'adminLogout'])->name('adminLogout');
Route::post('/userlogin', [HomeController::class,'userlogin'])->name('userchecklogin');
Route::get('/otpverification', [HomeController::class,'otpverification'])->name('otpverification');
Route::post('/otpverification', [HomeController::class,'otpverification'])->name('userotpverification');

Route::get('/userorder', [HomeController::class,'orderPage'])->name('userorder');
Route::get('/orderDataFetch', [HomeController::class,'orderDataFetch'])->name('orderDataFetch');
Route::get('/trackOrder', [HomeController::class,'trackOrder'])->name('trackOrder');
Route::get('/track-order-url/{awb_number?}', [HomeController::class, 'trackOrderWithAwb'])->name('trackOrderWithAwb');
Route::post('/trackorderajax', [\App\Http\Controllers\TrackingController::class, 'trackOrderAjax'])->name('trackorderajax');
// Route::post('/track-shipment-public', [\App\Http\Controllers\TrackingController::class, 'trackOrderAjax'])->name('public.track_order_ajax');
Route::post('/track-shipment-public', [\App\Http\Controllers\TrackingController::class, 'trackOrderAjax'])->name('public.track_order_ajax');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', [ HomeController::class, 'index' ])->name('dashboard');
    Route::get('/CourierWiseDaraGet', [ HomeController::class, 'getCourierWiseDataCount' ])->name('CourierWiseDaraGet');
    Route::get('/ProductWiseDaraGet', [ HomeController::class, 'getCourierProductWiseDataCount' ])->name('ProductWiseDaraGet');

    // Shopify Integration Disconnect Route
    Route::post('/shopify/disconnect', [ShopifyController::class, 'disconnect'])->name('shopify.disconnect');
    
    // WordPress/WooCommerce Integration Routes
    Route::post('/wordpress/connect', [WordPressController::class, 'connect'])->name('wordpress.connect');
    Route::get('/wordpress/sync', [WordPressController::class, 'syncOrders'])->name('wordpress.sync');
    Route::post('/wordpress/disconnect', [WordPressController::class, 'disconnect'])->name('wordpress.disconnect');

    // Integrations Page
    Route::get('/integrations', [App\Http\Controllers\Admin\SettingController::class, 'integrations'])->name('admin.integrations');
    Route::get('/developer-portal', [App\Http\Controllers\Admin\SettingController::class, 'developerPortal'])->name('admin.developer.index');
});

// WordPress / WooCommerce Public 1-Click Connect Routes
Route::get('/wordpress/oauth/connect', [WordPressController::class, 'initiateOAuth'])->name('wordpress.oauth.connect');
Route::get('/wordpress/oauth/authorize', [WordPressController::class, 'authorizeOAuth'])->name('wordpress.oauth.authorize');

// Shopify Public OAuth Routes (Outside Auth Middleware)
Route::get('/shopify/connect', [ShopifyController::class, 'connect'])->name('shopify.connect');
Route::get('/shopify/callback', [ShopifyController::class, 'callback'])->name('shopify.callback');

// Shopify App Iframe and Sync Routes (Outside Middleware)
Route::get('/app', [ShopifyController::class, 'appIndex'])->name('shopify.app.index');
Route::get('/shopify/sync', [ShopifyController::class, 'syncOrders'])->name('shopify.sync');
 
// Public Shopify Webhooks (No Auth, No CSRF)
Route::post('/shopify/webhook/{topic?}', [\App\Http\Controllers\ShopifyController::class, 'handleWebhook'])
    ->where('topic', '.*')
    ->name('shopify.webhook');
Route::post('/shopify/webhook/callback', [\App\Http\Controllers\ShopifyController::class, 'handleWebhook'])->name('shopify.webhook.generic');

// Third-party & Public APIs 
Route::post('/get-city-state', [CourierOrderController::class, 'getCityState'])->name('getCityState');
Route::post('getCityState/{pincode}', function ($pincode) {
    return getCityState($pincode);
})->name('get_city_state');

// Admin routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/fetch-ndr', [App\Http\Controllers\Admin\CourierOrderController::class, 'fetchNdr'])->name('fetch.ndr');
});

Route::get('/register', [HomeController::class, 'create'])->name('create');
Route::post('register', [HomeController::class, 'register'])->name('register');
Route::post('/verify-otp', [HomeController::class, 'verifyRegisterOTP'])->name('verify.otp');
Route::post('/resend-otp', [HomeController::class, 'resendRegisterOTP'])->name('resend.otp');
Route::post('/lost-couriers', [CourierOrderController::class, 'storeLost'])->name('lost-couriers.store');
Route::get('/lost-couriers/{courier_id}', [CourierOrderController::class, 'showLost'])->name('lost-couriers.show');
Route::get('/labelPrintMobile', [XpressbeeController::class,'labelPrintMobile'])->name('labelPrintMobile');