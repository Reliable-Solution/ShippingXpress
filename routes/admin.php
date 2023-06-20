<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourierOrderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\XpressbeeController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/

Route::resource('orders', CourierOrderController::class);
Route::POST('/storeNew', [CourierOrderController::class,'storeNew'])->name('storeNew');
Route::get('/setting', [SettingController::class,'index'])->name('get_setting');
Route::POST('/add_setting', [SettingController::class,'addSetting'])->name('add_Setting');

// Xpressbee API route
Route::get('/token_generate', [XpressbeeController::class,'token_generate'])->name('token_generate');
Route::POST('/shipment_create', [XpressbeeController::class,'xpressbee_order_create'])->name('shipment_create');
Route::get('/cancel_order', [XpressbeeController::class,'xpressbee_cancel_order'])->name('cancel_order');
Route::get('/pickup_shipment', [XpressbeeController::class,'xpressbee_pickup_shipment'])->name('pickup_shipment');
Route::get('/track_order', [XpressbeeController::class,'xpressbee_track_order'])->name('track_order');
Route::post('/track_order_ajax', [XpressbeeController::class,'xpressbee_track_order_ajax'])->name('track_order_ajax');
// Route::get('/rate_calculate', [XpressbeeController::class,'rate_calculate'])->name('rate_calculate');

Route::get('shipments', [CourierOrderController::class,'shipmentShow'])->name('shipments');
Route::get('/report', [CourierOrderController::class,'report'])->name('report');