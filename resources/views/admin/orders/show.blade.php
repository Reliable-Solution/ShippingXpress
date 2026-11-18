@extends('layouts/contentNavbarLayout')
@php
$moduleName = ' View Orders';

$originCity = $courier->warehouse?->city ?? '';
$originState = $courier->warehouse?->state ?? '';
$deliverCity = $courier->shippingDetail?->city ?? '';
$deliverState = $courier->shippingDetail?->state ?? '';

if (!$originCity || !$originState) {
    $originData = getCityState($courier->warehouse?->zip_code ?? $courier->warehouse?->pin_code ?? '');
    $originCity = $originData['city'] ?? '';
    $originState = $originData['state'] ?? '';
}
if (!$deliverCity || !$deliverState) {
    $destData = getCityState($courier->shippingDetail?->pin_code ?? '');
    $deliverCity = $destData['city'] ?? '';
    $deliverState = $destData['state'] ?? '';
}

$zone = \App\Helpers\ShippingZoneHelper::determineZone(
    $originCity,
    $originState,
    $deliverCity,
    $deliverState,
    $courier->warehouse?->zip_code ?? $courier->warehouse?->pin_code ?? '',
    $courier->shippingDetail?->pin_code ?? ''
);

$estimatedDays = '5–7 days';
$zoneLabel = 'Rest of India (ROI)';
if ($zone === 'within_city') {
    $estimatedDays = '1–2 days';
    $zoneLabel = 'Within City';
} elseif ($zone === 'within_state') {
    $estimatedDays = '3–5 days';
    $zoneLabel = 'Within State';
} elseif ($zone === 'regional') {
    $estimatedDays = '3–4 days';
    $zoneLabel = 'Regional';
} elseif ($zone === 'metro') {
    $estimatedDays = '3–4 days';
    $zoneLabel = 'Metro to Metro';
} elseif ($zone === 'ne_jk') {
    $estimatedDays = '8–10 days';
    $zoneLabel = 'North East';
}
@endphp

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
                    @if(Auth::user()->type == 0 || Auth::user()->type == 2)
                    <div class="col-md-8 text-end">
                        @if($courier->courier_status == 0)
                        <!-- <button class="btn btn-primary shipnowbtn" onclick='myAjax({{ $courier->order_id }})' data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('Ship') }}</button> -->
                        @elseif($courier->courier_status == 1)
                        <!-- <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button> -->
                        <!-- <button class="btn btn-primary shipnowbtn" onclick='pickupShipment({{ $courier->order_id }})' data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('pickup Shipment') }}</button> -->
                        @elseif($courier->courier_status == 2)
                        <!-- <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
                        <button class="btn btn-danger shipnowbtn disabled" ><i class="fas fa-package-variant-closed"></i> {{ __('Order Cancel') }}</button> -->
                        @elseif($courier->courier_status == 3)
                        <!-- <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
                        <button class="btn btn-success shipnowbtn disabled"><i class="fas fa-package-variant-closed"></i> {{ __('Ready For Pickup') }}</button> -->
                        @endif
                        <!-- <button class="btn btn-primary shipnowbtn disabled" data-order-id="{{ $courier->id }}" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="fas fa-package-variant-closed"></i> {{ __('Ship') }}</button> -->

                        <a href="{{ route('admin.orders.edit',['order' => $courier->id]) }}" class="btn btn-dark"> <i class="fas fa-pencil me-1"></i> {{ __('Edit') }}</a>
                        <!-- @if($courier->courier_status == 1)
                        <button class="btn btn-danger cancel_order" onclick='cancelOrder({{ $courier->order_id }})' data-order-id="{{ $courier->id }}"> <i class="fas fa-cancel me-1"></i> {{ __('Cancel Order') }}</button>
                        @endif -->
                        <!-- <a href="javascript:;" class="btn btn-secondary dropdown-toggle btn-label-primary mx-1 disabled" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fas fa-content-copy"></i> {{ __('Clone') }}</a> -->

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(743px, 28px, 0px);">
                            <!-- <a href="orders/create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Forward') }}</a>
                            <a href="orders/reverse_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse') }}</a>
                            {{-- <a href="orders/reverse_qc_create/{{ $courier->id }}/clone" class="dropdown-item"> <i class="fas fa-plus"></i>{{ __('Clone As Reverse QC') }}</a> --}} -->
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <!-- Order Details in Sections -->

            <div class="card-body" id="section-to-print">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Order Details Section -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0"><strong>Order Details</strong></h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Order No:</strong>
                                        <p>{{ $courier->order_id }}</p>
                                    </div>
                                    @if(!empty($courier->spid))
                                    <div class="col-md-3">
                                        <strong>Shopify Order No:</strong>
                                        <p>{{ $courier->spid }}</p>
                                    </div>
                                    @endif
                                    <div class="col-md-3">
                                        <strong>Order Date:</strong>
                                        <p>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $courier->created_at)->format('M d, Y H:i A') }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Payment Method:</strong>
                                        <p>
                                            {{ $courier->payment_method }}
                                            @if(strtoupper($courier->payment_method ?? '') === 'COD' && (float)($courier->cod_amt ?? 0) > 0)
                                                <span class="badge bg-label-warning ms-1">To Collect: {{ env('CURRENCY', 'Rs.') }} {{ number_format((float)$courier->cod_amt, 2) }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>AWB Number:</strong>
                                        <p>{{ $courier->awb_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-header">
                                <strong>Track Shipment</strong>
                            </div>
                            <div class="card-body">
                                <p><strong>AWB Number:</strong> {{ $courier->awb_number ?? 'N/A' }}</p>
                                @if ($courier->awb_number != null && $courier->awb_number != '')
                                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#trackingModal">Track Now</button>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Tracking Modal -->
                <div class="modal fade" id="trackingModal" tabindex="-1" aria-labelledby="trackingModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="trackingModalLabel">Shipment Tracking</h5>
                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                            </div>
                            <div class="modal-body">
                                <div id="trackingContent">
                                    <p>Loading tracking information...</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" onclick="refreshTracking()">Refresh</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Details Section -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><strong>Shipping Details</strong></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Name:</strong>
                                <p>{{ trim(($courier->shippingDetail?->first_name ?? '') . ' ' . ($courier->shippingDetail?->last_name ?? '')) ?: 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Phone:</strong>
                                <p>{{ $courier->shippingDetail?->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-12">
                                <strong>Address:</strong>
                                <p>
                                    {{ $courier->shippingDetail?->address_1 ?? '' }}
                                    @if($courier->shippingDetail?->address_2)
                                    <br>{{ $courier->shippingDetail->address_2 }}
                                    @endif
                                    <br>{{ $courier->shippingDetail?->city ?? '' }}{{ ($courier->shippingDetail?->city && $courier->shippingDetail?->state) ? ', ' : '' }}{{ $courier->shippingDetail?->state ?? '' }}{{ $courier->shippingDetail?->pin_code ? ' - ' . $courier->shippingDetail->pin_code : '' }}
                                    <br>{{ $courier->country ?: 'India' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Billing Details Section -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><strong>Billing Details</strong></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Name:</strong>
                                <p>{{ trim(($courier->billingDetail?->first_name ?? '') . ' ' . ($courier->billingDetail?->last_name ?? '')) ?: 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Phone:</strong>
                                <p>{{ $courier->billingDetail?->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-12">
                                <strong>Address:</strong>
                                <p>
                                    {{ $courier->billingDetail?->address_1 ?? '' }}
                                    @if($courier->billingDetail?->address_2)
                                    <br>{{ $courier->billingDetail->address_2 }}
                                    @endif
                                    <br>{{ $courier->billingDetail?->city ?? '' }}{{ ($courier->billingDetail?->city && $courier->billingDetail?->state) ? ', ' : '' }}{{ $courier->billingDetail?->state ?? '' }}{{ $courier->billingDetail?->pin_code ? ' - ' . $courier->billingDetail->pin_code : '' }}
                                </p>
                            </div>
                            @if($courier->billingDetail?->gst_number)
                            <div class="col-md-6">
                                <strong>GST Number:</strong>
                                <p>{{ $courier->billingDetail->gst_number }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Product Details Section -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><strong>Product Details</strong></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>SKU</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Discount</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totalProductNetPrice = 0;
                                    @endphp
                                    @foreach($courier->products ?? [] as $product)
                                        @php
                                            $itemDiscount = (float) ($product->discount_amount ?? 0);
                                            $itemGrossPrice = (float) $product->amount * (int) $product->qty;
                                            $itemNetPrice = max(0, $itemGrossPrice - $itemDiscount);
                                            $totalProductNetPrice += $itemNetPrice;
                                        @endphp
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->sku ?? 'N/A' }}</td>
                                            <td class="text-center">{{ $product->qty }}</td>
                                            <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format($product->amount, 2) }}</td>
                                            <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format($itemDiscount, 2) }}</td>
                                            <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format($itemNetPrice, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Total Product Price:</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format($totalProductNetPrice, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Discount:</strong></td>
                                        <td class="text-end">- {{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->discount ?? 0), 2) }}</td>
                                    </tr>
                                    @if((float)($courier->Amt_off ?? 0) > 0)
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Coupon Discount (Amt Off):</strong></td>
                                        <td class="text-end">- {{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->Amt_off ?? 0), 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="5" class="text-end">
                                            <strong>Tax Amount:</strong>
                                        </td>
                                        <td class="text-end">
                                            @if((int)($courier->TaxIncluded ?? 0) === 1)
                                                <span class="badge bg-label-success" style="font-size: 11px;">Tax Included</span>
                                            @else
                                                {{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->tax_amount ?? 0), 2) }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>COD Charges:</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->cod_charges ?? 0), 2) }}</td>
                                    </tr>
                                    @if((float)($courier->shopify_shipping_charges ?? 0) > 0)
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Shopify Shipping Charges:</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->shopify_shipping_charges ?? 0), 2) }}</td>
                                    </tr>
                                    @endif
                                    @if((float)($courier->woocommerce_shipping_charges ?? 0) > 0)
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>WooCommerce Shipping Charges:</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->woocommerce_shipping_charges ?? 0), 2) }}</td>
                                    </tr>
                                    @endif
                                    @if((float)($courier->fee_amount ?? 0) > 0)
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>WooCommerce Fee ({{ $courier->fee_name ?: 'Fee' }}):</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->fee_amount ?? 0), 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="5" class="text-end"><strong>Shipping Charges:</strong></td>
                                        <td class="text-end">{{ env('CURRENCY', 'Rs.') }} {{ number_format((float)($courier->shipping_charges ?? 0), 2) }}</td>
                                    </tr>
                                    @php
                                        $taxToAdd = ((int)($courier->TaxIncluded ?? 0) === 1) ? 0 : (float)($courier->tax_amount ?? 0);
                                        $grandTotal = $totalProductNetPrice 
                                            - (float)($courier->discount ?? 0)
                                            - (float)($courier->Amt_off ?? 0)
                                            + $taxToAdd
                                            + (float)($courier->cod_charges ?? 0)
                                            + (float)($courier->shopify_shipping_charges ?? 0)
                                            + (float)($courier->woocommerce_shipping_charges ?? 0)
                                            + (float)($courier->fee_amount ?? 0)
                                            + (float)($courier->shipping_charges ?? 0);
                                    @endphp
                                    <tr class="table-active">
                                        <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                                        <td class="text-end"><strong>{{ env('CURRENCY', 'Rs.') }} {{ number_format(max(0, $grandTotal), 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Weight & Dimensions Section -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><strong>Weight & Dimensions</strong></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Weight:</strong>
                                <p>{{ gramToKg($courier->weight) }} Kg</p>
                            </div>
                            <div class="col-md-4">
                                <strong>Dimensions (L×B×H):</strong>
                                <p>
                                    @if($courier->length == 0 && $courier->breadth == 0 && $courier->height == 0)
                                    N/A
                                    @else
                                    {{ $courier->length }} × {{ $courier->breadth }} × {{ $courier->height }} cm
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-4">
                                <strong>Volumetric Weight:</strong>
                                <p>{{ gramToKg($courier->volumetric_weight) }} Kg</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    const courierId = '{{ $courier->id }}';
    const awbNumber = '{{ $courier->awb_number ?? "" }}';
    const courierStatus = {{ (int)($courier->courier_status ?? 0) }};

    // Load tracking when modal opens
    document.getElementById('trackingModal').addEventListener('show.bs.modal', function() {
        loadTracking();
    });

    function loadTracking() {
        const trackingContent = document.getElementById('trackingContent');
        trackingContent.innerHTML = '<p>Loading tracking information...</p>';

        // If courier status is 2 (Cancelled), do not call courier tracking API, show database tracking history directly
        if (courierStatus === 2) {
            displayTrackingInfo({
                status: true,
                courier_status: 2,
                message: 'Order is Cancelled'
            });
            loadTrackingHistory();
            return;
        }

        $.ajax({
            type: 'POST',
            url: '{{ route("admin.tracking.get-status") }}',
            data: {
                courier_id: courierId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status) {
                    displayTrackingInfo(response);
                    loadTrackingHistory();
                } else {
                    trackingContent.innerHTML = '<div class="alert alert-warning">' + response.message + '</div>';
                }
            },
            error: function() {
                trackingContent.innerHTML = '<div class="alert alert-danger">Error loading tracking information</div>';
            }
        });
    }

    function displayTrackingInfo(response) {
        const trackingContent = document.getElementById('trackingContent');
        const statusMap = {
            0: 'Order Booked',
            1: 'Ready for Pickup',
            2: 'Cancelled',
            3: 'Ready for Pickup',
            4: 'Picked Up',
            5: 'In Transit',
            6: 'Reached at Destination',
            7: 'Out for Delivery',
            8: 'Delivered',
            9: 'RTO Initiated',
            10: 'RTO In Transit',
            11: 'RTO Reached Destination',
            12: 'RTO Out for Delivery',
            13: 'RTO Delivered',
            14: 'NDR',
            15: 'Lost'
        };

        const status = response.courier_status;
        const statusText = statusMap[status] || 'Unknown';
        const statusColor = status === 8 ? 'success' : status === 2 ? 'danger' : 'info';

        let html = `
            <div class="card mb-3">
                <div class="card-body">
                    <h6>Current Status</h6>
                    <div class="alert alert-${statusColor}">
                        <strong>Status Code:</strong> ${status}<br>
                        <strong>Status:</strong> ${statusText}<br>
                        <strong>Message:</strong> ${response.message}
                    </div>
                    <p><strong>AWB Number:</strong> ${awbNumber}</p>
                    <p class="mb-0"><strong>Estimated Delivery Time:</strong> <span class="text-dark fw-bold">{{ $estimatedDays }} ({{ $zoneLabel }})</span></p>
                </div>
            </div>
        `;

        trackingContent.innerHTML = html + '<div id="trackingHistory"></div>';
    }

    function loadTrackingHistory() {
        $.ajax({
            type: 'POST',
            url: '{{ route("admin.tracking.get-history") }}',
            data: {
                courier_id: courierId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status && response.data.length > 0) {
                    displayTrackingHistory(response.data);
                }
            }
        });
    }

    function displayTrackingHistory(history) {
        const statusMap = {
            0: 'Order Booked',
            1: 'Ready for Pickup',
            2: 'Cancelled',
            3: 'Ready for Pickup',
            4: 'Picked Up',
            5: 'In Transit',
            6: 'Reached at Destination',
            7: 'Out for Delivery',
            8: 'Delivered',
            9: 'RTO Initiated',
            10: 'RTO In Transit',
            11: 'RTO Reached Destination',
            12: 'RTO Out for Delivery',
            13: 'RTO Delivered',
            14: 'NDR',
            15: 'Lost'
        };

        let html = '<div class="card"><div class="card-body"><h6>Tracking History</h6><div class="timeline">';

        history.forEach(function(item) {
            const oldStatus = statusMap[item.old_status] || 'Unknown';
            const newStatus = statusMap[item.new_status] || 'Unknown';
            const date = new Date(item.created_at).toLocaleString();

            html += `
                <div class="timeline-item mb-3">
                    <small class="text-muted">${date}</small><br>
                    <strong>${oldStatus}</strong> → <strong>${newStatus}</strong><br>
                    <small>${item.status_message}</small>
                </div>
            `;
        });

        html += '</div></div></div>';
        document.getElementById('trackingHistory').innerHTML = html;
    }

    function refreshTracking() {
        loadTracking();
    }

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
            toastr.error(result.message || 'Operation failed');
          }

          $('.loader-main').hide();
        },
        error: function(result) {
          $('.btn-disable').prop('disabled', false);
            toastr.error(result.responseJSON?.message || 'Error loading shipment details');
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
      if(result.status) {
        toastr.success(result.message || 'Shipment created successfully');
        setTimeout(function() { location.reload(); }, 1000);
      } else {
        toastr.error(result.message || 'Failed to create shipment');
      }
    },
    error: function(result)
    {
      $('.loader-main').hide();
      $('.btn-disable').prop('disabled', false);
      toastr.error(result.responseJSON?.message || result.message || 'Error creating shipment');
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
        if(result.status) {
          toastr.success(result.message || 'Order cancelled successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to cancel order');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error cancelling order');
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
        if(result.status) {
          toastr.success(result.message || 'Pickup scheduled successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to schedule pickup');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error scheduling pickup');
      }
  });
}
</script>
@endsection
