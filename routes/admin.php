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
// Route::get('/rate_calculate', [XpressbeeController::class,'rate_calculate'])->name('rate_calculate');