<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\CourierOrderController;
use App\Http\Controllers\Admin\XpressbeeController;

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
Route::get('/userlogin', [HomeController::class,'userlogin'])->name('userlogin');
Route::get('/userlogout', [HomeController::class,'userLogout'])->name('userlogout');
Route::post('/userlogin', [HomeController::class,'userlogin'])->name('userchecklogin');
Route::get('/otpverification', [HomeController::class,'otpverification'])->name('otpverification');
Route::post('/otpverification', [HomeController::class,'otpverification'])->name('userotpverification');

Route::get('/userorder', [HomeController::class,'orderPage'])->name('userorder');
Route::get('/orderDataFetch', [HomeController::class,'orderDataFetch'])->name('orderDataFetch');
Route::get('/trackOrder', [HomeController::class,'trackOrder'])->name('trackOrder');
Route::post('/trackorderajax', [HomeController::class,'xpressbee_track_order_ajax'])->name('trackorderajax');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', [ HomeController::class, 'index' ])->name('dashboard');
    Route::get('/CourierWiseDaraGet', [ HomeController::class, 'getCourierWiseDataCount' ])->name('CourierWiseDaraGet');
    Route::get('/ProductWiseDaraGet', [ HomeController::class, 'getCourierProductWiseDataCount' ])->name('ProductWiseDaraGet');
});
 
// Third-party APIs 
Route::POST('getCityState/{pincode}', function ($pincode) {
    return getCityState($pincode);
})->name('get_city_state');

// Admin routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/fetch-ndr', [App\Http\Controllers\Admin\CourierOrderController::class, 'fetchNdr'])->name('fetch.ndr');
});

Route::get('/labelPrintMobile', [XpressbeeController::class,'labelPrintMobile'])->name('labelPrintMobile');
Route::post('/admin/xpressbee/bulk-order-create', [XpressbeeController::class, 'xpressbee_bulk_order_create'])->name('admin.xpressbee_bulk_order_create');