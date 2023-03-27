@extends('layouts/contentNavbarLayout')

@section('title', __('View Order'))

@section('page-style')
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header border-bottom mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-0">
                            <i class="fas fa-checkbox-intermediate"></i> {{ __('Order') }}
                        </h4>
                    </div>
                    <div class="col-md-8 text-end">
                        <button class="btn btn-primary shipnowbtn disabled" data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('Ship') }}</button>
                        <a href="orders/update/{{ $courier->id }}" class="btn btn-dark disabled"> <i class="fas fa-pencil me-1"></i> {{ __('Edit') }}</a>
                        <button class="btn btn-danger cancel_order disabled" data-order-id="{{ $courier->id }}"> <i class="fas fa-cancel me-1"></i> {{ __('Cancel Order') }}</button>

                        <a href="javascript:;" class="btn btn-secondary dropdown-toggle btn-label-primary mx-1 disabled" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fas fa-content-copy"></i> {{ __('Clone') }}</a>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(743px, 28px, 0px);">
                            <a href="orders/create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Forward') }}</a>
                            <a href="orders/reverse_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse') }}</a>
                            {{-- <a href="orders/reverse_qc_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse QC') }}</a> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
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

                    <div class="col-md-4">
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
                                <td colspan="3" class="text-end">{{ __('Grand Total') }}</td>
                                <td colspan="3" class="text-end">{{ $courier->grand_total }} {{ env('CURRENCY', 'Rs.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')
@endsection
