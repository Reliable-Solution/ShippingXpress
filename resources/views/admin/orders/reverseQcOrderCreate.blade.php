@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Reverse QC Order';
@endphp


@section('title', __('Create Order'))

@section('page-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-selection--single {
        height: 38px !important
    }

    .form-group {
        margin-bottom: 0.5rem;
    }

    .btn-square {
        width: 36px;
        height: 36px;
        font-size: 10px;
    }

    .cstm-switch {
        display: inline-flex;
        margin: 0;
        cursor: default;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        align-items: center;
    }

    .cstm-switch .cstm-switch-input {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    input[type=checkbox],
    input[type=radio] {
        box-sizing: border-box;
        padding: 0;
    }

    .cstm-switch .cstm-switch-description {
        margin-left: 0.5rem;
        transition: .3s color;
    }

    .cstm-switch .cstm-switch-input {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .cstm-switch .cstm-switch-input:not(:checked)~.cstm-switch-indicator {
        background: #e3ebf6 !important;
    }

    .cstm-switch .cstm-switch-indicator {
        position: relative;
        display: inline-block;
        width: 2.25rem;
        height: 1.25rem;
        transition: .3s border-color, .3s background-color;
        vertical-align: bottom;
        border: 1px solid #dce4ec;
        border-radius: 50px;
    }

    .cstm-switch .cstm-switch-indicator:before {
        position: absolute;
        top: 1px;
        left: 1px;
        width: calc(1.25rem - 4px);
        height: calc(1.25rem - 4px);
        content: '';
        transition: .3s left;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 40%);
    }

    .cstm-switch .cstm-switch-input:checked~.cstm-switch-indicator {
        background: #4c66fb;
    }

    .cstm-switch .cstm-switch-indicator {
        position: relative;
        display: inline-block;
        width: 2.25rem;
        height: 1.25rem;
        transition: .3s border-color, .3s background-color;
        vertical-align: bottom;
        border: 1px solid #dce4ec;
        border-radius: 50px;
    }

    .cstm-switch .cstm-switch-input:checked~.cstm-switch-indicator:before {
        left: calc(1rem + 1px);
    }

    .cstm-switch .cstm-switch-indicator:before {
        position: absolute;
        top: 1px;
        left: 1px;
        width: calc(1.25rem - 4px);
        height: calc(1.25rem - 4px);
        content: '';
        transition: .3s left;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 1px 2px 0rgba(0, 0, 0, .4);
    }

    .input-group>.custom-file {
        display: flex;
        align-items: center;
    }

    .input-group>.custom-file,
    .input-group>.custom-select,
    .input-group>.form-control,
    .input-group>.form-control-plaintext {
        position: relative;
        width: 1%;
        margin-bottom: 0;
        flex: 1 1 auto;
    }

    .custom-file-input {
        position: relative;
        z-index: 2;
        width: 100%;
        height: calc(1.5em + 0.75rem + 2px);
        margin: 0;
        opacity: 0;
    }

    .avatar-xl {
        width: 5.125rem;
        height: 5.125rem;
    }

    .avatar {
        position: relative;
        display: inline-block;
    }

    .avatar-xl .rounded {
        border-radius: 8px !important;
    }

    .avatar .rounded {
        border-radius: 6px !important;
    }

    .avatar .rounded {
        border-radius: 6px !important;
    }

    .avatar-img {
        width: 100%;
        height: 100%;
        -o-object-fit: cover;
        object-fit: cover;
    }

    .input-group {
        position: relative;
        display: flex;
        width: 100%;
        flex-wrap: wrap;
        align-items: stretch;
    }

    .mb-3,
    .my-3 {
        margin-bottom: 1rem !important;
    }

    .custom-control-label::before,
    .custom-file-label,
    .custom-select {
        transition: background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .custom-file-label {
        font-weight: 400;
        line-height: 1.5;
        position: absolute;
        z-index: 1;
        top: 0;
        right: 0;
        left: 0;
        height: calc(1.5em + 0.75rem + 2px);
        padding: 0.375rem 0.75rem;
        color: #2e384d;
        border: 1px solid #e3ebf6;
        border-radius: 0.25rem;
        background-color: #fff;
    }

    .custom-file-label::after {
        line-height: 1.5;
        position: absolute;
        z-index: 3;
        top: 0;
        right: 0;
        bottom: 0;
        display: block;
        height: calc(1.5em + 0.75rem);
        padding: 0.375rem 0.75rem;
        content: 'Browse';
        color: #2e384d;
        border-left: inherit;
        border-radius: 0 0.25rem 0.25rem 0;
        background-color: #fff;
    }
</style>
@endsection

@section('content')
<form action="{{ route('admin.storeNew',['ordertype' => 'QCReverse']) }}" method="POST" class="needs-validation" novalidate enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="courier_category" value="{{ request('courier_category', 'B2C') }}">
    <input type="hidden" name="qccheck" value="1">
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-header d-flex">
                    <div class="head-label text-center">
                        <h5 class="card-title mb-0">{{ __('Create QCReverse Order') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Customer Details') }}</h5>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Order ID') }}</label>
                            <input type="text" required="" class="form-control" name="order_id" placeholder="Courier Id" value="{{ old('order_id') ?: time() }}">
                            @include('layouts.sections.input-error', [ 'field' => 'order_id' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Courier Type') }}</label>
                            <select id="courier_type" required="" name="payment_method" class="form-control">
                                <option value="forward">{{ __('Forward') }}</option>
                                <option value="reverse" selected>{{ __('Reverse') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'payment_method' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Client Name') }}</label>
                            <select name="vendor_id" id="vendor_id" class="form-control  js-example-basic-single">
                                @if(Auth::user()->type == 0)
                                <option value="">Select</option>
                                @endif

                                @foreach($vendorData as $key=>$value)
                                <option value="{{$vendorData[$key]->id}}" {{ old('vendor_id') == $vendorData[$key]->id ? 'selected' : '' }}>{{$vendorData[$key]->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="form-group col-sm-6">
                            <label>{{ __('Next Vendor Order No') }}</label>
                            <input type="text" id="next_vendor_order_no" name="vendor_order_no" class="form-control" value="">
                            <span class="text-danger" id="vendor_range_error" style="font-weight: bold;"></span>
                            <small class="form-text text-muted" id="vendor_range_info"></small>
                        </div> --}}
                        <!-- <div class="form-group col-lg-6">
                            <label>{{ __('Seller Name') }}</label>
                            <input type="text" id="seller_name" name="seller_name" class="form-control" value="{{ old('seller_name') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'seller_name' ])
                        </div> -->
                        <div class="form-group col-lg-6">
                            <label>{{ __('Return Reason') }}</label>
                            <select name="return_reason" id="return_reason" class="form-control">
                                <option value="">{{ __('Select Reason') }}</option>
                                <option value="Size/Fit issue" {{ old('return_reason') == "Size/Fit issue" ? "selected" : "" }}>{{ __('Size/Fit issue') }}</option>
                                <option value="Damaged product" {{ old('return_reason') == "Damaged product" ? "selected" : "" }}>{{ __('Damaged product') }}</option>
                                <option value="Defective product" {{ old('return_reason') == "Defective product" ? "selected" : "" }}>{{ __('Defective product') }}</option>
                                <option value="Wrong product received" {{ old('return_reason') == "Wrong product received" ? "selected" : "" }}>{{ __('Wrong product received') }}</option>
                                <option value="Quality issue" {{ old('return_reason') == "Quality issue" ? "selected" : "" }}>{{ __('Quality issue') }}</option>
                                <option value="Other" {{ old('return_reason') == "Other" ? "selected" : "" }}>{{ __('Other') }}</option>
                            </select>
                            @include('layouts.sections.input-error', [ 'field' => 'return_reason' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('First Name') }}</label>
                            <input type="text" name="shipping_name" id="shipping_name" autocomplete="nope" required="" class="form-control" placeholder="{{ __('First Name') }}" value="{{ old('shipping_name') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_name' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Last name') }}</label>
                            <input type="text" name="shipping_lname" autocomplete="nope" id="shipping_lname" class="form-control" placeholder="{{ __('Last Name') }}" value="{{ old('shipping_lname') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_lname' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Company Name') }}</label>
                            <input type="text" name="shipping_company_name" id="shipping_company_name" autocomplete="nope" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ old('shipping_company_name') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_company_name' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address') }}</label>
                            <textarea class="form-control" id="shipping_address_1" autocomplete="nope" required="" name="shipping_address_1" placeholder="{{ __('Shipping Address') }}">{{ old('shipping_address_1') }}</textarea>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_address_1' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address 2') . ' (Optional)' }}</label>
                            <textarea class="form-control" autocomplete="nope" name="shipping_address_2" id="shipping_address_2" placeholder="{{ __('Address 2') }}">{{ old('shipping_address_2') }}</textarea>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_address_2' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Pin Code') }}</label>
                            <input type="number" name="shipping_pincode" id="shipping_pincode" autocomplete="nope" required="" class="form-control shipping-billing-pincode" placeholder="{{ __('Pin Code') }}" value="{{ old('shipping_pincode') }}">
                            <span class="errormsg text-danger" id="errormsg" style="font-weight: bold;"></span>
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_pincode' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('City') }}</label>
                            <input type="text" name="shipping_city" autocomplete="nope" id="shipping_getcity" required="" class="form-control city" placeholder="{{ __('City') }}" value="{{ old('shipping_city') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_city' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('State') }}</label>
                            <input type="text" name="shipping_state" autocomplete="nope" id="shipping_getstate" required="" class="form-control state" placeholder="{{ __('State') }}" value="{{ old('shipping_state') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_state' ])
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Phone') }}</label>
                            <input type="text" name="shipping_phone" id="shipping_phone" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Phone') }}" value="{{ old('shipping_phone') }}">
                            @include('layouts.sections.input-error', [ 'field' => 'shipping_phone' ])
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Alternative Phone') }}</label>
                            <input type="text" name="shipping_Alternative_phoneno" id="shipping_Alternative_phoneno" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Alternative Phone') }}" value="{{ old('shipping_Alternative_phoneno') }}">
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
    <div class="col-lg-6">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-0">{{ __('Customer Details') }}</h5>
                        <div class="table-responsive">
                            <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Amount') . '(' . env('CURRENCY', 'Rs.') . ')' }}</th>
                                    </tr>
                                </thead>
                                <tbody id="field_wrapper" class="product_table_tbody">
                                    <tr id="customerfield0">
                                        <td>
                                            <input type="text" autocomplete="nope" id="product_name" name="product_name" required="" class="form-control" placeholder="{{ __('Product Name') }}" value="{{ old('product_name') }}">
                                        </td>
                                        <td>
                                            <input type="text" autocomplete="nope" id="product_price" name="product_price" required="" class="form-control" placeholder="{{ __('Amount') }}" value="{{ old('product_price') }}">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- <div class="col-lg-12">
                <div class="card mb-12">
                    <div class="card-body">
                        <table class="table-responsive">
                            <tbody>
                                <tr>
                                    <th style="margin-top: 7px;display: block;">{{ __('Weight') }}*</th>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" autocomplete="nope" min="0" onkeyup="alertFunction()" name="weight" id="weight" required="" class="form-control" placeholder="{{ __('in grams') }}" value="{{ old('weight') }}" step="0.01">
                                        </div>
                                        @include('layouts.sections.input-error', [ 'field' => 'weight' ])
                                        <p>{{ __('eg: 5, 7 (in Kilo Grams(KG))') }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <th style="margin-top: 7px;display: block;">{{ __('Dimensions') }}*</th>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="length" required="" name="length" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('length') ?: '' }}">
                                            <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="breadth" required="" name="breadth" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('breadth') ?: '' }}">
                                            <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="height" required="" name="height" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('height') ?: '' }}">
                                        </div>
                                        @include('layouts.sections.input-error', [ 'field' => 'length' ])
                                        @include('layouts.sections.input-error', [ 'field' => 'breadth' ])
                                        @include('layouts.sections.input-error', [ 'field' => 'height' ])
                                    </td>
                                </tr>
                                <tr>
                                    <th style="margin-top: 17px;display: block;">{{ __('Volumetric Weight') }}</th>
                                    <td>
                                        <div class="input-group" style="margin-top: 10px;">
                                            <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="">
                                            <input type="text" autocomplete="nope" name="vol_weight" id="vol_weight" class="form-control" placeholder="{{ __('Volumetric Weight') }}" value="{{ old('vol_weight') ?: '0' }}" readonly="">
                                            <span style="margin-top: 7px; margin-left: 6px;margin-right: 304px;" id="weight_in"> {{ __('Grams') }}</span>
                                        </div><br>
                                        @include('layouts.sections.input-error', [ 'field' => 'vol_weight' ])
                                        <div id="errmsgbox" class="text-warning"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>             -->
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="weight" class="form-label">{{ __('Weight') }}*</label>
                            <input type="number" autocomplete="nope" min="0" onkeyup="alertFunction()" name="weight" id="weight" required class="form-control" placeholder="{{ __('in grams') }}" value="{{ old('weight') ?: '0.5' }}" step="0.01">
                            @include('layouts.sections.input-error', ['field' => 'weight'])
                            <p class="text-muted mb-0">{{ __('eg: 5, 7 (in Kilo Grams(KG))') }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Dimensions') }}*</label>
                            <div class="input-group">
                                <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="length" required name="length" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('length') ?: '10' }}">
                                <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="breadth" required name="breadth" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('breadth') ?: '10' }}">
                                <input type="number" min="1" onkeypress="return /[0-9]/i.test(event.key)" id="height" required name="height" autocomplete="nope" class="form-control calculate_vol_weight" placeholder="CM" value="{{ old('height') ?: '10' }}">
                            </div>
                            @include('layouts.sections.input-error', ['field' => 'length'])
                            @include('layouts.sections.input-error', ['field' => 'breadth'])
                            @include('layouts.sections.input-error', ['field' => 'height'])
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Volumetric Weight') }}</label>
                            <div class="input-group">
                                <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="">
                                <input type="text" autocomplete="nope" name="vol_weight" id="vol_weight" class="form-control" placeholder="{{ __('Volumetric Weight') }}" value="{{ old('vol_weight') ?: '0' }}" readonly>
                                <span class="input-group-text">{{ __('Grams') }}</span>
                            </div>
                            @include('layouts.sections.input-error', ['field' => 'vol_weight'])
                            <div id="errmsgbox" class="text-warning mt-1"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30">
                <div class="card-header">
                    @include('layouts.sections.input-error', [ 'field' => 'order_category_id' ])
                    @include('layouts.sections.input-error', [ 'field' => 'product_img_1' ])
                    <label class="cstm-switch" style="margin-bottom: 25px;font-weight: bold;">
                        <input type="checkbox" onclick="toggleText()" name="qccheck" value='1' class="cstm-switch-input" id="qccheck" {{ old('qccheck', '1') == '1' ? 'checked' : '' }}>
                        <span class="cstm-switch-indicator"></span>
                        <span class="cstm-switch-description">QC Check Information</span>
                    </label>
                    <div class="row" id="qc" style="display:none">
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card m-b-30">
                                        <div class="card-header">
                                            <h5 class="m-b-0">
                                                <strong>QC Questions</strong>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="form-group col-sm-12">
                                                    <label>Product Category</label>
                                                    <select name="order_category_id" class="form-control js-select2" style="width: 100% !important;">
                                                        <option value="">Select</option>
                                                        @for ($i = 0; $i < count($product_categories); $i++)
                                                            <option value="{{$product_categories[$i]->id}}" {{ old('order_category_id') == $product_categories[$i]->id ? 'selected' : '' }}>{{$product_categories[$i]->name}}</option>
                                                            @endfor
                                                    </select>
                                                    @include('layouts.sections.input-error', [ 'field' => 'order_category_id' ])
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-sm-4">
                                                    <div class="m-b-10">
                                                        <p class="font-secondary" style="font-weight: bold;">Used Product</p>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='YES' id="customRadioInline1" name="product_usage" class="custom-control-input">
                                                            <label class="custom-control-label" for="customRadioInline1">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='NO' id="customRadioInline2" name="product_usage" class="custom-control-input" checked="checked">
                                                            <label class="custom-control-label" for="customRadioInline2">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group col-sm-4">
                                                    <div class="m-b-10">
                                                        <p class="font-secondary" style="font-weight: bold;">Damaged Product</p>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='YES' id="customRadioInline3" name="product_damage" class="custom-control-input">
                                                            <label class="custom-control-label" for="customRadioInline3">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='NO' id="customRadioInline4" name="product_damage" class="custom-control-input" checked="checked">
                                                            <label class="custom-control-label" for="customRadioInline4">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-sm-4">
                                                    <div class="m-b-10">
                                                        <p class="font-secondary" style="font-weight: bold;">Match Brand Name</p>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='YES' id="customRadioInline5" name="brandname" class="custom-control-input">
                                                            <label class="custom-control-label" for="customRadioInline5">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='NO' id="customRadioInline6" name="brandname" class="custom-control-input" checked="checked">
                                                            <label class="custom-control-label" for="customRadioInline6">No</label>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="m-b-10" id="brandnamesection" style="display:none">
                                                        <input type="text" autocomplete="nope" value="" name="brandnametype" id="brandnametype" placeholder="Brand Name" class="form-control">
                                                    </div> -->
                                                </div>
                                                <div class="form-group col-sm-4">
                                                    <div class="m-b-10">
                                                        <p class="font-secondary" style="font-weight: bold;">Match Product Size</p>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='YES' id="customRadioInline7" name="productsize" class="custom-control-input">
                                                            <label class="custom-control-label" for="customRadioInline7">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='NO' id="customRadioInline8" name="productsize" class="custom-control-input" checked="checked">
                                                            <label class="custom-control-label" for="customRadioInline8">No</label>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="m-b-10" id="productsizesection" style="display:none">
                                                        <input type="text" autocomplete="nope" value="" name="productsizetype" id="productsizetype" placeholder="Product Size" class="form-control">
                                                    </div> -->
                                                </div>
                                                <div class="form-group col-sm-4">
                                                    <div class="m-b-10">
                                                        <p class="font-secondary" style="font-weight: bold;">Match Product Color</p>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='YES' id="customRadioInline9" name="productcolor" class="custom-control-input">
                                                            <label class="custom-control-label" for="customRadioInline9">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" value='NO' id="customRadioInline10" name="productcolor" class="custom-control-input" checked="checked">
                                                            <label class="custom-control-label" for="customRadioInline10">No</label>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="m-b-10" id="productcolorsection" style="display:none">
                                                        <input type="text" autocomplete="nope" value="" name="productcolourtype" id="productcolourtype" placeholder="Product Colour" class="form-control">
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card m-b-30">
                                        <div class="card-header">
                                            <h5 class="m-b-0">
                                                <strong>Product Reference Images</strong>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="input-group mb-3">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="product_img_1" id="firstimgupload">
                                                            <input type="hidden" name="uploadedimage" value="" id="uploadedfirstimg">
                                                            <label class="custom-file-label">Image 1</label>
                                                        </div>
                                                        @include('layouts.sections.input-error', [ 'field' => 'product_img_1' ])
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="product_img_2" id="secondimgupload">
                                                            <input type="hidden" name="uploadedimage_2" value="" id="uploadedsecondimg">
                                                            <label class="custom-file-label">Image 2</label>
                                                        </div>
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="product_img_3" id="thirdimgupload">
                                                            <input type="hidden" name="uploadedimage_3" value="" id="uploadedthirdimg">
                                                            <label class="custom-file-label">Image 3</label>
                                                        </div>
                                                    </div>
                                                    <div class="input-group mb-3">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="product_img_4" id="fourthimgupload">
                                                            <input type="hidden" name="uploadedimage_4" value="" id="uploadedfourthimg">
                                                            <label class="custom-file-label">Image 4</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <div class="avatar avatar-xl" id="firstimage">
                                                            <img class="avatar-img rounded" src="{{asset('assets/img/layouts/no-img.png')}}" id="uploadedfirstimg_preview1">
                                                        </div>
                                                        <div class="avatar avatar-xl" id="secondimage">
                                                            <img class="avatar-img rounded" src="{{asset('assets/img/layouts/no-img.png')}}" id="uploadedsecondimg_preview2">
                                                        </div>
                                                    </div>
                                                    <div style="margin-top: 20px;">
                                                        <div class="avatar avatar-xl" id="thirdimage">
                                                            <img class="avatar-img rounded" src="{{asset('assets/img/layouts/no-img.png')}}" id="uploadedthirdimg_preview3">
                                                        </div>
                                                        <div class="avatar avatar-xl" id="fourthimage">
                                                            <img class="avatar-img rounded" src="{{asset('assets/img/layouts/no-img.png')}}" id="uploadedfourthimg_preview4">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="mb-4">
                <div class="card-body">
                    <input type="hidden" id="lat" name="latitude" value="">
                    <input type="hidden" id="lng" name="longitude" value="">
                    <input type="hidden" id="hyperlocal_address" name="hyperlocal_address" value="">
                    <input type="hidden" id="postal_code" name="postal_code" value="">
                    <center>
                        <button type="submit" name="submit" class="btn btn-primary">{{ __('Save') }}</button>&nbsp;
                        <a href="javascript: window.history.back();" name="cancel" class="btn btn-danger">{{ __('Cancel') }}</a>
                    </center>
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

        // if ($('#vendor_id').val()) {
        //     $('#vendor_id').trigger('change');
        // }

        var vendorRange = null;
        var vendorId = null;
        // Handle vendor selection change
        $('#vendor_id').on('change', function() {
            var vendorId = $(this).val();
            var $nextVendorOrderNo = $('#next_vendor_order_no');
            var $vendorRangeError = $('#vendor_range_error');
            var $vendorRangeInfo = $('#vendor_range_info');

            // Clear previous values
            $nextVendorOrderNo.val('');
            $vendorRangeError.text('');
            $vendorRangeInfo.text('');
            vendorRange = null;

            if (vendorId) {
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
            }
        });

        // validation check for vendor order create
        $(document).ready(function () {
            var vendor_id_exist = $('#vendor_id').val();

            if(vendor_id_exist != ""){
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
                if (value < vendorRange.start || value > vendorRange.end) {
                    e.preventDefault();
                    $vendorRangeError.text('Number must be between ' + vendorRange.start + ' and ' + vendorRange.end);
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
    firstimgupload.onchange = evt => {
        const [file] = firstimgupload.files
        if (file) {
            uploadedfirstimg_preview1.src = URL.createObjectURL(file)
        }
    }
    secondimgupload.onchange = evt => {
        const [file] = secondimgupload.files
        if (file) {
            uploadedsecondimg_preview2.src = URL.createObjectURL(file)
        }
    }
    thirdimgupload.onchange = evt => {
        const [file] = thirdimgupload.files
        if (file) {
            uploadedthirdimg_preview3.src = URL.createObjectURL(file)
        }
    }
    fourthimgupload.onchange = evt => {
        const [file] = fourthimgupload.files
        if (file) {
            uploadedfourthimg_preview4.src = URL.createObjectURL(file)
        }
    }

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
        
        // Restore QC section if checked
        if ($("#qccheck").is(":checked")) {
            document.getElementById("qc").style.display = "flex";
            $("#qccheck").val('1');
        }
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
        if (pincode == '') {
            if (_eThis.closest('.card').find('.city').val() != '') {
                _eThis.closest('.card').find('.city').val('');
            }
            if (_eThis.closest('.card').find('.state').val() != '') {
                _eThis.closest('.card').find('.state').val('');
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
                        return false;
                    } else {
                        var getData = data;
                        if (typeof data != 'object') {
                            getData = $.parseJSON(data);
                        }
                        if (getData.city != '' && _eThis.closest('.card').find('.city').val() != getData.city) {
                            _eThis.closest('.card').find('.city').val(getData.city);
                        }
                        if (getData.state != '' && _eThis.closest('.card').find('.state').val() != getData.state) {
                            _eThis.closest('.card').find('.state').val(getData.state);
                        }
                    }
                },
            });
        }
    });


    // $(document).ready(function() {
    //     var addButton = $('#addmorefields');
    //     var wrapper = $('#field_wrapper');
    //     var x = 1;
    //     $(addButton).click(function() {
    //         var fieldHTML = '<tr id="customerfield' + x + '">\
    //         <td>\
    //         <input type="text" autocomplete="nope" id="perproduct_ids' + x + '"  name="products[' + x + '][product_name]" required="" class="form-control" placeholder="{{ __('Product Name') }}">\
    //         </td>\
    //         <td>\
    //         <input type="text" autocomplete="nope" name="products[' + x + '][product_qty]" id="basic_unit' + x + '" class="form-control"  required="" value="1">\
    //         </td>\
    //         <td>\
    //         <input type="text" autocomplete="nope" id="productrate' + x + '" name="products[' + x + '][product_price]" required="" class="form-control" placeholder="{{ __('Amount') }}">\
    //         </td>\
    //         <td>\
    //         <input type="text" autocomplete="nope" id="productsku' + x + '" name="products[' + x + '][product_sku]" class="form-control" placeholder="{{ __('SKU') }}">\
    //         <input type="hidden" id="products_id' + x + '" name="products[' + x + '][products_id]" class="form-control">\
    //         </td>\
    //         <td>\
    //         <a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="fas fa-minus"></i></a></td>\
    //         </tr>';
    //         x++;
    //         $(wrapper).append(fieldHTML);
    //         $('.js-example-data-array').select2();
    //     });
    // });

    function removediv(id) {
        var element = document.getElementById("customerfield" + id);
        element.parentNode.removeChild(element);
    }

    $("#toshipping_checkbox").on("change", function(e) {
        var biil = $(this).is(":checked");
        if (biil) {
            $("[id^='billing_']").each(function() {
                var tmpID = this.id.split('billing_')[1];
                $(this).val($("#" + tmpID).val());
            });
        } else if (e.originalEvent) {
             $("[id^='billing_']").each(function() {
                $(this).val("");
            });
        }
    });

    function toggleText() {
        var x = document.getElementById("qc");
        var value = document.getElementById("qccheck");
        var checked = $('#check_id').is(":checked");
        if (x.style.display === "none" || value == '1') {
            x.style.display = "flex";
            $("#qccheck").val('1');
        } else {
            $("#qccheck").val('0');
            x.style.display = "none";
        }
    }

    $('#courier_type').on('change', function() {
        if ($(this).val() === 'forward') {
            window.location.href = "{{ route('admin.orders.create') }}?courier_category={{ request('courier_category', 'B2C') }}";
        }
    });
</script>
@endsection