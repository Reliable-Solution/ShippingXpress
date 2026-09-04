@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Client Management"
@endphp

@section('title', 'Pending Clients')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Pending Clients</h5>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <!-- <div class="row mb-3">
      <div class="col-md-3">
        <label class="form-label">Client</label>
        <select id="user_filter" class="form-select select2">
          <option value="">All Client</option>
          @foreach($vendors as $vendor)
            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">From Date</label>
        <input type="date" id="from_date_old" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">To Date</label>
        <input type="date" id="to_date_old" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">&nbsp;</label>
        <div>
          <button type="button" id="filter_btn" class="btn btn-primary">Apply Filters</button>
          <button type="button" id="clear_filter" class="btn btn-secondary">Clear Filters</button>
        </div>
      </div>
    </div> -->

    <!-- Hidden Filter Persistence -->
    <input type="hidden" id="date_field" name="date_field" value="created_at">
    <input type="hidden" id="from_date" name="from_date" value="">
    <input type="hidden" id="to_date" name="to_date" value="">
    <input type="hidden" id="user_filter" name="user_id" value="">

    <div class="card-datatable table-container">
      <table class="datatables-basic admin-table table table-bordered border-top">
        <thead class="table-header">
          <tr>
            <th>SR No</th>
            <th>
              Company Name
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Company Name"></i>
            </th>
            <th>
              Name
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Name"></i>
            </th>
            <th>
              Email
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Email"></i>
            </th>
            <th>
              Mobile
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Mobile"></i>
            </th>
            <th>Is Verified</th>
            <th>
              Registered Date
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="6" data-date-field="created_at" data-title="Registered Date"></i>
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
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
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

  .form-check-input.custom-toggle {
    width: 16em;
    height: 8em;
    margin-top: 0.25em;
    vertical-align: middle;
    background-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e");
    background-position: left center;
    background-size: 65%;
    background-repeat: no-repeat;
    border: 1px solid rgba(0, 0, 0, 0.25);
    appearance: none;
    transition: background-position .15s ease-in-out, background-color .15s ease-in-out;
    border-radius: 8em;
    cursor: pointer;
  }
  .form-check-input.custom-toggle:checked {
    background-color: #198754;
    border-color: #198754;
    background-position: right center;
  }

  @media (max-width: 575.98px) {
    /* Pagination Mobile Fix */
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

    @media (max-width: 380px) {
      .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.active) {
        display: none !important;
      }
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
<script>
$(document).ready(function() {
  $('.select2').select2({
    width: '100%'
  });
  toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
  };

  var table = $('.datatables-basic').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.pendingClients') }}",
      data: function(d) {
        d.user_id = $('#user_filter').val();
        d.from_date = $('#from_date').val();
        d.to_date = $('#to_date').val();
        d.date_field = $('#date_field').val();
      }
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
      { data: 'company' , name: 'company'},
      { data: 'name', name: 'name' },
      { data: 'email', name: 'email' },
      { data: 'mobile_no', name: 'mobile_no' },
      {
        data: 'is_verify',
        name: 'is_verify',
        render: function(data, type, row) {
          return '<div class="form-check form-switch">' +
                 '<input class="form-check-input custom-toggle verify-toggle" type="checkbox" ' +
                 (data == 1 ? 'checked' : '') + ' data-id="' + row.id + '" data-status="' + data + '">' +
                 '</div>';
        }
      },
      {
        data: 'created_at',
        name: 'created_at'
      },
      { data: 'action', name: 'action', orderable: false, searchable: false }
    ],
    responsive: false,
    scrollX: false,
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000],
    buttons: [],
    pagingType: 'simple_numbers',
    language: {
      paginate: {
        previous: 'previous',
        next: 'next',
      }
    }
  });

  initColumnFilters(table);

  $(document).on('change', '.verify-toggle', function() {
    var checkbox = $(this);
    var vendorId = checkbox.data('id');
    var currentStatus = checkbox.data('status');
    var newStatus = checkbox.is(':checked') ? 1 : 0;

    $.ajax({
      url: "{{ route('admin.toggleVendorVerification') }}",
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        vendor_id: vendorId,
        is_verify: newStatus
      },
      success: function(response) {
        if(response.success) {
          toastr.success(response.message);
          checkbox.data('status', newStatus);
          table.ajax.reload(null, false);
        } else {
          toastr.error('Failed to update verification status');
          checkbox.prop('checked', currentStatus == 1);
        }
      },
      error: function() {
        toastr.error('Error updating verification status');
        checkbox.prop('checked', currentStatus == 1);
      }
    });
  });

  $(document).on('click', '.delete-vendor', function() {
    var vendorId = $(this).data('id');

    Swal.fire({
      title: 'Delete Vendor',
      text: 'Are you sure you want to delete this vendor?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "{{ route('admin.deleteVendor') }}",
          type: 'GET',
          data: {
            id: vendorId
          },
          success: function(response) {
            if(response == 1) {
              toastr.success('Vendor deleted successfully');
              table.ajax.reload(null, false);
            } else {
              toastr.error('Failed to delete vendor');
            }
          },
          error: function() {
            toastr.error('Error deleting vendor');
          }
        });
      }
    });
  });

  $('#filter_btn').on('click', function() {
    table.ajax.reload();
  });

  $('#clear_filter').on('click', function() {
    $('#user_filter').val('').trigger('change');
    $('#from_date').val('');
    $('#to_date').val('');
    table.ajax.reload();
  });
});
</script>
@endsection
