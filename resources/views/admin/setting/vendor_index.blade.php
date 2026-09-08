@extends('layouts/contentNavbarLayout')
@php
$moduleName = 'Client Management ';
@endphp


@section('title', __('Client Management '))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

  /* Small screen button */
  @media (max-width: 360px) {
    .btn-add-vendor {
      padding: 6px !important;
      margin-top: 0 !important;
    }
  }

  /* ===== COMMON TOGGLE BASE (SAFE) ===== */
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
    -webkit-appearance: none;
    -moz-appearance: none;
    transition: background-position .15s ease-in-out, background-color .15s ease-in-out;
    border-radius: 8em;
    cursor: pointer;
    color-adjust: exact;
  }

  /* Checked state */
  .form-check-input.custom-toggle:checked {
    background-color: #198754;
    border-color: #198754;
    background-position: right center;
  }

  /* Focus state */
  .form-check-input.custom-toggle:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  }

  /* Disabled */
  .form-check-input.custom-toggle:disabled {
    pointer-events: none;
    opacity: 0.5;
  }

  .form-check-input.custom-toggle:disabled~.form-check-label,
  .form-check-input.custom-toggle[disabled]~.form-check-label {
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
          <h5 class="card-title mb-0">{{ __('Client') }}</h5>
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
                <span><i class="bx bx-plus me-1"></i> <span class="d-lg-inline-block">Add New Client</span></span>
              </button>
            </a>
          </div>
        </div>
      </div>

      <!-- sjr add 01 apr 2023 -->
      <!-- <div class="card-body">
        <div class="row mb-3">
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
              <button type="button" id="filter_btn" class="btn btn-primary"> Apply Filters</button>
              <button type="button" id="clear_filter" class="btn btn-secondary">Clear Filters</button>
            </div>
          </div>
        </div>
      </div> -->
      <!-- sjr end -->

      <!-- Hidden Filter Persistence -->
      <input type="hidden" id="date_field" name="date_field" value="created_at">
      <input type="hidden" id="from_date" name="from_date" value="">
      <input type="hidden" id="to_date" name="to_date" value="">
      <input type="hidden" id="user_filter" name="user_id" value="">

      <div class="card-datatable table-container">
        <table class="datatables-basic admin-table table table-bordered border-top">
          <thead class="table-header">
            <tr>
              <th>{{ __('SR NO') }}</th>
              <th>
                {{ __('Company Name') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Company Name"></i>
              </th>
              <th>
                {{ __('Name') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Name"></i>
              </th>
              <th>
                {{ __('Mobile No') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Mobile No"></i>
              </th>
              <th>
                {{ __('Email') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Email"></i>
              </th>
              <th>
                {{ __('Wallet Balance') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Wallet Balance"></i>
              </th>
              <th>{{ __('Is Verified') }}</th>
              <th>
                {{ __('Created At') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="7" data-date-field="created_at" data-title="Created At"></i>
              </th>
              <th>{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Rate Cart Modal -->
<div class="modal fade" id="rateCartModal" tabindex="-1" aria-labelledby="rateCartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h5 class="modal-title" id="rateCartModalLabel">
          <i class="bx bx-cart me-2"></i>Rate Cart Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="vendor-info mb-3">
          <h6><i class="bx bx-user me-2"></i>Client Information</h6>
          <div class="row">
            <div class="col-md-6">
              <p><strong>Name:</strong> <span id="vendorName"></span></p>
            </div>
            <div class="col-md-6">
              {{-- <p><strong>ID:</strong> <span id="vendorId"></span></p> --}}
            </div>
          </div>
        </div>

        <div id="rateCartContent">
          <!-- Rate cart content will be loaded here -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="editRateCartBtn">
          <i class="bx bx-edit me-1"></i>Edit Rate Cart
        </button>
      </div>
    </div>
  </div>
</div>
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
  $(document).ready(function() {
    $('.select2').select2({
      width: '100%'
    });
  });
</script>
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

    /* Action buttons responsive styling */
    .btn-sm {
      font-size: 11px !important;
      padding: 4px 8px !important;
      margin-bottom: 2px !important;
    }

    .btn-sm i {
      font-size: 10px !important;
    }
  }

  /* Action column styling */
  .action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 2px;
  }

  .action-buttons .btn {
    flex: 0 0 auto;
  }

  /* Modal styling */
  .modal-lg {
    max-width: 900px;
  }

  .modal-header {
    border-bottom: none;
  }

  .modal-footer {
    border-top: none;
    background-color: #f8f9fa;
  }

  .vendor-info {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
  }

  .vendor-info h6 {
    color: #495057;
    margin-bottom: 10px;
  }

  .vendor-info p {
    margin-bottom: 5px;
    color: #6c757d;
  }

  /* Table styling in modal */
  .modal-body .table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
  }

  .modal-body .table td {
    vertical-align: middle;
    border-bottom: 1px solid #dee2e6;
  }

  .modal-body .table tbody tr:hover {
    background-color: #f8f9fa;
  }
</style>
<script>
  var dt_basic;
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
      dt_basic = dt_basic_table.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('admin.vendorIndex') }}",
          data: function(d) {
            d.user_id = $('#user_filter').val();
            d.from_date = $('#from_date').val();
            d.to_date = $('#to_date').val();
            d.date_field = $('#date_field').val();
          }
        },
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
          },
          {
            data: 'company',
            name: 'company'
          },
          {
            data: 'name',
            name: 'name'
          },
          {
            data: 'mobile_no',
            name: 'mobile_no'
          },
          {
            data: 'email',
            name: 'email'
          },
          {
            data: 'wallet_balance',
            name: 'wallet_balance'
          },
          {
            data: 'is_verify',
            name: 'is_verified', // backend uses status-like logic usually but here it's binary
            render: function(data, type, row) {
              return '<div class="form-check form-switch">' +
                '<input class="form-check-input custom-toggle verification-toggle" type="checkbox" ' +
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
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
          },
        ],
        displayLength: 50,
        lengthMenu: [50, 75, 100, 250],
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        scrollX: false
      });

      initColumnFilters(dt_basic);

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
            if (response.success) {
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
      // Add event listener for verification toggle
      $(document).on('change', '.verification-toggle', function() {
        var $toggle = $(this);
        var vendorId = $toggle.data('vendor-id');
        var isEnabled = $toggle.prop('checked');

        $.ajax({
          url: "{{ route('admin.toggleVendorVerification') }}",
          method: 'POST',
          data: {
            vendor_id: vendorId,
            is_verify: isEnabled ? 1 : 0,
            _token: "{{ csrf_token() }}"
          },
          success: function(response) {
            if (response.success) {
              toastr.success('Verification status updated successfully');
              // Refresh the table to get updated data
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error('Failed to update Verification status');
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

      // Add event listener for send-message-toggle
      $(document).on('change', '.send-message-toggle', function() {
        var $toggle = $(this);
        var vendorId = $toggle.data('vendor-id');
        var isEnabled = $toggle.prop('checked');

        $.ajax({
          url: "{{ route('admin.toggleVendorSendMessage') }}",
          method: 'POST',
          data: {
            vendor_id: vendorId,
            send_message: isEnabled ? 1 : 0,
            _token: "{{ csrf_token() }}"
          },
          success: function(response) {
            if (response.success) {
              toastr.success(response.message);
              // Refresh the table to get updated data
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error('Failed to update Send message status');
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

  // Function to show rate cart modal
  function showRateCartModal(vendorId, vendorName) {
    // Set vendor information in modal
    $('#vendorName').text(vendorName);
    $('#vendorId').text(vendorId);

    // Show loading state
    $('#rateCartContent').html('<div class="text-center"><i class="bx bx-loader bx-spin bx-lg"></i><p class="mt-2">Loading rate cart...</p></div>');

    // Show modal
    $('#rateCartModal').modal('show');

    // Load rate cart data via AJAX
    $.ajax({
      url: "{{ route('admin.vendor.rateCart', ':id') }}".replace(':id', vendorId),
      method: 'GET',
      success: function(response) {
        $('#rateCartContent').html(response);
      },
      error: function() {
        $('#rateCartContent').html('<div class="alert alert-danger">Failed to load rate cart data.</div>');
      }
    });

    // Set edit button href and click handler
    $('#editRateCartBtn').off('click').on('click', function() {
      window.location.href = "{{ route('admin.vendorEdit', ':id') }}".replace(':id', vendorId);
    });
  }

  // Delete order
  function deleteOrder(orderId) {
    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $('.deleteOrder').prop('disabled', true);
        $.ajax({
          type: "GET",
          url: "{{ route('admin.deleteVendor') }}",
          data: {
            id: orderId,
          },
          dataType: "json",
          beforeSend: function() {
            $('.deleteOrder').prop('disabled', true);
            $('.loader-main').show();
          },
          success: function(result) {
            $('.deleteOrder').prop('disabled', false);
            if (result == 1) {
              toastr.success("Data Deleted Successfully.");
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error("Data Not Deleted, Please Try Again.");
            }
            $('.loader-main').hide();
          },
          error: function(result) {
            $('.deleteOrder').prop('disabled', false);
            toastr.error(result.responseJSON?.message || 'Error deleting vendor');
            $('.loader-main').hide();
          }
        });
      }
    });
  }

  $('#filter_btn').on('click', function() {
    dt_basic.ajax.reload();
  });

  $('#clear_filter').on('click', function() {
    $('#user_filter').val('').trigger('change');
    $('#from_date').val('');
    $('#to_date').val('');
    dt_basic.ajax.reload();
  });
</script>
@endsection