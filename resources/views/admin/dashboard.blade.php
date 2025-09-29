@extends('layouts/contentNavbarLayout')

@section('title', __('Dashboard'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<!-- sjr add -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/dashboard.css') }}" />
<style>
  @media (max-width: 340px) {
    .calendar-dashboard {
      font-size: 0.8rem !important;
    }
  }
</style>

<style>
    .highlight-card {
        border: 3px solid #dc3545 !important;
        border-radius: 12px;
        animation: pulseBorder 2s infinite ease-in-out;
    }

    @keyframes pulseBorder {
        0% {
            box-shadow: 0 0 6px rgba(220, 53, 69, 0.4), 0 0 12px rgba(220, 53, 69, 0.3);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 0 20px rgba(220, 53, 69, 0.9), 0 0 40px rgba(220, 53, 69, 0.7);
            transform: scale(1.02);
        }
        100% {
            box-shadow: 0 0 6px rgba(220, 53, 69, 0.4), 0 0 12px rgba(220, 53, 69, 0.3);
            transform: scale(1);
        }
    }
</style>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
<!-- sjr add -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script type="text/javascript">
$(function() {
  // Get dates from URL if present
  var urlParams = new URLSearchParams(window.location.search);
  var startDateParam = urlParams.get('startDate');
  var endDateParam = urlParams.get('endDate');

  var start = startDateParam ? moment(startDateParam, 'YYYY-MM-DD') : moment().subtract(29, 'days');
  var end = endDateParam ? moment(endDateParam, 'YYYY-MM-DD') : moment();

  function cb(start, end) {
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    $('#startDate').val(start.format('YYYY-MM-DD'));
    $('#endDate').val(end.format('YYYY-MM-DD'));
  }

  $('#reportrange').daterangepicker({
    startDate: start,
    endDate: end,
    showDropdowns: true,
    ranges: {
       'Today': [moment(), moment()],
       'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
       'Last 30 Days': [moment().subtract(29, 'days'), moment()],
       'This Month': [moment().startOf('month'), moment().endOf('month')],
       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
  }, cb);

  cb(start, end);
});

$('#reportrange').on('apply.daterangepicker', function(ev, picker) {
  var startDate = $('#startDate').val();
  var endDate = $('#endDate').val();
  const urlParams = new URLSearchParams(window.location.search);
  var currentUrl = window.location.href;
  var url = new URL(currentUrl);

  url.searchParams.set('startDate', startDate);
  url.searchParams.set('endDate', endDate);
  newUrl = url.href; 
  window.location.replace(newUrl);
});
</script>
@endsection

@section('content')

<!-- sjr start work 01 apr 2023 -->
@if (\Session::has('success'))
<div class="alert alert-success">
  <ul>
    <li>{!! \Session::get('success') !!}</li>
  </ul>
</div>
@endif

@if (\Session::has('error'))
<div class="alert alert-danger">
  <ul>
    <li>{!! \Session::get('error') !!}</li>
  </ul>
</div>
@endif

<!-- KYC Warning Message -->
@if(Auth::user()->type == 1 && Auth::user()->is_verify == '0')
<div class="alert kyc-warning alert-dismissible mb-4" role="alert">
    <div class="d-flex align-items-center">
        <div class="alert-icon me-3">
            <i class="fas fa-exclamation-triangle text-white"></i>
        </div>
        <div class="flex-grow-1">
            <h5 class="text-white mb-1">
                <i class="fas fa-info-circle me-2"></i>KYC Verification Pending
            </h5>
            <p class="text-white mb-0">
                Your KYC verification is pending. Please complete your KYC process to access all features. 
                <strong><a href="{{ config('app.url') }}/profileUpdate">Click here</a> to complete your verification.</strong>
            </p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif
<!-- KYC Warning Message -->
<div class="row">  
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-md-flex align-items-center justify-content-center row">
        <div class="col-12 col-sm-7 order-2 order-sm-1">
          <div class="card-body pt-2 pt-sm-4">
            <form method="get" action="#" class="date_filter_form">    
                <input type="hidden" name="startDate" id="startDate" value="{{ isset($_GET['startDate'])?$_GET['startDate']:''}}">
                <input type="hidden" name="endDate" id="endDate" value="{{ isset($_GET['endDate'])?$_GET['endDate']:''}}">
                <div id="reportrange" class="form-control date-range-picker col-sm-12" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                  <i class="fa fa-calendar"></i>&nbsp;
                  <span class="calendar-dashboard"></span> <i class="fa fa-caret-down"></i>
                </div>
            </form>
          </div>
        </div>
        <div class="col-12 col-sm-5 text-center text-sm-left order-1 order-sm-2 float-right md:float-none md:text-center">
          <div class="card-body px-md-4">
            <h3 class="card-title mb-0 text-primary">Dashboard</h3>  
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row mb-4">
    <div class="col-lg-8 col-md-12 mb-3 mb-lg-0">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary ">
                <h5 class="mb-0 text-white">Delivery Ratio</h5>
            </div>
            <div class="card-body text-center">
                <h2 class="display-4" style="padding: 15px 0px; margin-bottom: 0px;">{{ $deliveryRatio }}%</h2>
                <p class="text-muted">Successful Deliveries</p>
                <div class="progress">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $deliveryRatio }}%;" 
                         aria-valuenow="{{ $deliveryRatio }}" aria-valuemin="0" aria-valuemax="100">
                        {{ number_format($deliveryRatio, 2) }}%
                    </div>
                </div>
            </div>
            <div class="card-footer text-muted">
                Updated: {{ now()->format('M d, Y') }}
            </div>
        </div>
    </div>
    @if(Auth::user()->type == 1)
    <div class="col-lg-4 col-md-12">
        <a href="{{ route('admin.vendorPaymentRequests') }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-due shadow-sm border-0 h-100" style="background: linear-gradient(135deg, #ffe5e5 0%, #fff5f5 100%);">
                <div class="card-body text-center py-4">
                    <div class="icon-container mb-3" style="background: #ffd6d6; border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(217,83,79,0.15);">
                        <i class="fas fa-wallet text-danger" style="font-size: 2rem;"></i>
                    </div>
                    <h3 class="card-title mb-2" style="font-size: 2.2rem; color: #d9534f; font-weight: 700;">
                        ₹{{ number_format($vendorTotalDue ?? 0, 2) }}
                    </h3>
                    <div class="card-subtitle mb-2" style="font-weight: 600; color: #d9534f; font-size: 1.1rem;">
                        Total Due Amount
                    </div>
                    <div class="card-description mb-3" style="font-size: 1rem; color: #6c757d;">
                        Your current outstanding balance as a vendor.
                    </div>
                </div>
            </div>
        </a>
    </div>
    @elseif(Auth::user()->type == 0)
    <div class="col-lg-4 col-md-12">
        <a href="{{ route('admin.vendorPaymentRequests.list') }}?status=pending" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-due shadow-sm h-100 
                {{ ($pendingCount ?? 0) > 0 ? 'highlight-card' : '' }}" 
                style="background: linear-gradient(135deg, #e5f7ff 0%, #f5fbff 100%);">
                
                <div class="card-body text-center py-4">
                    <div class="icon-container mb-3" style="background: #d6f0ff; border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,123,255,0.15);">
                        <i class="fas fa-wallet text-info" style="font-size: 2rem;"></i>
                    </div>
                    <h3 class="card-title mb-2" style="font-size: 2.2rem; color: #0d6efd; font-weight: 700;">
                        {{ $pendingCount ?? 0 }}
                    </h3>
                    <div class="card-subtitle mb-2" style="font-weight: 600; color: #0d6efd; font-size: 1.1rem;">
                        Pending Vendor Payment Requests
                    </div>
                    <div class="card-description mb-3" style="font-size: 1rem; color: #6c757d;">
                        All vendor payment requests awaiting approval and processing.
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endif
</div>

<div class="row g-3 mb-4">
    {{-- vendor total due --}}
    @if(Auth::user()->type == 1)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-none">
        <a href="{{ route('admin.vendorPaymentRequests') }}" class="dashboard-link">
        <div class="card dashboard-card dashboard-card-due shadow-sm border-0" style="background: linear-gradient(135deg, #ffe5e5 0%, #fff5f5 100%);">
            <div class="card-body text-center py-4">
            <div class="icon-container mb-3" style="background: #ffd6d6; border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 2px 8px rgba(217,83,79,0.15);">
                <i class="fas fa-wallet text-danger" style="font-size: 2rem;"></i>
            </div>
            <h3 class="card-title mb-2" style="font-size: 2.2rem; color: #d9534f; font-weight: 700;">
                ₹{{ number_format($vendorTotalDue ?? 0, 2) }}
            </h3>
            <div class="card-subtitle mb-2" style="font-weight: 600; color: #d9534f; font-size: 1.1rem;">
                Total Due Amount
            </div>
            <div class="card-description mb-3" style="font-size: 1rem; color: #6c757d;">
                Your current outstanding balance as a vendor.
            </div>
            </div>
        </div>
        </a>
    </div>
    @endif
    {{-- vendor total due --}}
    <!-- Row 1 -->
    <!-- Total Shipments -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow') : route('admin.shipments') }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-1">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="card-title">{{$totalShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Consignments/Shipments</div>
                    <div class="card-description">Total consignments/shipments booked</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Pending Consignments -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'book']) : route('admin.shipments', ['type' => 'book']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-6">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="card-title">{{$totalPendingShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Pending Consignments/Shipments</div>
                    <div class="card-description">Total Pending consignments/shipments</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Ready to Pickup -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'pendingPickup']) : route('admin.shipments', ['type' => 'pendingPickup']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-7">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="card-title">{{$totalReadytoPickupShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Ready to Pickup</div>
                    <div class="card-description">Total number of shipments in ready to pickup state</div>
                </div>
            </div>
        </a>
    </div>

    <!-- In Transit -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'inTransit']) : route('admin.shipments', ['type' => 'inTransit']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-8">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="card-title">{{$inTransitShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">In Transit</div>
                    <div class="card-description">Total number of shipments are in transit</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Row 2 -->
    <!-- Out For Delivery -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'outForDelivery']) : route('admin.shipments', ['type' => 'outForDelivery']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-3">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-truck-loading"></i>
                    </div>
                    <h3 class="card-title">{{$outForDeliveryShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Out For Delivery</div>
                    <div class="card-description">Total number of shipments are out for delivery</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Delivered Shipments -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'delivered']) : route('admin.shipments', ['type' => 'delivered']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-2">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="card-title">{{$deliveredShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Delivered</div>
                    <div class="card-description">Total number of shipments delivered successfully</div>
                </div>
            </div>
        </a>
    </div>

    <!-- RTO -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rto']) : route('admin.shipments', ['type' => 'rto']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-5">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3 class="card-title">{{$RTOShipment[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">RTO</div>
                    <div class="card-description">Total number of shipments are returning by RTO</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Return In Transit -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rtoInTransit']) : route('admin.shipments', ['type' => 'rtoInTransit']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-4">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3 class="card-title">{{$returnInTransitShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Return In Transit</div>
                    <div class="card-description">Total number of shipments are returning back</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Row 3 -->
    <!-- RTO Delivered -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rtoDelivered']) : route('admin.shipments', ['type' => 'rtoDelivered']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-9">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3 class="card-title">{{$totalRTO[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">RTO Delivered</div>
                    <div class="card-description">Total number of shipments under RTO Dispatch status</div>
                </div>
            </div>
        </a>
    </div>

    <!-- NDR -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'actionRequired']) : route('admin.ndrShipments', ['type' => 'actionRequired']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-10">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3 class="card-title">{{$NDRShipment[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">NDR</div>
                    <div class="card-description">Total number of NDR shipments</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Cancelled -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'cancel']) : route('admin.shipments', ['type' => 'cancel']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-11">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h3 class="card-title">{{$cancelledShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">Cancelled</div>
                    <div class="card-description">Total number of shipments in cancelled state</div>
                </div>
            </div>
        </a>
    </div>

    <!-- Lost -->
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'lost']) : route('admin.shipments', ['type' => 'lost']) }}" class="dashboard-link">
            <div class="card dashboard-card dashboard-card-12">
                <div class="card-body">
                    <div class="icon-container">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="card-title">{{$lostShipments[0]->total_record ?? 0}}</h3>
                    <div class="card-subtitle">LOST</div>
                    <div class="card-description">Total number of shipments in lost state</div>
                </div>
            </div>
        </a>
    </div>
</div>
<!-- sjr end -->

<!-- Vendor Requests Section -->
@if(Auth::user()->type == 0)
<div class="vendor-requests-section">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-user-plus me-2"></i>Vendor Registration Management
        </h2>
        <p class="section-subtitle">Track and manage vendor registration requests efficiently</p>
    </div>
    
    <div class="row g-4">
        <!-- Today Register Vendor Requests -->
        <div class="col-12 col-md-6">
            <a href="{{ route('admin.vendorIndex', ['filter' => 'today']) }}" class="text-decoration-none">
                <div class="vendor-request-card today-register-card">
                    <div class="card-header-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="card-content">
                        <div class="vendor-number today-count">{{$todayRegisterVendorRequests[0]->total_record ?? 0}}</div>
                        <div class="vendor-title">Today's New Registrations</div>
                        <div class="vendor-description">
                            Fresh vendor registration requests submitted today
                        </div>
                        <div class="card-footer-info">
                            <span class="badge bg-info">New Today</span>
                        </div>
                    </div>
                    <div class="card-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>
        </div>
        
        <!-- Total Pending Register Vendor Requests -->
        <div class="col-12 col-md-6">
            <a href="{{ route('admin.vendorIndex', ['filter' => 'pending']) }}" class="text-decoration-none">
                <div class="vendor-request-card pending-total-card">
                    <div class="card-header-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="card-content">
                        <div class="vendor-number pending-count">{{$totalPendingVendorRequests[0]->total_record ?? 0}}</div>
                        <div class="vendor-title">Total Pending Requests</div>
                        <div class="vendor-description">
                            All vendor registrations awaiting approval and review
                        </div>
                        <div class="card-footer-info">
                            <span class="badge bg-warning">Action Required</span>
                        </div>
                    </div>
                    <div class="card-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endif
@endsection
