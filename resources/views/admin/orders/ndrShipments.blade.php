@extends('layouts/contentNavbarLayout')

@php
$moduleName = ' NDR Shipments';
@endphp

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />

<style>
  @media (max-width:576px) {
    .ndr_shipments {
      padding: 10px !important;
    }
  }

  @media (max-width:360px) {
    .ndr_shipments {
      padding: 7px !important;
      font-size: 13px;
    }
  }

  @media (max-width:400px) {
    .ndr_shipments_first {
      margin-right: 15px;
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
        <div class="head-label text-center ndr_shipments_first">
          <h5 class="card-title mb-0">{{ __('NDR Shipments') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            {{-- <div class="btn-group disabled">
              <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
            <span class="dt-down-arrow"></span>
            </button>
          </div> --}}
          {{-- <button class="btn btn-primary me-2 fetch-ndr-btn mt-2">
            <i class="bx bx-refresh me-1"></i>{{ __('Fetch NDR') }}
          </button> --}}
          <div class="d-inline-block mt-2" style="min-width: 200px; text-align: left;">
            <select name="courier_company" id="courier_company_filter" class="form-select select2">
              <option value="">All Couriers</option>
              @foreach($courierCompanies as $company)
                <option value="{{ $company }}" {{ $courier_company == $company ? 'selected' : '' }}>{{ ucfirst($company) }}</option>
              @endforeach
            </select>
          </div>
          <button class="btn btn-outline-success mt-2 ms-2" id="btn-export-excel">
            <i class="bx bx-file me-1"></i>{{ __('Export Excel') }}
          </button>
        </div>
      </div>
    </div>
    <!-- sjr add 01 apr 2023 -->
    <div class="card-header border-bottom order-type dataTables_custom_header tab-1">
      <div class="head-label text-center" style="overflow-x: auto; padding-left: 1rem; padding-right: 1rem; max-width: 100%;">
        <div class="btn-group" role="group">
          <a href="{{ route('admin.ndrShipments',['type' => 'actionRequired', 'courier_company' => $courier_company]) }}" class="ndr_shipments btn {{ isset($_GET['type']) && $_GET['type']=='actionRequired'?'btn-dark':'btn-outline-dark'}}">Action Required ({{$ActionRequiredCount}})</a>
          <a href="{{ route('admin.ndrShipments',['type' => 'inTransit', 'courier_company' => $courier_company]) }}" class="ndr_shipments btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">Action Requested ({{$ActionRequestedCount}})</a>
          <a href="{{ route('admin.ndrShipments',['type' => 'delivered', 'courier_company' => $courier_company]) }}" class="ndr_shipments btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$NDRDeliveredCount}})</a>
          <a href="{{ route('admin.ndrShipments',['type' => 'rto', 'courier_company' => $courier_company]) }}" class="ndr_shipments btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}">RTO ({{$NDRRTOCount}})</a>
        </div>
      </div>
    </div>

    <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
      <div class="head-label text-center">
        <div class="btn-group" role="group">
          {{-- <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Print Label</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark invoice-print"><i class="fa fa-id-card" aria-hidden="true"></i>&nbsp; Print Invoice</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark schedule-pickup"><i class="fa fa-truck" aria-hidden="true"></i>&nbsp; Schedule Pickup</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark cancel-order"><i class="fa fa-ban" aria-hidden="true"></i>&nbsp; Cancel</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark print-pick-list"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Print Pick List</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark delete-shipment"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Delete Shipment</a> --}}
        </div>
      </div>
    </div>
    <!-- sjr end -->

          <table id="ndr-shipments-table" class="datatables-basic admin-table table table-bordered border-top border-bottom">
            <thead class="table-header">
          <tr>
            <th>{{ __('Sr No.') }}</th>
            <th>
              {{ __('Order') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Order"></i>
            </th>
            <th>
              {{ __('AWB') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="AWB"></i>
            </th>
            <th>
              {{ __('NDR Date') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="3" data-date-field="ndr_date" data-title="NDR Date"></i>
            </th>
            <th>
              {{ __('Product') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Product"></i>
            </th>
            <th>
              {{ __('Payment') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Payment"></i>
            </th>
            <th>
              {{ __('Customer') }}
              <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Customer"></i>
            </th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Exception Info') }}</th>
            <th>{{ __('Action') }}</th>
          </tr>
        </thead>
      </table>
</div>
</div>

<input type="hidden" id="from_date" value="">
<input type="hidden" id="to_date" value="">
<input type="hidden" id="date_field" value="">

<!-- model -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">NDR Submit Form</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST">
        @csrf
        <input type="hidden" name="order_id" id="order_id" value="">
        <input type="hidden" name="courier_company" id="courier_company" value="">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12 mb-3" id="actionField">
              <label for="action" class="form-label">Choose Action</label>
              <select name="action" class="form-select" id="choose">
                <option value="">Select an Action</option>
                <option value="rto" class="action-rto">RTO</option>
                <option value="re-attempt" class="action-re-attempt">Re-Attempt</option>
                <option value="update-phone" class="action-update-phone">Update Phone Number</option>
                <option value="change_address" class="action-change_address">change Address</option>
              </select>
            </div>

            <div id="phoneNumberNdr" class="col-md-12 mb-3 d-none">
              <label for="phone_number" class="form-label">Phone Number<small>(Optional)</small></label>
              <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Enter Phone Number">
            </div>

            <div id="addressNdr" class="col-md-12 mb-3 d-none">
              <label for="alternateCustomerAddress" class="form-label">Address <small>(Optional)</small></label>
              <textarea class="form-control" name="rto_shipmentalternateCustomerAddress" id="alternateCustomerAddress" placeholder="Enter Address"></textarea>
            </div>

            <div id="reportrange" class="col-md-12 mb-3 d-none" data-field="reattemptdate-field">
              <label for="reattemptdate" class="form-label">Re-Attempt Date</label>
              <input type="text" name="reattemptdate" id="reattemptdate" class="form-control input-daterange-timepicker-next-day" placeholder="Select Date">
            </div>

            {{-- <div id="reportrange" class="form-control date-range-picker col-sm-12" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 50%">
            <i class="fa fa-calendar"></i>&nbsp;
            <span></span> <i class="fa fa-caret-down"></i>
          </div> --}}

            <div class="col-md-12 mb-3" id="remarkField">
              <label for="remarks" class="form-label">Remark</label>
              <textarea class="form-control" name="remarks" id="remarks" placeholder="Enter Remark" spellcheck="false"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box !important;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Submit</button>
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
<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
  $(document).ready(function() {
    $(document).on('click', '.take_action', function() {
      var orderId = $(this).data('order-id');
      var courierCompany = $(this).data('courier-company');
      $('#order_id').val(orderId);
      $('#courier_company').val(courierCompany);
      updateActionOptions(courierCompany);
    });

    // Add click handler for Fetch NDR button
    $('.fetch-ndr-btn').on('click', function() {
      Swal.fire({
        title: 'Fetch NDR Records',
        text: 'Are you sure you want to fetch NDR records?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, fetch it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: "{{ route('admin.fetch.ndr') }}",
            type: 'GET',
            beforeSend: function() {
              $('.fetch-ndr-btn').prop('disabled', true);
              $('.loader-main').show();
            },
            success: function(response) {
              $('.loader-main').hide();
              $('.fetch-ndr-btn').prop('disabled', false);
              if (response.status) {
                toastr.success(response.message || 'NDR records fetched successfully');
                setTimeout(function() { location.reload(); }, 1000);
              } else {
                toastr.error(response.message || 'Failed to fetch NDR records');
              }
            },
            error: function() {
              $('.loader-main').hide();
              $('.fetch-ndr-btn').prop('disabled', false);
              toastr.error('Error occurred while fetching NDR records');
            }
          });
        }
      });
    });
  });
  $(function() {

    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
      $('#reattemptdate').val(moment().add(1, 'days').format('MM/DD/YYYY hh:mm A'));
    }

    $('#reportrange').daterangepicker({
      singleDatePicker: true,
      timePicker: true,
      timePicker24Hour: true,
      timePickerSeconds: true,
      startDate: moment().add(1, 'days').startOf('day'),
      minDate: moment().add(1, 'days').startOf('day'),
      locale: {
        format: 'YYYY-MM-DD HH:mm:ss'
      }
    }, cb);

    cb(start, end);

  });

  var print_label_route = "{{ route('admin.labelPrintAll',['orderId']) }}";
  var print_invoice_route = "{{ route('admin.invoicePrintAll',['orderId']) }}";
  var print_pickup_list_route = "{{ route('admin.printPickList',['orderId']) }}";
  var cancel_multiple_order_route = "{{ route('admin.cancelMultipleOrder',['orderId']) }}";
  var dt_basic;
  $(function() {
    'use strict';

    var dt_basic_table = $('#ndr-shipments-table');

    if (dt_basic_table.length) {
      // Disable ColReorder globally before initialization
      $.fn.dataTable.ColReorder = function() { return this; };

      dt_basic = dt_basic_table.DataTable({
        colReorder: true,
        destroy: true,
        initComplete: function() {
          if (this.api().colReorder) {
            this.api().colReorder.disable();
          }
        },
        dom: '<"row p-2"<"col-sm-12 col-md-4"l><"col-sm-12 col-md-4"B><"col-sm-12 col-md-4"f>>t<"row p-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('admin.ndrShipments',['type' => $type]) }}",
          type: 'GET',
          data: function(d) {
            d.courier_company = '{{ $courier_company }}';
            d.from_date = $('#from_date').val();
            d.to_date = $('#to_date').val();
            d.date_field = $('#date_field').val();
          }
        },
        columns: [
          {
            data: 'id',
            name: 'id',
            render: function(data, type, row, meta) {
              return meta.settings._iDisplayStart + meta.row + 1;
            }
          },
          {
            data: 'order_id',
            name: 'order_id',
            render: function(data, type, row, meta) {
              var url = "{{ route('admin.orders.show', ':id') }}";
              url = url.replace(':id', row.id);
              return '<a href="' + url + '">' + data + '</a>';
            }
          },
          {
            data: 'awb_number',
            name: 'awb_number',
            render: function(data, type, row, meta) {
              if (data == null || data === "") {
                return "";
              }
              var url = "{{ route('admin.track_order', 'awbno=:id') }}";
              url = url.replace(':id', row.awb_number);
              return '<a href="' + url + '" target="_blank">' + data + '</a>';
            }
          },
          {
            data: 'ndr_date',
            name: 'ndr_date',
            render: function(data, type, row, meta) {
              if (data) {
                var date = new Date(data);
                var day = String(date.getDate()).padStart(2, '0');
                var month = String(date.getMonth() + 1).padStart(2, '0');
                var year = date.getFullYear();
                return day + '-' + month + '-' + year;
              }
              return 'N/A';
            }
          },
          {
            data: 'products',
            name: 'products',
            render: {
              _: '[, ].name_qty',
              sb: '[].name_qty'
            },
            searchBuilderType: 'array'
          },
          {
            data: 'grand_total',
            name: 'grand_total',
            render: function(data, type, row, meta) {
              return data + ' (' + row.payment_method + ')';
            }
          },
          {
            data: null,
            name: 'billing_detail',
            render: function(data, type, row, meta) {
              return '<span title="' + row.billing_detail.first_name + '\n' +
                row.billing_detail.phone + '\n' +
                row.billing_detail.address_1 + '\n' +
                (row.billing_detail.address_2 ? row.billing_detail.address_2 + '\n' : '') +
                row.billing_detail.city + '\n' +
                row.billing_detail.state + '\n' +
                row.billing_detail.pin_code + '">' +
                row.billing_detail.first_name + '<br>' +
                row.billing_detail.phone +
                '</span>';
            }
          },
          {
            data: 'order_id',
            name: 'order_status',
            "render": function(data, type, row, meta) {
              var url = "{{ route('admin.orders.show', ':id') }}";
              url = url.replace(':id', row.id);
              if (row.courier_status == 14) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">EXCEPTION</button>';
              } else if (row.courier_status == 8) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>';
              } else if (row.courier_status == 9) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
              } else if (row.courier_status == 10) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
              } else if (row.courier_status == 11) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
              } else if (row.courier_status == 12) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
              } else if (row.courier_status == 13) {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
              } else {
                return '';
              }
            }
          },
          {
            data: null,
            name: 'ndr_info',
            render: function(data, type, row, meta) {
              return '<span>' + row.ndr_count + ' Attempt(s)<br>' + (row.ndr_reason ? row.ndr_reason : 'N/A') + '</span>';
            }
          },
          {
            data: 'order_id',
            name: 'action',
            "render": function(data, type, row, meta) {
              if ("{{ $type }}" === 'actionRequired') {
                return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm take_action" data-order-id="' + data + '" data-courier-company="' + row.courier_company + '" data-bs-toggle="modal" data-bs-target=".shipmentmodel">Take Action</button>';
              } else if ("{{ $type }}" === 'inTransit') {
                return row.ndr_type ? row.ndr_type : 'N/A';
              }
              return '';
            }
          }
        ],
        displayLength: 25,
        lengthMenu: [25, 50, 100, 500, 1000],
        buttons: [],
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        responsive: false,
        scrollX: false,
        deferRender: true,
        columnDefs: [
          { "orderable": false, "targets": "_all" } // Disable header click sorting to prevent conflicts with filter icons
        ],
        language: {
          processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
                }

      });

      initColumnFilters(dt_basic);
    }
  });

  // order create
  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);
    var selectedAction = $('#choose').val();

    if (selectedAction === 'rto') {
      rtoShipment($('#order_id').val());
      return;
    }

    $.ajax({
      type: "POST",
      url: "{{ route('admin.ndr_action') }}",
      data: form.serialize(),
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'Action completed successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Action failed');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || result.message || 'Error occurred');
      }
    });
  });

  function cancelOrder($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.cancel_order') }}",
      data: {
        id: $OrderId,
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'Order cancelled successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to cancel order');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error cancelling order');
      }
    });
  }

  function pickupShipment($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment') }}",
      data: {
        id: $OrderId,
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'Pickup scheduled successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to schedule pickup');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error scheduling pickup');
      }
    });
  }

  function rtoShipment($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.rto_shipment') }}",
      data: {
        id: $OrderId,
        shipmentType: "NDR",
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          toastr.success(result.message || 'RTO processed successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to process RTO');
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error processing RTO');
      }
    });
  }

  $(document).on('click', '.schedule-pickup', function() {
    var newArray = [];
    $(".order-check-box:checked").each(function() {
      newArray.push($(this).attr('id'));
    });

    $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment_selected',['orderId']) }}=" + newArray,
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);

        if (result.message) {
          result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
        }
        if (result.message1) {
          result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
        }

        if (result.status || result.status1) {
          setTimeout(function() { location.reload(); }, 1000);
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error scheduling pickups');
      }
    });
  });

  $(document).on('click', '.cancel-order', function() {
    var newArray = [];
    $(".order-check-box:checked").each(function() {
      newArray.push($(this).attr('id'));
    });

    $.ajax({
      type: "GET",
      url: "{{ route('admin.cancelMultipleOrder',['orderId']) }}=" + newArray,
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.message) {
          result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
        }
        if (result.message1) {
          result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
        }

        if (result.status || result.status1) {
          setTimeout(function() { location.reload(); }, 1000);
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || 'Error cancelling orders');
      }
    });
  });

  function updateActionOptions(courierCompany) {
    const $actionSelect = $('#choose');
    const $actionField = $('#actionField');
    const $options = $actionSelect.find('option');
    
    $options.show();
    
    if (courierCompany === 'delhivery') {
      $actionField.addClass('d-none');
      $actionSelect.val('re-attempt');
      $('#reportrange').removeClass('d-none');
      $('#remarkField').removeClass('d-none');
    } else {
      $actionField.removeClass('d-none');
      if (courierCompany === 'xpressbees') {
        $options.filter('.action-rto, .action-update-phone').hide();
      } else if (courierCompany === 'ekart') {
        $options.filter('.action-update-phone, .action-change_address').hide();
      }
      $actionSelect.val('');
    }
  }

  $(document).ready(function() {
    $('#choose').on('change', function() {
      const selected = $(this).val();
      const courierCompany = $('#courier_company').val();

      $('#phoneNumberNdr').addClass('d-none');
      $('#addressNdr').addClass('d-none');
      $('#reportrange').addClass('d-none');
      $('#remarkField').addClass('d-none');

      if (courierCompany === 'xpressbees') {
        if (selected === 're-attempt') {
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        } else if (selected === 'change_address') {
          $('#addressNdr').removeClass('d-none');
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        }
      } else if (courierCompany === 'ekart') {
        if (selected === 'rto' || selected === 're-attempt') {
          $('#phoneNumberNdr').removeClass('d-none');
          $('#addressNdr').removeClass('d-none');
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        }
      } else if (courierCompany === 'delhivery') {
        if (selected === 're-attempt') {
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        }
      } else {
        if (selected === 'update-phone') {
          $('#phoneNumberNdr').removeClass('d-none');
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        } else if (selected === 'change_address') {
          $('#addressNdr').removeClass('d-none');
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        } else if (selected === 're-attempt') {
          $('#phoneNumberNdr').removeClass('d-none');
          $('#addressNdr').removeClass('d-none');
          $('#reportrange').removeClass('d-none');
          $('#remarkField').removeClass('d-none');
        } else if (selected === 'rto') {
          $('#remarkField').removeClass('d-none');
        }
      }
    });
    // Handle Export Excel Button Click
    $('#btn-export-excel').on('click', function(e) {
      e.preventDefault();
      var courierCompany = '{{ $courier_company }}';
      var fromDate = $('#from_date').val() || '';
      var toDate = $('#to_date').val() || '';
      var dateField = $('#date_field').val() || '';
      
      var searchValue = '';
      if ($.fn.DataTable.isDataTable('#ndr-shipments-table')) {
        searchValue = $('#ndr-shipments-table').DataTable().search() || '';
      }
      
      var exportUrl = "{{ route('admin.ndrShipments.export') }}";
      
      var params = {
        type: '{{ $type }}',
        courier_company: courierCompany,
        from_date: fromDate,
        to_date: toDate,
        date_field: dateField,
        search_value: searchValue
      };
      
      var queryString = $.param(params);
      window.location.href = exportUrl + '?' + queryString;
    });

    // Handle Courier Filter Change
    $('#courier_company_filter').on('change', function() {
      var company = $(this).val();
      window.location.href = "{{ route('admin.ndrShipments') }}?type={{ $type }}&courier_company=" + company;
    });
  });
</script>
@endsection
