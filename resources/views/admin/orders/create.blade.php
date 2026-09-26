@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Create Order';
@endphp


@section('title', __('Create Order'))

@section('page-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .form-group {
        margin-bottom: 0.5rem;
    }

    .btn-square {
        width: 36px;
        height: 36px;
        font-size: 10px;
    }

    .select2-selection--single {
        height: 38px !important
    }
</style>
@endsection

@section('content')
<form action="{{ route('admin.orders.store') }}" method="POST" class="needs-validation" novalidate enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-header d-flex">
                    <div class="head-label text-center">
                        <h5 class="card-title mb-0">{{ __('Create Order') }}</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-lg-3">
                            <label>{{ __('Order ID') }}</label>
                            <input type="text" required="" class="form-control" name="order_id" placeholder="Courier Id" value="{{ old('order_id') ?: time() }}">
                            @include('layouts.sections.input-error', [ 'field' => 'order_id' ])
                        </div>
                        <div class="form-group col-lg-3" style="display: none;">
                            <label>{{ __('Courier Category') }}</label>
                            <select id="courier_category" required="" name="courier_category" class="form-control">
                                <option value="B2C" {{ (request('category') == 'B2C' || request('courier_category') == 'B2C' || old('courier_category', $clonedOrder->courier_category ?? 'B2C') == 'B2C') ? 'selected' : '' }}>{{ __('B2C (Business to Consumer)') }}</option>
                                <option value="B2B" {{ (request('category') == 'B2B' || request('courier_category') == 'B2B' || old('courier_category', $clonedOrder->courier_category ?? '') == 'B2B') ? 'selected' : '' }}>{{ __('B2B (Business to Business)') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'courier_category' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Courier Type') }}</label>
                            <select id="courier_type" required="" name="courier_type" class="form-control">
                                <option value="">{{ __('Select Courier Type') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'courier_type' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Payment Method') }}</label>
                            <select id="paymenttype" required="" name="payment_method" class="form-control">
                                <option value="COD" {{ old('payment_method', $clonedOrder->payment_method ?? '') == "COD" ? "selected" : "" }}>{{ __('Cash on Delivery') }}</option>
                                <option value="Prepaid" {{ old('payment_method', $clonedOrder->payment_method ?? 'Prepaid') == "Prepaid" ? "selected" : "" }}>{{ __('Prepaid') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'payment_method' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Transport Mode') }}</label>
                            <select id="transport_mode" name="transport_mode" class="form-control">
                                <option value="Surface" {{ old('transport_mode', $clonedOrder->transport_mode ?? 'Surface') == "Surface" ? "selected" : "" }}>{{ __('Surface') }}</option>
                                <option value="Express" {{ old('transport_mode', $clonedOrder->transport_mode ?? '') == "Express" ? "selected" : "" }}>{{ __('Express') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'transport_mode' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Client Name') }}</label>
                            @if(Auth::user()->type == 0)
                                <select name="vendor_id" id="vendor_id" class="form-control js-example-basic-single">
                                    <option value="">Select</option>
                                    @foreach($vendorData as $key=>$value)
                                    <option value="{{$vendorData[$key]->id}}" {{ old('vendor_id', $clonedOrder->vendor_id ?? '') == $vendorData[$key]->id ? 'selected' : '' }}>{{$vendorData[$key]->name}}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                                <input type="hidden" name="vendor_id" id="vendor_id" value="{{ Auth::user()->id }}">
                            @endif
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Warehouse') }}</label>
                            <select name="warehouse_id" id="warehouse_id" class="form-control">
                                <option value="">{{ __('Select Warehouse') }}</option>
                                @php 
                                    $warehouseId = old('warehouse_id', $clonedOrder->warehouse_id ?? '');
                                @endphp
                                @if($warehouseId)
                                    <option value="{{ $warehouseId }}" selected>{{ __('Loading...') }}</option>
                                @endif
                            </select>
                        </div>
                        <!-- <div class="form-group col-lg-3">
                            <label>{{ __('Seller Name') }}</label>
                            <input type="text" id="seller_name" name="seller_name" class="form-control" value="{{ old('seller_name', $clonedOrder->seller_name ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'seller_name' ])
                        </div> -->
                        <div class="form-group col-lg-3">
                            <label id="cod_amt_label">{{ __('COD Amount') }}</label>
                            <input type="text" id="cod_amt" name="cod_amt" class="form-control" value="{{ old('cod_amt', $clonedOrder->cod_amt ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'cod_amt' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('AWB Number') }} <small class="text-muted">(Optional)</small></label>
                            <input type="text" id="awb_number" name="awb_number" class="form-control" placeholder="{{ __('AWB Number') }}" value="{{ old('awb_number') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'awb_number' ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Shipping Information') }}</h5>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('First Name') }}</label>
                            <input type="text" name="shipping_name" id="shipping_name" autocomplete="nope" required="" class="form-control" placeholder="{{ __('First Name') }}" value="{{ old('shipping_name', $clonedOrder->shippingDetail->first_name ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_name' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Last name') }}</label>
                            <input type="text" name="shipping_lname" autocomplete="nope" id="shipping_lname" class="form-control" placeholder="{{ __('Last Name') }}" value="{{ old('shipping_lname', $clonedOrder->shippingDetail->last_name ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_lname' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Company Name') }}</label>
                            <input type="text" name="shipping_company_name" id="shipping_company_name" autocomplete="nope" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ old('shipping_company_name', $clonedOrder->shippingDetail->company_name ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_company_name' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address') }}</label>
                            <textarea class="form-control" id="shipping_address_1" autocomplete="nope" required="" name="shipping_address_1" placeholder="{{ __('Shipping Address') }}">{{ old('shipping_address_1', $clonedOrder->shippingDetail->address_1 ?? '') }}</textarea>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_address_1' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address 2') . ' (Optional)' }}</label>
                            <textarea class="form-control" autocomplete="nope" name="shipping_address_2" id="shipping_address_2" placeholder="{{ __('Address 2') }}">{{ old('shipping_address_2', $clonedOrder->shippingDetail->address_2 ?? '') }}</textarea>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_address_2' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Pin Code') }}</label>
                            <input type="number" name="shipping_pincode" id="shipping_pincode" autocomplete="nope" required="" class="form-control shipping-billing-pincode" placeholder="{{ __('Pin Code') }}" value="{{ old('shipping_pincode', $clonedOrder->shippingDetail->pin_code ?? '') }}">
                            <span class="errormsg text-danger" id="errormsg" style="font-weight: bold;"></span>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_pincode' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('City') }}</label>
                            <input type="text" name="shipping_city" autocomplete="nope" id="shipping_getcity" required="" class="form-control city" placeholder="{{ __('City') }}" value="{{ old('shipping_city', $clonedOrder->shippingDetail->city ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_city' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('State') }}</label>
                            <input type="text" name="shipping_state" autocomplete="nope" id="shipping_getstate" required="" class="form-control state" placeholder="{{ __('State') }}" value="{{ old('shipping_state', $clonedOrder->shippingDetail->state ?? '') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_state' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Phone') }}</label>
                            <input type="text" name="shipping_phone" id="shipping_phone" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Phone') }}" value="{{ old('shipping_phone', $clonedOrder->shippingDetail->phone ?? '') }}">
                            <small id="phone-error" class="text-danger" style="display: none;">Please enter a valid 10-digit phone number.</small>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_phone' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Alternative Phone') }}</label>
                            <input type="text" name="shipping_Alternative_phoneno" id="shipping_Alternative_phoneno" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Alternative Phone') }}" value="{{ old('shipping_Alternative_phoneno', $clonedOrder->shippingDetail->Alternative_phoneno ?? '') }}">
                            <small id="phone-error" class="text-danger" style="display: none;">Please enter a valid 10-digit phone number.</small>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_Alternative_phoneno' ])
                        </div>
                    </div>
                    {{-- <div class="row">
                  <div class="form-group col-sm-12">
                      <input class="hyperlocal_check" type="checkbox" name="hyperlocal_check" value="1">
                      <label for="hyperlocal">
                          <span class="text-15">{{ __('Select For Hyperlocal Shipment') }}</span>
                    </label>
                    <span id="error" style="display: none;"></span>
                </div>
            </div> --}}
            <div id="hyperlocal" class="hyperlocal" style="display: none;">
                <div class="pac-card" id="pac-card">
                    <div>
                        <div id="label">
                            <input id="pac-input" type="text" placeholder="Enter a location" class="pac-target-input" autocomplete="off">
                            <div id="location-error"></div>
                        </div>
                    </div>
                    <div id="pac-container"></div>
                </div>
                <div class="map" id="map" style="width: 100%; height: 300px;">
                    <div style="height: 100%; width: 100%;">
                        <div style="overflow: hidden;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="col-lg-6 d-none d-md-block">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">{{ __('Billing Information') }}</h5>
                <br>
                @php 
                    $isSameAsShipping = old('toshipping_checkbox', $clonedOrder->billingDetail->same_as_shipping ?? 'on');
                    if($isSameAsShipping == 'YES') $isSameAsShipping = 'on';
                    if($isSameAsShipping == 'NO') $isSameAsShipping = '';
                @endphp
                <input type="checkbox" id="toshipping_checkbox" name="toshipping_checkbox" {{ $isSameAsShipping == 'on' ? 'checked' : '' }}>
                <em>{{ __('Check this box if Shipping and Billing Information are the same.') }}</em>
            </div>
            <div class="card-body ">
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label>{{ __('First Name') }}</label>
                        <input type="text" name="billing_name" id="billing_shipping_name" autocomplete="nope" class="form-control" placeholder="{{ __('First Name') }}" value="{{ old('billing_name', $clonedOrder->billingDetail->first_name ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_name' ])
                    </div>
                    <div class="form-group col-sm-6">
                        <label>{{ __('Last name') }}</label>
                        <input type="text" name="billing_lname" autocomplete="nope" id="billing_shipping_lname" class="form-control" placeholder="{{ __('Last Name') }}" value="{{ old('billing_lname', $clonedOrder->billingDetail->last_name ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_lname' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-12">
                        <label>{{ __('Company Name') }}</label>
                        <input type="text" name="billing_company_name" id="billing_shipping_company_name" autocomplete="nope" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ old('billing_company_name', $clonedOrder->billingDetail->company_name ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_company_name' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label>{{ __('Address') }}</label>
                        <textarea class="form-control" autocomplete="nope" name="billing_address_1" id="billing_shipping_address_1" required="" placeholder="{{ __('Shipping Address') }}">{{ old('billing_address_1', $clonedOrder->billingDetail->address_1 ?? '') }}</textarea>
                        @include('layouts.sections.input-error', [ 'field' => 'billing_address_1' ])
                    </div>
                    <div class="form-group col-sm-6">
                        <label>{{ __('Address 2') . ' (Optional)' }}</label>
                        <textarea class="form-control" autocomplete="nope" name="billing_address_2" id="billing_shipping_address_2" placeholder="{{ __('Address 2') }}">{{ old('billing_address_2', $clonedOrder->billingDetail->address_2 ?? '') }}</textarea>
                        @include('layouts.sections.input-error', [ 'field' => 'billing_address_2' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-12">
                        <label>{{ __('Pin Code') }}</label>
                        <input type="number" name="billing_pincode" id="billing_shipping_pincode" autocomplete="nope" class="form-control shipping-billing-pincode" placeholder="{{ __('Pin Code') }}" value="{{ old('billing_pincode', $clonedOrder->billingDetail->pin_code ?? '') }}">
                        <span class="errormsg text-danger" id="errormsg" style="font-weight: bold;"></span>
                        @include('layouts.sections.input-error', [ 'field' => 'billing_pincode' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label>{{ __('City') }}</label>
                        <input type="text" name="billing_city" autocomplete="nope" id="billing_shipping_getcity" class="form-control city" placeholder="{{ __('City') }}" value="{{ old('billing_city', $clonedOrder->billingDetail->city ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_city' ])
                    </div>
                    <div class="form-group col-sm-6">
                        <label>{{ __('State') }}</label>
                        <input type="text" name="billing_state" autocomplete="nope" id="billing_shipping_getstate" class="form-control state" placeholder="{{ __('State') }}" value="{{ old('billing_state', $clonedOrder->billingDetail->state ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_state' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label>{{ __('Phone') }}</label>
                        <input type="text" name="billing_phone" id="billing_shipping_phone" autocomplete="nope" class="form-control" placeholder="{{ __('Phone') }}" value="{{ old('billing_phone', $clonedOrder->billingDetail->phone ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_phone' ])
                    </div>
                    <div class="form-group col-sm-6">
                        <label>{{ __(' Alternative Phone') }}</label>
                        <input type="text" name="billing_Alternative_phoneNo" id="billing_shipping_Alternative_phoneno" autocomplete="nope" class="form-control" placeholder="{{ __('Alternative Phone') }}" value="{{ old('billing_Alternative_phoneNo', $clonedOrder->billingDetail->Alternative_phoneNo ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_Alternative_phoneNo' ])
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-12">
                        <label>{{ __('GST Number') }}</label>
                        <input type="text" name="billing_gst_number" maxlength="15" id="billings_gst_number" autocomplete="nope" class="form-control" placeholder="{{ __('GST Number') }}" value="{{ old('billing_gst_number', $clonedOrder->billingDetail->gst_number ?? '') }}">
                        @include('layouts.sections.input-error', [ 'field' => 'billing_gst_number' ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                            <thead>
                                <tr>
                                    <th>{{ __('Product') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Amount') . '(' . env('CURRENCY', 'Rs.') . ')' }}</th>
                                    <th>{{ __('SKU') . ' (Optional)' }}</th>
                                    <th>{{ __('Add More') }}</th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapper" class="product_table_tbody">
                                @php
                                    $clonedProducts = [];
                                    if (isset($clonedOrder) && $clonedOrder->products) {
                                        foreach ($clonedOrder->products as $p) {
                                            $clonedProducts[] = [
                                                'product_name' => $p->name,
                                                'product_qty' => $p->qty,
                                                'product_price' => $p->amount,
                                                'product_sku' => $p->sku,
                                            ];
                                        }
                                    }
                                    $products = old('products', $clonedProducts);
                                @endphp
                                @if(!empty($products))
                                    @foreach($products as $index => $product)
                                    <tr id="customerfield{{ $index }}" data-tax-slab="{{ $product['tax_slab'] ?? 0 }}" data-tax-included="{{ $product['TaxIncluded'] ?? 0 }}">
                                        <td>
                                            <input type="text" autocomplete="nope" id="perproduct_ids{{ $index }}" name="products[{{ $index }}][product_name]" required="" class="form-control" placeholder="{{ __('Product Name') }}" value="{{ $product['product_name'] ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" autocomplete="nope" name="products[{{ $index }}][product_qty]" id="basic_unit{{ $index }}" class="form-control product-qty-input" required="" value="{{ $product['product_qty'] ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" autocomplete="nope" id="productrate{{ $index }}" name="products[{{ $index }}][product_price]" required="" class="form-control product-price-input" placeholder="{{ __('Amount') }}" value="{{ $product['product_price'] ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" autocomplete="nope" id="productsku{{ $index }}" name="products[{{ $index }}][product_sku]" class="form-control product-sku-input" placeholder="{{ __('SKU') }}" value="{{ $product['product_sku'] ?? '' }}">
                                            <small class="text-danger sku-error" style="display: none;"></small>
                                            <input type="hidden" id="product_id{{ $index }}" name="products[{{ $index }}][product_id]" class="form-control" value="{{ $product['product_id'] ?? '' }}">
                                            <input type="hidden" class="row-tax-slab" value="{{ $product['tax_slab'] ?? 0 }}">
                                            <input type="hidden" class="row-tax-included" value="{{ $product['TaxIncluded'] ?? 0 }}">
                                        </td>
                                        <td>
                                            @if($index == 0)
                                                <a class="btn btn-primary btn-sm btn-square" id="addmorefields" href="javascript:void(0);" title="Product"><i class="fas fa-plus"></i><i class="fas fa-1"></i></a>
                                            @else
                                                <a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" onclick="removediv({{ $index }});" title="Remove Field"><i class="fas fa-minus"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                <tr id="customerfield0" data-tax-slab="0" data-tax-included="0">
                                    <td>
                                        <input type="text" autocomplete="nope" id="perproduct_ids0" name="products[0][product_name]" required="" class="form-control" placeholder="{{ __('Product Name') }}" value="">
                                    </td>
                                    <td>
                                        <input type="text" autocomplete="nope" name="products[0][product_qty]" id="basic_unit0" class="form-control product-qty-input" required="" value="">
                                    </td>
                                    <td>
                                        <input type="text" autocomplete="nope" id="productrate0" name="products[0][product_price]" required="" class="form-control product-price-input" placeholder="{{ __('Amount') }}" value="">
                                    </td>
                                    <td>
                                        <input type="text" autocomplete="nope" id="productsku0" name="products[0][product_sku]" class="form-control product-sku-input" placeholder="{{ __('SKU') }}" value="">
                                        <small class="text-danger sku-error" style="display: none;"></small>
                                        <input type="hidden" id="product_id0" name="products[0][product_id]" class="form-control" value="">
                                        <input type="hidden" class="row-tax-slab" value="0">
                                        <input type="hidden" class="row-tax-included" value="0">
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm btn-square" id="addmorefields" href="javascript:void(0);" title="Product"><i class="fas fa-plus"></i><i class="fas fa-1"></i></a>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row" id="b2b_fields_container" style="display: none;">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0">{{ __('B2B Information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Number') }} *</label>
                            <input type="text" class="form-control" name="inv_num" id="inv_num" placeholder="{{ __('Invoice Number') }}" value="{{ old('inv_num') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'inv_num' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Amount') }} *</label>
                            <input type="number" class="form-control" name="inv_amt" id="inv_amt" placeholder="{{ __('Invoice Amount') }}" value="{{ old('inv_amt') }}" step="0.01">
                            @include('layouts.sections.input-error', [ 'field' => 'inv_amt' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Box Count') }} *</label>
                            <input type="number" min="1" class="form-control" name="box_count" id="box_count" placeholder="{{ __('Box Count') }}" value="{{ old('box_count') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'box_count' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Description') }} *</label>
                            <input type="text" class="form-control" name="description" id="description" placeholder="{{ __('Description') }}" value="{{ old('description') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'description' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Document') }} *</label>
                            <input type="file" class="form-control" name="doc_file" id="doc_file" accept=".png,.jpg,.jpeg,.pdf">
                            @include('layouts.sections.input-error', [ 'field' => 'doc_file' ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ __('Weight') }}*</label>
                            <div class="input-group">
                                <input type="number" autocomplete="nope" min="0" onkeyup="alertFunction()" onkeypress="return /[0-9.]/.test(event.key)" name="weight" required id="weight" class="form-control" placeholder="{{ __('in kilo grams') }}" value="{{ old('weight', isset($clonedOrder) ? $clonedOrder->weight/1000 : '0.5') }}" step="any">
                            </div>
                            @include('layouts.sections.input-error', [ 'field' => 'weight' ])
                            <p class="mb-2">{{ __('eg: 5, 7 (in Kilo Grams(KG))') }}</p>
                        </div>

                        <div class="col-12">
                            <label class="form-label">{{ __('Dimensions') }}*</label>
                            <div class="row g-2">
                                <div class="col-sm-4">
                                    <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="length" name="length" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Length (CM)" value="{{ old('length', $clonedOrder->length ?? '10') }}">
                                </div>
                                <div class="col-sm-4">
                                    <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="breadth" name="breadth" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Breadth (CM)" value="{{ old('breadth', $clonedOrder->breadth ?? '10') }}">
                                </div>
                                <div class="col-sm-4">
                                    <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="height" name="height" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Height (CM)" value="{{ old('height', $clonedOrder->height ?? '10') }}">
                                </div>
                            </div>
                            @include('layouts.sections.input-error', [ 'field' => 'length' ])
                            @include('layouts.sections.input-error', [ 'field' => 'breadth' ])
                            @include('layouts.sections.input-error', [ 'field' => 'height' ])
                        </div>

                        <div class="col-12">
                            <label class="form-label mt-2">{{ __('Volumetric Weight') }}</label>
                            <div class="input-group">
                                <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="">
                                <input type="text" autocomplete="nope" name="vol_weight" id="vol_weight" class="form-control" placeholder="{{ __('Volumetric Weight') }}" value="{{ old('vol_weight') ?: '0' }}" readonly>
                                <span class="input-group-text">{{ __('Grams') }}</span>
                            </div>
                            @include('layouts.sections.input-error', [ 'field' => 'vol_weight' ])
                            <div id="errmsgbox" class="text-warning"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="form-group col-sm-6 d-none">
                        <label>{{ __('Shipping Charges') }}</label>
                        <input type="number" autocomplete="nope" name="shipping_charges" required="" class="form-control" placeholder="{{ __('Shipping Charges') }}" value="{{ old('shipping_charges') ?: '0' }}">
                        @include('layouts.sections.input-error', [ 'field' => 'shipping_charges' ])
                    </div>
                    <div class="form-group col-sm-6 d-none">
                        <label>{{ __('COD Charges') }}</label>
                        <input type="number" autocomplete="nope" name="cod_charges" required="" class="form-control" placeholder="{{ __('COD Charges') }}" value="{{ old('cod_charges') ?: '0' }}">
                        @include('layouts.sections.input-error', [ 'field' => 'cod_charges' ])
                    </div>
                    <div class="form-group col-sm-6 d-none">
                        <label>{{ __('Tax Amount') }}</label>
                        <input type="number" autocomplete="nope" name="tax_amount" id="tax_amount" required="" class="form-control" placeholder="{{ __('Tax Amount') }}" value="{{ old('tax_amount') ?: '0' }}">
                        <input type="hidden" name="TaxIncluded" id="TaxIncluded" value="{{ old('TaxIncluded', $clonedOrder->TaxIncluded ?? 0) }}">
                        @include('layouts.sections.input-error', [ 'field' => 'tax_amount' ])
                    </div>
                    <div class="form-group col-sm-6 d-none">
                        <label>{{ __('Discount') }}</label>
                        <input type="number" autocomplete="nope" name="discount" required="" class="form-control" placeholder="{{ __('Discount Applied') }}" value="{{ old('discount') ?: '0' }}">
                        @include('layouts.sections.input-error', [ 'field' => 'discount' ])
                    </div>
                    <input type="hidden" id="lat" name="latitude" value="">
                    <input type="hidden" id="lng" name="longitude" value="">
                    <input type="hidden" id="hyperlocal_address" name="hyperlocal_address" value="">
                    <input type="hidden" id="postal_code" name="postal_code" value="">
                    <button type="submit" name="submit" class="btn btn-primary">{{ __('Save') }}</button>&nbsp;
                    <a href="javascript: window.history.back();" name="cancel" class="btn btn-secondary flex-fill">{{ __('Cancel') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.js-example-basic-single').select2();

        // Auto-trigger vendor change if vendor is already selected
        var vendor_id_exist = $('#vendor_id').val();
        if(vendor_id_exist != ""){
            $('#vendor_id').trigger('change');
        }

        // Handle courier category change
        $('#courier_category').on('change', function() {
            var category = $(this).val();
            var courierTypeSelect = $('#courier_type');
            var selectedType = "{{ old('courier_type', $clonedOrder->courier_type ?? 'forward') }}";

            // Clear existing options
            courierTypeSelect.empty().append('<option value="">{{ __('Select Courier Type') }}</option>');

            if (category === 'B2C') {
                courierTypeSelect.append('<option value="forward" ' + (selectedType == "forward" ? "selected" : "") + '>{{ __('Forward') }}</option>');
                courierTypeSelect.append('<option value="reverse" ' + (selectedType == "reverse" ? "selected" : "") + '>{{ __('Reverse') }}</option>');
                $('#b2b_fields_container').hide();
                $('#inv_num, #inv_amt, #box_count, #description, #doc_file').prop('required', false);
            } else if (category === 'B2B') {
                courierTypeSelect.append('<option value="forward" ' + (selectedType == "forward" ? "selected" : "") + '>{{ __('Forward') }}</option>');
                $('#b2b_fields_container').show();
                $('#inv_num, #inv_amt, #box_count, #description, #doc_file').prop('required', true);
            }
        });

        // Handle courier type change - redirect to reverse order page if reverse is selected
        $('#courier_type').on('change', function() {
            var courierType = $(this).val();
            var category = $('#courier_category').val();

            if (category === 'B2C' && courierType === 'reverse') {
                window.location.href = "{{ route('admin.reverseQcOrderCreate') }}?courier_category=" + category;
            }
        });

        // Trigger change on page load if category is already selectedf
        $('#courier_category').trigger('change');

        var vendorRange = null;
        var vendorId = null;

        $('#vendor_id').on('change', function() {
            var vendorId = $(this).val();
            var $nextVendorOrderNo = $('#next_vendor_order_no');
            var $vendorRangeError = $('#vendor_range_error');
            var $vendorRangeInfo = $('#vendor_range_info');
            var $warehouseSelect = $('#warehouse_id');

            // Clear previous values
            $nextVendorOrderNo.val('');
            $vendorRangeError.text('');
            $vendorRangeInfo.text('');
            vendorRange = null;

            // Clear warehouse dropdown
            $warehouseSelect.empty().append('<option value="">{{ __("Select Warehouse") }}</option>');

            if (vendorId) {
                // Fetch vendor order number
                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.getNextVendorOrderNo') }}",
                    data: {
                        'vendor_id': vendorId,
                        '_token': "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            $nextVendorOrderNo.val(response.next_vendor_order_no);
                            vendorRange = response.range;
                            $vendorRangeInfo.text('Available range: ' + response.range.start + ' - ' + response.range.end);
                        } else {
                            $vendorRangeError.text(response.message);
                            $nextVendorOrderNo.val('');
                        }
                    },
                    error: function() {
                        $vendorRangeError.text('Error fetching vendor order number.');
                    }
                });

                // Fetch warehouses for the selected vendor
                $.ajax({
                    type: 'GET',
                    url: "{{ route('admin.getWarehousesByVendor') }}",
                    data: {
                        'user_id': vendorId
                    },
                    success: function(warehouses) {
                        if (warehouses.length > 0) {
                            warehouses.forEach(function(warehouse) {
                                var displayText = warehouse.warehouse_name + ', ' + warehouse.address + ', ' + warehouse.city + ', ' + warehouse.state;
                                var isSelected = (warehouse.id == "{{ old('warehouse_id', $clonedOrder->warehouse_id ?? '') }}") ? 'selected' : '';
                                $warehouseSelect.append('<option value="' + warehouse.id + '" ' + isSelected + '>' + displayText + '</option>');
                            });
                        }
                    },
                    error: function() {
                        console.log('Error fetching warehouses.');
                    }
                });
            }
        });

        // Auto-trigger for vendor login (type 1) and validation check
        $(document).ready(function () {
            var vendor_id_exist = $('#vendor_id').val();
            if(vendor_id_exist != ""){
                // We need to fetch warehouses and order no, but avoid wiping existing warehouse selection if it came from old()
                var current_warehouse = "{{ old('warehouse_id', $clonedOrder->warehouse_id ?? '') }}";
                
                // Trigger the vendor change but we'll need to handle the warehouse selection after it loads
                $('#vendor_id').trigger('change');
            }
        });
        // validation check for vendor order create

        // Verify vendor order number when changed
        $('#next_vendor_order_no').on('change', function() {
            var value = $(this).val();
            var $vendorRangeError = $('#vendor_range_error');
            var vendorId = $('#vendor_id').val();

            if (!vendorId || !value) {
                return;
            }

            // First check if number is within range
            if (vendorRange) {
                if (value < vendorRange.start || value > vendorRange.end) {
                    $vendorRangeError.text('Number must be between ' + vendorRange.start + ' and ' + vendorRange.end);
                    return;
                }
            }

            // Then verify if number is already used
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.verifyVendorOrderNo') }}",
                data: {
                    'vendor_id': vendorId,
                    'vendor_order_no': value,
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        $vendorRangeError.text('');
                    } else {
                        $vendorRangeError.text(response.message);
                    }
                },
                error: function() {
                    $vendorRangeError.text('Error verifying vendor order number.');
                }
            });
        });

        // Validate before form submission
        $('form').on('submit', function(e) {
            var value = $('#next_vendor_order_no').val();
            var $vendorRangeError = $('#vendor_range_error');

            if (vendorRange) {
                var intValue = parseInt(value, 10);
                var intStart = parseInt(vendorRange.start, 10);
                var intEnd = parseInt(vendorRange.end, 10);
                if (intValue < intStart || intValue > intEnd) {
                    e.preventDefault();
                    $vendorRangeError.text('Number must be between ' + intStart + ' and ' + intEnd);
                    return false;
                }
            }

            // If there's an error message, prevent form submission
            if ($vendorRangeError.text()) {
                e.preventDefault();
                return false;
            }
        });
    });
    $(document).ready(function() {
        $("#shipping_name").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_name").val(firstNameValue);
            }
        });

        $("#shipping_lname").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_lname").val(firstNameValue);
            }
        });

        $("#shipping_company_name").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_company_name").val(firstNameValue);
            }
        });

        $("#shipping_address_1").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_address_1").val(firstNameValue);
            }
        });

        $("#shipping_address_2").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_address_2").val(firstNameValue);
            }
        });

        $("#shipping_pincode").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_pincode").val(firstNameValue);
            }
        });

        $("#shipping_getcity").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_getcity").val(firstNameValue);
            }
        });

        $("#shipping_getstate").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_getstate").val(firstNameValue);
            }
        });

        $("#shipping_phone").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_phone").val(firstNameValue);
            }
        });
        $("#shipping_Alternative_phoneno").blur(function() {
            var firstNameValue = $(this).val();
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_Alternative_phoneno").val(firstNameValue);
            }
        });

        function syncShippingToBilling() {
            if ($("#toshipping_checkbox").prop('checked') == true) {
                $("#billing_shipping_name").val($("#shipping_name").val());
                $("#billing_shipping_lname").val($("#shipping_lname").val());
                $("#billing_shipping_company_name").val($("#shipping_company_name").val());
                $("#billing_shipping_address_1").val($("#shipping_address_1").val());
                $("#billing_shipping_address_2").val($("#shipping_address_2").val());
                $("#billing_shipping_pincode").val($("#shipping_pincode").val());
                $("#billing_shipping_getcity").val($("#shipping_getcity").val());
                $("#billing_shipping_getstate").val($("#shipping_getstate").val());
                $("#billing_shipping_phone").val($("#shipping_phone").val());
                $("#billing_shipping_Alternative_phoneno").val($("#shipping_Alternative_phoneno").val());
            }
        }

        $("#toshipping_checkbox").on("change click", function() {
            syncShippingToBilling();
        });

    });

    function alertFunction() {
        var total_weight = $("#weight").val();

        $('#errmsgbox').html('');

        // if (total_weight >= 50001) {
        //     $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");
        // }
        // weight change in gm to kg
        if (total_weight >= 50.1) {
            $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");
        }

        var l = $("#length").val();
        var b = $("#breadth").val();
        var h = $("#height").val();

        len = l.replace(/\s/g, '');
        bre = b.replace(/\s/g, '');
        hei = h.replace(/\s/g, '');

        var sum = len * bre * hei;
        var totalsum = sum / 5000;
        var weight = (totalsum * 1000);

        if (weight >= 50001) {
            $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");
        }
    }

    $(document).ready(function() {
        $('.calculate_vol_weight').trigger('change');
        $("#toshipping_checkbox").trigger('change');

        // Handle COD Amount based on Payment Method
        function handlePaymentMethodChange() {
            var paymentMethod = $('#paymenttype').val();
            var $codAmt = $('#cod_amt');
            var $codLabel = $('#cod_amt_label');

            if (paymentMethod === 'Prepaid') {
                $codAmt.val('0');
                $codAmt.prop('required', false);
                $codAmt.prop('readonly', true);
                $codLabel.html("{{ __('COD Amount') }}");
            } else if (paymentMethod === 'COD') {
                if ($codAmt.val() == '0') {
                    $codAmt.val('');
                }
                $codAmt.prop('required', true);
                $codAmt.prop('readonly', false);
                if ($codLabel.find('.text-danger').length === 0) {
                    $codLabel.append(' <span class="text-danger">*</span>');
                }
            }
        }

        $('#paymenttype').on('change', handlePaymentMethodChange);
        handlePaymentMethodChange();
    });

    $('.calculate_vol_weight').on("keyup, change", function() {
        $('#vol_weight').val('');
        var l = $("#length").val();
        var b = $("#breadth").val();
        var h = $("#height").val();
        var total_weight = $("#weight").val();

        len = l.replace(/\s/g, '');
        bre = b.replace(/\s/g, '');
        hei = h.replace(/\s/g, '');

        var sum = len * bre * hei;

        var totalsum = sum / 5000;
        var weight = (totalsum * 1000);

        $('#errmsgbox').html('');

        if (weight >= 50001)
            $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");

        if (total_weight >= 50001)
            $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");

        var bs = totalsum.toString().split(".")[0]; ///before
        var as = totalsum.toString().split(".")[1]; ///after

        $('#volumetric_weight').val(Math.round(weight));

        if (bs > 0) {
            $('#vol_weight').val(totalsum.toFixed(2));
            $("#weight_in").html("Kg");
        } else {
            $('#vol_weight').val(Math.round(weight));
            $("#weight_in").html("Grams");
        }
    });

    $('.shipping-billing-pincode').change(function() {
        var _eThis = $(this);
        var pincode = _eThis.val();
        var isSameAsShipping = $("#toshipping_checkbox").prop('checked') == true;
        var isShippingInput = _eThis.attr('id') === 'shipping_pincode';

        if (pincode == '') {
            if (_eThis.closest('.card').find('.city').val() != '') {
                _eThis.closest('.card').find('.city').val('');
            }
            if (_eThis.closest('.card').find('.state').val() != '') {
                _eThis.closest('.card').find('.state').val('');
            }
            if (isShippingInput && isSameAsShipping) {
                $("#billing_shipping_getcity").val('');
                $("#billing_shipping_getstate").val('');
            }
        } else {
            var ajaxUrl = "{{ route('get_city_state', ':pincode') }}";
            ajaxUrl = ajaxUrl.replace(':pincode', pincode);
            $.ajax({
                type: 'POST',
                url: ajaxUrl, //file which read zip code excel file
                data: {
                    'pincode': pincode
                },
                success: function(data) {
                    if (data == '') {
                        if (_eThis.closest('.card').find('.city').val() != '') {
                            _eThis.closest('.card').find('.city').val('');
                        }
                        if (_eThis.closest('.card').find('.state').val() != '') {
                            _eThis.closest('.card').find('.state').val('');
                        }
                        if (isShippingInput && isSameAsShipping) {
                            $("#billing_shipping_getcity").val('');
                            $("#billing_shipping_getstate").val('');
                        }
                        return false;
                    } else {
                        var getData = data;
                        if (typeof data != 'object') {
                            getData = $.parseJSON(data);
                        }
                        if (getData.city != '' && _eThis.closest('.card').find('.city').val() != getData.city) {
                            _eThis.closest('.card').find('.city').val(getData.city);
                            if (isShippingInput && isSameAsShipping) {
                                $("#billing_shipping_getcity").val(getData.city);
                            }
                        }
                        if (getData.state != '' && _eThis.closest('.card').find('.state').val() != getData.state) {
                            _eThis.closest('.card').find('.state').val(getData.state);
                            if (isShippingInput && isSameAsShipping) {
                                $("#billing_shipping_getstate").val(getData.state);
                            }
                        }
                    }
                },
            });
        }
    });

    // mobile number to order detail fetch and predefine
    $('#shipping_phone').on('change', function() {
        var phone = $(this).val();
        if (phone != '') {
            var phonePattern = /^\d{10}$/;
            if (!phonePattern.test(phone)) {
                $('#phone-error').show();
                $(this).css('border-color', '#ff3e1d');
            } else {
                $('#phone-error').hide();
                $(this).css('border-color', '#71dd37');

                var ajaxUrl = "{{ route('admin.getShipmentDetailByMobileNo') }}";
                $.ajax({
                    type: 'POST',
                    url: ajaxUrl,
                    data: {
                        'mobile_no': phone
                    },
                    beforeSend: function() {
                        $('.loader-main').show();
                    },
                    success: function(response) {
                        $('.loader-main').hide();
                        if (response.success && response.data && response.data.billing_detail) {
                            var billing = response.data.billing_detail;
                            var isSameAsShipping = $("#toshipping_checkbox").prop('checked') == true;

                            $('#shipping_name').val(billing.first_name || '');
                            $('#shipping_lname').val(billing.last_name || '');
                            $('#shipping_company_name').val(billing.company_name || '');
                            $('#shipping_address_1').val(billing.address_1 || '');
                            $('#shipping_address_2').val(billing.address_2 || '');
                            $('#shipping_pincode').val(billing.pin_code || '');
                            $('#shipping_getcity').val(billing.city || '');
                            $('#shipping_getstate').val(billing.state || '');
                            $('#shipping_phone').val(billing.phone || '');
                            $('#shipping_Alternative_phoneno').val(billing.Alternative_phoneNo || billing.Alternative_phoneno || '');

                            if (isSameAsShipping) {
                                $('#billing_shipping_name').val(billing.first_name || '');
                                $('#billing_shipping_lname').val(billing.last_name || '');
                                $('#billing_shipping_company_name').val(billing.company_name || '');
                                $('#billing_shipping_address_1').val(billing.address_1 || '');
                                $('#billing_shipping_address_2').val(billing.address_2 || '');
                                $('#billing_shipping_pincode').val(billing.pin_code || '');
                                $('#billing_shipping_getcity').val(billing.city || '');
                                $('#billing_shipping_getstate').val(billing.state || '');
                                $('#billing_shipping_phone').val(billing.phone || '');
                                $('#billing_shipping_Alternative_phoneno').val(billing.Alternative_phoneNo || billing.Alternative_phoneno || '');
                            }
                        }
                    },
                });
            }
        } else {
            $('#phone-error').hide();
            $(this).css('border-color', '');
        }
    });
    // mobile number to order detail fetch and predefine


    function recalculateTaxAmount() {
        var totalTax = 0;
        var hasTaxIncluded = 0;

        $('#field_wrapper tr').each(function() {
            var $row = $(this);
            var qty = parseFloat($row.find('input[name*="[product_qty]"]').val()) || 0;
            var price = parseFloat($row.find('input[name*="[product_price]"]').val()) || 0;
            var taxSlab = parseFloat($row.find('.row-tax-slab').val()) || 0;
            var taxIncluded = parseInt($row.find('.row-tax-included').val(), 10) || 0;

            if (taxIncluded === 1) {
                hasTaxIncluded = 1;
                // If tax is included, product price remains same and no extra tax added
            } else {
                // If tax is excluded (0), calculate tax slab % on product amount
                if (taxSlab > 0 && price > 0 && qty > 0) {
                    var lineAmount = price * qty;
                    var lineTax = lineAmount * (taxSlab / 100);
                    totalTax += lineTax;
                }
            }
        });

        $('#tax_amount').val(totalTax.toFixed(2));
        $('#TaxIncluded').val(hasTaxIncluded);
    }

    $(document).ready(function() {
        var addButton = $('#addmorefields');
        var wrapper = $('#field_wrapper');
        var x = {{ old('products') ? count(old('products')) : 1 }};
        // Prepare translated placeholders outside JS string
        var productNamePlaceholder = @json(__('Product Name'));
        var amountPlaceholder = @json(__('Amount'));
        var skuPlaceholder = @json(__('SKU'));

        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '" data-tax-slab="0" data-tax-included="0">' +
                '<td>' +
                '<input type="text" autocomplete="nope" id="perproduct_ids' + x + '" name="products[' + x + '][product_name]" required="" class="form-control" placeholder="' + productNamePlaceholder + '">' +
                '</td>' +
                '<td>' +
                '<input type="text" autocomplete="nope" name="products[' + x + '][product_qty]" id="basic_unit' + x + '" class="form-control product-qty-input" required="" value="1">' +
                '</td>' +
                '<td>' +
                '<input type="text" autocomplete="nope" id="productrate' + x + '" name="products[' + x + '][product_price]" required="" class="form-control product-price-input" placeholder="' + amountPlaceholder + '">' +
                '</td>' +
                '<td>' +
                '<input type="text" autocomplete="nope" id="productsku' + x + '" name="products[' + x + '][product_sku]" class="form-control product-sku-input" placeholder="' + skuPlaceholder + '">' +
                '<small class="text-danger sku-error" style="display: none;"></small>' +
                '<input type="hidden" id="products_id' + x + '" name="products[' + x + '][products_id]" class="form-control">' +
                '<input type="hidden" class="row-tax-slab" value="0">' +
                '<input type="hidden" class="row-tax-included" value="0">' +
                '</td>' +
                '<td>' +
                '<a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" onclick="removediv(' + x + ');" title="Remove Field"><i class="fas fa-minus"></i></a>' +
                '</td>' +
                '</tr>';
            x++;
            $(wrapper).append(fieldHTML);
            $('.js-example-data-array').select2();
        });

        // Recalculate tax when qty or price changes
        $(document).on('input change', '.product-qty-input, .product-price-input', function() {
            recalculateTaxAmount();
        });

        // Product SKU lookup handler
        $(document).on('change', '.product-sku-input', function() {
            var $skuInput = $(this);
            var sku = $skuInput.val().trim();
            var $row = $skuInput.closest('tr');
            var $errorSmall = $skuInput.siblings('.sku-error');
            var vendorId = $('#vendor_id').val();

            if (sku != '') {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.getProductDetailBySku') }}",
                    data: {
                        'sku': sku,
                        'vendor_id': vendorId,
                        '_token': "{{ csrf_token() }}"
                    },
                    beforeSend: function() {
                        $('.loader-main').show();
                    },
                    success: function(response) {
                        $('.loader-main').hide();
                        if (response.success && response.data && response.data.product) {
                            var product = response.data.product;
                            $errorSmall.hide().text('');
                            $skuInput.css('border-color', '#71dd37');

                            // Fill product row details
                            $row.find('input[name*="[product_name]"]').val(product.product_name || '');
                            $row.find('input[name*="[product_price]"]').val(product.product_price || '');

                            // Store tax_slab and TaxIncluded on the row
                            var taxSlab = product.tax_slab ? parseFloat(product.tax_slab) : 0;
                            var taxIncluded = (product.TaxIncluded !== undefined && product.TaxIncluded !== null) ? parseInt(product.TaxIncluded, 10) : 0;
                            $row.attr('data-tax-slab', taxSlab);
                            $row.attr('data-tax-included', taxIncluded);
                            $row.find('.row-tax-slab').val(taxSlab);
                            $row.find('.row-tax-included').val(taxIncluded);

                            // Recalculate Tax Amount for the order
                            recalculateTaxAmount();

                            // Fill dimensions and weight if available
                            if (product.length) $('#length').val(product.length);
                            if (product.width) $('#breadth').val(product.width);
                            if (product.height) $('#height').val(product.height);
                            if (product.productweight) $('#weight').val(product.productweight);

                            // Recalculate volumetric weight & alert checks
                            $('.calculate_vol_weight').trigger('change');
                            if (typeof alertFunction === 'function') {
                                alertFunction();
                            }
                        } else {
                            $errorSmall.show().text('No SKU found');
                            $skuInput.css('border-color', '#ff3e1d');
                            $row.attr('data-tax-slab', 0);
                            $row.attr('data-tax-included', 0);
                            $row.find('.row-tax-slab').val(0);
                            $row.find('.row-tax-included').val(0);
                            recalculateTaxAmount();
                        }
                    },
                    error: function() {
                        $('.loader-main').hide();
                        $errorSmall.show().text('No SKU found');
                        $skuInput.css('border-color', '#ff3e1d');
                    }
                });
            } else {
                $errorSmall.hide().text('');
                $skuInput.css('border-color', '');
                $row.attr('data-tax-slab', 0);
                $row.attr('data-tax-included', 0);
                $row.find('.row-tax-slab').val(0);
                $row.find('.row-tax-included').val(0);
                recalculateTaxAmount();
            }
        });

        $(document).on('input', '.product-sku-input', function() {
            var $skuInput = $(this);
            var $errorSmall = $skuInput.siblings('.sku-error');
            $errorSmall.hide().text('');
            $skuInput.css('border-color', '');
        });
    });

    function removediv(id) {
        var element = document.getElementById("customerfield" + id);
        if (element) {
            element.parentNode.removeChild(element);
            recalculateTaxAmount();
        }
    }

    $("#toshipping_checkbox").on("change", function(e) {
        var biil = $(this).is(":checked");
        if (biil) {
            $("[id^='billing_']").each(function() {
                var tmpID = this.id.split('billing_')[1];
                $(this).val($("#" + tmpID).val());
            });
        } else if (e.originalEvent) {
            // Only clear if triggered by user click, not by script
            $("[id^='billing_']").each(function() {
                $(this).val("");
            });
        }
    });

    document.getElementById('shipping_phone').addEventListener('input', function() {
        var phoneInput = this.value;
        var errorMsg = document.getElementById('phone-error');

        if (!/^\d{10}$/.test(phoneInput)) {
            errorMsg.style.display = 'block';
            this.style.borderColor = '#ff3e1d';
        } else {
            errorMsg.style.display = 'none';
            this.style.borderColor = '#71dd37';
        }
    });
</script>
@endsection
