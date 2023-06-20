@extends('layouts/contentNavbarLayout')

@section('title', __('Reports'))

@section('vendor-style')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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
            <h5 class="card-title mb-0">{{ __('Reports') }}</h5>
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
      <div class="card-header border-bottom order-type dataTables_custom_header">
          <div class="head-label text-center">
              <div class="btn-group" role="group">
                  <a href="{{ route('admin.report',['type' => 'daily_summary']) }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">Daily Summary</a>
                  <!-- <a href="{{ route('admin.shipments',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}">Pending Pickup ({{$pendingPickupCount}})</a>
                  <a href="{{ route('admin.shipments',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">In Transit ({{$inTransitCount}})</a>
                  <a href="{{ route('admin.shipments',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}">Out For Delivery ({{$outForDeliveryCount}})</a>
                  <a href="{{ route('admin.shipments',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$deliveredCount}})</a>
                  <a href="#" class="btn {{ isset($_GET['type']) && $_GET['type']=='calcel'?'btn-dark':'btn-outline-dark'}}">More <i class="fa fa-sort-desc" aria-hidden="true" style="align-self: start;"></i></a> -->
              </div>
          </div>
      </div>   
      <!-- sjr end -->

      <div class="card-header border-bottom order-type dataTables_custom_header">
          <div class="row col-12 text-center">
            <form method="get" action="https://ship.nimbuspost.com/reports/v/daily_summary">
                <div class="row m-b-10" id="filter_row">
                    <div class="col-sm-12">
                        <div class="row m-b-10">
                            <div class="col-sm-3">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <label for="email">Date Range:</label>
                                        <input type="text" id="reportrange" autocomplete="off" data-start-date="2023-05-21" data-end-date="2023-06-20" class="form-control date-range-picker col-sm-12">
                                        <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="2023-05-21" placeholder="from">
                                        <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="2023-06-20" placeholder="to">
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-2">
                                <label for="email">Method:</label>
                                <select name="filter[pay_method]" class="form-control">
                                    <option selected="" value="">All</option>
                                    <option value="cod">COD</option>
                                    <option value="prepaid">Prepaid</option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <label for="email">Courier:</label>
                                <select name="filter[courier_id]" class="form-control">
                                    <option value="">All</option>
                                </select>
                            </div>
                            <div class="col-sm-2" style="margin-top:27px;">
                                <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                <a href="#" class="btn btn-sm btn-primary">Clear</a>
                            </div>

                        </div>
                    </div>



                </div>
            </form>
          </div>
      </div>

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('Booked') }}</th>
              <th>{{ __('Pending Pickup') }}</th>
              <th>{{ __('In Transit') }}</th>
              <th>{{ __('Out For Delivery') }}</th>
              <th>{{ __('Delivered') }}</th>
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
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>

$(function() {

var start = moment().subtract(29, 'days');
var end = moment();

function cb(start, end) {      
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));

    $('#startDate').val(start.format('YYYY-MM-DD'));
    $('#endDate').val(end.format('YYYY-MM-DD'));
}

$('#reportrange').daterangepicker({
    startDate: start,
    endDate: end,
    "showDropdowns": true,
    ranges: {
       'Today': [moment(), moment()],
       'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
       'Last 30 Days': [moment().subtract(29, 'days'), moment()],
       'This Month': [moment().startOf('month'), moment().endOf('month')],
       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
}, cb);

cb(start, end);

});

$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
    var dt_basic = dt_basic_table.DataTable({
      ajax: "{{ route('admin.shipments',['type' => $type]) }}",      
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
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
          return '<a href="'+ url +'" target="_blank">' + data + '</a>';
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
          else if(row.courier_status == 1)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'+data+'">pickup Shipment</button>';
          }
          else if(row.courier_status == 2)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
          }
          else if(row.courier_status == 3 || row.courier_status == 4 ||row.courier_status == 5 || row.courier_status == 6)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
          }
          else if(row.courier_status == 7)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
          }
          else if(row.courier_status == 8)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>';
          }
          else
          {
              return '';
          }
        } },
      ],      
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],      
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function(row) {
              var data = row.data();
              return 'Details of ' + data['full_name'];
            }
          }),
          type: 'column',
          renderer: function(api, rowIdx, columns) {
            var data = $.map(columns, function(col, i) {
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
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
      beforeSend: function () {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
      },
      success: function(result)
      {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);
        
        if(result.status)
          location.reload();
      },
      error: function(result) 
      {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);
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
          alert(result.message);

          if(result.status)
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
          alert(result.message);

          if(result.status)
            location.reload();
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          alert('error');
        }
    });
}

</script>
@endsection