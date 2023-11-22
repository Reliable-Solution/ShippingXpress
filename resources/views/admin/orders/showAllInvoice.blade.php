@extends('layouts/contentNavbarLayout')

@section('title', __('View Order'))

@section('page-style')
@endsection

@section('content')
<style>
@media print {
  .no-print {
    visibility: hidden;
    display:none;
  }
  .section-to-print {
    visibility: visible;
    margin-top: 12px !important;
    left: 0;
    top: 0;
  }
}
</style>
@php
    $topspace1="";
@endphp

@for ($i = 0; $i < count($courier); $i++)
@php
    $topspace="";
    $topspace2="";
@endphp

@if($i==0)
    @php
        $topspace = "margin-top: -40px !important;background-color: #fff;";
        $topspace2 = "height:1050px !important;";
    @endphp
@else
    @php
        $topspace1 = "margin-top: 5px !important;";
        $topspace2 = "height:1075px !important;";
    @endphp
@endif

@if($topspace1 !="")
@php
//$topspace = $topspace1;
@endphp
@endif
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card" style="{{$topspace}}">
            <div class="container-fluid section-to-print" style="{{$topspace}}{{$topspace2}}">
                <div class="row">
                    <div class="col-12">
                        <div class="callout callout-info">
                            <center><h5><strong>TAX INVOICE</strong></h5></center>
                            <div class="col-12">
                                <p class="mb-0" style="float: right;">Invoice Number : {{ $courier[$i]->order_id }}</p><br>
                                <p class="mb-0" style="float: right;">Invoice Date : {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier[$i]->created_at)->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="invoice p-3 mb-3">
                            <hr>                            
                            <div class="row invoice-info">            
                                <div class="col-sm-6 invoice-col">
                                <strong>{{ __('Shipping & Billing Details') }} :</strong>
                                    <address>
                                    @php
                                        $shippingDetailSql="SELECT * FROM `courier_shipping_details` WHERE courier_id=".$courier[$i]->id;
                                        $shippingDetailData = DB::select($shippingDetailSql);
                                    @endphp
                                        {{ $shippingDetailData[0]->first_name . ' ' . $shippingDetailData[0]->last_name ?? '' }}<br>
                                        @if(($shippingDetailData[0]->address_2 ?? '') == '')
                                        {{ $shippingDetailData[0]->address_1 ?? '' }}<br>
                                        @else
                                        {{ __('Address 1') }}: {{ $shippingDetailData[0]->address_1 ?? '' }}<br>
                                        {{ __('Address 2') }}: {{ $shippingDetailData[0]->address_2 ?? '' }}<br>
                                        @endif
                                        {{ $shippingDetailData[0]->city ?? '' }}, {{ $shippingDetailData[0]->state ?? '' }} {{ $shippingDetailData[0]->pin_code ?? '' }}<br>
                                        Phone: {{ $shippingDetailData[0]->phone ?? '' }}<br>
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
                                <strong>Payment Method</strong> : {{ $courier[$i]->payment_method ?? '' }}    <br>
                                <strong>AWS No</strong> : {{ $courier[$i]->awb_number ?? '' }}
                                </div>

                                <div class="col-sm-6 invoice-col">
                                <strong>Order Date</strong> :  {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier[$i]->created_at)->format('M d, Y') }}<br>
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
                                            @php
                                                $topspace1="";
                                                $orderTotalAmount = 0;
                                                $courierProductSql="SELECT * FROM `courier_products` WHERE courier_id=".$courier[$i]->id;
                                                $courierProductData = DB::select($courierProductSql);
                                            @endphp

                                            @if(count($courierProductData) > 5)
                                            @php
                                                $topspace1 = "margin-top: 1100px !important;";
                                            @endphp
                                            @endif
                                            @for ($j = 0; $j < count($courierProductData); $j++)
                                            <tr>
                                                <td>{{ $courierProductData[$j]->name}}</td>
                                                <td>{{ $courierProductData[$j]->sku}}</td>
                                                <td>{{ $courierProductData[$j]->qty}}</td>
                                                <td>{{ $courierProductData[$j]->amount}}</td>
                                                <td>0</td>
                                                <td>{{ ($courierProductData[$j]->amount * $courierProductData[$j]->qty)}}</td>
                                            </tr>
                                            @php
                                            $orderTotalAmount =$orderTotalAmount + ($courierProductData[$j]->amount * $courierProductData[$j]->qty)
                                            @endphp
                                            @endfor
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
                                                    <td>{{ $courier[$i]->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:50%"><strong>COD Charge:</strong></th>
                                                    <td>{{ $courier[$i]->shipping_charges }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width:50%"><strong>Tax Amount:</strong></th>
                                                    <td>{{ $courier[$i]->tax_amount }} {{ env('CURRENCY', 'Rs.') }}</td>
                                                </tr>
                                                <tr>
                                                    <th><strong>Grand Total:</strong></th>
                                                    <td>{{ $orderTotalAmount+$courier[$i]->shipping_charges+$courier[$i]->tax_amount }} {{ env('CURRENCY', 'Rs.') }}</td>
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
        </div>
    </div>
</div>
@endfor
@endsection
@section('page-script')

<script>
$(document).ready(function() {
        window.print()
});
</script>
@endsection
