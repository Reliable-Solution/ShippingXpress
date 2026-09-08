<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourierOrderController;
use App\Http\Controllers\Admin\RemittanceImportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\XpressbeeController;
use App\Http\Controllers\Admin\PincodeServiceabilityController;
use App\Http\Controllers\Admin\RateCartController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\VendorPaymentRequestController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ProductMasterController;
use App\Http\Controllers\Admin\WeightDiscrepanciesController;
use App\Http\Controllers\Admin\CreditNoteController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TrackingController;
use App\Models\Staff;
use App\Http\Controllers\CodPlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\DemoVideoController;
use App\Http\Controllers\Admin\CourierCredentialController;
use App\Http\Controllers\Admin\WhatsappSettingController;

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

// Vendor routes with verification check
Route::middleware(['vendor.verified'])->group(function () {
    Route::resource('orders', CourierOrderController::class);
    Route::get('/reverseQcOrderCreate', [CourierOrderController::class, 'reverseQcOrderCreate'])->name('reverseQcOrderCreate');
    Route::post('/get-shipment-detail-by-mobile-no', [CourierOrderController::class, 'getShipmentDetailByMobileNo'])->name('getShipmentDetailByMobileNo');
    Route::post('/get-product-detail-by-sku', [CourierOrderController::class, 'getProductDetailBySku'])->name('getProductDetailBySku');
    Route::post('/get-next-vendor-order-no', [CourierOrderController::class, 'getNextVendorOrderNo'])->name('getNextVendorOrderNo');
    Route::post('/verify-vendor-order-no', [CourierOrderController::class, 'verifyVendorOrderNo'])->name('verifyVendorOrderNo');
    Route::get('/get-warehouses-by-vendor', [CourierOrderController::class, 'getWarehousesByVendor'])->name('getWarehousesByVendor');
    // Route::post('/get-city-state', [CourierOrderController::class, 'getCityState'])->name('getCityState');
    Route::get('/vendorOrder', [CourierOrderController::class, 'vendorOrder'])->name('vendorOrder');
    Route::get('/deleteOrder', [CourierOrderController::class, 'deleteOrder'])->name('deleteOrder');
    Route::get('/deleteMultipleOrder', [CourierOrderController::class, 'deleteMultipleOrder'])->name('deleteMultipleOrder');
    Route::get('/labelPrint', [XpressbeeController::class, 'labelPrint'])->name('labelPrint');
    Route::get('/labelPrintAll', [XpressbeeController::class, 'labelPrintAll'])->name('labelPrintAll');
    Route::get('/invoicePrintAll', [CourierOrderController::class, 'invoicePrintAll'])->name('invoicePrintAll');
    Route::get('/printPickList', [CourierOrderController::class, 'printPickList'])->name('printPickList');
    Route::get('/alllabelPrint', [XpressbeeController::class, 'alllabelPrint'])->name('alllabelPrint');
    Route::get('/labelDownload', [XpressbeeController::class, 'labelDownload'])->name('labelDownload');
    Route::get('/cancelMultipleOrder', [XpressbeeController::class, 'cancelMultipleOrder'])->name('cancelMultipleOrder');
    Route::POST('/storeNew', [CourierOrderController::class, 'storeNew'])->name('storeNew');
    Route::get('vendorShipmentShow', [CourierOrderController::class, 'vendorShipmentShow'])->name('vendorShipmentShow');
    Route::get('shipments', [CourierOrderController::class, 'shipmentShow'])->name('shipments');
    Route::get('/report', [CourierOrderController::class, 'report'])->name('report');
    Route::get('/dailyReport', [CourierOrderController::class, 'dailyReport'])->name('dailyReport');
    Route::get('delete_order', [CourierOrderController::class, 'deleteShipment'])->name('deleteShipments');
    Route::get('/parameterDeleteMultipleOrder', [CourierOrderController::class, 'parameterDeleteMultipleOrder'])->name('parameterDeleteMultipleOrder');
    Route::get('/restoreDeleteMultipleOrder', [CourierOrderController::class, 'restoreDeleteMultipleOrder'])->name('restoreDeleteMultipleOrder');
    Route::get('/deliveryShipmentCount', [CourierOrderController::class, 'deliveryShipmentCount'])->name('deliveryShipmentCount');
    Route::POST('/shipment_create', [XpressbeeController::class, 'xpressbee_order_create'])->name('shipment_create');
    Route::POST('/ndr_action', [XpressbeeController::class, 'ndr_action'])->name('ndr_action');
    Route::get('/xpressbee-cancel-order', [XpressbeeController::class, 'xpressbee_cancel_order'])->name('xpressbee.cancel_order');
    Route::get('/pickup_shipment', [XpressbeeController::class, 'xpressbee_pickup_shipment'])->name('pickup_shipment');
    Route::get('/pickup_shipment_selected', [XpressbeeController::class, 'xpressbee_pickup_shipment_selected'])->name('pickup_shipment_selected');
    Route::get('/track_order', [TrackingController::class, 'trackOrder'])->name('track_order');
    Route::post('/track_order_ajax', [TrackingController::class, 'trackOrderAjax'])->name('track_order_ajax');
    Route::post('/delhivery_pickup_shipment_request', [XpressbeeController::class, 'delhivery_pickup_shipment_request'])->name('delhivery_pickup_shipment_request');
    Route::get('/rto_shipment', [XpressbeeController::class, 'rto_shipment'])->name('rto_shipment');
    Route::match(['get', 'post'], '/shipmentSummaryReport', [CourierOrderController::class, 'shipmentSummaryReport'])->name('shipmentSummaryReport');
    Route::get('remittances', [CourierOrderController::class, 'remittancesShow'])->name('remittances');
    Route::get('remittances_detail', [CourierOrderController::class, 'remittancesDetailVednorShow'])->name('remittancesDetailVednorShow');
    Route::POST('/todayExpectedRemittance', [CourierOrderController::class, 'todayExpectedRemittance'])->name('todayExpectedRemittance');
    Route::get('ndrShipments/export', [CourierOrderController::class, 'exportNdrExcel'])->name('ndrShipments.export');
    Route::get('ndrShipments', [CourierOrderController::class, 'ndrShipmentShow'])->name('ndrShipments');
    Route::resource('warehouses', WarehouseController::class);
    Route::get('warehouses/bulk-order', [WarehouseController::class, 'getWarehousesForBulkOrder'])->name('warehouses.bulkOrder');
    Route::get('pickup-requests/get-warehouses', [\App\Http\Controllers\PickUpRequestController::class, 'getWarehousesByUser'])->name('pickup-requests.get-warehouses');
    Route::resource('pickup-requests', \App\Http\Controllers\PickUpRequestController::class);
    Route::get('/download-remittances', [CourierOrderController::class, 'downloadRemittances'])->name('download.remittances');
    Route::get('remittances/{id}/pdf', [CourierOrderController::class, 'downloadRemittancesPdf'])->name('download.remittances_pdf');
    Route::post('/update-shipping-charges', [CourierOrderController::class, 'updateShippingCharges'])->name('updateShippingCharges');
    Route::post('/update-weight', [CourierOrderController::class, 'updateWeight'])->name('updateWeight');
    Route::post('/update-shipment-details', [CourierOrderController::class, 'updateShipmentDetails'])->name('orders.updateShipmentDetails');
    Route::post('/dynamic-update', [CourierOrderController::class, 'dynamicUpdate'])->name('orders.dynamicUpdate');
    Route::post('/bulk-update-courier-company', [CourierOrderController::class, 'bulkUpdateCourierCompany'])->name('orders.bulkUpdateCourierCompany');
    Route::post('/orders/download-manifest', [CourierOrderController::class, 'downloadManifest'])->name('orders.downloadManifest');
    Route::get('/get-courier-counts', [CourierOrderController::class, 'getCourierCounts'])->name('orders.getCourierCounts');
    Route::post('/create-ekart-shipment', [CourierOrderController::class, 'createEkartShipment'])->name('orders.createEkartShipment');
    Route::post('/create-xpressbee-shipment', [CourierOrderController::class, 'createXpressbeeShipment'])->name('orders.createXpressbeeShipment');
    Route::post('/create-delhivery-Shipment', [CourierOrderController::class, 'createDelhiveryShipment'])->name('orders.createDelhiveryShipment');
    Route::post('/update-delhivery-Shipment', [CourierOrderController::class, 'updateDelhiveryShipment'])->name('orders.updateDelhiveryShipment');
    Route::post('/create-dtdc-shipment', [CourierOrderController::class, 'createDtdcShipment'])->name('orders.createDtdcShipment');
    Route::post('/create-amazon-shipment', [CourierOrderController::class, 'createAmazonShipment'])->name('orders.createAmazonShipment');
    Route::post('/create-shadowfax-shipment', [CourierOrderController::class, 'createShadowfaxShipment'])->name('orders.createShadowfaxShipment');
    Route::get('/orders-export', [CourierOrderController::class, 'exportOrders'])->name('orders.export');
    Route::get('/cancel-order', [CourierOrderController::class, 'cancelOrder'])->name('cancel_order');
    Route::get('/download-pod/{id}', [CourierOrderController::class, 'downloadPOD'])->name('orders.downloadPOD');
    Route::get('/get-order-shipment-rates', [CourierOrderController::class, 'getOrderShipmentRates'])->name('orders.getOrderShipmentRates');
    Route::post('/process-single-shipment', [CourierOrderController::class, 'processSingleShipment'])->name('orders.processSingleShipment');
    Route::get('rate_calculator', [XpressbeeController::class, 'showRateCalculator'])->name('rate_calculator');
    Route::post('rate_calculate', [XpressbeeController::class, 'showRateCalculator2'])->name('rate_calculate');
    Route::get('bulk-order', [CourierOrderController::class, 'bulkOrder'])->name('bulkOrder');
    Route::get('bulk-order/download-sample', [CourierOrderController::class, 'downloadBulkOrderSample'])->name('bulkOrder.downloadSample');
    Route::post('bulk-order/process-import', [CourierOrderController::class, 'processBulkOrderForImport'])->name('bulkOrder.process');
    Route::post('bulk-order/import-processed', [CourierOrderController::class, 'importProcessedOrders'])->name('bulkOrder.import');
    Route::post('bulk-order-create', [XpressbeeController::class, 'xpressbee_bulk_order_create'])->name('xpressbee_bulk_order_create');
    Route::get('pincode-serviceability', [PincodeServiceabilityController::class, 'index'])->name('pincode.serviceability');
    Route::post('xpressbees/serviceability', [PincodeServiceabilityController::class, 'checkXpressbeesServiceability'])->name('xpressbees.serviceability');
    Route::post('delhivery/serviceability', [PincodeServiceabilityController::class, 'checkDelhiveryServiceability'])->name('delhivery.serviceability');
    Route::post('export-serviceability', [PincodeServiceabilityController::class, 'exportServiceabilityFile'])->name('export.serviceability');
    Route::get('/my-rate-cart', [VendorController::class, 'myRateCart'])->name('vendor.my.rate.cart');
    Route::post('/calculate-vendor-rate', [CourierOrderController::class, 'calculateVendorRate'])->name('calculateVendorRate');
    Route::get('vendor-payment-requests', [VendorPaymentRequestController::class, 'index'])->name('vendorPaymentRequests');
    Route::post('vendor-payment-requests', [VendorPaymentRequestController::class, 'store'])->name('vendorPaymentRequests.store');
    Route::post('vendor-payment-requests/{id}/update', [VendorPaymentRequestController::class, 'update'])->name('vendorPaymentRequests.update');
    Route::get('vendor-payment-requests-ajax', [VendorPaymentRequestController::class, 'vendorAjaxList'])->name('vendorPaymentRequests.vendorAjax');
    Route::post('vendor-payment-requests/initiate-razorpay', [VendorPaymentRequestController::class, 'initiateRazorpay'])->name('vendorPaymentRequests.initiateRazorpay');
    Route::post('vendor-payment-requests/verify-razorpay', [VendorPaymentRequestController::class, 'verifyRazorpay'])->name('vendorPaymentRequests.verifyRazorpay');
    Route::post('vendor-payment-requests/utilize-cod', [VendorPaymentRequestController::class, 'utilizeCod'])->name('vendorPaymentRequests.utilizeCod');
    Route::resource('tickets', TicketController::class)->names('tickets');

    // Admin-only routes (no vendor verification needed)
    Route::get('/setting', [SettingController::class, 'index'])->name('get_setting');
    Route::POST('/add_setting', [SettingController::class, 'addSetting'])->name('add_Setting');

    // vendor route
    Route::GET('/vendorIndex', [SettingController::class, 'vendorIndex'])->name('vendorIndex');
    Route::get('/deleteVendor', [SettingController::class, 'deleteVendor'])->name('deleteVendor');
    Route::get('deleteVendorListing', [SettingController::class, 'deleteVendorListing'])->name('deleteVendorListing');
    Route::post('restore-vendor', [SettingController::class, 'restoreVendor'])->name('restoreVendor');
    Route::GET('/vendorAdd', [SettingController::class, 'vendorAdd'])->name('vendorAdd');
    Route::POST('/storeVendor', [SettingController::class, 'storeVendor'])->name('storeVendor');
    Route::GET('/vendorEdit/{id}', [SettingController::class, 'vendorEdit'])->name('vendorEdit');
    Route::match(['POST', 'PUT', 'PATCH'], '/updateVendor/{id}', [SettingController::class, 'updateVendor'])->name('updateVendor');
    Route::POST('/storeVendorRange', [SettingController::class, 'storeVendorRange'])->name('storeVendorRange');
    Route::GET('/vendorRange', [SettingController::class, 'vendorRange'])->name('vendorRange');
    Route::GET('/vendorRangeShow', [SettingController::class, 'vendorRangeShow'])->name('vendorRangeShow');
    Route::GET('/loginAsVendor/{id}', [SettingController::class, 'loginAsVendor'])->name('loginAsVendor');
    Route::GET('/switchBackToAdmin', [SettingController::class, 'switchBackToAdmin'])->name('switchBackToAdmin');

    // Profile update route (accessible by both admin and vendor)
    Route::GET('/profileUpdate', [SettingController::class, 'profileUpdate'])->name('profileUpdate');
    Route::POST('/updateProfile/{id}', [SettingController::class, 'updateProfile'])->name('updateProfile');

    // Vendor KYC Routes (accessible by vendor without verification)
    Route::get('/vendor/kyc', [SettingController::class, 'vendorKyc'])->name('vendor.kyc');
    Route::get('/vendor/kyc/details', [SettingController::class, 'vendorKycDetails'])->name('vendor.kyc.details');
    Route::post('/vendor/kyc/update', [SettingController::class, 'vendorKycUpdate'])->name('vendor.kyc.update');

    // Xpressbee API route
    Route::get('/token_generate', [XpressbeeController::class, 'token_generate'])->name('token_generate');

    Route::get('/order_status_update_cron', [XpressbeeController::class, 'order_status_update_cron'])->name('order_status_update_cron');

    // report route start
    Route::get('/admin/orders/blank-page', [CourierOrderController::class, 'showBlankPage'])->name('orders.showBlankPage');
    Route::get('/admin/orders/download-shipment-summary', [CourierOrderController::class, 'downloadShipmentSummary'])->name('orders.downloadShipmentSummary');

    Route::post('/toggle-vendor-booking', [SettingController::class, 'toggleVendorBooking'])->name('toggleVendorBooking');
    Route::post('/toggle-vendor-verification', [SettingController::class, 'toggleVendorVerification'])->name('toggleVendorVerification');
    Route::post('/toggle-vendor-send-message', [SettingController::class, 'toggleVendorSendMessage'])->name('toggleVendorSendMessage');
    Route::get('/pending-clients', [SettingController::class, 'pendingClients'])->name('pendingClients');
    Route::get('/kyc', [SettingController::class, 'kyc'])->name('kyc');
    Route::get('/kyc/{id}', [SettingController::class, 'getKycDetails'])->name('kyc.details');
    Route::post('/kyc/update/{id}', [SettingController::class, 'updateKyc'])->name('kyc.update');

    // Admin remittance routes
    Route::POST('/addRemittances', [CourierOrderController::class, 'addRemittances'])->name('addRemittances');
    Route::get('/remittances/import', [RemittanceImportController::class, 'show'])->name('remittances.import.show');
    Route::post('/remittances/import', [RemittanceImportController::class, 'import'])->name('remittances.import');

    // Admin vendor payment routes
    Route::get('vendor-payment-requests-show', [VendorPaymentRequestController::class, 'adminList'])->name('vendorPaymentRequests.list');
    Route::post('vendor-payment-requests/{id}/approve', [VendorPaymentRequestController::class, 'adminApprove'])->name('vendorPaymentRequests.approve');

    // Vendor Payment Manual Flow
    Route::get('vendor-payments', [App\Http\Controllers\Admin\VendorPaymentController::class, 'index'])->name('vendor-payments.index');
    Route::post('vendor-payments', [App\Http\Controllers\Admin\VendorPaymentController::class, 'store'])->name('vendor-payments.store');

    // Rate cart admin routes
    Route::get('/rate_carts', [RateCartController::class, 'index'])->name('rate_carts.index');
    Route::get('/rate_carts/compare', [RateCartController::class, 'compare'])->name('rate_carts.compare');
    Route::get('/create', [RateCartController::class, 'create'])->name('rate_carts.create');
    Route::post('/store', [RateCartController::class, 'store'])->name('rate_carts.store');
    Route::get('/{id}/edit', [RateCartController::class, 'edit'])->name('rate_carts.edit');
    Route::post('/{id}/update', [RateCartController::class, 'update'])->name('rate_carts.update');
    Route::delete('/{id}', [RateCartController::class, 'destroy'])->name('rate_carts.destroy');
    Route::post('/vendor/{vendor}/assign-rate-cart', [VendorController::class, 'assignRateCart'])->name('vendor.assignRateCart');
    Route::get('/vendor/{id}/rate-cart', [VendorController::class, 'showRateCart'])->name('vendor.rateCart');

    Route::resource('roles', RoleController::class)->names('roles');
    Route::resource('staff', StaffController::class)->names('staff');

    // Tracking routes
    Route::post('/tracking/get-status', [App\Http\Controllers\TrackingController::class, 'getTrackingStatus'])->name('tracking.get-status');
    Route::post('/tracking/get-history', [App\Http\Controllers\TrackingController::class, 'getTrackingHistory'])->name('tracking.get-history');

    Route::get('/codplan', [CodPlanController::class, 'index'])->name('codplan.index');
    Route::get('/cod-settings', [CodPlanController::class, 'cod_settings'])->name('codplan.settings');
    Route::post('/codplan/activate/{planId}', [CodPlanController::class, 'activate'])->name('codplan.activate');

    // Report routes
    Route::match(['get', 'post'], '/reports/order-report', [ReportController::class, 'orderReport'])->name('reports.orderReport');
    Route::get('/reports/order-report/export', [ReportController::class, 'exportOrderReport'])->name('reports.orderReport.export');
    Route::post('/reports/order-report/filters', [ReportController::class, 'getFilterOptions'])->name('reports.orderReport.filters');
    Route::match(['get', 'post'], '/reports/passbook', [ReportController::class, 'passbook'])->name('reports.passbook');
    Route::get('/reports/passbook/vendor/{vendorId}', [ReportController::class, 'vendorPassbook'])->name('reports.passbook.vendor');
    Route::get('/reports/my-passbook', [ReportController::class, 'myPassbook'])->name('reports.myPassbook');
    Route::get('/reports/recharge-history', [ReportController::class, 'rechargeHistory'])->name('reports.rechargeHistory');
    Route::post('/reports/recharge-history/update-status', [ReportController::class, 'updateRechargeStatus'])->name('reports.updateRechargeStatus');
    Route::get('/reports/recharge-history/vendor/{vendorId}', [ReportController::class, 'vendorRechargeHistory'])->name('reports.rechargeHistory.vendor');
    Route::get('/reports/payment-report', [ReportController::class, 'paymentReport'])->name('reports.paymentReport');
    Route::get('/reports/billing-invoice', [ReportController::class, 'billingInvoice'])->name('reports.billingInvoice');
    Route::get('reports/billing-invoice/{id}/pdf', [ReportController::class, 'invoicePdf'])->name('reports.invoice.pdf');
    Route::get('reports/billing-invoice/{id}/excel', [ReportController::class, 'invoiceExcel'])->name('reports.invoice.excel');

    // Demo Video CRUD routes
    Route::resource('demo-videos', DemoVideoController::class);
    Route::resource('product-master', ProductMasterController::class);
    Route::resource('weight-discrepancies', WeightDiscrepanciesController::class);
    Route::get('weight-discrepancies-get-rate-card', [WeightDiscrepanciesController::class, 'getRateCard'])->name('weight-discrepancies.getRateCard');
    Route::post('weight-discrepancies/{id}/status', [WeightDiscrepanciesController::class, 'updateStatus'])->name('weight-discrepancies.status');

    // COD Payout routes
    Route::get('/cod-payout', [App\Http\Controllers\Admin\CodPayoutController::class, 'index'])->name('cod-payout.index');
    Route::post('/cod-payout/update-status', [App\Http\Controllers\Admin\CodPayoutController::class, 'updateStatus'])->name('cod-payout.updateStatus');
    Route::get('/cod-payout/download/{id}', [App\Http\Controllers\Admin\CodPayoutController::class, 'download'])->name('cod-payout.download');

    // Credit Note routes
    Route::prefix('credit-notes')->name('credit-notes.')->group(function () {
        Route::get('/search-vendors', [CreditNoteController::class, 'searchVendors'])->name('searchVendors');
        Route::get('/export-excel', [CreditNoteController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/export-pdf/{id?}', [CreditNoteController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/get-awb-details', [CreditNoteController::class, 'getAwbDetails'])->name('getAwbDetails');
    });
    Route::resource('credit-notes', CreditNoteController::class)->names('credit-notes');

    Route::resource('courier-credentials', CourierCredentialController::class);
    Route::post('/orders/updateStatusByAwb' , [CourierOrderController::class, 'updateStatusByAwb'])->name('orders.updateStatusByAwb');

    // WhatsApp Settings Routes
    Route::get('/whatsapp-settings', [WhatsappSettingController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp-settings-update', [WhatsappSettingController::class, 'updateSetting'])->name('whatsapp.update_setting');
    Route::post('/whatsapp-settings/toggle', [WhatsappSettingController::class, 'toggleGlobalStatus'])->name('whatsapp.toggle_global_status');
    Route::post('/whatsapp-status-type-update/{id}', [WhatsappSettingController::class, 'updateStatusType'])->name('whatsapp.update_status_type');
    Route::post('/whatsapp-status-type-toggle/{id}', [WhatsappSettingController::class, 'toggleStatusType'])->name('whatsapp.toggle_status_type');
    Route::get('/whatsapp-services', [WhatsappSettingController::class, 'userServices'])->name('whatsapp.services');
    Route::post('/whatsapp-services/add', [WhatsappSettingController::class, 'addUserService'])->name('whatsapp.services.add');
    Route::post('/whatsapp-services/remove', [WhatsappSettingController::class, 'removeUserService'])->name('whatsapp.services.remove');

    // Notification Routes
    Route::get('/notifications/latest', [App\Http\Controllers\Admin\NotificationController::class, 'getLatest'])->name('notifications.latest');
    Route::post('/notifications/{id}/mark-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
});

    Route::get('/vendor/kyc', [SettingController::class, 'vendorKyc'])->name('vendor.kyc');
    Route::get('/vendor/kyc/details', [SettingController::class, 'vendorKycDetails'])->name('vendor.kyc.details');
    Route::post('/vendor/kyc/update', [SettingController::class, 'vendorKycUpdate'])->name('vendor.kyc.update');

