@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Ticket';
@endphp

@section('title', 'Tickets')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .select2-container .select2-selection--single {
    height: 38px !important;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 38px !important;
  }
  .table-container {
    width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    position: relative;
  }
  .card-datatable {
    width: 100% !important;
    overflow-x: hidden;
  }

  @media (max-width: 575.98px) {
    /* Pagination & Info Styling (Mobile Only) */
    .dataTables_paginate {
      display: flex !important;
      justify-content: center !important;
      flex-wrap: wrap !important;
      gap: 2px !important;
      padding: 10px 5px !important;
      width: 100% !important;
      overflow: hidden !important;
    }

    .dataTables_paginate .paginate_button {
      padding: 5px 8px !important;
      font-size: 10px !important;
      margin: 0 !important;
      border-radius: 4px !important;
      min-width: 30px !important;
      text-align: center !important;
    }

    .dataTables_paginate .paginate_button.previous,
    .dataTables_paginate .paginate_button.next {
      font-weight: bold !important;
      padding: 5px 10px !important;
    }

    /* Hide all page numbers except the active one on mobile to match Pending Client UI */
    .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.active) {
      display: none !important;
    }

    .dataTables_info {
      font-size: 11px !important;
      text-align: center !important;
      margin-bottom: 5px !important;
      width: 100% !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0">Tickets</h5>
        @if(auth()->user()->type == 1)
        <a href="{{ route('admin.tickets.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add New Ticket
        </a>
        @endif
      </div>

      <!-- Filters Section -->
      <!-- <div class="card-header border-bottom">
        <div class="row g-3 align-items-end">
          <div class="col-md-2 col-sm-6">
            <label for="from_date" class="form-label fw-semibold">From Date</label>
            <input type="date" class="form-control" id="from_date" name="from_date" max="{{ date('Y-m-d') }}">
          </div>
          <div class="col-md-2 col-sm-6">
            <label for="to_date" class="form-label fw-semibold">To Date</label>
            <input type="date" class="form-control" id="to_date" name="to_date" max="{{ date('Y-m-d') }}">
          </div>
          @if(auth()->user()->type == 0 || auth()->user()->type == 2)
          <div class="col-md-2 col-sm-6">
            <label for="vendor_id" class="form-label fw-semibold">Vendor/Client</label>
            <select class="form-select select2" id="vendor_id" name="vendor_id">
              <option value="">All Clients</option>
              @foreach($allVendorData as $vendor)
              <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
              @endforeach
            </select>
          </div>
          @endif
          <div class="col-md-2 col-sm-6">
            <label for="status_filter" class="form-label fw-semibold">Status</label>
            <select class="form-select select2" id="status_filter" name="status_filter">
              <option value="">All Statuses</option>
              <option value="open">Open</option>
              <option value="resolved">Resolved</option>
            </select>
          </div>
          <div class="col-md-4 col-sm-12">
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-primary btn-sm" id="apply_filters">
                <i class="bx bx-search me-1"></i>Apply
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="reset_filters">
                <i class="bx bx-x me-1"></i>Reset
              </button>
            </div>
          </div>
        </div>
      </div> -->
      
      <!-- Hidden Filter Persistence -->
      <input type="hidden" id="date_field" name="date_field" value="created_at">
      <input type="hidden" id="from_date" name="from_date" value="">
      <input type="hidden" id="to_date" name="to_date" value="">

      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <div class="table-container">
          <table class="datatables-basic admin-table table table-bordered table-hover border-top">
            <thead class="table-header">
              <tr>
                <th>Sr</th>
                <th>
                  AWB Number
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="AWB Number"></i>
                </th>
                <th>
                  Contact
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Contact Name"></i>
                </th>
                <th>
                  Description
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Description"></i>
                </th>
                <th>
                  Status
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Status"></i>
                </th>
                <th>
                  Created At
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="5" data-date-field="created_at" data-title="Created At"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
  $('.select2').select2({
    width: '100%'
  });
});
$(document).ready(function() {
  var table = $('.datatables-basic').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.tickets.index') }}",
      data: function (d) {
        d.from_date = $('#from_date').val();
        d.to_date = $('#to_date').val();
        d.vendor_id = $('#vendor_id').val();
        d.status = $('#status_filter').val();
      }
    },
    columns: [
      {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
      {data: 'awb_number', name: 'awb_number'},
      {data: 'contact', name: 'user_name', orderable: false},
      {data: 'description', name: 'description'},
      {data: 'status', name: 'status'},
      {data: 'created_at', name: 'created_at'},
      {data: 'action', name: 'action', orderable: false, searchable: false}
    ],
    responsive: false,
    scrollX: false,
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000],
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    pagingType: 'simple_numbers',
    buttons: [],
    language: {
      paginate: {
        previous: 'previous',
        next: 'next'
      }
    }
  });

  initColumnFilters(table);

  $('#apply_filters').on('click', function() {
    $('.datatables-basic').DataTable().ajax.reload();
  });

  $('#reset_filters').on('click', function() {
    $('#from_date').val('');
    $('#to_date').val('');
    $('#vendor_id').val('').trigger('change');
    $('#status_filter').val('').trigger('change');
    $('.datatables-basic').DataTable().ajax.reload();
  });
});
</script>
@endsection
