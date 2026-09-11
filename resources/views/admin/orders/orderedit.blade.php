@extends('layouts/contentNavbarLayout')

@section('title', __('Create Order'))

@section('page-style')
<style>
  .form-group {
    margin-bottom: 0.5rem;
  }
  .btn-square {
    width: 36px;
    height: 36px;
    font-size: 10px;
  }
</style>
@endsection

@section('content')

@if(empty($couriersData))
<h1 style="text-align: center;color: red;margin-top: 10%;">Data Not Found</h1>
@else
<form action="{{ route('admin.orders.update',['order' => !empty($couriersData)?$couriersData[0]->id:'']) }}" method="POST" class="needs-validation" novalidate>
    @method('PUT')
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
                <input type="hidden" name="couriersDataId" placeholder="Courier Id" value="{{ !empty($couriersData)?$couriersData[0]->id:'' }}">
                <input type="hidden" name="courier_type" placeholder="Courier Id" value="{{ !empty($couriersData)?$couriersData[0]->courier_type:'' }}">
                <input type="text" required="" class="form-control" name="order_id" placeholder="Courier Id" value="{{ !empty($couriersData)?$couriersData[0]->order_id:time() }}" readonly>
                @include('layouts.sections.input-error', [ 'field' => 'order_id' ])
            </div>
            <div class="form-group col-lg-3">
                <label>{{ __('Order Type') }}</label>
                <select id="paymenttype" required="" name="payment_method" class="form-control">
                    @if(!empty($couriersData) && $couriersData[0]->courier_type=='reverse')
                    <option value="reverse" {{ !empty($couriersData) && $couriersData[0]->payment_method=='reverse'?'selected':"" }}>{{ __('Reverse') }}</option>
                    @else
                    <option value="COD" {{ !empty($couriersData) && $couriersData[0]->payment_method=='COD'?'selected':"" }}>{{ __('Cash on Delivery') }}</option>
                    <option value="prepaid" {{ !empty($couriersData) && $couriersData[0]->payment_method=='prepaid'?'selected':"" }}>{{ __('Prepaid') }}</option>
                    @endif
                    <!-- <option  value="reverse">Reverse</option> -->
                </select>
                @include('layouts.sections.input-error', [ 'field' => 'payment_method' ])
            </div>
            <!-- <div class="form-group col-lg-3">
                <label>{{ __('Seller Name') }}</label>
                <input type="text" id="seller_name" name="seller_name" class="form-control" value="{{ !empty($couriersData)?$couriersData[0]->seller_name:old('seller_name') }}">
                @include('layouts.sections.input-error', [ 'field' => 'seller_name' ])
            </div> -->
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
                      <input type="hidden" name="couriersShippingDataId" id="couriersShippingDataId" autocomplete="nope" class="form-control" placeholder="{{ __('First Name') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->id:'' }}">
                      <input type="text" name="shipping_name" id="shipping_name" autocomplete="nope" required="" class="form-control" placeholder="{{ __('First Name') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->first_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_name' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Last name') }}</label>
                      <input type="text" name="shipping_lname" autocomplete="nope" id="shipping_lname" class="form-control" placeholder="{{ __('Last Name') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->last_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_lname' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-12">
                      <label>{{ __('Company Name') }}</label>
                      <input type="text" name="shipping_company_name" id="shipping_company_name" autocomplete="nope" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->company_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_company_name' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('Address') }}</label>
                      <textarea class="form-control" id="shipping_address_1" autocomplete="nope" required="" name="shipping_address_1" placeholder="{{ __('Shipping Address') }}">{{ !empty($couriersShippingData)?$couriersShippingData[0]->address_1:'' }}</textarea>
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_address_1' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Address 2') . ' (Optional)' }}</label>
                      <textarea class="form-control" autocomplete="nope" name="shipping_address_2" id="shipping_address_2" placeholder="{{ __('Address 2') }}">{{ !empty($couriersShippingData)?$couriersShippingData[0]->address_2:'' }}</textarea>
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_address_2' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-12">
                      <label>{{ __('Pin Code') }}</label>
                      <input type="number" name="shipping_pincode" id="shipping_pincode" autocomplete="nope" required="" class="form-control shipping-billing-pincode" placeholder="{{ __('Pin Code') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->pin_code:'' }}">
                      <span class="errormsg text-danger" id="errormsg" style="font-weight: bold;"></span>
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_pincode' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('City') }}</label>
                      <input type="text" name="shipping_city" autocomplete="nope" id="shipping_getcity" required="" class="form-control city" placeholder="{{ __('City') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->city:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_city' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('State') }}</label>
                      <input type="text" name="shipping_state" autocomplete="nope" id="shipping_getstate" required="" class="form-control state" placeholder="{{ __('State') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->state:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_state' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('Phone') }}</label>
                      <input type="text" name="shipping_phone" id="shipping_phone" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Phone') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->phone:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'shipping_phone' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Alternative Phone') }}</label>
                      <input type="text" name="shipping_Alternative_phoneno" id="shipping_Alternative_phoneno" autocomplete="nope" required="" class="form-control" placeholder="{{ __('Alternative Phone') }}" value="{{ !empty($couriersShippingData)?$couriersShippingData[0]->Alternative_phoneno:'' }}">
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
                  <div class="map" id="map" style="width: 100%; height: 300px;"><div style="height: 100%; width: 100%;"><div style="overflow: hidden;"></div></div></div>
              </div>
          </div>
      </div>
    </div>
    <div class="col-lg-6 d-none d-md-block">
      <div class="card mb-4">
          <div class="card-header">
              <h5 class="mb-0">{{ __('Billing Information') }}</h5>
              <br>
              <input type="checkbox" id="toshipping_checkbox" name="toshipping_checkbox" {{ (!empty($couriersBillingData) && isset($couriersBillingData[0]->same_as_shipping) && strtoupper($couriersBillingData[0]->same_as_shipping) === 'YES') ? 'checked' : '' }}>
              <em>{{ __('Check this box if Shipping and Billing Information are the same.') }}</em>
          </div>
          <div class="card-body ">
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('First Name') }}</label>
                      <input type="hidden" name="couriersBillingDataId" id="couriersBillingDataId" autocomplete="nope" class="form-control" placeholder="{{ __('First Name') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->id:'' }}">
                      <input type="text" name="billing_name" id="billing_shipping_name" autocomplete="nope" class="form-control" placeholder="{{ __('First Name') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->first_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_name' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Last name') }}</label>
                      <input type="text" name="billing_lname" autocomplete="nope" id="billing_shipping_lname" class="form-control" placeholder="{{ __('Last Name') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->last_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_lname' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-12">
                      <label>{{ __('Company Name') }}</label>
                      <input type="text" name="billing_company_name" id="billing_shipping_company_name" autocomplete="nope" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->company_name:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_company_name' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('Address') }}</label>
                      <textarea class="form-control" autocomplete="nope" name="billing_address_1" id="billing_shipping_address_1" placeholder="{{ __('Shipping Address') }}">{{ !empty($couriersBillingData)?$couriersBillingData[0]->address_1:'' }}</textarea>
                      @include('layouts.sections.input-error', [ 'field' => 'billing_address_1' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Address 2') . ' (Optional)' }}</label>
                      <textarea class="form-control" autocomplete="nope" name="billing_address_2" id="billing_shipping_address_2" placeholder="{{ __('Address 2') }}">{{ !empty($couriersBillingData)?$couriersBillingData[0]->address_2:'' }}</textarea>
                      @include('layouts.sections.input-error', [ 'field' => 'billing_address_2' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-12">
                      <label>{{ __('Pin Code') }}</label>
                      <input type="number" name="billing_pincode" id="billing_shipping_pincode" autocomplete="nope" class="form-control shipping-billing-pincode" placeholder="{{ __('Pin Code') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->pin_code:'' }}">
                      <span class="errormsg text-danger" id="errormsg" style="font-weight: bold;"></span>
                      @include('layouts.sections.input-error', [ 'field' => 'billing_pincode' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('City') }}</label>
                      <input type="text" name="billing_city" autocomplete="nope" id="billing_shipping_getcity" class="form-control city" placeholder="{{ __('City') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->city:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_city' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('State') }}</label>
                      <input type="text" name="billing_state" autocomplete="nope" id="billing_shipping_getstate" class="form-control state" placeholder="{{ __('State') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->state:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_state' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label>{{ __('Phone') }}</label>
                      <input type="text" name="billing_phone" id="billing_shipping_phone" autocomplete="nope" class="form-control" placeholder="{{ __('Phone') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->phone:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_phone' ])
                  </div>
                  <div class="form-group col-sm-6">
                      <label>{{ __('Alternative Phone') }}</label>
                      <input type="text" name="billing_Alternative_phoneNo" id="billing_shipping_Alternative_phoneno" autocomplete="nope" class="form-control" placeholder="{{ __('Alternative Phone') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->Alternative_phoneNo:'' }}">
                      @include('layouts.sections.input-error', [ 'field' => 'billing_Alternative_phoneNo' ])
                  </div>
              </div>
              <div class="row">
                  <div class="form-group col-sm-12">
                      <label>{{ __('GST Number') }}</label>
                      <input type="text" name="billing_gst_number" maxlength="15" id="billings_gst_number" autocomplete="nope" class="form-control" placeholder="{{ __('GST Number') }}" value="{{ !empty($couriersBillingData)?$couriersBillingData[0]->gst_number:'' }}">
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
                @for($i=0;$i<count($couriersProductData);$i++)
                <tr id="customerfield{{$i}}">
                  <td>
                  <input type="hidden" name="products[{{$i}}][Productid]" value="{{ $couriersProductData[$i]->id}}">  
                  <input type="text" autocomplete="nope" id="perproduct_ids{{$i}}" name="products[{{$i}}][product_name]" required="" class="form-control" placeholder="{{ __('Product Name') }}" value="{{ $couriersProductData[$i]->name}}">
                  </td>
                  <td>
                    <input type="text" autocomplete="nope" name="products[{{$i}}][product_qty]" id="basic_unit{{$i}}" class="form-control" required="" value="{{ $couriersProductData[$i]->qty}}">
                  </td>
                  <td>
                    <input type="text" autocomplete="nope" id="productrate{{$i}}" name="products[{{$i}}][product_price]" required="" class="form-control" placeholder="{{ __('Amount') }}" value="{{ $couriersProductData[$i]->amount}}">
                  </td>
                  <td>
                    <input type="text" autocomplete="nope" id="productsku{{$i}}" name="products[{{$i}}][product_sku]" class="form-control" placeholder="{{ __('SKU') }}" value="{{ $couriersProductData[$i]->sku}}">
                    <input type="hidden" id="product_id{{$i}}" name="products[{{$i}}][product_id]" class="form-control" value="">
                  </td>
                  <td>
                    @if($i==0)
                    <a class="btn btn-primary btn-sm btn-square" id="addmorefields" href="javascript:void(0);" title="Product"><i class="fas fa-plus"></i><i class="fas fa-1"></i></a>
                    @else
                    <!-- <a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" onclick="removediv(1);" title="Remove Field"><i class="fas fa-minus"></i></a> -->
                    @endif
                  </td>
                </tr>
                @endfor
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-6 col-md-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    
                    <!-- Weight -->
                    <div class="col-12">
                        <label class="form-label">{{ __('Weight') }}*</label>
                        <div class="input-group">
                            <input type="number" autocomplete="nope" min="0" step="any" onkeyup="alertFunction()" onkeypress="return /[0-9.]/.test(event.key)" name="weight" id="weight" required class="form-control" placeholder="{{ __('in kilo grams') }}" value="{{ !empty($couriersData)?$couriersData[0]->weight/1000:'0.5' }}">
                        </div>
                        @include('layouts.sections.input-error', [ 'field' => 'weight' ])
                        <p class="mb-2 small text-muted">{{ __('eg: 5, 7 (in Kilo Grams(KG))') }}</p>
                    </div>

                    <!-- Dimensions -->
                    <div class="col-12">
                        <label class="form-label">{{ __('Dimensions') }}*</label>
                        <div class="row g-2">
                            <div class="col-12 col-sm-4">
                                <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="length" name="length" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Length (CM)" value="{{ !empty($couriersData)?$couriersData[0]->length:'10' }}">
                            </div>
                            <div class="col-12 col-sm-4">
                                <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="breadth" name="breadth" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Breadth (CM)" value="{{ !empty($couriersData)?$couriersData[0]->breadth:'10' }}">
                            </div>
                            <div class="col-12 col-sm-4">
                                <input type="number" min="1" onkeypress="return /[0-9]/.test(event.key)" id="height" name="height" required autocomplete="nope" class="form-control calculate_vol_weight" placeholder="Height (CM)" value="{{ !empty($couriersData)?$couriersData[0]->height:'10' }}">
                            </div>
                        </div>
                        @include('layouts.sections.input-error', [ 'field' => 'length' ])
                        @include('layouts.sections.input-error', [ 'field' => 'breadth' ])
                        @include('layouts.sections.input-error', [ 'field' => 'height' ])
                    </div>

                    <!-- Volumetric Weight -->
                    <div class="col-12">
                        <label class="form-label mt-2">{{ __('Volumetric Weight') }}</label>
                        <div class="input-group">
                            <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="">
                            <input type="text" autocomplete="nope" name="vol_weight" id="vol_weight" class="form-control" placeholder="{{ __('Volumetric Weight') }}" value="{{ !empty($couriersData)?$couriersData[0]->volumetric_weight:'0' }}" readonly>
                            <div class="input-group-append">
                                <span class="input-group-text">{{ __('Grams') }}</span>
                            </div>
                        </div>
                        @include('layouts.sections.input-error', [ 'field' => 'vol_weight' ])
                        <div id="errmsgbox" class="text-warning mt-1"></div>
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
                    <input type="number" autocomplete="nope" name="shipping_charges" required="" class="form-control" placeholder="{{ __('Shipping Charges') }}" value="{{ !empty($couriersData)?$couriersData[0]->shipping_charges:'' }}">
                    @include('layouts.sections.input-error', [ 'field' => 'shipping_charges' ])
                </div>
                <div class="form-group col-sm-6 d-none">
                    <label>{{ __('COD Charges') }}</label>
                    <input type="number" autocomplete="nope" name="cod_charges" required="" class="form-control" placeholder="{{ __('COD Charges') }}" value="{{ !empty($couriersData)?$couriersData[0]->cod_charges:'' }}">
                    @include('layouts.sections.input-error', [ 'field' => 'cod_charges' ])
                </div>
                <div class="form-group col-sm-6 d-none">
                    <label>{{ __('Tax Amount') }}</label>
                    <input type="number" autocomplete="nope" name="tax_amount" required="" class="form-control" placeholder="{{ __('Tax Amount') }}" value="{{ !empty($couriersData)?$couriersData[0]->tax_amount:'' }}">
                    @include('layouts.sections.input-error', [ 'field' => 'tax_amount' ])
                </div>
                <div class="form-group col-sm-6 d-none">
                    <label>{{ __('Discount') }}</label>
                    <input type="number" autocomplete="nope" name="discount" required="" class="form-control" placeholder="{{ __('Discount Applied') }}" value="{{ !empty($couriersData)?$couriersData[0]->discount:'' }}">
                    @include('layouts.sections.input-error', [ 'field' => 'discount' ])
                </div>
                <input type="hidden" id="lat" name="latitude" value="">
                <input type="hidden" id="lng" name="longitude" value="">
                <input type="hidden" id="hyperlocal_address" name="hyperlocal_address" value="">
                <input type="hidden" id="postal_code" name="postal_code" value="">
                <button type="submit" name="submit" class="btn btn-primary">{{ __('Save') }}</button>&nbsp;
                <a href="javascript: window.history.back();" name="cancel" class="btn btn-danger">{{ __('Cancel') }}</a>
            </div>
        </div>
    </div>
  </div>
</form>
@endif
@endsection

@section('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        $("#shipping_name").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_name").val(firstNameValue);
            }
        });

        $("#shipping_lname").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_lname").val(firstNameValue);
            }
        });

        $("#shipping_company_name").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_company_name").val(firstNameValue);
            }
        });

        $("#shipping_address_1").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_address_1").val(firstNameValue);
            }
        });

        $("#shipping_address_2").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_address_2").val(firstNameValue);
            }
        });

        $("#shipping_pincode").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_pincode").val(firstNameValue);
            }
        });

        $("#shipping_getcity").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_getcity").val(firstNameValue);
            }
        });

        $("#shipping_getstate").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_getstate").val(firstNameValue);
            }
        });

        $("#shipping_phone").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
                $("#billing_shipping_phone").val(firstNameValue);
            }
        });

        $("#shipping_Alternative_phoneno").blur(function() {
            var firstNameValue = $(this).val();
            if($("#toshipping_checkbox").prop('checked') == true){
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
  
  
    $(document).ready(function() {
        var addButton = $('#addmorefields');
        var wrapper = $('#field_wrapper');
        var x = <?=count($couriersProductData)?>;
        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '">\
            <td>\
            <input type="text" autocomplete="nope" id="perproduct_ids' + x + '"  name="products[' + x + '][product_name]" required="" class="form-control" placeholder="{{ __('Product Name') }}">\
            </td>\
            <td>\
            <input type="text" autocomplete="nope" name="products[' + x + '][product_qty]" id="basic_unit' + x + '" class="form-control"  required="" value="1">\
            </td>\
            <td>\
            <input type="text" autocomplete="nope" id="productrate' + x + '" name="products[' + x + '][product_price]" required="" class="form-control" placeholder="{{ __('Amount') }}">\
            </td>\
            <td>\
            <input type="text" autocomplete="nope" id="productsku' + x + '" name="products[' + x + '][product_sku]" class="form-control" placeholder="{{ __('SKU') }}">\
            <input type="hidden" id="products_id' + x + '" name="products[' + x + '][products_id]" class="form-control">\
            </td>\
            <td>\
            <a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="fas fa-minus"></i></a></td>\
            </tr>';
            x++;
            $(wrapper).append(fieldHTML);
            $('.js-example-data-array').select2();
        });
    });

    function removediv(id) {
        var element = document.getElementById("customerfield" + id);
        element.parentNode.removeChild(element);
    }

    $("#toshipping_checkbox").on("change", function() {
        var biil = $(this).is(":checked");
        $("[id^='billing_']").each(function() {
            var tmpID = this.id.split('billing_')[1];
            $(this).val(biil ? $("#" + tmpID).val() : "");
        });
    });
</script>
@endsection