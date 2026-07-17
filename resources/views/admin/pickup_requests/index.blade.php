@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Pickup Request';
@endphp

@section('title', 'Pickup Requests')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pickup Requests</h5>
        <a href="{{ route('admin.pickup-requests.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add Pickup Request
        </a>
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <!-- Date Range Filter Section -->
        <!-- <div class="card-header border-bottom">
          <div class="row g-3 align-items-end">
            <div class="col-md-2 col-sm-6">
              <label for="date_field" class="form-label fw-semibold">Date Field</label>
              <select class="form-select" id="date_field" name="date_field">
                <option value="created_at" selected>Created Date</option>
                <option value="pickup_date">Pickup Date</option>
              </select>
            </div>
            <div class="col-md-3 col-sm-6">
              <label for="from_date" class="form-label fw-semibold">From Date</label>
              <input type="date" class="form-control" id="from_date" name="from_date"
                     value="{{ request('from_date') }}" max="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-3 col-sm-6">
              <label for="to_date" class="form-label fw-semibold">To Date</label>
              <input type="date" class="form-control" id="to_date" name="to_date"
                     value="{{ request('to_date') }}" max="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="d-flex gap-2 mt-1 align-items-center flex-nowrap">
                <button type="button" class="btn btn-primary btn-sm flex-shrink-0" id="apply_filters">
                  <i class="bx bx-search me-2"></i>Apply Filters
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" id="clear_filters">
                  <i class="bx bx-x me-2"></i>Clear Filters
                </button>
              </div>
            </div>
          </div>
        </div> -->
        
        <!-- Hidden Filter Persistence -->
        <input type="hidden" id="date_field" name="date_field" value="created_at">
        <input type="hidden" id="from_date" name="from_date" value="">
        <input type="hidden" id="to_date" name="to_date" value="">

        <div class="table-container">
          <table class="datatables-basic admin-table table table-bordered table-hover border-top">
            <thead class="table-header">
              <tr>
                <th>SR. No</th>
                @if(auth()->user()->type == 0)
                <th>
                  Vendor
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Vendor"></i>
                </th>
                @endif
                <th>
                  Shipping Company
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type == 0 ? 2 : 1 }}" data-title="Shipping Company"></i>
                </th>
                <th>
                  Warehouse Location
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type == 0 ? 3 : 2 }}" data-title="Warehouse Location"></i>
                </th>
                <th>
                  Expected Packages
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type == 0 ? 4 : 3 }}" data-title="Expected Packages"></i>
                </th>
                <th>
                  Type
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type == 0 ? 5 : 4 }}" data-title="Type"></i>
                </th>
                <th>Pickup Date & Time
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="{{ auth()->user()->type == 0 ? 6 : 5 }}" data-date-field="pickup_date" data-title="Pickup Date & Time"></i>
                </th>
                <th>
                  Status
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type == 0 ? 7 : 6 }}" data-title="Status"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
var dt_basic;
$(document).ready(function() {
  var columns = [
    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }
  ];

  @if(auth()->user()->type == 0)
  columns.push({ data: 'user_name', name: 'user_name' });
  @endif

  columns.push(
    { data: 'shipping_company', name: 'shipping_company' },
    { data: 'warehouse_location', name: 'warehouse_location' },
    { data: 'expected_package', name: 'expected_package' },
    { data: 'type', name: 'type' },
    { data: 'pickup_datetime', name: 'pickup_date', orderable: false, searchable: false },
    { data: 'status', name: 'status', orderable: false, searchable: false },
    { data: 'action', name: 'action', orderable: false, searchable: false }
  );

  $('.datatables-basic').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.pickup-requests.index') }}",
      data: function(d) {
        d.date_field = $('#date_field').val();
        d.from_date = $('#from_date').val();
        d.to_date = $('#to_date').val();
      }
    },
    columns: columns,
    responsive: false,
    scrollX: false,
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000],
    buttons: [],
    language: {
      paginate: {
        previous: 'previous',
        next: 'next'
      }
    }
  });

  dt_basic = $('.datatables-basic').DataTable();
  initColumnFilters(dt_basic);
});

// Filter functionality
$('#apply_filters').on('click', function() {
  dt_basic.ajax.reload();
});

$('#clear_filters').on('click', function() {
  $('#date_field').val('created_at');
  $('#from_date').val('');
  $('#to_date').val('');
  dt_basic.ajax.reload();
});
</script>
@endsection
