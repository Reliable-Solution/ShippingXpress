@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Remittances";
@endphp

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />

<style>
  .dt-buttons {
    display: block !important;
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

  .remittances_row {
    margin-left: 0;
    margin-right: 0;
  }

  .remittances_col {
    border-right: 1px solid #dce4ec !important;
  }

  @media (max-width: 575.98px) {
    .remittances_col {
      border-bottom: 1px solid #dce4ec !important;
      border-right: 0 !important;
      margin-bottom: 10px;
      padding-bottom: 10px;
    }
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
        <div class="row w-100">
          <div class="col-md-12">
            <h5 class="card-title mb-3">{{ __('Remittances') }}</h5>
          </div>
          <!-- @if(Auth::user()->type == 0 || Auth::user()->type == 2)
          <div class="col-md-2 mb-3">
            <label for="vendor_id" class="form-label">Client</label>
            <select id="vendor_id" class="form-select select2">
              <option value="">All Clients</option>
              @foreach($allVendorData as $vendor)
              <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
              @endforeach
            </select>
          </div>
          @endif
          <div class="col-md-2 mb-3">
            <label for="courier_company_filter" class="form-label">Courier</label>
            <select id="courier_company_filter" class="form-select select2">
              <option value="">All Couriers</option>
              @foreach($courierCompanies as $company)
              <option value="{{ $company }}">{{ ucfirst($company) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label for="from_date" class="form-label">From Date</label>
            <input type="date" id="from_date" class="form-control">
          </div>
          <div class="col-md-2 mb-3">
            <label for="to_date" class="form-label">To Date</label>
            <input type="date" id="to_date" class="form-control">
          </div>
          <div class="col-md-6 mb-3 d-flex align-items-end gap-2">
            <button type="button" id="apply_filters" class="btn btn-primary">Apply Filters</button>
            <button type="button" id="reset_filters" class="btn btn-outline-secondary">Reset</button>
          </div> -->
        </div>
      </div>

      <!-- <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
        <div class="head-label text-center">
          <div class="btn-group" role="group">
            <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
            <a href="javascript:void(0)" type="button" onclick="showRemittancesModelAll()" class="btn btn-outline-dark btn-sm btn-disable" class=" label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Add Multiple Remittances</a>
            <a href="javascript:void(0)" type="button" onclick="todayExpectedRemittance()" class="btn btn-outline-dark btn-sm btn-disable" class=" label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Today Expected Remittance</a>
          </div>
        </div>
      </div> -->

      <div class="table-container">
        <table class="datatables-basic admin-table table table-bordered table-hover border-top">
          <thead class="table-header">
            <tr>
              @if(Auth::user()->type ==0 || Auth::user()->type == 2)
              <!-- <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);"></th> -->
              <th>
                {{ __('Order ID') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="0" data-title="Order ID"></i>
              </th>
              <th>
                {{ __('Seller Details') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Seller"></i>
              </th>
              <th>
                {{ __('Delivery Date') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="2" data-date-field="delivery_date" data-title="Delivery Date"></i>
              </th>
              <th>
                {{ __('COD Amount') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="COD Amount"></i>
              </th>
              <th>
                {{ __('Shipping Details') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="AWB"></i>
              </th>
              <th>
                {{ __('Status') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Status"></i>
              </th>
              @else
              <th>
                {{ __('Order ID') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="0" data-title="Order ID"></i>
              </th>
              <th>
                {{ __('Seller Details') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Seller"></i>
              </th>
              <th>
                {{ __('Delivery Date') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="2" data-date-field="delivery_date" data-title="Delivery Date"></i>
              </th>
              <th>
                {{ __('COD Amount') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="COD Amount"></i>
              </th>
              <th>
                {{ __('Shipping Details') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="AWB"></i>
              </th>
              <th>
                {{ __('Status') }}
                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Status"></i>
              </th>
              @endif
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>



<!-- model -->
<div class="modal fade remittancesModel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add Remittances Detail</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="remittancesOrderId" id="remittancesOrderId" value="" required>
        <input type="hidden" name="remittancesType" id="remittancesType" value="">
        <div class="modal-body">
          <div class='row'>
            <div class="row">
              <div class="form-check col-md-6">
                <div>
                  <label class="form-check-label" for="flexCheckDefault">
                    Transaction Id
                  </label>
                  <input class="form-control form-input" type="text" id="transactionId" name="transactionId" required="">
                </div>
              </div>
              <div class="form-check col-md-6">
                <div>
                  <label class="form-check-label" for="flexCheckDefault">
                    Transaction Slip Image
                  </label>
                  <input class="form-control form-input" type="file" id="transactionSlipImage" name="transactionSlipImage">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box !important">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Add Remittances</button>
        </div>
        <form>
    </div>
  </div>
</div>
<!-- model end -->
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

  var dt_basic;
  var user_type = "{{ Auth::user()->type }}";

  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (user_type == 0 || user_type == 2) {
      if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
          dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          pagingType: 'simple_numbers',
          language: {
            paginate: {
              previous: 'previous',
              next: 'next'
            }
          },
          ajax: {
            url: "{{ route('admin.remittances') }}",
            type: 'GET',
            data: function(d) {
              d.vendor_id = $('#vendor_id').val();
              d.courier_company = $('#courier_company_filter').val();
              d.from_date = $('#from_date').val();
              d.to_date = $('#to_date').val();
            }
          },
          processing: true,
          serverSide: true,
          deferRender: true,
          columns: [
            // {
            //   data: null,
            //   visible: true,
            //   searchable: false,
            //   sortable: false,
            //   render: function(data, type, row, meta) {
            //     // ✅ Fixed: use flat row.remittances_status and row.courier_id
            //     if (row.remittances_status == 'Pending') {
            //       return '<input type="checkbox" class="checkbox styled order-check-box" name="delete" id="' + row.courier_id + '">';
            //     } else {
            //       return 'Done';
            //     }
            //   }
            // },
            {
              data: 'order_id',
              name: 'order_id'
            },
            {
              data: 'seller_name',
              name: 'seller_details',
              render: function(data, type, row, meta) {
                var name = row.seller_name || 'N/A';
                var email = row.seller_email || 'N/A';
                return name + '<br/><small>' + email + '</small>';
              }
            },
            {
              data: 'delivery_date',
              name: 'delivery_date'
            },
            {
              data: 'product_amount',
              name: 'product_amount'
            },
            {
              data: 'courier_details',
              name: 'awb_number',
              render: function(data, type, row, meta) {
                var details = row.courier_details || '';
                if (details.includes('<br/>')) {
                  return details;
                }
                return 'N/A';
              }
            },
            {
              data: 'courier_status',
              name: 'courier_status'
            },
            // {
            //   data: 'transaction_id',
            //   name: 'transaction_id'
            // },
            // {
            //   data: 'action',
            //   name: 'action',
            //   orderable: false,
            //   searchable: false
            // }
          ],
          ordering: false,
          order: [],
          displayLength: 25,
          lengthMenu: [25, 50, 100, 500, 1000],
          scrollX: false,
          initComplete: function() {
            initColumnFilters(dt_basic);
          }
        });
      }

      // Filters Event Listeners (Manual Apply)
      $('#apply_filters').on('click', function() {
        dt_basic.ajax.reload();
      });

      $('#reset_filters').on('click', function() {
        $('#vendor_id').val('').trigger('change');
        $('#courier_company_filter').val('').trigger('change');
        $('#from_date').val('');
        $('#to_date').val('');
        dt_basic.ajax.reload();
      });

    } else {
      if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
          dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          pagingType: 'simple_numbers',
          language: {
            paginate: {
              previous: 'previous',
              next: 'next'
            }
          },
          ajax: {
            url: "{{ route('admin.remittances') }}",
            type: 'GET',
            data: function(d) {
              d.courier_company = $('#courier_company_filter').val();
              d.from_date = $('#from_date').val();
              d.to_date = $('#to_date').val();
            }
          },
          processing: true,
          serverSide: true,
          deferRender: true,
          columns: [{
              data: 'order_id',
              name: 'order_id'
            },
            {
              data: 'seller_name',
              name: 'seller_details',
              render: function(data, type, row, meta) {
                var name = row.seller_name || 'N/A';
                var email = row.seller_email || 'N/A';
                return name + '<br/><small>' + email + '</small>';
              }
            },
            {
              data: 'delivery_date',
              name: 'delivery_date'
            },
            {
              data: 'product_amount',
              name: 'product_amount'
            },
            {
              data: 'courier_details',
              name: 'awb_number',
              render: function(data, type, row, meta) {
                var details = row.courier_details || '';
                if (details.includes('<br/>')) {
                  return details;
                }
                return 'N/A';
              }
            },
            {
              data: 'courier_status',
              name: 'courier_status'
            },
          ],
          ordering: false,
          order: [],
          displayLength: 10,
          lengthMenu: [10, 25, 50, 100],
          scrollX: true,
          initComplete: function() {
            initColumnFilters(dt_basic);
          }
        });

        $('#apply_filters').on('click', function() {
          dt_basic.ajax.reload();
        });

        $('#reset_filters').on('click', function() {
          $('#courier_company_filter').val('').trigger('change');
          $('#from_date').val('');
          $('#to_date').val('');
          dt_basic.ajax.reload();
        });
      }
    }
  });

  function showRemittancesModel($OrderId) {
    $('#idForm').trigger("reset");
    $('#remittancesOrderId').val($OrderId);
    $('.remittancesModel').modal('toggle');
    $('#remittancesType').val('');
  }

  function showRemittancesModelAll() {
    $('#idForm').trigger("reset");
    var newArrayOrderId = [];
    $(".order-check-box:checked").each(function() {
      newArrayOrderId.push($(this).attr('id'));
    });

    $('#remittancesOrderId').val(newArrayOrderId);
    $('.remittancesModel').modal('toggle');
    $('#remittancesType').val('all');
  }

  function todayExpectedRemittance() {
    var newArrayOrderId = [];
    $(".order-check-box:checked").each(function() {
      newArrayOrderId.push($(this).attr('id'));
    });

    $('#remittancesOrderId').val(newArrayOrderId);

    $.ajax({
      type: "POST",
      url: "{{ route('admin.todayExpectedRemittance') }}",
      contentType: 'application/json; charset=utf-8',
      data: JSON.stringify(newArrayOrderId),
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'Expected remittance updated');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to update expected remittance');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || result.message || 'Error occurred');
      }
    });
  }


  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);
    var formData = new FormData();

    let remittancesOrderId = $("input[name=remittancesOrderId]").val();
    let transactionId = $("input[name=transactionId]").val();
    let remittancesType = $("input[name=remittancesType]").val();
    let _token = $('meta[name="csrf-token"]').attr('content');
    var transactionSlipImage = $('#transactionSlipImage').prop('files')[0];
    formData.append('transactionSlipImage', transactionSlipImage);
    formData.append('remittancesOrderId', remittancesOrderId);
    formData.append('transactionId', transactionId);
    formData.append('remittancesType', remittancesType);
    $.ajax({
      type: "POST",
      url: "{{ route('admin.addRemittances') }}",
      contentType: 'multipart/form-data',
      cache: false,
      contentType: false,
      processData: false,
      data: formData,
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'Remittances added successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to add remittances');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || result.message || 'Error adding remittances');
      }
    });

  });

  // Removed unused functions: getPaymentFromRow, updateSelectedTotal
</script>
@endsection