@php
$moduleName = 'Edit Order ';
@endphp

<form action="{{ route('admin.orders.update', $courier->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="couriersDataId" value="{{ $courier->id }}">
    <input type="hidden" name="couriersShippingDataId" value="{{ $courier->shippingDetail->id ?? '' }}">
    <input type="hidden" name="couriersBillingDataId" value="{{ $courier->billingDetail->id ?? '' }}">
    <input type="hidden" name="courier_type" value="{{ $courier->courier_type }}">
    <input type="hidden" name="courier_category" value="{{ $courier->courier_category }}">
    <input type="hidden" name="shipping_charges" value="{{ $courier->shipping_charges ?? 0 }}">
    <input type="hidden" name="cod_charges" value="{{ $courier->cod_charges ?? 0 }}">
    <input type="hidden" name="tax_amount" value="{{ $courier->tax_amount ?? 0 }}">
    <input type="hidden" name="discount" value="{{ $courier->discount ?? 0 }}">
    @foreach($courier->products ?? [] as $index => $product)
        <input type="hidden" name="products[{{ $index }}][Productid]" value="{{ $product->id }}">
    @endforeach
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-header d-flex">
                    <div class="head-label text-center">
                        <h5 class="card-title mb-0">{{ __('Edit Order') }}</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-lg-3">
                            <label>{{ __('Order ID') }}</label>
                            <input type="text" class="form-control" name="order_id" value="{{ $courier->order_id }}" readonly>
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Courier Type') }}</label>
                            <input type="text" class="form-control" value="{{ ucfirst($courier->courier_type) }}" readonly>
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Payment Method') }}</label>
                            <select id="payment_method_select" name="payment_method" class="form-control" required>
                                <option value="COD" {{ $courier->payment_method == 'COD' ? 'selected' : '' }}>{{ __('Cash on Delivery') }}</option>
                                <option value="Prepaid" {{ $courier->payment_method == 'Prepaid' ? 'selected' : '' }}>{{ __('Prepaid') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Transport Mode') }}</label>
                            <select name="transport_mode" class="form-control">
                                <option value="Surface" {{ $courier->transport_mode == 'Surface' ? 'selected' : '' }}>{{ __('Surface') }}</option>
                                <option value="Express" {{ $courier->transport_mode == 'Express' ? 'selected' : '' }}>{{ __('Express') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('Client Name') }}</label>
                            @if(Auth::user()->type == 0)
                                <select name="vendor_id" id="vendor_id" class="form-control js-example-basic-single">
                                    <option value="">Select</option>
                                    @if(isset($vendorData))
                                        @foreach($vendorData as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $courier->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                        @endforeach
                                    @endif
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
                            </select>
                        </div>
                        <!-- <div class="form-group col-lg-3">
                            <label>{{ __('Seller Name') }}</label>
                            <input type="text" name="seller_name" class="form-control" value="{{ $courier->seller_name }}">
                        </div> -->
                        <div class="form-group col-lg-3">
                            <label id="cod_amt_label">{{ __('COD Amount') }}</label>
                            <input type="text" id="cod_amt" name="cod_amt" class="form-control" value="{{ $courier->cod_amt }}">
                            @include('layouts.sections.input-error', [ 'field' => 'cod_amt' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label>{{ __('AWB Number') }} <small class="text-muted">(Optional)</small></label>
                            <input type="text" id="awb_number" name="awb_number" class="form-control" placeholder="{{ __('AWB Number') }}" value="{{ $courier->awb_number }}">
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
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('First Name') }}</label>
                            <input type="text" name="shipping_name" id="shipping_name" class="form-control" value="{{ $courier->shippingDetail->first_name ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Last name') }}</label>
                            <input type="text" name="shipping_lname" id="shipping_lname" class="form-control" value="{{ $courier->shippingDetail->last_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Company Name') }}</label>
                            <input type="text" name="shipping_company_name" id="shipping_company_name" class="form-control" value="{{ $courier->shippingDetail->company_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address') }}</label>
                            <textarea class="form-control" name="shipping_address_1" id="shipping_address_1" required>{{ $courier->shippingDetail->address_1 ?? '' }}</textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address 2') }}</label>
                            <textarea class="form-control" name="shipping_address_2" id="shipping_address_2">{{ $courier->shippingDetail->address_2 ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Pin Code') }}</label>
                            <input type="text" name="shipping_pincode" id="shipping_pincode" class="form-control shipping-billing-pincode" value="{{ $courier->shippingDetail->pin_code ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('City') }}</label>
                            <input type="text" name="shipping_city" id="shipping_city" class="form-control city" value="{{ $courier->shippingDetail->city ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('State') }}</label>
                            <input type="text" name="shipping_state" id="shipping_state" class="form-control state" value="{{ $courier->shippingDetail->state ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Phone') }}</label>
                            <input type="text" name="shipping_phone" id="shipping_phone" class="form-control" value="{{ $courier->shippingDetail->phone ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Alternative Phone') }}</label>
                            <input type="text" name="shipping_Alternative_phoneno" id="shipping_Alternative_phoneno" class="form-control" value="{{ $courier->shippingDetail->Alternative_phoneno ?? '' }}" required>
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
                    <input type="checkbox" id="toshipping_checkbox" name="toshipping_checkbox" {{ (!isset($courier->billingDetail->same_as_shipping) || empty($courier->billingDetail->same_as_shipping) || $courier->billingDetail->same_as_shipping == 'YES') ? 'checked' : '' }}>
                    <em>{{ __('Check this box if Shipping and Billing Information are the same.') }}</em>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('First Name') }}</label>
                            <input type="text" name="billing_name" id="billing_shipping_name" class="form-control" value="{{ $courier->billingDetail->first_name ?? '' }}">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Last name') }}</label>
                            <input type="text" name="billing_lname" id="billing_shipping_lname" class="form-control" value="{{ $courier->billingDetail->last_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Company Name') }}</label>
                            <input type="text" name="billing_company_name" id="billing_shipping_company_name" class="form-control" value="{{ $courier->billingDetail->company_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address') }}</label>
                            <textarea class="form-control" name="billing_address_1" id="billing_shipping_address_1">{{ $courier->billingDetail->address_1 ?? '' }}</textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address 2') }}</label>
                            <textarea class="form-control" name="billing_address_2" id="billing_shipping_address_2">{{ $courier->billingDetail->address_2 ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Pin Code') }}</label>
                            <input type="text" name="billing_pincode" id="billing_shipping_pincode" class="form-control shipping-billing-pincode" value="{{ $courier->billingDetail->pin_code ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('City') }}</label>
                            <input type="text" name="billing_city" id="billing_shipping_getcity" class="form-control city" value="{{ $courier->billingDetail->city ?? '' }}">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('State') }}</label>
                            <input type="text" name="billing_state" id="billing_shipping_getstate" class="form-control state" value="{{ $courier->billingDetail->state ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Phone') }}</label>
                            <input type="text" name="billing_phone" id="billing_shipping_phone" class="form-control" value="{{ $courier->billingDetail->phone ?? '' }}">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Alternative Phone') }}</label>
                            <input type="text" name="billing_Alternative_phoneNo" id="billing_shipping_Alternative_phoneno" class="form-control" value="{{ $courier->billingDetail->Alternative_phoneNo ?? '' }}">
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('GST Number') }}</label>
                            <input type="text" name="billing_gst_number" class="form-control" value="{{ $courier->billingDetail->gst_number ?? '' }}">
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
                        <table class="table invoice-detail-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Product') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('SKU') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courier->products ?? [] as $index => $product)
                                <tr>
                                    <td><input type="text" name="products[{{ $index }}][product_name]" class="form-control" value="{{ $product->name }}" required></td>
                                    <td><input type="number" name="products[{{ $index }}][product_qty]" class="form-control" value="{{ $product->qty }}" required></td>
                                    <td><input type="number" name="products[{{ $index }}][product_price]" class="form-control" value="{{ $product->amount }}" step="0.01" required></td>
                                    <td>
                                        <input type="text" name="products[{{ $index }}][product_sku]" class="form-control product-sku-input" value="{{ $product->sku }}">
                                        <small class="text-danger sku-error" style="display: none;"></small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @if ($courier->courier_category === 'B2B')
    <div class="row" id="b2b_fields_container">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0">{{ __('B2B Information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Number') }} *</label>
                            <input type="text" class="form-control" name="inv_num" id="inv_num" placeholder="{{ __('Invoice Number') }}" value="{{ old('inv_num', $courier->inv_num) }}" required>
                            @include('layouts.sections.input-error', [ 'field' => 'inv_num' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Amount') }} *</label>
                            <input type="number" class="form-control" name="inv_amt" id="inv_amt" placeholder="{{ __('Invoice Amount') }}" value="{{ old('inv_amt', $courier->inv_amt) }}" step="0.01" required>
                            @include('layouts.sections.input-error', [ 'field' => 'inv_amt' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Box Count') }} *</label>
                            <input type="number" min="1" class="form-control" name="box_count" id="box_count" placeholder="{{ __('Box Count') }}" value="{{ old('box_count', $courier->box_count) }}" required>
                            @include('layouts.sections.input-error', [ 'field' => 'box_count' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Description') }} *</label>
                            <input type="text" class="form-control" name="description" id="description" placeholder="{{ __('Description') }}" value="{{ old('description', $courier->description) }}" required>
                            @include('layouts.sections.input-error', [ 'field' => 'description' ])
                        </div>
                        <div class="form-group col-lg-3">
                            <label class="form-label">{{ __('Invoice Document') }} *</label>
                            <input type="file" class="form-control" name="doc_file" id="doc_file" accept=".png,.jpg,.jpeg,.pdf" @if(!$courier->doc_file) required @endif>
                            @if($courier->doc_file)
                                <div class="mt-1">
                                    <a href="{{ asset('invoice/' . $courier->doc_file) }}" target="_blank" class="text-primary small">
                                        <i class="bx bx-file"></i> View Current ({{ $courier->doc_file }})
                                    </a>
                                </div>
                            @endif
                            @include('layouts.sections.input-error', [ 'field' => 'doc_file' ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ __('Weight (KG)') }}*</label>
                            <input type="number" name="weight" class="form-control" value="{{ $courier->weight / 1000 }}" step="0.01" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Dimensions (CM)') }}*</label>
                            <div class="row g-2">
                                <div class="col-sm-4">
                                    <input type="number" name="length" class="form-control calculate_vol_weight" value="{{ $courier->length }}" placeholder="Length" required>
                                </div>
                                <div class="col-sm-4">
                                    <input type="number" name="breadth" class="form-control calculate_vol_weight" value="{{ $courier->breadth }}" placeholder="Breadth" required>
                                </div>
                                <div class="col-sm-4">
                                    <input type="number" name="height" class="form-control calculate_vol_weight" value="{{ $courier->height }}" placeholder="Height" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Volumetric Weight') }}</label>
                            <div class="input-group">
                                <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="{{ $courier->volumetric_weight }}">
                                <input type="text" name="vol_weight" id="vol_weight" class="form-control" value="{{ $courier->vol_weight }}" readonly>
                                <span class="input-group-text">{{ __('Grams') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary">{{ __('Update Order') }}</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>
