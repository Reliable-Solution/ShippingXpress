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

      <!-- sjr add 01 apr 2023 -->
      <div class="card-header border-bottom order-type dataTables_custom_header tab-1">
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

      <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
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
      <!-- sjr end -->

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);" ></th>
              <!-- <th></th> -->
              <th>{{ __('Order') }}</th>
              <th>{{ __('AWB') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }}</th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('Action') }}</th>
            </tr>
          </thead>
        </table>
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
      <div class="modal-footer" style="display: -webkit-inline-box; !important">
        <div class="form-group float-left" style="margin-right:300px">
          <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shpping Rate" style="">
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
      ajax: "{{ route('admin.shipments',['type' => $type]) }}&@if(isset($_GET['awbno']))awbno={{ $_GET['awbno'] }}@endif",
      deferRender: true,
      columns: [
        {
            data: "",
            visible: true,
            searchable:false,
            sortable: false,
            render: function (data, type, row, meta){
                var button = '';
                button = '<input type="checkbox" class="checkbox styled order-check-box"  name="delete"  id="'+row.id+'">';
                return button;
            }
        },
        // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);
          return '<a href="'+ url +'">' + data + '</a>';
        } },
        { data: 'awb_number', name: 'awb_number', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.track_order', 'awbno=:id') }}";
          url = url.replace(':id', row.awb_number);
          if(data==null)
            data="";
          return '<a href="'+ url +'" target="_blank">' + data + '</a><br><span class="badge bg-danger">'+row.courier_company+'</span>';
        } },
        { data: 'vendor_order_no', name: 'vendor_order_no', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.track_order', 'awbno=:id') }}";
          url = url.replace(':id', row.vendor_order_no);
          if(row.vendor_order_no !=null && row.vendor_order_no > 0)
            return '<a href="'+ url +'" target="_blank">' + row.vendor_order_no + '</a>';
          else
            return '';
        } },
        { data: 'created_date', name: 'created_date' },
        {
          data: 'products',
          name: 'products',
          render: {
            _: '[, ].name_qty',
            sb:'[].name_qty'
          },
          // "render": function (data) {
          //     return data;
          // },
          searchBuilderType: 'array'
        },
        { data: 'grand_total', name: 'grand_total' },
        { data: 'payment_method', name: 'payment_method' },
        { data: 'billing_detail.first_name', name: 'billing_detail.first_name' },
        { data: 'billing_detail.phone', name: 'billing_detail.phone' },
        { data: 'weight', name: 'weight', "render": function ( data, type, row, meta ) {
          var value = parseInt(data);
          value = value / 1000; // Convert grams to kg
          value = roundToTwo(value);
          return value + ' Kg';
        } },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
          // return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm" data-order-id="'+data+'" data-bs-toggle="modal" data-bs-target=".shipmentmodel">Ship</button>';
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);
          if(row.courier_status == 0)
          {
            return '<button type="button" onclick="myAjax('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Ship</button>';
          }
          else if(row.courier_status == 1 && row.courier_company == 'xpressbee')
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'+data+'">pickup Shipment</button>';
          }
          else if(row.courier_status == 1 && row.courier_company == 'delhivery')
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>&nbsp;&nbsp;';
          }
          else if(row.courier_status == 2)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
          }
          else if(row.courier_status == 3)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
          }
          else if(row.courier_status == 4)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
          }
          else if(row.courier_status == 5)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
          }
          else if(row.courier_status == 6)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
          }
          else if(row.courier_status == 7)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
          }
          else if(row.courier_status == 8)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="'+data+'">RTO</button>&nbsp;&nbsp;<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>';
          }
          else if(row.courier_status == 9)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
          }
          else if(row.courier_status == 10)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
          }
          else if(row.courier_status == 11)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
          }
          else if(row.courier_status == 12)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
          }
          else if(row.courier_status == 13)
          {
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
          }
          else
          {
              return '';
          }
        } },
      ],
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],
    });
    // $('div.head-label').html('<h5 class="card-title mb-0">{{ __("Orders") }}</h5>');
  }
});


// ajax call for courier api call

// show pop up
function myAjax($OrderId)
{

    $('.btn-disable').prop('disabled', true);
    $.ajax({
        type: "GET",
        url: "{{ route('admin.token_generate') }}",
        data: {
            id: $OrderId,
            type:'web'
        },
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.btn-disable').prop('disabled', false);
          if(result.status)
          {
            $('.shipmentmodel').modal('toggle');
            $('.array-append').empty();
            $('.array-append').append(result.data.html);
            $('#shippingrate').val(result.shipping_charges);
          }
          else
          {
            toastr.error(result.message || 'Operation failed');
          }

          $('.loader-main').hide();
        },
        error: function(result) {
          $('.btn-disable').prop('disabled', false);
            toastr.error(result.responseJSON?.message || 'Error occurred');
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
      beforeSend: function () {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
      },
      success: function(result)
      {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if(result.status) {
          toastr.success(result.message || 'Shipment created successfully');
          setTimeout(function() { location.reload(); }, 1000);
        } else {
          toastr.error(result.message || 'Failed to create shipment');
        }
      },
      error: function(result)
      {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        toastr.error(result.responseJSON?.message || result.message || 'Error creating shipment');
      }
  });

});

//order cancel
function cancelOrder($OrderId)
{
    $.ajax({
        type: "GET",
        url: "{{ route('admin.cancel_order') }}",
        data: {
            id: $OrderId,
        },
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if(result.status) {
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

// pickupShipment
function pickupShipment($OrderId)
{
    $.ajax({
        type: "GET",
        url: "{{ route('admin.pickup_shipment') }}",
        data: {
            id: $OrderId,
        },
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if(result.status) {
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

// rto order
function rtoShipment($OrderId)
{
    $.ajax({
        type: "GET",
        url: "{{ route('admin.rto_shipment') }}",
        data: {
            id: $OrderId,
        },
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if(result.status) {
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

$(document).on('click', '.schedule-pickup', function ()
{
    var newArray=[];
    $(".order-check-box:checked").each(function(){
        newArray.push($(this).attr('id'));
    });

    $.ajax({
        type: "GET",
        url: "{{ route('admin.pickup_shipment_selected',['orderId']) }}="+newArray,
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);

          if(result.message) {
            result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
          }
          if(result.message1) {
            result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
          }

          if(result.status || result.status1) {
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

$(document).on('click', '.cancel-order', function ()
{
    var newArray=[];
    $(".order-check-box:checked").each(function(){
        newArray.push($(this).attr('id'));
    });

    $.ajax({
        type: "GET",
        url: "{{ route('admin.cancelMultipleOrder',['orderId']) }}="+newArray,
        dataType: "json",
        beforeSend: function () {
            $('.btn-disable').prop('disabled', true);
            $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if(result.message) {
            result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
          }
          if(result.message1) {
            result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
          }

          if(result.status || result.status1) {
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

// delete courier
$(document).on('click', '.delete-shipment', function ()
{
  Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed)
    {
      var newArray=[];
      $(".order-check-box:checked").each(function(){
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
          beforeSend: function () {
              $('.deleteOrder').prop('disabled', true);
              $('.loader-main').show();
          },
          success: function(result) {
            $('.deleteOrder').prop('disabled', false);
            if(result == 1)
            {
              toastr.success("Data Deleted Successfully.");
              setTimeout(function() { location.reload(); }, 1000);
            }
            else
            {
              toastr.error("Data Not Deleted, Please Try Again.");
            }

            $('.loader-main').hide();
          },
          error: function(result) {
            $('.deleteOrder').prop('disabled', false);
            toastr.error("Something went wrong, Please Try Again.");
            $('.loader-main').hide();
          }
      });
    }
  });
});
// sjr end
</script>
@endsection
