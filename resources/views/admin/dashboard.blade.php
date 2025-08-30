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
<style>
  @media (max-width: 340px) {
    .calendar-dashboard {
      font-size: 0.8rem !important;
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

// datatable data fetch
$(function() {
  'use strict';
  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
    var dt_basic = dt_basic_table.DataTable({
      ajax: "{{ route('CourierWiseDaraGet',$_GET) }}",
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'courier_company', name: 'courier_company' },
        { data: 'total', name: 'total' },        
        { data: 'pendingShipment', name: 'pendingShipment' },
        { data: 'pendingPickup', name: 'pendingPickup' },
        { data: 'inTransit', name: 'inTransit' },
        { data: 'delived', name: 'delived' },
        { data: 'totalRto', name: 'totalRto' },
      ],      
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],  
      scrollX: true,     
      // responsive: {
      //   details: {
      //     display: $.fn.dataTable.Responsive.display.modal({
      //       header: function(row) {
      //         var data = row.data();
      //         return 'Details of ' + data['full_name'];
      //       }
      //     }),
      //     type: 'column',
      //     renderer: function(api, rowIdx, columns) {
      //       var data = $.map(columns, function(col, i) {
      //         return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
      //           ? '<tr data-dt-row="' +
      //               col.rowIndex +
      //               '" data-dt-column="' +
      //               col.columnIndex +
      //               '">' +
      //               '<td>' +
      //               col.title +
      //               ':' +
      //               '</td> ' +
      //               '<td>' +
      //               col.data +
      //               '</td>' +
      //               '</tr>'
      //           : '';
      //       }).join('');

      //       return data ? $('<table class="table"/><tbody />').append(data) : false;
      //     }
      //   }
      // }
    });
    // $('div.head-label').html('<h5 class="card-title mb-0">{{ __("Orders") }}</h5>');
  }
});

$(function() {
  'use strict';
  var dt_basic_table = $('.datatables-basic-product');

  if (dt_basic_table.length) {
    var dt_basic = dt_basic_table.DataTable({
      ajax: "{{ route('ProductWiseDaraGet',$_GET) }}",
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'sku', name: 'sku' },
        { data: 'total', name: 'total' },        
        { data: 'pendingShipment', name: 'pendingShipment' },
        { data: 'pendingPickup', name: 'pendingPickup' },
        { data: 'inTransit', name: 'inTransit' },
        { data: 'delived', name: 'delived' },
        { data: 'totalRto', name: 'totalRto' },
      ],      
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],   
       scrollX: true,   
      // responsive: {
      //   details: {
      //     display: $.fn.dataTable.Responsive.display.modal({
      //       header: function(row) {
      //         var data = row.data();
      //         return 'Details of ' + data['full_name'];
      //       }
      //     }),
      //     type: 'column',
      //     renderer: function(api, rowIdx, columns) {
      //       var data = $.map(columns, function(col, i) {
      //         return col.title !== '' 
      //           ? '<tr data-dt-row="' +
      //               col.rowIndex +
      //               '" data-dt-column="' +
      //               col.columnIndex +
      //               '">' +
      //               '<td>' +
      //               col.title +
      //               ':' +
      //               '</td> ' +
      //               '<td>' +
      //               col.data +
      //               '</td>' +
      //               '</tr>'
      //           : '';
      //       }).join('');

      //       return data ? $('<table class="table"/><tbody />').append(data) : false;
      //     }
      //   }
      // }
    });
    // $('div.head-label').html('<h5 class="card-title mb-0">{{ __("Orders") }}</h5>');
  }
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
<div class="card shadow-sm mb-4">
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

{{-- <div class="row mb-4">    
      <div class="col-12 col-md-3 col-lg-3 order-3 order-md-2 mb-2">
        <a href="{{ route('admin.shipments') }}">
          <div class="card dashboard-card-1">
            <div class="card-body">            
              <h3 class="card-title text-nowrap mb-2" style="color: white;">{{$totalShipments[0]->total_record}}</h3>
              <span class="d-block mb-1">Total Shipments</span>            
              <small class="fw-semibold">(Total forward shipments)</small>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-12 col-md-3 col-lg-3 order-3 order-md-2 mb-2">
        <a href="{{ route('admin.shipments', ['type' => 'delivered']) }}">
          <div class="card dashboard-card-2">
            <div class="card-body">
              @php
                $totalDeliveredPer=0;
                if($totalShipments[0]->total_record >0 && $deliveredShipments[0]->total_record>0)
                  $totalDeliveredPer = ($deliveredShipments[0]->total_record/$totalShipments[0]->total_record)*100            
              @endphp
              <h3 class="card-title text-nowrap mb-2" style="color: white;">{{$deliveredShipments[0]->total_record}} ({{ round($totalDeliveredPer,2) }}%)</h3>
              <span class="d-block mb-1">Delivered Shipments</span>            
              <small class="fw-semibold">(Total forward delivered orders)</small>
            </div>
          </div>
        </a>
      </div>

      <div class="col-12 col-md-3 col-lg-3 order-3 order-md-2 mb-2">
        <a href="{{ route('admin.shipments', ['type' => 'delivered']) }}">
          <div class="card dashboard-card-3">
            <div class="card-body">            
              <h3 class="card-title text-nowrap mb-2" style="color: white;">₹{{$totalRevenue[0]->total_revenue}}</h3>
              <span class="d-block mb-1">Total Revenue</span>            
              <small class="fw-semibold">(Value of delivered orders)</small>
            </div>
          </div>
        </a>
      </div>

      <div class="col-12 col-md-3 col-lg-3 order-3 order-md-2 mb-2">
        <a href="{{ route('admin.shipments', ['type' => 'rtoDelivered']) }}">
          <div class="card dashboard-card-4">
            <div class="card-body">
              @php
                $totalRtoPer=0;
                if($totalShipments[0]->total_record >0 && $totalRTO[0]->total_record>0)
                  $totalRtoPer = ($totalRTO[0]->total_record/$totalShipments[0]->total_record)*100            
              @endphp            
              <h3 class="card-title text-nowrap mb-2" style="color: white;">{{$totalRTO[0]->total_record}} ({{round($totalRtoPer,2)}}%)</h3>
              <span class="d-block mb-1">Total RTO</span>            
              <small class="fw-semibold">(Orders returned to origin)</small>
            </div>
          </div>
        </a>
      </div>
</div> --}}

{{--  --}}
{{--  --}}

<style>
.dashboard-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    height: 120px;
}

.dashboard-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
}

.dashboard-card .card-body {
    padding: 20px;
    position: relative;
    z-index: 2;
}

.dashboard-card .icon-container {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.9;
    font-size: 1.8rem;
}

.dashboard-card .card-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.dashboard-card .card-subtitle {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.dashboard-card .card-description {
    font-size: 0.8rem;
    margin: 0;
}

/* Total Shipments - Royal Blue */
.dashboard-card-1 {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

/* Delivered - Success Green */
.dashboard-card-2 {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    color: white;
}

/* Out For Delivery - Bright Blue */
.dashboard-card-3 {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}

/* Return In Transit - Emerald Green */
.dashboard-card-4 {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
}

/* RTO - Orange Warning */
.dashboard-card-5 {
    background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
    color: white;
}

/* Pending Consignments - Warm Orange */
.dashboard-card-6 {
    background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);
    color: white;
}

/* Ready to Pickup - Teal */
.dashboard-card-7 {
    background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
    color: white;
}

/* In Transit - Deep Blue */
.dashboard-card-8 {
    background: linear-gradient(135deg, #4568dc 0%, #b06ab3 100%);
    color: white;
}

/* RTO Delivered - Purple */
.dashboard-card-9 {
    background: linear-gradient(135deg, #8360c3 0%, #2ebf91 100%);
    color: white;
}

/* NDR - Red Warning */
.dashboard-card-10 {
    background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    color: white;
}

/* Cancelled - Dark Red */
.dashboard-card-11 {
    background: linear-gradient(135deg, #c94b4b 0%, #4b134f 100%);
    color: white;
}

/* Lost - Dark Gray */
.dashboard-card-12 {
    background: linear-gradient(135deg, #bdc3c7 0%, #2c3e50 100%);
    color: white;
}

/* Common styles for all colored cards */
.dashboard-card-1 .card-title,
.dashboard-card-1 .card-subtitle,
.dashboard-card-1 .card-description,
.dashboard-card-2 .card-title,
.dashboard-card-2 .card-subtitle,
.dashboard-card-2 .card-description,
.dashboard-card-3 .card-title,
.dashboard-card-3 .card-subtitle,
.dashboard-card-3 .card-description,
.dashboard-card-4 .card-title,
.dashboard-card-4 .card-subtitle,
.dashboard-card-4 .card-description,
.dashboard-card-5 .card-title,
.dashboard-card-5 .card-subtitle,
.dashboard-card-5 .card-description,
.dashboard-card-6 .card-title,
.dashboard-card-6 .card-subtitle,
.dashboard-card-6 .card-description,
.dashboard-card-7 .card-title,
.dashboard-card-7 .card-subtitle,
.dashboard-card-7 .card-description,
.dashboard-card-8 .card-title,
.dashboard-card-8 .card-subtitle,
.dashboard-card-8 .card-description,
.dashboard-card-9 .card-title,
.dashboard-card-9 .card-subtitle,
.dashboard-card-9 .card-description,
.dashboard-card-10 .card-title,
.dashboard-card-10 .card-subtitle,
.dashboard-card-10 .card-description,
.dashboard-card-11 .card-title,
.dashboard-card-11 .card-subtitle,
.dashboard-card-11 .card-description,
.dashboard-card-12 .card-title,
.dashboard-card-12 .card-subtitle,
.dashboard-card-12 .card-description {
    color: white;
}

.dashboard-card-1 .icon-container,
.dashboard-card-2 .icon-container,
.dashboard-card-3 .icon-container,
.dashboard-card-4 .icon-container,
.dashboard-card-5 .icon-container,
.dashboard-card-6 .icon-container,
.dashboard-card-7 .icon-container,
.dashboard-card-8 .icon-container,
.dashboard-card-9 .icon-container,
.dashboard-card-10 .icon-container,
.dashboard-card-11 .icon-container,
.dashboard-card-12 .icon-container {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.dashboard-link {
    text-decoration: none;
    color: inherit;
}

.dashboard-link:hover {
    text-decoration: none;
    color: inherit;
}

/* Additional hover effects for better UX */
.dashboard-card-1:hover {
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.dashboard-card-2:hover {
    box-shadow: 0 8px 25px rgba(86, 171, 47, 0.3);
}

.dashboard-card-3:hover {
    box-shadow: 0 8px 25px rgba(79, 172, 254, 0.3);
}

.dashboard-card-4:hover {
    box-shadow: 0 8px 25px rgba(67, 233, 123, 0.3);
}

.dashboard-card-5:hover {
    box-shadow: 0 8px 25px rgba(247, 151, 30, 0.3);
}

.dashboard-card-6:hover {
    box-shadow: 0 8px 25px rgba(255, 154, 86, 0.3);
}

.dashboard-card-7:hover {
    box-shadow: 0 8px 25px rgba(54, 209, 220, 0.3);
}

.dashboard-card-8:hover {
    box-shadow: 0 8px 25px rgba(69, 104, 220, 0.3);
}

.dashboard-card-9:hover {
    box-shadow: 0 8px 25px rgba(131, 96, 195, 0.3);
}

.dashboard-card-10:hover {
    box-shadow: 0 8px 25px rgba(255, 65, 108, 0.3);
}

.dashboard-card-11:hover {
    box-shadow: 0 8px 25px rgba(201, 75, 75, 0.3);
}

.dashboard-card-12:hover {
    box-shadow: 0 8px 25px rgba(189, 195, 199, 0.3);
}
</style>

<div class="row g-3 mb-4">    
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
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-none">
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
{{--  --}}
{{--  --}}
<!-- sjr end -->

<!-- sjr add datatable for show booking -->
<div class="row d-none">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
          <div class="head-label text-center">
            <h5 class="card-title mb-0">{{ __('Courier Wise Status') }}</h5>
          </div>          
      </div>

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('COURIER') }}</th>
              <th>{{ __('TOTAL') }}</th>
              <th>{{ __('UNSHIPPED') }}</th>
              <th>{{ __('PENDING PICKUP') }}</th>
              <th>{{ __('IN TRANSIT') }}</th>
              <th>{{ __('DELIVERED') }}</th>
              <th>{{ __('RTO') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="row d-none">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
          <div class="head-label text-center">
            <h5 class="card-title mb-0">{{ __('Product Wise Status') }}</h5>
          </div>          
      </div>

      <div class="card-datatable table-responsive">
        <table class="datatables-basic-product table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('PRODUCT NAME') }}</th>
              <th>{{ __('PRODUCT SKU') }}</th>
              <th>{{ __('TOTAL SHIPMENTS') }}</th>
              <th>{{ __('NOT SHIPPED') }}</th>
              <th>{{ __('PENDING PICKUP') }}</th>
              <th>{{ __('IN TRANSIT') }}</th>
              <th>{{ __('DELIVERED') }}</th>
              <th>{{ __('RTO') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- sjr end -->

{{--<div class="row"> 
  <div class="col-lg-8 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">Congratulations John! 🎉</h5>
            <p class="mb-4">You have done <span class="fw-bold">72%</span> more sales today. Check your new badge in your profile.</p>

            <a href="javascript:;" class="btn btn-sm btn-outline-primary">View Badges</a>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-left">
          <div class="card-body pb-0 px-0 px-md-4">
            <img src="{{asset('assets/img/illustrations/man-with-laptop-light.png')}}" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4 col-md-4 order-1">
    <div class="row">
      <div class="col-lg-6 col-md-12 col-6 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="{{asset('assets/img/icons/unicons/chart-success.png')}}" alt="chart success" class="rounded">
              </div>
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                  <a class="dropdown-item" href="javascript:void(0);">View More</a>
                  <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                </div>
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Profit</span>
            <h3 class="card-title mb-2">$12,628</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +72.80%</small>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 col-6 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="{{asset('assets/img/icons/unicons/wallet-info.png')}}" alt="Credit Card" class="rounded">
              </div>
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                  <a class="dropdown-item" href="javascript:void(0);">View More</a>
                  <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                </div>
              </div>
            </div>
            <span>Sales</span>
            <h3 class="card-title text-nowrap mb-1">$4,679</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.42%</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Total Revenue -->
  <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
    <div class="card">
      <div class="row row-bordered g-0">
        <div class="col-md-8">
          <h5 class="card-header m-0 me-2 pb-3">Total Revenue</h5>
          <div id="totalRevenueChart" class="px-2"></div>
        </div>
        <div class="col-md-4">
          <div class="card-body">
            <div class="text-center">
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="growthReportId" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  2022
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="growthReportId">
                  <a class="dropdown-item" href="javascript:void(0);">2021</a>
                  <a class="dropdown-item" href="javascript:void(0);">2020</a>
                  <a class="dropdown-item" href="javascript:void(0);">2019</a>
                </div>
              </div>
            </div>
          </div>
          <div id="growthChart"></div>
          <div class="text-center fw-semibold pt-3 mb-2">62% Company Growth</div>

          <div class="d-flex px-xxl-4 px-lg-2 p-4 gap-xxl-3 gap-lg-1 gap-3 justify-content-between">
            <div class="d-flex">
              <div class="me-2">
                <span class="badge bg-label-primary p-2"><i class="bx bx-dollar text-primary"></i></span>
              </div>
              <div class="d-flex flex-column">
                <small>2022</small>
                <h6 class="mb-0">$32.5k</h6>
              </div>
            </div>
            <div class="d-flex">
              <div class="me-2">
                <span class="badge bg-label-info p-2"><i class="bx bx-wallet text-info"></i></span>
              </div>
              <div class="d-flex flex-column">
                <small>2021</small>
                <h6 class="mb-0">$41.2k</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Total Revenue -->
  <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
    <div class="row">
      <div class="col-6 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="{{asset('assets/img/icons/unicons/paypal.png')}}" alt="Credit Card" class="rounded">
              </div>
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                  <a class="dropdown-item" href="javascript:void(0);">View More</a>
                  <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                </div>
              </div>
            </div>
            <span class="d-block mb-1">Payments</span>
            <h3 class="card-title text-nowrap mb-2">$2,456</h3>
            <small class="text-danger fw-semibold"><i class='bx bx-down-arrow-alt'></i> -14.82%</small>
          </div>
        </div>
      </div>
      <div class="col-6 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="{{asset('assets/img/icons/unicons/cc-primary.png')}}" alt="Credit Card" class="rounded">
              </div>
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="cardOpt1">
                  <a class="dropdown-item" href="javascript:void(0);">View More</a>
                  <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                </div>
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Transactions</span>
            <h3 class="card-title mb-2">$14,857</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.14%</small>
          </div>
        </div>
      </div>
      <!-- </div>
    <div class="row"> -->
      <div class="col-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between flex-sm-row flex-column gap-3">
              <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                <div class="card-title">
                  <h5 class="text-nowrap mb-2">Profile Report</h5>
                  <span class="badge bg-label-warning rounded-pill">Year 2021</span>
                </div>
                <div class="mt-sm-auto">
                  <small class="text-success text-nowrap fw-semibold"><i class='bx bx-chevron-up'></i> 68.2%</small>
                  <h3 class="mb-0">$84,686k</h3>
                </div>
              </div>
              <div id="profileReportChart"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -- }}
{{-- <div class="row">
  <!-- Order Statistics -->
  <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between pb-0">
        <div class="card-title mb-0">
          <h5 class="m-0 me-2">Order Statistics</h5>
          <small class="text-muted">42.82k Total Sales</small>
        </div>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
            <a class="dropdown-item" href="javascript:void(0);">Select All</a>
            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
            <a class="dropdown-item" href="javascript:void(0);">Share</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex flex-column align-items-center gap-1">
            <h2 class="mb-2">8,258</h2>
            <span>Total Orders</span>
          </div>
          <div id="orderStatisticsChart"></div>
        </div>
        <ul class="p-0 m-0">
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-primary"><i class='bx bx-mobile-alt'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Electronic</h6>
                <small class="text-muted">Mobile, Earbuds, TV</small>
              </div>
              <div class="user-progress">
                <small class="fw-semibold">82.5k</small>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-success"><i class='bx bx-closet'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Fashion</h6>
                <small class="text-muted">T-shirt, Jeans, Shoes</small>
              </div>
              <div class="user-progress">
                <small class="fw-semibold">23.8k</small>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-info"><i class='bx bx-home-alt'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Decor</h6>
                <small class="text-muted">Fine Art, Dining</small>
              </div>
              <div class="user-progress">
                <small class="fw-semibold">849k</small>
              </div>
            </div>
          </li>
          <li class="d-flex">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-secondary"><i class='bx bx-football'></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Sports</h6>
                <small class="text-muted">Football, Cricket Kit</small>
              </div>
              <div class="user-progress">
                <small class="fw-semibold">99</small>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!--/ Order Statistics -->

  <!-- Expense Overview -->
  <div class="col-md-6 col-lg-4 order-1 mb-4">
    <div class="card h-100">
      <div class="card-header">
        <ul class="nav nav-pills" role="tablist">
          <li class="nav-item">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-line-card-income" aria-controls="navs-tabs-line-card-income" aria-selected="true">Income</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab">Expenses</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab">Profit</button>
          </li>
        </ul>
      </div>
      <div class="card-body px-0">
        <div class="tab-content p-0">
          <div class="tab-pane fade show active" id="navs-tabs-line-card-income" role="tabpanel">
            <div class="d-flex p-4 pt-3">
              <div class="avatar flex-shrink-0 me-3">
                <img src="{{asset('assets/img/icons/unicons/wallet.png')}}" alt="User">
              </div>
              <div>
                <small class="text-muted d-block">Total Balance</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">$459.10</h6>
                  <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    42.9%
                  </small>
                </div>
              </div>
            </div>
            <div id="incomeChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="expensesOfWeek"></div>
              </div>
              <div>
                <p class="mb-n1 mt-1">Expenses This Week</p>
                <small class="text-muted">$39 less than last week</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Expense Overview -->

  <!-- Transactions -->
  <div class="col-md-6 col-lg-4 order-2 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Transactions</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
            <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <ul class="p-0 m-0">
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/paypal.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Paypal</small>
                <h6 class="mb-0">Send money</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">+82.6</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/wallet.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Wallet</small>
                <h6 class="mb-0">Mac'D</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">+270.69</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/chart.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Transfer</small>
                <h6 class="mb-0">Refund</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">+637.91</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/cc-success.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Credit Card</small>
                <h6 class="mb-0">Ordered Food</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">-838.71</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/wallet.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Wallet</small>
                <h6 class="mb-0">Starbucks</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">+203.33</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
          <li class="d-flex">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/unicons/cc-warning.png')}}" alt="User" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <small class="text-muted d-block mb-1">Mastercard</small>
                <h6 class="mb-0">Ordered Food</h6>
              </div>
              <div class="user-progress d-flex align-items-center gap-1">
                <h6 class="mb-0">-92.45</h6> <span class="text-muted">USD</span>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!--/ Transactions -->
</div> --}}
@endsection
