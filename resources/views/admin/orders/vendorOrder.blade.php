@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Orders';
@endphp


@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />


<style>
    @media (max-width: 575.98px) {
        .row>* {
            /* padding-left: 0px !important; */
        }

        .delvery-btn {
            padding: 6px !important;
            font-size: 11px !important;
        }

        .order-card-header {
            padding: 15px 0px !important;
        }

        .all-order {
            padding: 10px !important;
        }
    }

    /* ---------- MOBILE DATATABLE CARD DESIGN ---------- */
    @media (max-width: 767px) {
        .dtr-details {
            padding: 0 !important;
        }

        .dt-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 12px 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
            border-right: 4px solid #007bff;
        }

        .dt-card-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #dee2e6;
            padding: 6px 0;
        }

        .dt-card-item:last-child {
            border-bottom: none;
        }

        .dt-card-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 13px;
        }

        .dt-card-value {
            font-weight: 500;
            color: #212529;
            text-align: right;
            font-size: 13px;
        }

        .dt-card-value span.badge {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 6px;
        }

        table.dataTable {
            margin-bottom: 0 !important;
        }
    }

    /* ✅ For tablet & desktop, keep default table style */
    @media (min-width: 768px) {
        .dt-card {
            display: none !important;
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
      <div class="card-header border-bottom dataTables_custom_header order-card-header">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-between gx-0 px-0">
              <!-- Orders and + Button -->
              <div class="col-12 d-flex justify-content-between align-items-center mb-2 d-md-none">
                  <h5 class="card-title mb-0">{{ __('Vendor Orders') }}</h5>
                  <button class="btn btn-primary p-1 d-flex align-items-center justify-content-center" onclick="deliveryPickupShipmentOrder()">
                      <i class="bx bx-plus"></i><span>{{ __('Delivery Mode') }}</span>
                  </button>
              </div>

              <!-- Orders and Buttons on Desktop -->
              <div class="col-12 d-none d-md-flex justify-content-between align-items-center flex-wrap">
                  <h5 class="card-title mb-0">{{ __('Vendor Orders') }}</h5>
                  <div class="d-flex flex-wrap gap-2">
                      <!-- Delivery Button -->
                      {{-- <button class="btn btn-primary d-flex align-items-center" onclick="deliveryPickupShipmentOrder()">
                          <i class="bx bx-plus me-1"></i>
                          <span>{{ __('Delivery Shipment Pickup') }}</span>
                      </button> --}}

                      {{-- @if($vendorUser->booking_enable == 1) --}}
                      <!-- Create Order Dropdown -->
                      <div class="dropdown">
                          <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                              {{ __('Create Order') }}
                          </button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li>
                                  <a class="dropdown-item" href="{{ route('admin.orders.create',['category' => 'B2C']) }}">
                                      <i class="fas fa-plus me-1"></i>{{ __('Create B2C Order') }}
                                  </a>
                              </li>
                              <li>
                                  <a class="dropdown-item" href="{{ route('admin.orders.create',['category' => 'B2B']) }}">
                                      <i class="fas fa-plus me-1"></i>{{ __('Create B2B Order') }}
                                  </a>
                              </li>
                          </ul>
                      </div>

                      <!-- Bulk Order Button -->
                      {{-- <a href="{{ route('admin.bulkOrder') }}" class="btn btn-primary d-flex align-items-center">
                          <i class="bx bx-show me-1"></i>
                          {{ __('Create Bulk Order') }}
                      </a> --}}
                      {{-- @endif --}}
                  </div>
              </div>

              <!-- Export and Create Order in Mobile View -->
              <div class="col-12 d-md-none d-flex justify-content-between align-items-center mt-2">
                  @if($vendorUser->booking_enable == 1)
                  <!-- Bulk Order Button -->
                  <a href="{{ route('admin.bulkOrder') }}" class="btn btn-primary d-flex align-items-center me-2">
                      <i class="bx bx-show me-1"></i>
                      {{ __('Bulk Order') }}
                  </a>

                  <!-- Create Order Dropdown -->
                  <div class="dropdown">
                      <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                          {{ __('Create Order') }}
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                              <a class="dropdown-item" href="{{ route('admin.orders.create',['category' => 'B2C']) }}">
                                  <i class="fas fa-plus me-1"></i>{{ __('Create B2C Order') }}
                              </a>
                          </li>
                          <li>
                              <a class="dropdown-item" href="{{ route('admin.orders.create',['category' => 'B2B']) }}">
                                  <i class="fas fa-plus me-1"></i>{{ __('Create B2B Order') }}
                              </a>
                          </li>
                      </ul>
                  </div>
                  @endif
              </div>
          </div>
        </div>
      </div>

      <!-- sjr add 01 apr 2023 -->
      <!-- <div class="card-header border-bottom order-type dataTables_custom_header tab-1">
        <div class="head-label text-center" style="overflow-x: auto; padding-left: 1rem; padding-right: 1rem; max-width: 100%;">
          <div class="btn-group" role="group" style="white-space: nowrap;">
            <a href="{{ route('admin.vendorOrder') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}} all-order">All Orders ({{$allCount}})</a>
            <a href="{{ route('admin.vendorOrder',['type' => 'not-ship']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='not-ship'?'btn-dark':'btn-outline-dark'}} all-order">Not Shipped ({{$nonShipCount}})</a>
            <a href="{{ route('admin.vendorOrder',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}} all-order">Cancelled ({{$cancelCount}})</a>
          </div>
        </div>
      </div> -->
      <!-- sjr end -->

      <!-- Filter Section -->
      <div class="card-header border-bottom">
        <div class="row g-3 align-items-end">
          <div class="col-md-2 col-sm-6">
            <label for="from_date" class="form-label fw-semibold">From Date</label>
            <input type="date" class="form-control" id="from_date" name="from_date" max="{{ date('Y-m-d') }}">
          </div>
          <div class="col-md-2 col-sm-6">
            <label for="to_date" class="form-label fw-semibold">To Date</label>
            <input type="date" class="form-control" id="to_date" name="to_date" max="{{ date('Y-m-d') }}">
          </div>
          <div class="col-md-2 col-sm-6">
            <label for="payment_method" class="form-label fw-semibold">Payment Method</label>
            <select class="form-select" id="payment_method" name="payment_method">
              <option value="">All Methods</option>
              <option value="COD">COD</option>
              <option value="Prepaid">Prepaid</option>
            </select>
          </div>
          <div class="col-md-2 col-sm-6">
            <label for="courier_category" class="form-label fw-semibold">Courier Category</label>
            <select class="form-select" id="courier_category" name="courier_category">
              <option value="">All Categories</option>
              <option value="B2B">B2B</option>
              <option value="B2C">B2C</option>
            </select>
          </div>
          <div class="col-md-3 col-sm-8">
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
      </div>

        <div class="card-datatable">
          <div id="bulk-actions" class="mb-3 p-3" style="display: none;">
            <button type="button" class="btn btn-primary" id="bulk-ship-btn">
              <i class="bx bx-package me-1"></i>Bulk Ship Now
            </button>
          </div>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="datatables-basic table table-bordered admin-table border-top" style="width: 100%;">
              <thead class="table-header">
                <tr>
                          <th><input type="checkbox" id="select-all"></th>
                          <th>{{__('SR') }}</th>
                          <th>{{ __('Order') }}</th>
                          {{-- <th>{{ __('Shipment Date') }}</th>
                          <th>{{ __('Delivery Date') }}</th> --}}
                          <th>{{ __('Product') }}</th>
                          <th>{{ __('Payment') }}</th>
                          <th>{{ __('Shipping Charges') }}</th>
                          <th>{{ __('Method') }}</th>
                          <th>{{ __('Customer') }}</th>
                          <th>{{ __('Phone') }}</th>
                          <th>{{ __('Weight') }}</th>
                          <th>{{ __('Label') }}</th>
                          <th>{{ __('Action') }}</th>
                      </tr>
                  </thead>
              </table>
          </div>
      </div>
    </div>
  </div>
</div>

{{-- <!-- model -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Package Now</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST">
        @csrf
        <div class="modal-body">
          <div class='row array-append'>
          </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center" style="display: flex;">
          <div class="form-group mb-0">
            @if(Auth::check() && Auth::user()->type == 0)
              <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shipping Rate">
            @endif
          </div>
          <div class="d-flex gap-2 ms-auto">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- model end --> --}}

<!-- delivery pickup request model start-->
<div class="modal fade pickupshipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Delivery Shipment Request</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="deliveryPickupForm" action="" method="POST">
        @csrf
        <div class="modal-body">
          <div class='row'>
            <div class="form-check col-md-6">
              <div style="margin-left:20px;margin-top:20px;">
                <label class="form-check-label" for="flexCheckDefault">
                  Pickup Time
                </label>
                <input class="form-control form-input" type="time" id="pickuptime" name="pickuptime" required>

              </div>
            </div>
            <div class="form-check col-md-6">
              <div style="margin-left:20px;margin-top:20px;">
                <label class="form-check-label" for="flexCheckDefault">
                  Pickup Date
                </label>
                <input class="form-control form-input" type="date" id="pickupdate" name="pickupdate" min="{{ date('Y-m-d') }}" required>

              </div>
            </div>
            <div class="form-check col-md-6">
              <div style="margin-left:20px;margin-top:20px;">
                <label class="form-check-label" for="flexCheckDefault">
                  Pickup Shipment Count
                </label>
                <input class="form-control form-input" type="number" id="pickupcount" name="pickupcount" min="1" max="" value="" required>

              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box; !important">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Pickup Request</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- delivery pickup request model end-->

<!-- Bulk Ship Modal -->
<div class="modal fade bulk-ship-modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Select Logistics Company</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="logistics-company" class="form-label">Logistics Company</label>
          <select class="form-select" id="logistics-company">
            <option value="">Choose Company</option>
            <option value="xpressbees">Xpressbees</option>
            <option value="ekart">Ekart Logistics</option>
            <option value="delhivery">Delhivery</option>
            <option value="dtdc_surface">DTDC Surface</option>
            <option value="dtdc_air">DTDC Air</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="update-courier-company-btn">Update</button>
      </div>
    </div>
  </div>
</div>
<!-- Bulk Ship Modal End -->
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
  var dt_basic;
  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.vendorOrder',['type' => $type]) }}",
        deferRender: true,
        columns: [{
            data: 'id',
            name: 'id',
            orderable: false,
            searchable: false,
            render: function(data, type, row) {
              if (row.courier_status == 0) {
                return '<input type="checkbox" class="row-checkbox" value="' + data + '">';
              }
              return '';
            }
          },
          {
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
          },
          {
            data: 'order_id',
            name: 'order_id',
            "render": function(data, type, row, meta) {
              var url = "{{ route('admin.orders.show', ':id') }}";
              url = url.replace(':id', row.id);
              return data;
            }
          },
        //   {
        //       data: 'vendor_order_no',
        //       name: 'vendor_order_no',
        //       render: function(data, type, row, meta) {
        //           if (!data || data <= 0) return '';
        //           var url = "{{ route('admin.track_order', ['awbno' => '__AWBNO__']) }}".replace('__AWBNO__', encodeURIComponent(data));
        //           return '<a href="' + url + '" target="_blank">' + data + '</a><br><span class="text-muted small">' + (row.vendor && row.vendor.name ? row.vendor.name : '') + '</span>';
        //       }
        //   },
        //   {
        //       data: 'created_date',
        //       name: 'created_at',
        //       render: function(data, type, row, meta) {
        //         return formatDate(row.created_date);
        //       }
        //   },
        //   {
        //       data: 'courier_status_date',
        //       name: 'courier_status_date',
        //       render: function(data, type, row, meta) {
        //           if (!row.courier_status_date || row.courier_status_date === '') {
        //               return '-';
        //           }else{
        //               return formatDate(row.courier_status_date,"no") + ' <span class="badge bg-info">(d)</span>';
        //           }
        //       }
        //   },
          {
              data: 'products',
              name: 'products',
              orderable: true, // Enable sorting
              searchable: true,
              render: {
                _: '[, ].name_qty',
                sb: '[].name_qty'
              },
              searchBuilderType: 'array'
          },
          {
            data: 'grand_total',
            name: 'grand_total'
          },
          {
              data: 'shipping_charges',
              name: 'shipping_charges',
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return '<span class="shipping-charges-value" data-id="' + row.id + '" style="cursor:pointer;">' + data + '</span>';
                          // '<input type="number" class="form-control shipping-charges-input d-none" value="' + data + '" style="width:100px;display:inline-block;" min="0">';
                  }
                  return data;
              }
          },
          {
              data: 'payment_method',
              name: 'payment_method',
              render: function(data, type, row) {
                  if (row.transport_mode == 'SURFACE') {
                      return data + ' <br><i class="fa fa-truck" style="color: #ec1842;" aria-hidden="true"></i>';
                  } else if (row.transport_mode == 'EXPRESS') {
                      return data + ' <br><i class="fa fa-plane" style="color: #ec1842;" aria-hidden="true"></i>';
                  } else {
                      return data;
                  }
              }
          },
          {
              data: 'billing_detail.first_name',
              name: 'billingDetail.first_name',
              render: function(data, type, row, meta) {
                  var displayName = data ? data : '—';
                  // Static details shown on hover (browser native tooltip)
                  var tooltip = 'Name: '+displayName+'\nMobile: '+row.billing_detail.phone+'\nAddress: '+row.billing_detail.address_1+'\n '+row.billing_detail.city+', '+row.billing_detail.state+', '+row.billing_detail.pin_code;
                  return '<span title="' + tooltip + '" style="cursor: help; text-decoration: none; color: #000000;">' + displayName + '</span>';
              }
          },
          {
              data: 'billing_detail.phone',
              name: 'billingDetail.phone',
              render: function(data, type, row, meta) {
                  if (!data) return '';
                  return '<a href="tel:' + data + '" style="color: #000000; text-decoration: none;">' + data + '</a>';
              }
          },
          {
              data: 'weight',
              name: 'weight',
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return '<span class="weight-value" data-id="' + row.id + '" style="cursor:pointer;">' + data + '</span>';
                          // '<input type="number" class="form-control weight-input d-none" value="' + (typeof data === "string" ? data.replace(/[^\d.]/g, '') : data) + '" style="width:100px;display:inline-block;" min="0" step="0.1">';
                  }
                  return data;
              }
          },
          {
            data: 'order_id',
            name: 'order_id',
            "render": function(data, type, row, meta) {
              var url = row.label;
              var NewUrl = "{{ route('admin.labelPrint', 'orderId=:id') }}";
              NewUrl = NewUrl.replace(':id', row.id);
              // url = url.replace(':id', row.id);
              if (row.courier_status >= 1 && row.courier_company == 'xpressbees') {
                return '<a href="' + url + '" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i>Label</a>';
              } else if (row.courier_status >= 1 && row.courier_company == 'delhivery') {
                return '<a href="' + NewUrl + '" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i>Label</a>';
              } else if (row.courier_status >= 1 && row.courier_company == 'ekart') {
                return '<a href="' + url + '" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i>Label</a>';
              } else {
                return '';
              }
            }
          },
          {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
          }
        ],
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.childRowImmediate,
                type: 'none',
                renderer: function (api, rowIdx, columns) {
                    if ($(window).width() > 767) {
                        return false;
                    }

                    // For mobile → card layout
                    var data = $.map(columns, function (col, i) {
                        return col.title
                            ? `<div class="dt-card-item">
                                <div class="dt-card-label">${col.title}</div>
                                <div class="dt-card-value">${col.data}</div>
                            </div>`
                            : '';
                    }).join('');

                    return data ? $('<div class="dt-card"/>').append(data) : false;
                }
            }
        },
        displayLength: 10,
        lengthMenu: [10, 50, 75, 100, 250],
        deferRender: true,
        scrollX: true,
        responsive: false,
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
        }
      });
    }
  });

  function formatDate(dateStr,timeSet="") {
      if (!dateStr) return '';
      const date = new Date(dateStr);
      const day = String(date.getDate()).padStart(2, '0');
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const year = date.getFullYear();
      const hours = date.getHours();
      const minutes = String(date.getMinutes()).padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      const formattedHours = hours % 12 || 12;
      const time = `${formattedHours}:${minutes} ${ampm}`;
      if(timeSet != ""){
          return `${day}-${month}-${year}`;
      }else{
          return `${day}-${month}-${year} ${time}`;
      }
  }

  // ajax call for courier api call

  // show pop up
  function myAjax(orderId) {
    $('.btn-disable').prop('disabled', true);
    $.ajax({
        type: "GET",
        url: "{{ route('admin.orders.show', ':id') }}".replace(':id', orderId),
        dataType: "json",
        beforeSend: function() {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
            $('.btn-disable').prop('disabled', false);
            $('.loader-main').hide();

            $('#courier_id').val(result.id);
            $('#weight').val(result.weight / 1000);
            $('#length').val(result.length);
            $('#breadth').val(result.breadth);
            $('#height').val(result.height);

            if (result.vendor_id) {
                $.ajax({
                    url: "{{ route('admin.getWarehousesByVendor') }}",
                    type: 'GET',
                    data: { user_id: result.vendor_id },
                    success: function(warehouses) {
                        $('#warehouse_id').empty().append('<option value="">Select Warehouse</option>');
                        warehouses.forEach(function(warehouse) {
                            var selected = warehouse.id == result.warehouse_id ? 'selected' : '';
                            $('#warehouse_id').append('<option value="' + warehouse.id + '" ' + selected + '>' + warehouse.warehouse_name + '</option>');
                        });
                    }
                });
            }

            $('.shipmentmodel').modal('show');
        },
        error: function(result) {
            $('.btn-disable').prop('disabled', false);
            $('.loader-main').hide();
            alert('Error occurred');
        }
    });
  }

  // sjr add new function for delete courier 05-11-2023
  function deleteOrder(orderId) {
    if (confirm("Are you sure you want to delete this order?")) {
      $('.deleteOrder').prop('disabled', true);
      
      // First, get order details to check courier_company and awb_number
      $.ajax({
        type: "GET",
        url: "{{ route('admin.orders.show', ':id') }}".replace(':id', orderId),
        dataType: "json",
        beforeSend: function() {
          $('.loader-main').show();
        },
        success: function(orderData) {
          $('.loader-main').hide();
          
          // Check if order has courier company and awb number
          var courierCompany = orderData.courier_company;
          var awbNumber = orderData.awb_number;
          
          // If courier company exists and awb number exists, try to cancel in courier portal
          if (courierCompany && awbNumber && (courierCompany === 'xpressbee' || courierCompany === 'delhivery')) {
            // Call cancel API first
            $.ajax({
              type: "GET",
              url: "{{ route('admin.cancel_order') }}",
              data: {
                id: orderId,
              },
              dataType: "json",
              beforeSend: function() {
                $('.loader-main').show();
              },
              success: function(cancelResult) {
                $('.loader-main').hide();
                // Proceed with soft delete regardless of cancel API result
                performSoftDelete(orderId);
              },
              error: function(cancelResult) {
                $('.loader-main').hide();
                // Proceed with soft delete even if cancel API fails
                performSoftDelete(orderId);
              }
            });
          } else {
            // No courier company or awb number, directly do soft delete
            performSoftDelete(orderId);
          }
        },
        error: function(orderData) {
          $('.loader-main').hide();
          // Even if we can't get order details, try to soft delete
          performSoftDelete(orderId);
        }
      });
    }
  }
  
  // Separate function to perform soft delete
  function performSoftDelete(orderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.deleteOrder') }}",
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
        $('.loader-main').hide();
        if (result == 1) {
          alert("Order deleted successfully.");
          dt_basic.ajax.reload();
        } else {
          alert("Order not deleted, please try again.");
        }
      },
      error: function(result) {
        $('.deleteOrder').prop('disabled', false);
        $('.loader-main').hide();
        alert("Error occurred during deletion.");
      }
    });
  }
  // sjr end

  // order create
  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);

    $.ajax({
        type: "POST",
        url: "{{ route('admin.orders.updateShipmentDetails') }}",
        data: form.serialize(),
        beforeSend: function() {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
            $('.loader-main').hide();
            $('.btn-disable').prop('disabled', false);
            if (result.status) {
                alert(result.message);
                $('.shipmentmodel').modal('hide');
                location.reload();
            } else {
                alert(result.message);
            }
        },
        error: function(result) {
            $('.loader-main').hide();
            $('.btn-disable').prop('disabled', false);
            alert('Error occurred');
        }
    });
  });

  //order cancel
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
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  // pickupShipment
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
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  // delivery pickup request found
  function deliveryPickupShipmentOrder() {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.deliveryShipmentCount') }}",
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);
        if (result.status) {
          $('.pickupshipmentmodel').modal('toggle');
          $('#pickupcount').val(result.data.count);
          $('#pickupcount').attr("max", result.data.count);
        }
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  // order create
  $("#deliveryPickupForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);

    $.ajax({
      type: "POST",
      url: "{{ route('admin.delhivery_pickup_shipment_request') }}",
      data: form.serialize(),
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);
      }
    });
  });

  // Checkbox functionality
  $(document).on('change', '#select-all', function() {
    $('.row-checkbox').prop('checked', this.checked);
    toggleBulkActions();
  });

  $(document).on('change', '.row-checkbox', function() {
    var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
    $('#select-all').prop('checked', allChecked);
    toggleBulkActions();
  });

  function toggleBulkActions() {
    var checkedCount = $('.row-checkbox:checked').length;
    if (checkedCount > 0) {
      $('#bulk-actions').show();
    } else {
      $('#bulk-actions').hide();
    }
  }

  // Bulk ship functionality
  $('#bulk-ship-btn').on('click', function() {
    var selectedIds = [];
    $('.row-checkbox:checked').each(function() {
      selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
      alert('Please select at least one order');
      return;
    }

    $('.bulk-ship-modal').modal('show');
  });

  $('#update-courier-company-btn').on('click', function() {
    var selectedIds = [];
    $('.row-checkbox:checked').each(function() {
      selectedIds.push($(this).val());
    });

    var logisticsCompany = $('#logistics-company').val();
    if (!logisticsCompany) {
      alert('Please select a logistics company');
      return;
    }

    if (logisticsCompany === 'ekart') {
        createEkartShipment(selectedIds, logisticsCompany);
        return;
    }

    if (logisticsCompany === 'xpressbees') {
        createXpressbeeShipment(selectedIds, logisticsCompany);
        return;
    }

    if (logisticsCompany === 'delhivery') {
        createDelhiveryShipment(selectedIds, logisticsCompany);
        return;
    }

    $.ajax({
      url: "{{ route('admin.orders.bulkUpdateCourierCompany') }}",
      type: 'POST',
      data: {
        order_ids: selectedIds,
        courier_company: logisticsCompany,
        _token: '{{ csrf_token() }}'
      },
      beforeSend: function() {
        $('.loader-main').show();
      },
      success: function(response) {
        $('.loader-main').hide();
        if (response.status) {
          alert(response.message);
          $('.bulk-ship-modal').modal('hide');
          $('#logistics-company').val('');
          $('.row-checkbox').prop('checked', false);
          $('#select-all').prop('checked', false);
          $('#bulk-actions').hide();
          dt_basic.ajax.reload();
        } else {
          alert(response.message);
        }
      },
      error: function() {
        $('.loader-main').hide();
        alert('Failed to update courier company');
      }
    });
  });

  function createEkartShipment(orderIds, courierCompany) {
    $.ajax({
        url: "{{ route('admin.orders.createEkartShipment') }}",
        type: 'POST',
        data: {
            order_ids: orderIds,
            courier_company: courierCompany,
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $('.loader-main').show();
            $('#update-courier-company-btn').prop('disabled', true);
        },
        success: function(response) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            if (response.status) {
                if (response.success_count > 0) {
                    toastr.success(response.message || response.success_count + ' shipment(s) created successfully');
                }
                
                if (response.failed_orders && response.failed_orders.length > 0) {
                    var failedMsg = 'Failed orders: ';
                    response.failed_orders.forEach(function(order) {
                        failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                    });
                    alert(failedMsg);
                }
                
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload();
            } else {
                alert(response.message || 'Failed to create shipments');
            }
        },
        error: function(xhr) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            var errorMsg = 'Failed to create Ekart shipments';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            alert(errorMsg);
        }
    });
  }

  function createXpressbeeShipment(orderIds, courierCompany) {
    $.ajax({
        url: "{{ route('admin.orders.createXpressbeeShipment') }}",
        type: 'POST',
        data: {
            order_ids: orderIds,
            courier_company: courierCompany,
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $('.loader-main').show();
            $('#update-courier-company-btn').prop('disabled', true);
        },
        success: function(response) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            if (response.status) {
                if (response.success_count > 0) {
                    toastr.success(response.message || response.success_count + ' shipment(s) created successfully');
                }
                
                if (response.failed_orders && response.failed_orders.length > 0) {
                    var failedMsg = 'Failed orders: ';
                    response.failed_orders.forEach(function(order) {
                        failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                    });
                    alert(failedMsg);
                }
                
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload();
            } else {
                alert(response.message || 'Failed to create shipments');
            }
        },
        error: function(xhr) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            var errorMsg = 'Failed to create Xpressbee shipments';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            alert(errorMsg);
        }
    });
  }

  function createDelhiveryShipment(orderIds, courierCompany) {
    var transportMode = courierCompany === 'delhivery' ? 'Express' : 'Surface';
    
    $.ajax({
        url: "{{ route('admin.orders.createDelhiveryShipment') }}",
        type: 'POST',
        data: {
            order_ids: orderIds,
            courier_company: courierCompany,
            transport_mode: transportMode,
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $('.loader-main').show();
            $('#update-courier-company-btn').prop('disabled', true);
        },
        success: function(response) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            if (response.status) {
                alert(response.message);
                
                if (response.failed_orders && response.failed_orders.length > 0) {
                    var failedMsg = 'Failed orders: ';
                    response.failed_orders.forEach(function(order) {
                        failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                    });
                    alert(failedMsg);
                }
                
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload();
            } else {
                alert(response.message || 'Failed to create shipments');
            }
        },
        error: function(xhr) {
            $('.loader-main').hide();
            $('#update-courier-company-btn').prop('disabled', false);
            
            var errorMsg = 'Failed to create Delhivery shipments';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            alert(errorMsg);
        }
    });
  }

  // Filter functionality
  $('#apply_filters').on('click', function() {
    var fromDate = $('#from_date').val();
    var toDate = $('#to_date').val();
    var paymentMethod = $('#payment_method').val();
    var courierCategory = $('#courier_category').val();

    var params = {};
    if (fromDate) params.from_date = fromDate;
    if (toDate) params.to_date = toDate;
    if (paymentMethod) params.payment_method = paymentMethod;
    if (courierCategory) params.courier_category = courierCategory;

    var currentType = "{{ $type }}";
    if (currentType) params.type = currentType;

    dt_basic.ajax.url("{{ route('admin.vendorOrder') }}?" + $.param(params)).load();
  });

  $('#clear_filters').on('click', function() {
    $('#from_date').val('');
    $('#to_date').val('');
    $('#payment_method').val('');
    $('#courier_category').val('');

    var params = {};
    var currentType = "{{ $type }}";
    if (currentType) params.type = currentType;

    dt_basic.ajax.url("{{ route('admin.vendorOrder') }}?" + $.param(params)).load();
  });
</script>
@endsection

<!-- Shipment Modal -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ship Your Package Now</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="idForm" method="POST">
                @csrf
                <input type="hidden" name="courier_id" id="courier_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="warehouse_id" class="form-label">Warehouse</label>
                            <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                                <option value="">Select Warehouse</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label">Weight (KG)</label>
                            <input type="number" name="weight" id="weight" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="length" class="form-label">Length (CM)</label>
                            <input type="number" name="length" id="length" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="breadth" class="form-label">Breadth (CM)</label>
                            <input type="number" name="breadth" id="breadth" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="height" class="form-label">Height (CM)</label>
                            <input type="number" name="height" id="height" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-disable">Update Order</button>
                </div>
            </form>
        </div>
    </div>
</div>
