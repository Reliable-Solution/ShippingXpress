@extends('layouts/contentNavbarLayout')
@php
$moduleName = 'Dashboard';
@endphp

@section('title', __('Dashboard'))

@section('vendor-style')
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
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

    /* Mobile-First Optimizations - UPDATED FOR 2 COLUMNS */
    @media (max-width: 768px) {
    /* Compact spacing */
    .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .row > * {
        padding-left: 6px;
        padding-right: 6px;
    }

    .mb-4 {
        margin-bottom: 0.75rem !important;
    }

    .g-3 {
        --bs-gutter-x: 0.5rem;
        --bs-gutter-y: 0.5rem;
    }

    /* Compact card body padding */
    .card-body {
        padding: 0.75rem !important;
    }

    /* Date range picker - more compact */
    #reportrange {
        padding: 4px 8px !important;
        font-size: 0.75rem !important;
    }

    .calendar-dashboard {
        font-size: 0.7rem !important;
    }

    /* Dashboard title */
    .card-title.text-primary {
        font-size: 1.1rem !important;
        margin-bottom: 0.5rem !important;
    }

    /* Delivery Ratio Card - More Compact for Mobile */
    .delivery-ratio-mobile {
        margin-bottom: 0.75rem !important;
    }

    .display-4 {
        font-size: 1.5rem !important;
        padding: 8px 0 !important;
    }

    .card-header h5 {
        font-size: 0.85rem !important;
        margin-bottom: 0 !important;
    }

    .card-footer {
        font-size: 0.7rem !important;
        padding: 0.4rem 0.75rem !important;
    }

    /* Due Amount / Pending Requests Card - More Compact */
    .dashboard-card-due .card-body {
        padding: 0.75rem 0.5rem !important;
    }

    .dashboard-card-due .icon-container {
        width: 36px !important;
        height: 36px !important;
        margin-bottom: 0.4rem !important;
    }

    .dashboard-card-due .icon-container i {
        font-size: 1.2rem !important;
    }

    .dashboard-card-due .card-title {
        font-size: 1.4rem !important;
        margin-bottom: 0.2rem !important;
    }

    .dashboard-card-due .card-subtitle {
        font-size: 0.75rem !important;
        margin-bottom: 0.2rem !important;
    }

    .dashboard-card-due .card-description {
        font-size: 0.7rem !important;
        margin-bottom: 0.4rem !important;
        line-height: 1.2;
    }

    /* Dashboard Cards - Optimized for 2 Column Layout with Better Readability */
    .dashboard-card {
        margin-bottom: 0.5rem !important;
        height: 100%;
        border-radius: 10px;
    }

    .dashboard-card .card-body {
        padding: 0.9rem 0.5rem !important;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        min-height: 130px;
        justify-content: center;
    }

    .dashboard-card .icon-container {
        width: 40px;
        height: 40px;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dashboard-card .icon-container i {
        font-size: 1.4rem;
    }

    .dashboard-card .card-title {
        font-size: 1.8rem !important;
        margin-bottom: 0.3rem;
        font-weight: 700;
        line-height: 1.1;
        word-break: break-word;
    }

    .dashboard-card .card-subtitle {
        font-size: 0.8rem !important;
        margin-bottom: 0;
        font-weight: 600;
        line-height: 1.3;
        word-break: break-word;
    }

    /* HIDE description text on mobile */
    .dashboard-card .card-description {
        display: none !important;
    }

    /* KYC Warning - Compact */
    .kyc-warning {
        padding: 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.8rem;
    }

    .kyc-warning h5 {
        font-size: 0.9rem !important;
        margin-bottom: 0.25rem !important;
    }

    .kyc-warning p {
        font-size: 0.75rem !important;
        line-height: 1.3;
    }

    .kyc-warning .alert-icon {
        margin-right: 0.75rem !important;
    }

    .kyc-warning .alert-icon i {
        font-size: 1.1rem;
    }

    /* Vendor Requests Section - More Compact */
    .vendor-requests-section {
        margin-top: 0.75rem;
    }

    .section-header {
        margin-bottom: 0.75rem;
        padding: 0 6px;
    }

    .section-title {
        font-size: 1rem !important;
        margin-bottom: 0.2rem;
    }

    .section-subtitle {
        font-size: 0.7rem !important;
        margin-bottom: 0;
    }

    .vendor-request-card {
        padding: 0.65rem !important;
        margin-bottom: 0.5rem;
    }

    .vendor-request-card .card-header-icon {
        width: 32px;
        height: 32px;
        font-size: 1.1rem;
    }

    .vendor-request-card .vendor-number {
        font-size: 1.4rem !important;
        margin-bottom: 0.2rem;
    }

    .vendor-request-card .vendor-title {
        font-size: 0.8rem !important;
        margin-bottom: 0.2rem;
    }

    .vendor-request-card .vendor-description {
        font-size: 0.65rem !important;
        line-height: 1.25;
        margin-bottom: 0.4rem;
    }

    .vendor-request-card .badge {
        font-size: 0.6rem !important;
        padding: 0.2rem 0.4rem;
    }

    /* Alert messages - Compact */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.75rem;
    }

    .alert ul {
        margin-bottom: 0;
        padding-left: 1.25rem;
    }

    /* Progress bar */
    .progress {
        height: 0.9rem;
        font-size: 0.65rem;
    }

    /* Text utilities */
    .text-muted {
        font-size: 0.7rem !important;
    }

    /* Top Row Cards - Full width on mobile */
    .top-row-mobile {
        margin-bottom: 0.5rem;
    }
    }

    /* Extra small devices - Further optimization for 2 columns */
    @media (max-width: 576px) {
    .col-12 {
        margin-bottom: 0.5rem;
    }

    /* Better readability on very small screens */
    .dashboard-card .card-body {
        min-height: 125px;
        padding: 0.85rem 0.5rem !important;
    }

    .dashboard-card .card-title {
        font-size: 1.7rem !important;
    }

    .dashboard-card .card-subtitle {
        font-size: 0.75rem !important;
        line-height: 1.25;
    }

    /* Keep description hidden */
    .dashboard-card .card-description {
        display: none !important;
    }

    .dashboard-card .icon-container {
        width: 38px;
        height: 38px;
    }

    .dashboard-card .icon-container i {
        font-size: 1.3rem;
    }
    }

    /* Landscape mode optimization - Keep 2 columns with better readability */
    @media (max-width: 768px) and (orientation: landscape) {
    .dashboard-card .card-body {
        padding: 0.7rem 0.4rem !important;
        min-height: 115px;
    }

    .dashboard-card .icon-container {
        width: 36px;
        height: 36px;
        margin-bottom: 0.4rem;
    }

    .dashboard-card .icon-container i {
        font-size: 1.2rem;
    }

    .dashboard-card .card-title {
        font-size: 1.6rem !important;
    }

    .dashboard-card .card-subtitle {
        font-size: 0.7rem !important;
        line-height: 1.2;
    }

    /* Keep description hidden in landscape too */
    .dashboard-card .card-description {
        display: none !important;
    }
    }
</style>

<!-- eKart Dashboard Custom Styles -->
<style>
    /* Container padding and spacing */
    .ekart-dashboard {
        padding: 1.5rem;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .section-header h2 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    .section-header i {
        font-size: 1.3rem;
    }

    /* Key Metrics Grid */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
    }

    .metric-card {
        position: relative;
        overflow: hidden;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .metric-card .metric-icon {
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .metric-card .metric-value {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .metric-card .metric-label {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .metric-card .metric-desc {
        font-size: 0.75rem;
        opacity: 0.8;
    }

    /* Action Required Cards */
    .action-card {
        position: relative;
        overflow: hidden;
        border-radius: 0.5rem;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        color: white;
    }

    .action-card .action-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .action-card .action-title {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .action-card .action-desc {
        font-size: 0.8rem;
        opacity: 0.9;
    }

    .action-card .action-icon {
        opacity: 0.3;
    }

    /* Status Cards */
    .status-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        transition: all 0.3s ease;
    }

    .status-card:hover {
        border-color: currentColor;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .status-card .status-title {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #374151;
    }

    .status-card .status-number {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    .status-card .status-desc {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .ekart-dashboard {
            padding: 1rem;
        }

        .metrics-grid {
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
        }

        .metric-card .metric-value {
            font-size: 1.25rem;
        }

        .metric-card .metric-label {
            font-size: 0.8rem;
        }

        .action-card .action-number {
            font-size: 1.75rem;
        }

        .action-card .action-title {
            font-size: 0.85rem;
        }
    }

    /* Spacing utilities */
    .mb-6 {
        margin-bottom: 1.5rem;
    }

    /* Smooth transitions for cards */
    a.text-decoration-none {
        text-decoration: none;
    }

    a.text-decoration-none:hover {
        text-decoration: none;
    }

    /* Dashboard link styling */
    .dashboard-link {
        text-decoration: none;
        color: inherit;
    }

    .dashboard-link:hover {
        text-decoration: none;
        color: inherit;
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

  // If no dates in URL, we want to show everything. Using a far past date for UI display if needed, 
  // but backend handles empty as all data.
  var start = startDateParam ? moment(startDateParam, 'YYYY-MM-DD') : moment("2023-01-01", "YYYY-MM-DD");
  var end = endDateParam ? moment(endDateParam, 'YYYY-MM-DD') : moment();

  function cb(start, end, label) {
    if (label === 'Lifetime' || (!startDateParam && !endDateParam && !label)) {
        $('#reportrange span').html('All Time');
        $('#startDate').val('');
        $('#endDate').val('');
    } else {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        $('#startDate').val(start.format('YYYY-MM-DD'));
        $('#endDate').val(end.format('YYYY-MM-DD'));
    }
  }

  $('#reportrange').daterangepicker({
    startDate: start,
    endDate: end,
    showDropdowns: true,
    ranges: {
       'All Time': [moment("2023-01-01", "YYYY-MM-DD"), moment()],
       'Today': [moment(), moment()],
       'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
       'Last 30 Days': [moment().subtract(29, 'days'), moment()],
       'This Month': [moment().startOf('month'), moment().endOf('month')],
       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
  }, cb);

  if (!startDateParam && !endDateParam) {
      $('#reportrange span').html('All Time');
  } else {
      cb(start, end);
  }

  // Category filter listener
  $('#categoryFilter').on('change', function() {
      var category = $(this).val();
      var startDate = $('#startDate').val();
      var endDate = $('#endDate').val();
      var url = new URL(window.location.href);
      
      if (category) url.searchParams.set('category', category);
      else url.searchParams.delete('category');
      
      if (startDate) url.searchParams.set('startDate', startDate);
      else url.searchParams.delete('startDate');
      
      if (endDate) url.searchParams.set('endDate', endDate);
      else url.searchParams.delete('endDate');
      
      window.location.replace(url.href);
  });
});

$('#reportrange').on('apply.daterangepicker', function(ev, picker) {
  var startDate = $('#startDate').val();
  var endDate = $('#endDate').val();
  var category = $('#categoryFilter').val();
  var url = new URL(window.location.href);

  if (startDate) url.searchParams.set('startDate', startDate);
  else url.searchParams.delete('startDate');
  
  if (endDate) url.searchParams.set('endDate', endDate);
  else url.searchParams.delete('endDate');

  if (category) url.searchParams.set('category', category);

  window.location.replace(url.href);
});

// Chart.js initialization
// Overview Chart - Shipments Daily Trends with Metrics
var overviewOptions = {
  chart: {
    type: 'area',
    fontFamily: 'inherit',
    height: 320,
    toolbar: {
      show: false
    },
    sparkline: {
      enabled: false
    }
  },
  colors: ['#10B981', '#F59E0B', '#8B5CF6', '#EF4444'],
  stroke: {
    show: true,
    width: [2.5, 2.5, 2.5, 2.5],
    colors: ['#10B981', '#F59E0B', '#8B5CF6', '#EF4444'],
    curve: 'smooth'
  },
  fill: {
    type: 'gradient',
    gradient: {
      shadeIntensity: 0.1,
      opacityFrom: 0.3,
      opacityTo: 0.1
    }
  },
  dataLabels: {
    enabled: false
  },
  legend: {
    show: false
  },
  xaxis: {
    categories: {!! json_encode($chartDates ?? []) !!},
    axisBorder: {
      show: false
    },
    axisTicks: {
      show: false
    },
    labels: {
      style: {
        colors: '#9CA3AF',
        fontSize: '10px'
      }
    }
  },
  yaxis: {
    labels: {
      style: {
        colors: '#9CA3AF',
        fontSize: '10px'
      }
    }
  },
  tooltip: {
    theme: 'light',
    shared: true,
    intersect: false,
    x: {
      show: true
    },
    style: {
      fontSize: '11px'
    }
  },
  grid: {
    borderColor: '#E5E7EB',
    xaxis: {
      lines: {
        show: false
      }
    },
    yaxis: {
      lines: {
        show: true
      }
    },
    padding: {
      top: 10,
      right: 0,
      bottom: 0,
      left: 0
    }
  },
  markers: {
    size: 4,
    colors: ['#10B981', '#F59E0B', '#8B5CF6', '#EF4444'],
    strokeColors: '#FFFFFF',
    strokeWidth: 2,
    hover: {
      size: 6
    }
  }
};

var overviewSeries = [
  {
    name: 'Manifested',
    data: {!! json_encode($chartManifested ?? []) !!}
  },
  {
    name: 'Picked',
    data: {!! json_encode($chartPicked ?? []) !!}
  },
  {
    name: 'Delivered',
    data: {!! json_encode($chartDelivered ?? []) !!}
  },
  {
    name: 'Returned',
    data: {!! json_encode($chartReturned ?? []) !!}
  }
];

// console.log('Chart Dates:', {!! json_encode($chartDates ?? []) !!});
// console.log('Chart Manifested:', {!! json_encode($chartManifested ?? []) !!});
// console.log('Chart Picked:', {!! json_encode($chartPicked ?? []) !!});
// console.log('Chart Delivered:', {!! json_encode($chartDelivered ?? []) !!});
// console.log('Chart Returned:', {!! json_encode($chartReturned ?? []) !!});

var overviewChart = new ApexCharts(document.querySelector('#overviewChart'), {
  ...overviewOptions,
  series: overviewSeries
});
overviewChart.render();

// Status Distribution Chart
var statusOptions = {
  chart: {
    type: 'donut',
    fontFamily: 'inherit'
  },
  states: {
    hover: {
      filter: {
        type: 'none',
        value: 0
      }
    },
    active: {
      filter: {
        type: 'none',
        value: 0
      }
    }
  },
  labels: ['Delivered', 'In Transit', 'Pending', 'RTO', 'Cancelled', 'Lost'],
  colors: ['#10B981', '#8B5CF6', '#F59E0B', '#EF4444', '#6B7280', '#9CA3AF'],
  dataLabels: {
    enabled: true,
    formatter: function(val) {
      return parseInt(val) + '%';
    }
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        labels: {
          show: true,
          name: {
            show: true,
            fontSize: '12px'
          },
          value: {
            show: true,
            fontSize: '14px',
            fontWeight: 600
          }
        }
      }
    }
  },
  tooltip: {
    theme: 'light'
  }
};

var statusSeries = [
  {{$deliveredShipments[0]->total_record ?? 0}},
  {{$inTransitShipments[0]->total_record ?? 0}},
  {{$totalPendingShipments[0]->total_record ?? 0}},
  {{$RTOShipment[0]->total_record ?? 0}},
  {{$cancelledShipments[0]->total_record ?? 0}},
  {{$lostShipments[0]->total_record ?? 0}}
];

var statusChart = new ApexCharts(document.querySelector('#statusChart'), {
  ...statusOptions,
  series: statusSeries
});
statusChart.render();

// Performance Metrics Chart
var performanceOptions = {
  chart: {
    type: 'radar',
    fontFamily: 'inherit',
    sparkline: {
      enabled: false
    }
  },
  stroke: {
    show: true,
    width: [2],
    colors: ['#3B82F6'],
    dashArray: [0]
  },
  plotOptions: {
    radar: {
      size: 140,
      polygons: {
        strokeColors: '#E5E7EB',
        fill: {
          colors: ['#F3F4F6', '#FFFFFF']
        }
      }
    }
  },
  colors: ['#3B82F6'],
  xaxis: {
    categories: ['Manifested', 'Picked %', 'Delivery %', 'RTO %', 'In TAT %']
  },
  yaxis: {
    show: true,
    tickAmount: 4
  },
  tooltip: {
    theme: 'light'
  },
  markers: {
    size: 4,
    colors: ['#3B82F6'],
    strokeColors: '#FFFFFF',
    strokeWidth: 2,
    hover: {
      size: 6
    }
  }
};

var performanceSeries = [{
  name: 'Performance',
  data: [
    {{$totalShipments[0]->total_record ?? 0}},
    {{ round(($totalReadytoPickupShipments[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }},
    {{$deliveryRatio}},
    {{ round(($RTOShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }},
    85.4
  ]
}];

var performanceChart = new ApexCharts(document.querySelector('#performanceChart'), {
  ...performanceOptions,
  series: performanceSeries
});
performanceChart.render();

// Delivery Progress Chart
var progressOptions = {
  chart: {
    type: 'line',
    fontFamily: 'inherit',
    sparkline: {
      enabled: false
    }
  },
  colors: ['#10B981', '#F59E0B', '#EF4444'],
  stroke: {
    show: true,
    width: [3, 3, 3],
    colors: ['#10B981', '#F59E0B', '#EF4444'],
    dashArray: [0, 0, 0]
  },
  plotOptions: {
    bar: {
      columnWidth: '45%',
      borderRadius: 4
    }
  },
  xaxis: {
    categories: ['Delivered', 'In Transit', 'Pending', 'Out for Delivery', 'RTO'],
    axisBorder: {
      show: false
    },
    axisTicks: {
      show: false
    },
    labels: {
      style: {
        colors: '#9CA3AF',
        fontSize: '11px'
      }
    }
  },
  yaxis: {
    labels: {
      style: {
        colors: '#9CA3AF',
        fontSize: '11px'
      }
    }
  },
  tooltip: {
    theme: 'light',
    shared: true,
    intersect: false
  },
  grid: {
    borderColor: '#E5E7EB',
    xaxis: {
      lines: {
        show: false
      }
    },
    yaxis: {
      lines: {
        show: true
      }
    }
  }
};

var progressSeries = [
  {
    name: 'Delivered',
    data: [{{$deliveredShipments[0]->total_record ?? 0}}, 0, 0, 0, 0]
  },
  {
    name: 'In Transit',
    data: [0, {{$inTransitShipments[0]->total_record ?? 0}}, 0, 0, 0]
  },
  {
    name: 'Pending',
    data: [0, 0, {{$totalPendingShipments[0]->total_record ?? 0}}, {{$outForDeliveryShipments[0]->total_record ?? 0}}, {{$RTOShipment[0]->total_record ?? 0}}]
  }
];

var progressChart = new ApexCharts(document.querySelector('#progressChart'), {
  ...progressOptions,
  series: progressSeries
});
progressChart.render();

// Tab Navigation Functionality
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const tabName = this.getAttribute('data-tab');

    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(b => {
      b.classList.remove('active', 'text-blue-600', 'border-blue-600');
      b.classList.add('text-gray-600', 'border-transparent');
    });

    // Add active class to clicked button
    this.classList.add('active', 'text-blue-600', 'border-blue-600');
    this.classList.remove('text-gray-600', 'border-transparent');

    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
      content.classList.add('hidden');
    });

    // Show selected tab content
    const selectedContent = document.getElementById('tab-' + tabName);
    if (selectedContent) {
      selectedContent.classList.remove('hidden');
    }
  });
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
{{-- @if(Auth::user()->type == 1 && Auth::user()->is_verify == '0')
<div class="alert alert-warning alert-dismissible mb-4" role="alert">
    <div class="d-flex align-items-center">
        <div class="alert-icon me-3">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="flex-grow-1">
            <strong>You don't have approval to access this module.</strong>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif --}}
<!-- Date & Category Selection Box -->
<div class="mb-1 m-4 py-3 bg-white rounded-lg shadow-sm border-b border-gray-200">
    <div class="px-4">
        <div class="row align-items-end g-3">
            <div class="col-md-5">
                <label class="form-label mb-2 font-weight-bold text-gray-700" style="font-size: 0.95rem; display: block;">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i>Select Date Range
                </label>
                <div id="reportrange" class="form-control date-range-picker" style="background: #fff; cursor: pointer; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 0.5rem; width: 100%;">
                    <i class="fa fa-calendar"></i>&nbsp;
                    <span class="calendar-dashboard"></span> <i class="fa fa-caret-down"></i>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label mb-2 font-weight-bold text-gray-700" style="font-size: 0.95rem; display: block;">
                    <i class="fas fa-filter me-2 text-primary"></i>Order Category
                </label>
                <select id="categoryFilter" class="form-select" style="padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 0.5rem; width: 100%;">
                    <option value="">All Categories</option>
                    <option value="B2C" {{ request('category') == 'B2C' ? 'selected' : '' }}>B2C (Retail)</option>
                    <option value="B2B" {{ request('category') == 'B2B' ? 'selected' : '' }}>B2B (Business)</option>
                </select>
            </div>
        </div>
        <form method="get" action="#" class="date_filter_form">
            <input type="hidden" name="startDate" id="startDate" value="{{ isset($_GET['startDate'])?$_GET['startDate']:''}}">
            <input type="hidden" name="endDate" id="endDate" value="{{ isset($_GET['endDate'])?$_GET['endDate']:''}}">
        </form>
    </div>
</div>

<!-- eKart Style Dashboard Layout -->

<!-- Tabs Navigation Section -->
<div class="mb-1 m-4 py-3 bg-white rounded-lg shadow-sm border-b border-gray-200 ">
    <div class="px-2">
        <div class="flex flex-wrap gap-1 border-b border-gray-200">
            <!-- Overview Tab -->
            <button class="tab-btn active py-2 px-4 text-xs font-semibold text-blue-600 border-b-2 border-blue-600 hover:text-blue-700" data-tab="overview">
                <i class="fas fa-chart-line mr-2"></i>Overview
            </button>

            <!-- Pickup Tab -->
            <button class="tab-btn py-2 px-4 text-xs font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300" data-tab="pickup">
                <i class="fas fa-box-open mr-2"></i>Pickup
            </button>

            <!-- In Transit Tab -->
            <button class="tab-btn py-2 px-4 text-xs font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300" data-tab="intransit">
                <i class="fas fa-truck mr-2"></i>In Transit
            </button>

            <!-- NDR Tab -->
            <button class="tab-btn py-2 px-4 text-xs font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300" data-tab="ndr">
                <i class="fas fa-exclamation-circle mr-2"></i>NDR / NPR
            </button>

            <!-- RTO Tab -->
            <button class="tab-btn py-2 px-4 text-xs font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800 hover:border-gray-300" data-tab="rto">
                <i class="fas fa-history mr-2"></i>RTO
            </button>
        </div>
    </div>
</div>

<!-- Key Metrics Section -->
<div id="tab-overview" class="tab-content">
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-2">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-chart-line text-blue-600"></i>Key Metrics
        </h2>
    </div>

    <div class="px-4 py-2">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Manifested -->
            <div class="p-2 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Manifested</h3>
                    <i class="fas fa-box text-blue-600" style="font-size: 1rem;"></i>
                </div>
                <div class="text-m font-bold text-gray-800">{{$totalShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-1">Total shipments booked</div>
            </div>

            <!-- Picked % -->
            <div class="p-2 border border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Picked %</h3>
                    <i class="fas fa-check text-green-600" style="font-size: 1rem;"></i>
                </div>
                <div class="text-m font-bold text-gray-800">{{ round(($totalReadytoPickupShipments[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-1">Ready to pickup</div>
            </div>

            <!-- Delivery % -->
            <div class="p-2 border border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Delivery %</h3>
                    <i class="fas fa-truck text-purple-600" style="font-size: 1rem;"></i>
                </div>
                <div class="text-m font-bold text-gray-800">{{ $deliveryRatio }}%</div>
                <div class="text-xs text-gray-600 mt-1">Successful deliveries</div>
            </div>

            <!-- RTO % -->
            <div class="p-2 border border-gray-200 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">RTO %</h3>
                    <i class="fas fa-history text-orange-600" style="font-size: 1rem;"></i>
                </div>
                <div class="text-m font-bold text-gray-800">{{ round(($RTOShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-1">Return to origin</div>
            </div>

            <!-- In TAT % -->
            <div class="p-2 border border-gray-200 rounded-lg hover:border-cyan-500 hover:bg-cyan-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">In TAT %</h3>
                    <i class="fas fa-clock text-cyan-600" style="font-size: 1rem;"></i>
                </div>
                <div class="text-m font-bold text-gray-800">85.4%</div>
                <div class="text-xs text-gray-600 mt-1">Within promised time</div>
            </div>
        </div>
    </div>
</div>

<!-- Action Required Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-red-600"></i>Action Required
        </h2>
    </div>

    <div class="px-4 py-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Pending Shipments -->
            <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'book']) : route('admin.shipments', ['type' => 'book']) }}" class="text-decoration-none">
                <div class="p-2 border border-gray-200 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold text-gray-700">Pending Shipments</h3>
                        <i class="fas fa-hourglass-half text-orange-600" style="font-size: 1rem;"></i>
                    </div>
                    <div class="text-m font-bold text-gray-800">{{$totalPendingShipments[0]->total_record ?? 0}}</div>
                    <div class="text-xs text-gray-600 mt-1">Total awaiting processing</div>
                </div>
            </a>

            <!-- In Transit -->
            <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'inTransit']) : route('admin.shipments', ['type' => 'inTransit']) }}" class="text-decoration-none">
                <div class="p-2 border border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold text-gray-700">In Transit</h3>
                        <i class="fas fa-truck text-purple-600" style="font-size: 1rem;"></i>
                    </div>
                    <div class="text-m font-bold text-gray-800">{{$inTransitShipments[0]->total_record ?? 0}}</div>
                    <div class="text-xs text-gray-600 mt-1">Currently on the way</div>
                </div>
            </a>

            <!-- NDR Shipments -->
            <a href="{{ Auth::user()->type == 1 ? route('admin.ndrShipments', ['type' => 'actionRequired']) : route('admin.ndrShipments', ['type' => 'actionRequired']) }}" class="text-decoration-none">
                <div class="p-2 border border-gray-200 rounded-lg hover:border-red-500 hover:bg-red-50 transition">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold text-gray-700">NDR</h3>
                        <i class="fas fa-exclamation-circle text-red-600" style="font-size: 1rem;"></i>
                    </div>
                    <div class="text-m font-bold text-gray-800">{{$NDRShipment[0]->total_record ?? 0}}</div>
                    <div class="text-xs text-gray-600 mt-1">Action required</div>
                </div>
            </a>

            <!-- RTO Shipments -->
            <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rto']) : route('admin.shipments', ['type' => 'rto']) }}" class="text-decoration-none">
                <div class="p-2 border border-gray-200 rounded-lg hover:border-yellow-500 hover:bg-yellow-50 transition">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold text-gray-700">RTO</h3>
                        <i class="fas fa-history text-yellow-600" style="font-size: 1rem;"></i>
                    </div>
                    <div class="text-m font-bold text-gray-800">{{$RTOShipment[0]->total_record ?? 0}}</div>
                    <div class="text-xs text-gray-600 mt-1">Returning to origin</div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Shipments Status Section with Toggle -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-list-check text-blue-600"></i>Shipments Status
        </h2>

        <!-- Toggle Button -->
        <div class="flex gap-2">
            <button id="forwardToggle" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition" onclick="toggleStatus('forward')">
                <i class="fas fa-arrow-right mr-1"></i>Forward
            </button>
            <button id="reverseToggle" class="px-4 py-2 text-sm font-semibold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition" onclick="toggleStatus('reverse')">
                <i class="fas fa-arrow-left mr-1"></i>Reverse
            </button>
        </div>
    </div>

    <div class="px-4 py-4">
        <!-- Forward Shipments Table -->
        <div id="forwardStatus" class="status-toggle-section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 sticky top-0 z-10">
                        <tr class="border-b-2 border-gray-300">
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Status</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Cancelled</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Pickup Pending</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">In Transit</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">OFD</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Delivered</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">NDR</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">RTO In Transit</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 font-medium text-gray-800"># Shipments</td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'cancel']) : route('admin.shipments', ['type' => 'cancel']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$cancelledShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'book']) : route('admin.shipments', ['type' => 'book']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$totalPendingShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'inTransit']) : route('admin.shipments', ['type' => 'inTransit']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$inTransitShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'outForDelivery']) : route('admin.shipments', ['type' => 'outForDelivery']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$outForDeliveryShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'delivered']) : route('admin.shipments', ['type' => 'delivered']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$deliveredShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.ndrShipments', ['type' => 'actionRequired']) : route('admin.ndrShipments', ['type' => 'actionRequired']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$NDRShipment[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rtoInTransit']) : route('admin.shipments', ['type' => 'rtoInTransit']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$returnInTransitShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 font-bold text-gray-900">
                                {{($cancelledShipments[0]->total_record ?? 0) + ($totalPendingShipments[0]->total_record ?? 0) + ($inTransitShipments[0]->total_record ?? 0) + ($outForDeliveryShipments[0]->total_record ?? 0) + ($deliveredShipments[0]->total_record ?? 0) + ($NDRShipment[0]->total_record ?? 0) + ($returnInTransitShipments[0]->total_record ?? 0)}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reverse Shipments Table -->
        <div id="reverseStatus" class="status-toggle-section hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 sticky top-0 z-10">
                        <tr class="border-b-2 border-gray-300">
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Status</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Cancelled</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Pickup Pending</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">In Transit</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">OFD</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">NDR</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Delivered</th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Lost </th>
                            <th class="px-4 py-2 text-left font-bold text-gray-900">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 font-medium text-gray-800"># Shipments</td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'cancelled']) : route('admin.shipments', ['type' => 'cancelled']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$cancelledShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <span class="text-gray-700 font-semibold">0</span>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rtoInTransit']) : route('admin.shipments', ['type' => 'rtoInTransit']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$returnInTransitShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <span class="text-gray-700 font-semibold">0</span>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.ndrShipments', ['type' => 'actionRequired']) : route('admin.ndrShipments', ['type' => 'actionRequired']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$NDRShipment[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'rtoDelivered']) : route('admin.shipments', ['type' => 'rtoDelivered']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$RTO_delivered[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-gray-700">
                                <a href="{{ Auth::user()->type == 1 ? route('admin.vendorShipmentShow', ['type' => 'lost']) : route('admin.shipments', ['type' => 'lost']) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{$lostShipments[0]->total_record ?? 0}}
                                </a>
                            </td>
                            <td class="px-4 py-2 font-bold text-gray-900">
                                {{($cancelledShipments[0]->total_record ?? 0) + ($returnInTransitShipments[0]->total_record ?? 0) + ($NDRShipment[0]->total_record ?? 0) + ($lostShipments[0]->total_record ?? 0)}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(type) {
    const forwardStatus = document.getElementById('forwardStatus');
    const reverseStatus = document.getElementById('reverseStatus');
    const forwardToggle = document.getElementById('forwardToggle');
    const reverseToggle = document.getElementById('reverseToggle');

    if (type === 'forward') {
        forwardStatus.classList.remove('hidden');
        reverseStatus.classList.add('hidden');
        forwardToggle.classList.remove('bg-gray-100', 'text-gray-600');
        forwardToggle.classList.add('bg-blue-600', 'text-white');
        reverseToggle.classList.remove('bg-blue-600', 'text-white');
        reverseToggle.classList.add('bg-gray-100', 'text-gray-600');
    } else if (type === 'reverse') {
        forwardStatus.classList.add('hidden');
        reverseStatus.classList.remove('hidden');
        reverseToggle.classList.remove('bg-gray-100', 'text-gray-600');
        reverseToggle.classList.add('bg-blue-600', 'text-white');
        forwardToggle.classList.remove('bg-blue-600', 'text-white');
        forwardToggle.classList.add('bg-gray-100', 'text-gray-600');
    }
}
</script>

<!-- Analytics Charts Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-chart-bar text-blue-600"></i> Analytics
        </h2>
    </div>

    <div class="px-4 py-3">
        <div class="grid grid-cols-1 gap-4">
            <!-- Overview Chart -->
            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                <div class="p-2 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800">Shipments Daily Trends</h3>
                            {{-- <p class="text-xs text-gray-500 mt-1">Last 30 days performance</p> --}}
                        </div>
                        {{-- <p class="text-xs font-semibold text-gray-600">Today</p> --}}
                    </div>

                    <!-- Metrics Below Title -->
                    <div class="flex flex-wrap gap-6">
                        <!-- Manifested -->
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-8 rounded" style="background-color: #10B981;"></span>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Manifested</p>
                                <p class="text-m font-bold text-gray-900">{{$totalShipments[0]->total_record ?? 0}}</p>
                            </div>
                        </div>

                        <!-- Picked -->
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-8 rounded" style="background-color: #F59E0B;"></span>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Picked</p>
                                <p class="text-m font-bold text-gray-900">{{$totalReadytoPickupShipments[0]->total_record ?? 0}}</p>
                            </div>
                        </div>

                        <!-- Delivered -->
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-8 rounded" style="background-color: #8B5CF6;"></span>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Delivered</p>
                                <p class="text-m font-bold text-gray-900">{{$deliveredShipments[0]->total_record ?? 0}}</p>
                            </div>
                        </div>

                        <!-- Returned -->
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-8 rounded" style="background-color: #EF4444;"></span>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Returned</p>
                                <p class="text-m font-bold text-gray-900">{{$RTOShipment[0]->total_record ?? 0}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="p-1">
                    <div id="overviewChart" style="height: 180px;"></div>
                </div>
            </div>

            <!-- Status Distribution Chart - Full Width -->
            {{-- <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-800">Shipment Status Distribution</h3>
                </div>
                <div class="p-4">
                    <div id="statusChart" style="height: 260px;"></div>
                </div>
            </div> --}}

            <!-- Performance Metrics -->
            {{-- <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 border border-gray-200">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Performance Metrics (%)</h3>
                <div id="performanceChart" style="height: 300px;"></div>
            </div> --}}

            <!-- Delivery Progress -->
            {{-- <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 border border-gray-200">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Delivery Progress</h3>
                <div id="progressChart" style="height: 300px;"></div>
            </div> --}}
        </div>
    </div>
</div>

<!-- Courier and Shipment Statistics Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-chart-table text-blue-600"></i>Courier and Shipment Statistics
        </h2>
        {{-- <button class="px-3 py-2 text-sm text-blue-600 border border-blue-600 rounded hover:bg-blue-50 transition flex items-center gap-2">
            <i class="fas fa-download"></i>Export
        </button> --}}
    </div>

    <div class="px-4 py-3">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr class="border-b-2 border-gray-300">
                        <th class="px-4 py-2 text-left font-bold text-gray-900">Courier</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">
                            <i class=" text-blue-600 mr-1"></i>Manifested
                        </th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">
                            <i class="fas fa-ban text-gray-600 mr-1"></i>Cancelled
                        </th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">Pickup Pending</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">In Transit</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">Out For Delivery</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">NDR</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">Delivered</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">RTO In Transit</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">RTO Delivered</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-900">Lost / Damaged</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-2 font-semibold text-gray-800">Shipping Xpress</td>
                        <td class="px-4 py-2 text-gray-700">{{$totalShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$cancelledShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$totalPendingShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$inTransitShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$outForDeliveryShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$NDRShipment[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$deliveredShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$returnInTransitShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$totalRTO[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 text-gray-700">{{$lostShipments[0]->total_record ?? 0}}</td>
                    </tr>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <td class="px-4 py-2 font-bold text-gray-800">Total</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$totalShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$cancelledShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$totalPendingShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$inTransitShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$outForDeliveryShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$NDRShipment[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$deliveredShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$returnInTransitShipments[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$totalRTO[0]->total_record ?? 0}}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{$lostShipments[0]->total_record ?? 0}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delivery Performance Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-2">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-tachometer-alt text-blue-600"></i>Delivery Performance
        </h2>
    </div>

    <div class="px-4 py-2">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Average OFD Per Day -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Average OFD Per Day
                            <i class="fas fa-info-circle text-gray-400 ml-1" title="Out For Delivery average per day"></i>
                        </p>
                        <p class="text-m font-bold text-gray-900 mt-2">
                            {{ round(($outForDeliveryShipments[0]->total_record ?? 0) / 30, 1) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1 bg-green-50 px-3 py-2 rounded">
                        <i class="fas fa-arrow-up text-green-600 text-sm"></i>
                        <span class="text-m font-semibold text-green-600">{{ round(($outForDeliveryShipments[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</span>
                    </div>
                </div>
                {{-- <div class="text-xs text-gray-500">Based on 30 days average</div> --}}
            </div>

            <!-- Average NDR Per Day -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Average NDR Per Day
                            <i class="fas fa-info-circle text-gray-400 ml-1" title="No Delivery Reason average per day"></i>
                        </p>
                        <p class="text-m font-bold text-gray-900 mt-2">
                            {{ round(($NDRShipment[0]->total_record ?? 0) / 30, 1) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1 bg-orange-50 px-3 py-2 rounded">
                        <i class="fas fa-arrow-down text-orange-600 text-sm"></i>
                        <span class="text-m font-semibold text-orange-600">{{ round(($NDRShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</span>
                    </div>
                </div>
                {{-- <div class="text-xs text-gray-500">Based on 30 days average</div> --}}
            </div>
        </div>
    </div>
</div>

<!-- State Performance Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    {{-- <div class="border-b border-gray-200 px-4 py-2 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-map text-blue-600"></i>State Performance Analytics
        </h2>
        <select id="stateSelect" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            <option value="">From All States</option>
            <option value="karnataka">Karnataka</option>
            <option value="maharashtra">Maharashtra</option>
            <option value="tamilnadu">Tamil Nadu</option>
            <option value="telangana">Telangana</option>
            <option value="uttarpradesh">Uttar Pradesh</option>
            <option value="delhi">Delhi</option>
            <option value="gujrat">Gujarat</option>
            <option value="westbengal">West Bengal</option>
            <option value="punjab">Punjab</option>
            <option value="rajasthan">Rajasthan</option>
        </select>
    </div> --}}

    <div class="px-4 py-3">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- State Performance Table -->
            <div class="lg:col-span-2">
                <div class="overflow-x-auto max-h-96 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr class="border-b-2 border-gray-300">
                                <th class="px-4 py-2 text-left font-bold text-gray-900">State</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-arrow-up text-blue-500 mr-1"></i>Manifested
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-box text-green-500 mr-1"></i>Picked
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-truck text-orange-500 mr-1"></i>Delivery Attempted
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-undo text-red-500 mr-1"></i>RTO
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-clock text-purple-500 mr-1"></i>In TAT %
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-800">All India</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$totalShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$totalReadytoPickupShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$outForDeliveryShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$totalRTO[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{ $deliveryRatio }}%</td>
                            </tr>
                            @forelse($statePerformance as $state)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-2 text-gray-800">{{$state->state ?? 'N/A'}}</td>
                                <td class="px-4 py-2 text-gray-700">{{$state->manifested ?? 0}}</td>
                                <td class="px-4 py-2 text-gray-700">{{$state->picked ?? 0}}</td>
                                <td class="px-4 py-2 text-gray-700">{{$state->delivery_attempted ?? 0}}</td>
                                <td class="px-4 py-2 text-gray-700">{{$state->rto ?? 0}}</td>
                                <td class="px-4 py-2 text-gray-700">{{$state->tat_percentage ?? 0}}%</td>
                            </tr>
                            @empty
                            <tr class="border-b border-gray-100">
                                <td colspan="6" class="px-4 py-3 text-center text-gray-500">No state data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- India State Performance Grid -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg border border-blue-200 h-full overflow-y-auto max-h-96">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">Performance Status</h3>

                    @php
                        $excellent = collect($statePerformance)->filter(function($s) { return $s->tat_percentage >= 90; });
                        $good = collect($statePerformance)->filter(function($s) { return $s->tat_percentage >= 80 && $s->tat_percentage < 90; });
                        $average = collect($statePerformance)->filter(function($s) { return $s->tat_percentage < 80; });
                    @endphp

                    <!-- Excellent Performance -->
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Excellent (90-100%)</span>
                        </div>
                        @foreach($excellent as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-check-circle text-green-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($excellent->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>

                    <!-- Good Performance -->
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Good (80-90%)</span>
                        </div>
                        @foreach($good as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-arrow-right text-yellow-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($good->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>

                    <!-- Average Performance -->
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Average (&lt;80%)</span>
                        </div>
                        @foreach($average as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-exclamation-circle text-red-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($average->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Product Information Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-2 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-box text-blue-600"></i> Product Information
        </h2>
        {{-- <div class="flex items-center gap-2">
            <button class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white hover:bg-gray-50">Export</button>
        </div> --}}
    </div>

    <div class="px-4 py-3">
        <div class="overflow-x-auto max-h-96 overflow-y-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr class="border-b-2 border-gray-200">
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Product</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Manifested</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Cancelled</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Pickup Pending</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">In Transit</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Out For Delivery</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">NDR</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">Delivered</th>
                        <th class="px-4 py-3 text-left font-bold text-gray-900">RTO In Transit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productStats as $p)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-800">{{ $p->product }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->manifested ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->cancelled ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->pickup_pending ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->in_transit ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->out_for_delivery ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->ndr ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->delivered ?? 0 }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $p->rto_in_transit ?? 0 }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-3 text-center text-gray-500">No product data available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Shipment Distribution Section -->
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-chart-bar text-blue-600"></i>Shipment Distribution
        </h2>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Price and Payment Type Distribution -->
            <div>
                <h3 class="text-sm font-bold text-gray-800 mb-4">Price and Payment Type Distribution</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr class="border-b-2 border-gray-200">
                                <th class="px-3 py-3 text-left font-bold text-gray-900">Price Slab</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-box text-blue-500 mr-1"></i>Total Shipments
                                </th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-dollar-sign text-green-500 mr-1"></i>COD Shipments
                                </th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-credit-card text-purple-500 mr-1"></i>Prepaid Shipments
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($priceDistribution as $price)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">{{ $price->price_slab }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $price->total_shipments ?? 0 }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $price->cod_shipments ?? 0 }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $price->prepaid_shipments ?? 0 }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-3 py-3 text-center text-gray-500">No price data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Weight Distribution -->
            <div>
                <h3 class="text-sm font-bold text-gray-800 mb-4">Weight Distribution</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr class="border-b-2 border-gray-200">
                                <th class="px-3 py-3 text-left font-bold text-gray-900">Weight Slab</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-box text-blue-500 mr-1"></i>Total Shipments
                                </th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-percent text-orange-500 mr-1"></i>Shipment Percent
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($weightDistribution as $weight)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">{{ $weight->weight_slab }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $weight->total_shipments ?? 0 }}</td>
                                <td class="px-3 py-2 text-gray-700">
                                    @php
                                        $percentage = $totalWeightShipments > 0 ? round(($weight->total_shipments / $totalWeightShipments) * 100, 2) : 0;
                                    @endphp
                                    {{ $percentage }}%
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-3 py-3 text-center text-gray-500">No weight data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</div>

@if(Auth::user()->type == 1 && count($demoVideos) > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('Demo Videos') }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    @foreach($demoVideos as $video)
                    <div class="col-md-4 col-sm-6 text-center">
                        <div class="border rounded p-3 h-100 d-flex flex-column">
                            <h6 class="mb-3">{{ $video->title }}</h6>
                            <div class="mt-auto">
                                <a href="{{ asset($video->video_url) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                    <i class="bx bx-play-circle me-1"></i> Watch Video
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif


<!-- State Performance Section -->
{{-- <div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-map text-blue-600"></i>State Performance Analytics
        </h2>
        <select id="stateSelect" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            <option value="">From All States</option>
            <option value="karnataka">Karnataka</option>
            <option value="maharashtra">Maharashtra</option>
            <option value="tamilnadu">Tamil Nadu</option>
            <option value="telangana">Telangana</option>
            <option value="uttarpradesh">Uttar Pradesh</option>
            <option value="delhi">Delhi</option>
            <option value="gujrat">Gujarat</option>
            <option value="westbengal">West Bengal</option>
            <option value="punjab">Punjab</option>
            <option value="rajasthan">Rajasthan</option>
        </select>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- State Performance Table -->
            <div class="lg:col-span-2">
                <div class="overflow-x-auto max-h-96 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr class="border-b-2 border-gray-300">
                                <th class="px-4 py-3 text-left font-bold text-gray-900">State</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-arrow-up text-blue-500 mr-1"></i>Manifested
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-box text-green-500 mr-1"></i>Picked
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-truck text-orange-500 mr-1"></i>Delivery Attempted
                                </th>
                                <th class="px-4 py-3 text-left font-bold text-gray-900">
                                    <i class="fas fa-clock text-purple-500 mr-1"></i>In TAT %
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-800">All India</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$totalShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$totalReadytoPickupShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{$outForDeliveryShipments[0]->total_record ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700 font-semibold">{{ $deliveryRatio }}%</td>
                            </tr>
                            @forelse($statePerformance as $state)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-800">{{$state->state ?? 'N/A'}}</td>
                                <td class="px-4 py-3 text-gray-700">{{$state->manifested ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700">{{$state->picked ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700">{{$state->delivery_attempted ?? 0}}</td>
                                <td class="px-4 py-3 text-gray-700">{{$state->tat_percentage ?? 0}}%</td>
                            </tr>
                            @empty
                            <tr class="border-b border-gray-100">
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500">No state data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- India State Performance Grid -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg border border-blue-200 h-full overflow-y-auto max-h-96">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">Performance Status</h3>

                    @php
                        $excellent = collect($statePerformance)->filter(function($s) { return $s->tat_percentage >= 90; });
                        $good = collect($statePerformance)->filter(function($s) { return $s->tat_percentage >= 80 && $s->tat_percentage < 90; });
                        $average = collect($statePerformance)->filter(function($s) { return $s->tat_percentage < 80; });
                    @endphp

                    <!-- Excellent Performance -->
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Excellent (90-100%)</span>
                        </div>
                        @foreach($excellent as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-check-circle text-green-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($excellent->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>

                    <!-- Good Performance -->
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Good (80-90%)</span>
                        </div>
                        @foreach($good as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-arrow-right text-yellow-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($good->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>

                    <!-- Average Performance -->
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <span class="text-xs font-semibold text-gray-800">Average (&lt;80%)</span>
                        </div>
                        @foreach($average as $state)
                        <div class="text-xs text-gray-700 mb-1 pl-5">
                            <i class="fas fa-exclamation-circle text-red-600 mr-1"></i>
                            <span class="font-medium">{{$state->state}}</span>: {{$state->tat_percentage}}%
                        </div>
                        @endforeach
                        @if($average->isEmpty())
                        <div class="text-xs text-gray-500 pl-5">-</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
</div>


<!-- Pickup Tab Content -->
<div id="tab-pickup" class="tab-content hidden">
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-box-open text-green-600"></i>Pickup Metrics
        </h2>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Ready to Pickup -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Ready to Pickup</h3>
                    <i class="fas fa-box-open text-green-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$totalReadytoPickupShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Shipments waiting for pickup</div>
            </div>

            <!-- Total Manifested -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Total Manifested</h3>
                    <i class="fas fa-box text-blue-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$totalShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Total booked shipments</div>
            </div>

            <!-- Pickup Percentage -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Pickup %</h3>
                    <i class="fas fa-percent text-orange-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{ round(($totalReadytoPickupShipments[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-2">Out of total shipments</div>
            </div>

            <!-- Pending Pickup -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Pending Pickup</h3>
                    <i class="fas fa-hourglass-half text-yellow-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">0</div>
                <div class="text-xs text-gray-600 mt-2">Awaiting pickup</div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- In Transit Tab Content -->
<div id="tab-intransit" class="tab-content hidden">
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-truck text-purple-600"></i>In Transit Metrics
        </h2>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- In Transit -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">In Transit</h3>
                    <i class="fas fa-truck text-purple-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$inTransitShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Currently on the way</div>
            </div>

            <!-- Out For Delivery -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Out For Delivery</h3>
                    <i class="fas fa-truck-loading text-blue-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$outForDeliveryShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">On delivery route</div>
            </div>

            <!-- Transit Percentage -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Transit %</h3>
                    <i class="fas fa-percent text-cyan-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{ round((($inTransitShipments[0]->total_record ?? 0) + ($outForDeliveryShipments[0]->total_record ?? 0)) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-2">Out of total shipments</div>
            </div>

            <!-- Expected Delivery -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Expected Delivery</h3>
                    <i class="fas fa-calendar-check text-green-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$outForDeliveryShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Shipments in delivery</div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- NDR Tab Content -->
<div id="tab-ndr" class="tab-content hidden">
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-red-600"></i>NDR / NPR Metrics
        </h2>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Total NDR -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Total NDR</h3>
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$NDRShipment[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Action required shipments</div>
            </div>

            <!-- NDR Percentage -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">NDR %</h3>
                    <i class="fas fa-percent text-orange-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{ round(($NDRShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-2">Out of total shipments</div>
            </div>

            <!-- Resolved NDR -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Pending Resolution</h3>
                    <i class="fas fa-hourglass-half text-yellow-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$NDRShipment[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Awaiting customer action</div>
            </div>

            <!-- NDR Rate -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Success Rate</h3>
                    <i class="fas fa-chart-line text-green-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{ 100 - round(($NDRShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-2">First attempt success</div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- RTO Tab Content -->
<div id="tab-rto" class="tab-content hidden">
<div class="mb-4 bg-white rounded-lg shadow-sm">
    <div class="border-b border-gray-200 px-4 py-3">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-history text-orange-600"></i>RTO Metrics
        </h2>
    </div>

    <div class="px-4 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Total RTO -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">Total RTO</h3>
                    <i class="fas fa-history text-orange-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$RTOShipment[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Returned to origin</div>
            </div>

            <!-- RTO In Transit -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">RTO In Transit</h3>
                    <i class="fas fa-exchange-alt text-purple-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$returnInTransitShipments[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Returning to sender</div>
            </div>

            <!-- RTO Delivered -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">RTO Delivered</h3>
                    <i class="fas fa-undo text-indigo-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{$totalRTO[0]->total_record ?? 0}}</div>
                <div class="text-xs text-gray-600 mt-2">Dispatch completed</div>
            </div>

            <!-- RTO Percentage -->
            <div class="p-2 border border-gray-200 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-700">RTO %</h3>
                    <i class="fas fa-percent text-red-600"></i>
                </div>
                <div class="text-m font-bold text-gray-900">{{ round(($RTOShipment[0]->total_record ?? 0) / max($totalShipments[0]->total_record ?? 1, 1) * 100, 1) }}%</div>
                <div class="text-xs text-gray-600 mt-2">Out of total shipments</div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Older Card Layout - Hidden -->
<div class="row g-3 mb-4" style="display: none;">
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
    <!-- Row 1 - Changed to col-6 for mobile -->
    <!-- Total Shipments -->
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
        <a href="{{ Auth::user()->type == 1 ? route('admin.ndrShipments', ['type' => 'actionRequired']) : route('admin.ndrShipments', ['type' => 'actionRequired']) }}" class="dashboard-link">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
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
{{-- @if(Auth::user()->type == 0)
<div class="vendor-requests-section"> --}}
    {{-- <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-user-plus me-2"></i>Vendor Registration Management
        </h2>
        <p class="section-subtitle">Track and manage vendor registration requests efficiently</p>
    </div> --}}

    {{-- <div class="row g-4">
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
        </div> --}}

        <!-- Total Pending Register Vendor Requests -->
        {{-- <div class="col-12 col-md-6">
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
    </div> --}}
{{-- </div>
@endif --}}


@endsection
