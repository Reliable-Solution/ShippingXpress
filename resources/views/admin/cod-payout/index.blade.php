@extends('layouts/contentNavbarLayout')

@php
$moduleName = "COD Payouts";
@endphp

@section('title', __('COD Payouts'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .card-datatable {
    /* overflow: visible !important; */
  }

  .table-responsive {
    /* overflow: visible !important; */
  }

  .select2-container .select2-selection--single {
    height: 38px !important;
  }

  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 38px !important;
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header order-card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <h5 class="card-title mb-0">{{ __('COD Payouts') }}</h5>
        </div>
      </div>

      <!-- Filter Section -->
      <!-- <div class="card-header border-bottom">
        <div class="row g-3 align-items-end">
          <div class="col-md-3 col-sm-6">
            <label for="from_date" class="form-label fw-semibold">From Date</label>
            <input type="date" class="form-control" id="from_date" name="from_date" max="{{ date('Y-m-d') }}">
          </div>
          <div class="col-md-3 col-sm-6">
            <label for="to_date" class="form-label fw-semibold">To Date</label>
            <input type="date" class="form-control" id="to_date" name="to_date" max="{{ date('Y-m-d') }}">
          </div>
          @if(Auth::user()->type == 0 || Auth::user()->type == 2)
          <div class="col-md-3 col-sm-6 text-start">
            <label for="vendor_id" class="form-label fw-semibold">Vendor</label>
            <select class="form-select select2" id="vendor_id" name="vendor_id">
              <option value="">All Vendors</option>
              @foreach($allVendorData as $vendor)
              <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
              @endforeach
            </select>
          </div>
          @endif
          <div class="col-md-3 col-sm-6 text-start">
            <label for="courier_company_filter" class="form-label fw-semibold">Courier</label>
            <select class="form-select select2" id="courier_company_filter" name="courier_company_filter">
              <option value="">All Couriers</option>
              @foreach($courierCompanies as $company)
              <option value="{{ $company }}">{{ ucfirst($company) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="d-flex gap-2 mt-1">
              <button type="button" class="btn btn-primary btn-sm" id="apply_filters">
                <i class="bx bx-search me-1"></i>Apply Filters
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="clear_filters">
                <i class="bx bx-x me-1"></i>Clear Filters
              </button>
            </div>
          </div>
        </div>
      </div> -->

      <div class="card-datatable">
        <table id="payout-table" class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
          <thead class="table-header">
            <tr>
              <th>{{ __('Sr No') }}</th>
              <th>
                {{ __('Seller Details') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Seller"></i>
              </th>
              <th>
                {{ __('Generate On') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="created_at" data-column="2" data-title="Date"></i>
              </th>
              <th>
                {{ __('Receive Amount') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Amount"></i>
              </th>
              <th>{{ __('Cod Charges') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Cod Charges"></i></th>
              <th>{{ __('Gst Amount') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Gst Amount"></i></th>
              <th>{{ __('Transfer To Wallet') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Transfer To Wallet"></i></th>
              <th>
                {{ __('Net Amount') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="7" data-title="Net Amount"></i>
              </th>
              <th>
                {{ __('Status') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Status"></i>
              </th>
              <th>{{ __('Note') }}</th>
              <th>
                {{ __('Reference No') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="10" data-title="Reference"></i>
              </th>
              <th>
                {{ __('Payment Date') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="payment_date" data-column="11" data-title="Payment Date"></i>
              </th>
              <th>{{ __('Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Pay Now Modal -->
<div class="modal fade payNowModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Process COD Payout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="payNowForm">
        @csrf
        <input type="hidden" name="id" id="payout_id">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Reference No (UTR)</label>
            <input type="text" class="form-control" name="reference_no" placeholder="Enter Reference No">
          </div>
          <div class="mb-3">
            <label class="form-label">Payment Date</label>
            <input type="date" class="form-control" name="payment_no" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Note / Remark</label>
            <textarea class="form-control" name="note" id="payout_note"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="btn_submit">Confirm Payment</button>
        </div>
      </form>
    </div>
  </div>
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{ asset('assets/js/column-visibility.js') }}"></script>
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    $('.select2').select2({
      width: '100%'
    });
  });
  var dt_payout;
  $(function() {
    'use strict';

    var dt_table = $('#payout-table');

    if (dt_table.length) {
      dt_payout = dt_table.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('admin.cod-payout.index') }}",
          data: function(d) {
            d.vendor_id = $('#vendor_id').val();
            d.from_date = $('#from_date').val();
            d.to_date = $('#to_date').val();
            d.courier_company = $('#courier_company_filter').val();
          }
        },
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
          },

          {
            data: 'seller_details',
            name: 'seller_details'
          },
          {
            data: 'created_at',
            name: 'created_at'
          },
          {
            data: 'amount',
            name: 'amount'
          },
          {
            data: 'cod_charges',
            name: 'cod_charges'
          },
          {
            data: 'gst_amt',
            name: 'gst_amt'
          },
          {
            data: 'cod_balance_transfer_to_wallet',
            name: 'cod_balance_transfer_to_wallet'
          },
          {
            data: 'net_amount',
            name: 'net_amount'
          },
          {
            data: 'status',
            name: 'status'
          },
          {
            data: 'note',
            name: 'note'
          },
          {
            data: 'reference_no',
            name: 'reference_no_col',
            render: function(data) {
              return data || '-';
            }
          },
          {
            data: 'payment_on',
            name: 'payment_date',
            render: function(data) {
              return data || '-';
            }
          },
          {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
          }
        ],
        displayLength: 25,
        lengthMenu: [25, 50, 100, 500, 1000],
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        ordering: false,
        order: [],
        scrollX: false,
        responsive: false,
        language: {
          processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
        },
        initComplete: function() {
          initColumnFilters(dt_payout);
          initColumnVisibility(dt_payout);
        }
      });

      $('#apply_filters').on('click', function() {
        dt_payout.ajax.reload();
      });

      $('#clear_filters').on('click', function() {
        $('#from_date').val('');
        $('#to_date').val('');
        if ($('#vendor_id').length) $('#vendor_id').val('').trigger('change');
        if ($('#courier_company_filter').length) $('#courier_company_filter').val('').trigger('change');
        dt_payout.ajax.reload();
      });

      // Sticky Horizontal Scrollbar Logic
      $(function() {
        var $stickyContainer = $('#sticky-scrollbar-container');
        var $stickyInner = $('#sticky-scrollbar-inner');

        function updateStickyScrollbar() {
          var $tableWrapper = $('.table-responsive');
          if ($tableWrapper.length === 0) return;

          var scrollWidth = $tableWrapper[0].scrollWidth;
          var clientWidth = $tableWrapper[0].clientWidth;

          if (scrollWidth > clientWidth + 1) {
            $stickyInner.css('width', scrollWidth + 'px');
            var rect = $tableWrapper[0].getBoundingClientRect();
            var viewportHeight = window.innerHeight;

            if (rect.top < viewportHeight && rect.bottom > 0) {
              $stickyContainer.css({
                'visibility': 'visible',
                'opacity': '1',
                'display': 'block',
                'left': rect.left + 'px',
                'width': clientWidth + 'px'
              });
              $stickyContainer.scrollLeft($tableWrapper.scrollLeft());
            } else {
              $stickyContainer.css({
                'visibility': 'hidden',
                'opacity': '0'
              });
            }
          } else {
            $stickyContainer.css({
              'visibility': 'hidden',
              'opacity': '0'
            });
          }
        }

        $stickyContainer.on('scroll', function() {
          $('.table-responsive').scrollLeft($(this).scrollLeft());
        });

        $('.table-responsive').on('scroll', function() {
          $stickyContainer.scrollLeft($(this).scrollLeft());
        });

        $(window).on('scroll resize load', updateStickyScrollbar);
        dt_payout.on('draw', function() {
          setTimeout(updateStickyScrollbar, 200);
        });
      });
    }

    window.payNow = function(id) {
      $('#payout_id').val(id);
      $('.payNowModal').modal('show');
    };

    $('#payNowForm').on('submit', function(e) {
      e.preventDefault();
      $('#btn_submit').prop('disabled', true);

      $.ajax({
        url: "{{ route('admin.cod-payout.updateStatus') }}",
        type: "POST",
        data: $(this).serialize(),
        success: function(res) {
          if (res.status) {
            $('.payNowModal').modal('hide');
            dt_payout.ajax.reload();
            toastr.success(res.message || 'Status updated successfully');
          } else {
            toastr.error(res.message || 'Failed to update status');
          }
          $('#btn_submit').prop('disabled', false);
        },
        error: function(xhr) {
          toastr.error(xhr.responseJSON?.message || 'Something went wrong!');
          $('#btn_submit').prop('disabled', false);
        }
      });
    });
  });
</script>
@endsection