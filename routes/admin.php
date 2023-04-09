<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourierOrderController;
use App\Http\Controllers\Admin\SettingController;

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