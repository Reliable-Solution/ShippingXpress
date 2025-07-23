@extends('layouts/contentNavbarLayout')

@section('title', __('View Order'))

@section('page-style')
@endsection

@section('content')
<style>
    @media print {
  .no-print {
    visibility: hidden;
  }
  #section-to-print {
    visibility: visible;
    /* position: absolute; */
    left: 0;
    top: 0;
  }
}
</style>
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header border-bottom mb-4 no-print">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-0">
                            <i class="fas fa-checkbox-intermediate"></i> {{ __('Order') }}
                        </h4>
                    </div>
                    @if(Auth::user()->type == 0)
                    <div class="col-md-8 text-end">
                        @if($courier->courier_status == 0)
                        <button class="btn btn-primary shipnowbtn" onclick='myAjax({{ $courier->order_id }})' data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('Ship') }}</button>
                        @elseif($courier->courier_status == 1)
                        <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
                        <button class="btn btn-primary shipnowbtn" onclick='pickupShipment({{ $courier->order_id }})' data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('pickup Shipment') }}</button>
                        @elseif($courier->courier_status == 2)
                        <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
                        <button class="btn btn-danger shipnowbtn disabled" ><i class="fas fa-package-variant-closed"></i> {{ __('Order Cancel') }}</button>
                        @elseif($courier->courier_status == 3)
                        <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
                        <button class="btn btn-success shipnowbtn disabled"><i class="fas fa-package-variant-closed"></i> {{ __('Ready For Pickup') }}</button>
                        @endif
                        <!-- <button class="btn btn-primary shipnowbtn disabled" data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('Ship') }}</button> -->
                        
                        <a href="{{ route('admin.orders.edit',['order' => $courier->id]) }}" class="btn btn-dark"> <i class="fas fa-pencil me-1"></i> {{ __('Edit') }}</a>
                        @if($courier->courier_status == 1)
                        <button class="btn btn-danger cancel_order" onclick='cancelOrder({{ $courier->order_id }})' data-order-id="{{ $courier->id }}"> <i class="fas fa-cancel me-1"></i> {{ __('Cancel Order') }}</button>
                        @endif
                        <a href="javascript:;" class="btn btn-secondary dropdown-toggle btn-label-primary mx-1 disabled" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fas fa-content-copy"></i> {{ __('Clone') }}</a>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(743px, 28px, 0px);">
                            <a href="orders/create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Forward') }}</a>
                            <a href="orders/reverse_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse') }}</a>
                            {{-- <a href="orders/reverse_qc_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse QC') }}</a> --}}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <!-- <div class="card-body" id="section-to-print">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4 class="font-primary">{{ __('Order') }}</h4>
                        <div class="">
                            <strong>{{ __('Order No') }}:</strong>
                            <span>{{ $courier->order_id }}</span>
                        </div>

                        <div class="">
                            <strong>{{ __('Date') }}:</strong>
                            <span>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier->created_at)->format('M d, Y H:i A') }}</span>
                        </div>
                        <div class="">
                            <strong>{{ __('Payment Type') }}:</strong>
                            <span>{{ $courier->payment_method }}</span>
                        </div>
                        <div>
                            <strong>{{ __('Order Status') }}:</strong>
                            <span>New</span><br>
                        </div>


                        <div class="main-order-weight-div">
                            <hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px solid rgb(0 0 0 / 17%);">
                            <h5 style="font-size: 16px;">{{ __('Weight Details') }}</h5>
                            <div class="">
                                <strong>{{ __('Weight') }}:</strong>
                                <span>{{ gramToKg($courier->weight) . ' Kg' }}</span>
                            </div>
                            <div class="">
                                <strong>{{ __('Dimension') }}:</strong>
                                @if($courier->length == 0 && $courier->breadth == 0 && $courier->height == 0)
                                <span>Null</span>
                                @else
                                <span>{{ $courier->length . '*' . $courier->breadth . '*' . $courier->height }}</span>
                                <span><small>(L*B*H) (in CM)</small></span>
                                @endif
                            </div>
                            <div>
                                <strong>{{ __('Volumetric Weight') }}:</strong>
                                <span>{{ gramToKg($courier->volumetric_weight) . ' Kg' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5>{{ __('Shipping & Billing Details') }}</h5>
                        <address class="mt-0" id="oldinfo">
                            {{ $courier->shippingDetail->first_name . ' ' . $courier->shippingDetail->last_name ?? '' }} <br>
                            @if(($courier->shippingDetail->address_2 ?? '') == '')
                            {{ $courier->shippingDetail->address_1 ?? '' }}<br>
                            @else
                            {{ __('Address 1') }}: {{ $courier->shippingDetail->address_1 ?? '' }}<br>
                            {{ __('Address 2') }}: {{ $courier->shippingDetail->address_2 ?? '' }}<br>
                            @endif
                            {{ $courier->shippingDetail->city ?? '' }}, {{ $courier->shippingDetail->state ?? '' }} {{ $courier->shippingDetail->pin_code ?? '' }}<br>
                            {{ $courier->country ?: 'India' }}<br>
                            {{ $courier->shippingDetail->phone ?? '' }}<br>
                        </address>
                    </div>

                </div>
                <div class="table-responsive">
                    <table class="table m-t-50">
                        <thead>
                            <tr>
                                <th class="text-center">{{ __('Product') }}</th>
                                <th class="text-end">{{ __('Product SKU') }}</th>
                                <th class="text-center">{{ __('Quantity') }}</th>
                                <th class="text-center">{{ __('Item Price') }}</th>
                                <th class="text-end">{{ __('Product Total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courier->products ?? [] as $key => $product)
                            <tr>
                                <td class="text-center" id="oldproductname">
                                    <p class="text-black m-0">{{ $product->name }}</p>
                                </td>
                                <td class="text-end"></td>
                                <td class="text-center" id="oldproductqty">{{ $product->qty }}</td>
                                <td class="text-center">{{ $product->amount }}</td>
                                <td class="text-end">{{ $product->total }}</td>
                            </tr>
                            @endforeach
                            <tr class="bg-light">
                                <td colspan="3" class="text-end">{{ __('Shipping Charge') }}</td>
                                <td colspan="3" class="text-end">{{ $courier->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                            </tr>
                            <tr class="bg-light">
                                <td colspan="3" class="text-end">{{ __('Grand Total') }}</td>
                                <td colspan="3" class="text-end">{{ $courier->grand_total+$courier->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> -->

            <!-- new bill format -->
            <div class="container-fluid" id="section-to-print">
                <div class="row">
                    <div class="col-12">
                        <div class="callout callout-info">
                            <center><h5><strong>TAX INVOICE</strong></h5></center>
                            <div class="col-12">
                                <p class="mb-0" style="float: right;">Invoice Number : {{ $courier->order_id }}</p><br>
                                <p class="mb-0" style="float: right;">Invoice Date : {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier->created_at)->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="invoice p-3 mb-3">
                        <hr>                            
                            <div class="row invoice-info">
                                <div class="col-sm-6 invoice-col">
                                <strong>{{ __('Shipping & Billing Details') }} :</strong>
                                    <address>
                                        {{ $courier->shippingDetail->first_name . ' ' . $courier->shippingDetail->last_name ?? '' }}<br>
                                        @if(($courier->shippingDetail->address_2 ?? '') == '')
                                        {{ $courier->shippingDetail->address_1 ?? '' }}<br>
                                        @else
                                        {{ __('Address 1') }}: {{ $courier->shippingDetail->address_1 ?? '' }}<br>
                                        {{ __('Address 2') }}: {{ $courier->shippingDetail->address_2 ?? '' }}<br>
                                        @endif
                                        {{ $courier->shippingDetail->city ?? '' }}, {{ $courier->shippingDetail->state ?? '' }} {{ $courier->shippingDetail->pin_code ?? '' }}<br>
                                        Phone: {{ $courier->shippingDetail->phone ?? '' }}<br>
                                    </address>
                                </address>
                                </div>

                                <div class="col-sm-6 invoice-col">
                                    <strong>Sold By :</strong>
                                    <address>
                                    {{ $settingData[0]->company_name}}<br>
                                    {{ $settingData[0]->company_address}}<br>
                                    Phone: {{ $settingData[0]->company_mobile_no}}<br>
                                    Email: {{ $settingData[0]->company_email}}
                                    </address>
                                </div>
                            </div>

                            <div class="row invoice-info">
                                <div class="col-sm-6 invoice-col">
                                <strong>Payment Method</strong> : {{ $courier->payment_method ?? '' }}    <br>
                                <strong>AWS No</strong> : {{ $courier->awb_number ?? '' }}
                                </div>

                                <div class="col-sm-6 invoice-col">
                                <strong>Order Date</strong> :  {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier->created_at)->format('M d, Y') }}<br>
                                <!-- <strong>Shipped By</strong>: -->
                                </div>
                            </div>

                            <div class="row" style="margin-top: 11px;">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th><strong>Product Name</th>
                                            <th><strong>Product SKU</strong></th>
                                            <th><strong>Quantity</strong></th>
                                            <th><strong>Item Price</strong></th>
                                            <th><strong>Tax Amount</strong></th>
                                            <th><strong>Product Total</strong></th>
                                        </tr>
                                        </thead>
                                        <tbody>                                            
                                            @foreach($courier->products ?? [] as $key => $product)
                                            <tr>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $product->sku }}</td>
                                                <td>{{ $product->qty }}</td>
                                                <td>{{ $product->amount }}</td>
                                                <td>0</td>
                                                <td>{{ $product->total }}</td>                                                
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-6">
                                </div>

                                <div class="col-6">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <th style="width:50%"><strong>Shipping Charge:</strong></th>
                                                    <td>{{ $courier->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:50%"><strong>COD Charge:</strong></th>
                                                    <td>{{ $courier->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:50%"><strong>Tax Amount:</strong></th>
                                                    <td>{{ $courier->tax_amount }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th><strong>Grand Total:</strong></th>
                                                    <td>{{ $courier->grand_total+$courier->shipping_charges+$courier->tax_amount }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                            <tr>                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>

                        </div>
                    </div>
                </div>
            <!-- new bill format end -->
        </div>
    </div>
</div>

<!-- model -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Package Now</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST">
      @csrf
      <div class="modal-body">
        <div class='row array-append'>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
      </div>
      <form>
    </div>
  </div>
</div>
<!-- model end -->
@endsection
@section('page-script')

<script>
    // /$(document).ready(function() {
    //     var printPage = "{{$courier->courier_status}}";

    //     if(printPage !=0)
    //         window.print()
    // });
    // show pop up
function myAjax($OrderId)
{
  
    $('.btn-disable').prop('disabled', true);
    $.ajax({
        type: "GET",
        url: "{{ route('admin.token_generate') }}",
        data: { 
            id: $OrderId,
            type:'web'
        },     
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.btn-disable').prop('disabled', false);
          if(result.status)
          {
            $('.shipmentmodel').modal('toggle');
            $('.array-append').empty();
            $('.array-append').append(result.data.html);
          }
          else
          {
            alert(result.message);
          }
          
          $('.loader-main').hide();
        },
        error: function(result) {
          $('.btn-disable').prop('disabled', false);
            alert('error');
            $('.loader-main').hide();
        }
    });
}

// order create
$("#idForm").submit(function(e) {

e.preventDefault(); // avoid to execute the actual submit of the form.
$('.btn-disable').prop('disabled', true);
var form = $(this);

$.ajax({
    type: "POST",
    url: "{{ route('admin.shipment_create') }}",
    data: form.serialize(),
    beforeSend: function () {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
    },
    success: function(result)
    {
      $('.loader-main').hide();
      $('.btn-disable').prop('disabled', false);
      alert(result.message);
      
      if(result.status)
        location.reload();
    },
    error: function(result) 
    {
      $('.loader-main').hide();
      $('.btn-disable').prop('disabled', false);
      alert(result.message);
    }
});

});

//order cancel
function cancelOrder($OrderId) 
{
  $.ajax({
      type: "GET",
      url: "{{ route('admin.cancel_order') }}",
      data: { 
          id: $OrderId,
      },     
      dataType: "json",
      beforeSend: function () {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if(result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
  });
}

// pickupShipment
function pickupShipment($OrderId) 
{
  $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment') }}",
      data: { 
          id: $OrderId,
      },     
      dataType: "json",
      beforeSend: function () {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if(result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
  });
}
</script>
@endsection
