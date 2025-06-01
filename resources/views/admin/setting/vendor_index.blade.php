@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<style>
  @media (max-width: 360px) {
    .btn-add-vendor {
      padding: 6px !important;
      margin-top: 0px !important;
    }
  }
  
  /* Toggle Switch Styles */
  .form-check-input.booking-toggle {
    width: 16em; /* Increased width */
    height: 8em; /* Increased height proportionally */
    margin-top: 0.25em;
    vertical-align: middle;
    background-color: #dc3545; /* Red for disabled */
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e"); /* White circle */
    background-position: left center;
    background-size: 65%; /* Keep size proportional */
    background-repeat: no-repeat;
    border: 1px solid rgba(0, 0, 0, 0.25);
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    color-adjust: exact;
    transition: background-position .15s ease-in-out, background-color .15s ease-in-out;
    border-radius: 8em; /* Adjusted border-radius */
    cursor: pointer;
  }

  .form-check-input.booking-toggle:checked {
    background-color: #198754; /* Green for enabled */
    border-color: #198754;
    background-position: right center;
  }

  .form-check-input.booking-toggle:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  }

  .form-check-input.booking-toggle:disabled {
    pointer-events: none;
    filter: none;
    opacity: 0.5;
  }

  .form-check-input.booking-toggle:disabled ~ .form-check-label,
  .form-check-input.booking-toggle[disabled] ~ .form-check-label {
    opacity: 0.5;
  }
</style>
@endsection



@section('content')

@if (\Session::has('success'))
<div class="alert alert-success">
  <ul>
    <li>{!! \Session::get('success') !!}</li>
  </ul>
</div>
@endif
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
        <div class="head-label text-center">
          <h5 class="card-title mb-0">{{ __('Vendors') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            @if(session()->has('vendor_session'))
            <a href="{{ route('admin.switchBackToAdmin') }}">
              <button class="btn btn-secondary create-new btn-warning me-2" type="button">
                <span><i class="bx bx-user me-1"></i> <span class="d-none d-lg-inline-block">Switch Back to Admin</span></span>
              </button>
            </a>
            @endif
            <a href="{{ route('admin.vendorAdd')}}">
              <button class="btn btn-secondary create-new btn-primary btn-add-vendor" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                <span><i class="bx bx-plus me-1"></i> <span class="d-lg-inline-block">Add New Vendor</span></span>
              </button>
            </a>
          </div>
        </div>
      </div>

      <!-- sjr add 01 apr 2023 -->

      <!-- sjr end -->

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('Name') }}</th>
              <th>{{ __('Email') }}</th>
              <th>{{ __('Mobile No') }}</th>
              <th>{{ __('Booking Enable') }}</th>
              <th>{{ __('Created At') }}</th>
              <th>{{ __('Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<style>
  /* Apply only on small screens */
  @media (max-width: 576px) {

    table.dataTable th,
    table.dataTable td {
      white-space: nowrap !important;
      padding: 8px 30px !important;
      font-size: 13px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
      flex-direction: column;
      align-items: flex-start;
    }

    .dt-buttons .btn {
      margin-top: 10px;
    }
  }
</style>
<script>
  $(function() {
    'use strict';

    // Configure toastr
    toastr.options = {
      "closeButton": true,
      "progressBar": true,
      "positionClass": "toast-top-right",
      "timeOut": "3000"
    };

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      var dt_basic = dt_basic_table.DataTable({
        ajax: "{{ route('admin.vendorIndex') }}",
        deferRender: true,
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
          },
          {
            data: 'name',
            name: 'name'
          },
          {
            data: 'email',
            name: 'email'
          },
          {
            data: 'mobile_no',
            name: 'mobile_no'
          },
          {
            data: 'booking_enable',
            name: 'booking_enable',
            render: function(data, type, row) {
              return '<div class="form-check form-switch">' +
                     '<input class="form-check-input booking-toggle" type="checkbox" ' +
                     (data == 1 ? 'checked' : '') +
                     ' data-vendor-id="' + row.id + '" ' +
                     '>' +
                     '</div>';
            }
          },
          {
            data: 'created_at',
            name: 'created_at'
          },
          {
            data: 'id',
            name: 'id',
            "render": function(data, type, row, meta) {
              var url = "{{ route('admin.vendorRange','vendorId=:id') }}";
              url = url.replace(':id', row.id);
              var loginUrl = "{{ route('admin.loginAsVendor', ':id') }}";
              loginUrl = loginUrl.replace(':id', row.id);
              var editUrl = "{{ route('admin.vendorEdit', ':id') }}";
              editUrl = editUrl.replace(':id', row.id);
              return '<a href="' + editUrl + '"><button type="button" class="btn btn-outline-primary btn-sm me-1">Edit</button></a>' +
                     '<a href="' + url + '"><button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Add / View Range</button></a>' +
                     ' <a href="' + loginUrl + '"><button type="button" class="btn btn-outline-info btn-sm">Login as Vendor</button></a>';
            }
          },
        ],
        displayLength: 50,
        lengthMenu: [50, 75, 100, 250],
        scrollX: true
      });

      // Add event listener for booking toggle
      $(document).on('change', '.booking-toggle', function() {
        var $toggle = $(this);
        var vendorId = $toggle.data('vendor-id');
        var isEnabled = $toggle.prop('checked');
        
        $.ajax({
          url: "{{ route('admin.toggleVendorBooking') }}",
          method: 'POST',
          data: {
            vendor_id: vendorId,
            booking_enable: isEnabled ? 1 : 0,
            _token: "{{ csrf_token() }}"
          },
          success: function(response) {
            if(response.success) {
              toastr.success('Booking status updated successfully');
              // Refresh the table to get updated data
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error('Failed to update booking status');
              // Revert the toggle if failed
              $toggle.prop('checked', !isEnabled);
            }
          },
          error: function() {
            toastr.error('An error occurred');
            // Revert the toggle if failed
            $toggle.prop('checked', !isEnabled);
          }
        });
      });
    }
  });
</script>
@endsection