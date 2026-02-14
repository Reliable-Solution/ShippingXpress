@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Warehouse';
@endphp

@section('title', 'Warehouses')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Warehouses</h5>
        <a href="{{ route('admin.warehouses.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add Warehouse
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
        <div class="card-header border-bottom">
          <div class="row g-3 align-items-end">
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
              <div class="d-flex gap-2 mt-1">
                <button type="button" class="btn btn-primary btn-sm" id="apply_filters">
                  <i class="bx bx-search me-3"></i>Apply Filters
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="clear_filters">
                  <i class="bx bx-x me-3"></i>Clear Filters
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="datatables-basic table table-bordered table-hover">
            <thead class="table-light">
              <tr>
                <th></th>
                <th>Company Name</th>
                <th>Warehouse Name</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Location</th>
                <th>Status</th>
                <th>Default</th>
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
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
var dt_basic;
$(document).ready(function() {
  $('.datatables-basic').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.warehouses.index') }}",
      data: function(d) {
        // Add filter parameters
        d.from_date = $('#from_date').val();
        d.to_date = $('#to_date').val();
      }
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
      { data: 'CompanyName', name: 'CompanyName' },
      { data: 'warehouse_name', name: 'warehouse_name' },
      { data: 'address', name: 'address' },
      { data: 'contact', name: 'contact', orderable: false, searchable: false },
      { data: 'location', name: 'location', orderable: false, searchable: false },
      { data: 'status', name: 'status', orderable: false, searchable: false },
      { data: 'is_default', name: 'is_default', orderable: false, searchable: false },
      { data: 'action', name: 'action', orderable: false, searchable: false }
    ],
    responsive: true,
    dom: '<"card-header border-bottom p-1"<"head-label"><"dt-action-buttons text-end"B>><"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    displayLength: 10,
    lengthMenu: [10, 25, 50, 75, 100],
    buttons: [],
    language: {
      paginate: {
        previous: '&nbsp;',
        next: '&nbsp;'
      }
    }
  });

  dt_basic = $('.datatables-basic').DataTable();
});

// Filter functionality
$('#apply_filters').on('click', function() {
  dt_basic.ajax.reload();
});

$('#clear_filters').on('click', function() {
  $('#from_date').val('');
  $('#to_date').val('');
  dt_basic.ajax.reload();
});

// Auto-apply filters when date changes (optional)
$('#from_date, #to_date').on('change', function() {
  // Uncomment below line if you want auto-apply on change
  // dt_basic.ajax.reload();
});
</script>
@endsection
