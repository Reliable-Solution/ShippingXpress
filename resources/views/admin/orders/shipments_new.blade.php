@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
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
          <h5 class="card-title mb-0">{{ __('Shipments') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            <div class="btn-group disabled">
              <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
                <span class="dt-down-arrow"></span>
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="card-datatable table-responsive">
        <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2" style="width: 1200px;">
          <div class="head-label text-center">
            <div class="btn-group" role="group">
              <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Print Label</a>
              {{-- <a href="javascript:void(0)" class="btn btn-outline-dark invoice-print"><i class="fa fa-id-card" aria-hidden="true"></i>&nbsp; Print Invoice</a> --}}
              <a href="javascript:void(0)" class="btn btn-outline-dark schedule-pickup"><i class="fa fa-truck" aria-hidden="true"></i>&nbsp; Schedule Pickup</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark cancel-order"><i class="fa fa-ban" aria-hidden="true"></i>&nbsp; Cancel</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark print-pick-list"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Print Pick List</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark delete-shipment"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Delete Shipment</a>
            </div>
          </div>
        </div>
        <div class="card-header border-bottom order-type dataTables_custom_header tab-1" style="width: 1300px;">
          <div class="head-label text-center">
            <div class="btn-group" role="group">
              <a href="{{ route('admin.shipments') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">All</a>
              <a href="{{ route('admin.shipments',['type' => 'book']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='book'?'btn-dark':'btn-outline-dark'}}">Booked ({{$nonShipCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}">Pending Pickup ({{$pendingPickupCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">In Transit ({{$inTransitCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}">Out For Delivery ({{$outForDeliveryCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$deliveredCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Cancelled ({{$cancelCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rto']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}">RTO ({{$rtoCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rtoInTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoInTransit'?'btn-dark':'btn-outline-dark'}}">RTO In Transit ({{$rtoInTransitCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rtoDelivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoDelivered'?'btn-dark':'btn-outline-dark'}}">RTO Delivered({{$rtoDeliveredCount}})</a>
            </div>
          </div>
        </div>
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);"></th>
              <!-- <th></th> -->
              <th>{{ __('Order') }}</th>
              <th>{{ __('AWB') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }}</th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Status') }}</th>
              {{-- <th>{{ __('Action') }}</th> --}}
            </tr>
          </thead>
        </table>
        <!-- </div> -->
      </div>
    </div>
  </div>
</div>

<!-- model -->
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
        <div class="modal-footer" style="display: -webkit-inline-box !important;">
          <div class="form-group float-left" style="margin-right:300px">
            <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shpping Rate">
          </div>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
        </div>
        <form>
    </div>
  </div>
</div>
<!-- model end -->
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
  var print_label_route = "{{ route('admin.labelPrintAll',['orderId']) }}";
  var print_invoice_route = "{{ route('admin.invoicePrintAll',['orderId']) }}";
  var print_pickup_list_route = "{{ route('admin.printPickList',['orderId']) }}";
  var cancel_multiple_order_route = "{{ route('admin.cancelMultipleOrder',['orderId']) }}";
  var dt_basic;
  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
        ajax: {
          url: "{{ route('admin.shipments',['type' => $type]) }}&@if(isset($_GET['awbno']))awbno={{ $_GET['awbno'] }}@endif",
          type: 'GET',
          data: function(d) {
            d.type = "{{ $type }}";
            d.awbno = "{{ isset($_GET['awbno']) ? $_GET['awbno'] : '' }}";
            d.search = d.search || {};
          }
        },
        serverSide: true,
        processing: true,
        deferRender: true,
        searchDelay: 500,
        columns: [{
            data: "",
            visible: true,
            searchable: false,
            sortable: false,
            render: function(data, type, row, meta) {
              return '<input type="checkbox" class="checkbox styled order-check-box" name="delete" id="' + row.id + '">';
            }
          },
          {
            data: 'order_id',
            name: 'order_id'
          },
          {
            data: 'awb_number',
            name: 'awb_number',
            render: function(data, type, row, meta) {
              if (!data || data <= 0) return '';
              var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
              return '<a href="' + url + '" target="_blank">' + data + '</a><br><span class="badge bg-danger">' + (row.courier_company || '') + '</span>';
            }
          },
          {
            data: 'vendor_order_no',
            name: 'vendor_order_no',
            render: function(data, type, row, meta) {
              if (!data || data <= 0) return '';
              var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
              return '<a href="' + url + '" target="_blank">' + data + '</a>';
            }
          },
          {
            data: 'created_date',
            name: 'created_date'
          },
          {
            data: 'grand_total',
            name: 'grand_total'
          },
          {
            data: 'payment_method',
            name: 'payment_method'
          },
          {
            data: 'billing_detail.first_name',
            name: 'billing_detail.first_name'
          },
          {
            data: 'billing_detail.phone',
            name: 'billing_detail.phone'
          },
          {
            data: 'weight',
            name: 'weight'
          },
          {
            data: 'products',
            name: 'products'
          },
          {
            data: 'Status',
            name: 'courier_status',
            render: function(data, type, row, meta) {
              var statuses = {
                0: '<button type="button" class="btn btn-outline-primary btn-sm">Shipment Create</button>',
                1: '<button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>',
                2: '<button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>',
                3: '<button type="button" class="btn btn-outline-success btn-sm">Ready for Shipment</button>',
                4: '<button type="button" class="btn btn-outline-secondary btn-sm">Pick Done</button>',
                5: '<button type="button" class="btn btn-outline-warning btn-sm">In Transit</button>',
                6: '<button type="button" class="btn btn-outline-dark btn-sm">Reached at Destination</button>',
                7: '<button type="button" class="btn btn-outline-primary btn-sm">Out for Delivery</button>',
                8: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">Delivered</button>'
                  : '<button type="button" class="btn btn-outline-success btn-sm">Delivered</button>',
                9: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO</button>'
                  : '<button type="button" class="btn btn-outline-warning btn-sm">RTO</button>',
                10: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                  : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                11: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                  : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                12: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                  : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                13: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                  ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO Delivered</button>'
                  : '<button type="button" class="btn btn-outline-warning btn-sm">RTO Delivered</button>'
              };
              return statuses[row.courier_status] || '<button type="button" class="btn btn-outline-secondary btn-sm">Unknown</button>';
            }
          },
          {
            data: 'action',
            visible: false,
            name: 'order_id',
            render: function(data, type, row, meta) {
              var url = "{{ route('admin.orders.show', ':id') }}".replace(':id', row.id);
              switch (row.courier_status) {
                case 0:
                  return '<button type="button" onclick="myAjax(' + data + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + data + '">Ship</button>';
                case 1:
                  if (row.courier_company === 'xpressbee') {
                    return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' + data + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + data + '">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment(' + data + ')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="' + data + '">Pickup Shipment</button>';
                  } else if (row.courier_company === 'delhivery') {
                    return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' + data + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + data + '">Cancel</button>';
                  }
                  break;
                case 2:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
                case 3:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                case 4:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                case 5:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                case 6:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                case 7:
                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                case 8:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment(' + data + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="' + data + '">RTO</button>&nbsp;&nbsp;<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
                case 9:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order Created</button>';
                case 10:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                case 11:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                case 12:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                case 13:
                  return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                default:
                  return '';
              }
            }
          }
        ],
        displayLength: 50,
        lengthMenu: [50, 75, 100, 250],
        order: [
          [4, 'desc']
        ], // Sort by created_date by default
        language: {
          search: "",
          searchPlaceholder: "Search...",
          lengthMenu: "_MENU_",
          info: "Showing _START_ to _END_ of _TOTAL_ entries",
          infoEmpty: "Showing 0 to 0 of 0 entries",
          infoFiltered: "(filtered from _MAX_ total entries)"
        }
      });
    }
  });


  // ajax call for courier api call

  // show pop up
  function myAjax($OrderId) {

    $('.btn-disable').prop('disabled', true);
    $.ajax({
      type: "GET",
      url: "{{ route('admin.token_generate') }}",
      data: {
        id: $OrderId,
        type: 'web'
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          $('.shipmentmodel').modal('toggle');
          $('.array-append').empty();
          $('.array-append').append(result.data.html);
          $('#shippingrate').val(result.shipping_charges);
        } else {
          alert(result.message);
        }

        $('.loader-main').hide();
      },
      error: function(result) {
        $('.btn-disable').prop('disabled', false);
        alert('error');
        $('.loader-main').hide();
      }
    });
  }

  // order create
  $("#idForm").submit(function(e) {

    e.preventDefault(); // avoid to execute the actual submit of the form.
    $('.btn-disable').prop('disabled', true);
    var form = $(this);

    $.ajax({
      type: "POST",
      url: "{{ route('admin.shipment_create') }}",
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

  // rto order
  function rtoShipment($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.rto_shipment') }}",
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

  $(document).on('click', '.schedule-pickup', function() {
    var newArray = [];
    $(".order-check-box:checked").each(function() {
      newArray.push($(this).attr('id'));
    });

    $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment_selected',['orderId']) }}=" + newArray,
      // data: { 
      //     id: newArray,
      // },     
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);

        if (result.message != "")
          alert("Delivery Pickup API Message = " + result.message);
        if (result.message1 != "")
          alert("Xpressbee Pickup API Message = " + result.message1);

        if (result.status || result.status1)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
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
        if (result.message != "")
          alert("Delivery Pickup API Message = " + result.message);
        if (result.message1 != "")
          alert("Xpressbee Pickup API Message = " + result.message1);

        if (result.status || result.status1)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  });

  // delete courier
  // sjr add new function for delete courier 05-11-2023
  $(document).on('click', '.delete-shipment', function() {
    if (confirm("Are you sure?")) {
      var newArray = [];
      $(".order-check-box:checked").each(function() {
        newArray.push($(this).attr('id'));
      });

      $('.deleteOrder').prop('disabled', true);
      $.ajax({
        type: "GET",
        url: "{{ route('admin.deleteMultipleOrder') }}",
        data: {
          id: newArray,
        },
        dataType: "json",
        beforeSend: function() {
          $('.deleteOrder').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.deleteOrder').prop('disabled', false);
          if (result == 1) {
            alert("Data Delete Successfully.");
            location.reload();
          } else {
            alert("Data Not Deleted,Please Try Again.");
          }

          $('.loader-main').hide();
        },
        error: function(result) {
          $('.deleteOrder').prop('disabled', false);
          alert('error');
          $('.loader-main').hide();
        }
      });
    }
  });
  // sjr end
</script>
@endsection