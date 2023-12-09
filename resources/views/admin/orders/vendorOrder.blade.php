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
            <h5 class="card-title mb-0">{{ __('Vendor Orders') }}</h5>
          </div>
          <div class="dt-action-buttons text-end">
              <div class="dt-buttons btn-group flex-wrap">
                    <!-- <button class="btn btn-secondary create-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                      <span><i class="bx bx-plus me-1"></i> <span class="d-none d-lg-inline-block" onclick="deliveryPickupShipmentOrder()">Delivery Shipment Pickup Request</span></span>
                    </button> -->
                  &nbsp;&nbsp;
                  <!-- <div class="btn-group disabled">
                    <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                      <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
                      <span class="dt-down-arrow"></span>
                    </button>
                  </div> -->
                  {{-- <button class="btn btn-secondary create-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                    <span><i class="bx bx-plus me-1"></i> <span class="d-none d-lg-inline-block">Add New Order</span></span>
                  </button> --}}
                  <!-- <div class="dropdown">
                    <a href="javascript:;" class="btn btn-primary create-new dropdown-toggle" role="button" tabindex="0" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">{{ __('Create Order') }}</a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                      <li><a href="{{ route('admin.orders.create',['ordertype' => 'Forward']) }}" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;{{ __('Create Forward Order') }}</a></li>
                      <li><a href="{{ route('admin.orders.create',['ordertype' => 'Reverse']) }}" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;{{ __('Create Reverse Order') }}</a></li>
                      <li><a href="{{ route('admin.orders.create',['ordertype' => 'QCReverse']) }}" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;{{ __('Create Reverse QC Order') }}</a></li>
                      {{-- <li><a href="orders/reverse_qc_create" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;Create Reverse QC Order</a></li> --}}
                    </div>
                  </div> -->
              </div>
          </div>
      </div>

      <!-- sjr add 01 apr 2023 -->
      <div class="card-header border-bottom order-type dataTables_custom_header">
          <div class="head-label text-center">
              <div class="btn-group" role="group">
                  <a href="{{ route('admin.vendorOrder') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">All Orders ({{$allCount}})</a>
                  <a href="{{ route('admin.vendorOrder',['type' => 'not-ship']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='not-ship'?'btn-dark':'btn-outline-dark'}}">Not Shipped ({{$nonShipCount}})</a>
                  <a href="{{ route('admin.vendorOrder',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Cancelled ({{$cancelCount}})</a>                  
              </div>
          </div>
      </div>      
      <!-- sjr end -->

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('Order') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Payment') }}</th>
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
      </form>
    </div>
  </div>
</div>
<!-- model end -->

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
      ajax: "{{ route('admin.vendorOrder',['type' => $type]) }}",      
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);
          return '<a href="'+ url +'">' + data + '</a>';
        } },
        { data: 'vendor_order_no', name: 'vendor_order_no', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.track_order', 'awbno=:id') }}";
          url = url.replace(':id', row.vendor_order_no);
          if(row.vendor_order_no !=null && row.vendor_order_no >0)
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
        {
          data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {       
          var url = row.label;
          var NewUrl = "{{ route('admin.labelPrint', 'orderId=:id') }}";
          NewUrl = NewUrl.replace(':id', row.id);
          // url = url.replace(':id', row.id);
            if(row.courier_status >= 1 && row.courier_company =='xpressbee'){
              return '<a href="'+ url +'" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i></a>';
            }
            else if(row.courier_status >= 1 && row.courier_company =='delhivery'){
              return '<a href="'+ NewUrl +'" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i></a>';
            }
            else
            {
              return '';
            }
          }
        },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {     
          // return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm" data-order-id="'+data+'" data-bs-toggle="modal" data-bs-target=".shipmentmodel">Ship</button>';
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);

          var deleteOption = '&nbsp;&nbsp;<a href="javascript:void" class="deleteOrder" onclick="deleteOrder('+row.id+')" style="color: red !important;"><i class="fa fa-trash" aria-hidden="true"></i></a>';

          if(row.courier_status == 0)
          {
            // return '<button type="button" onclick="myAjax('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Ship</button>';
            return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Ship</button>'+deleteOption;
          }
          else if(row.courier_status == 1 && row.courier_company == 'xpressbee')
          {
            // return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'+data+'">pickup Shipment</button>';
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'+data+'">pickup Shipment</button>'+deleteOption;
          }
          else if(row.courier_status == 1 && row.courier_company == 'delhivery')
          {
            // return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('+data+')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>';
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'+data+'">Cancel</button>'+deleteOption;
          }
          else if(row.courier_status == 2)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-danger shipnowbtn btn-sm btn-disable">Order Cancelled</button>'+deleteOption;
          }
          else if(row.courier_status == 3)
          {
            return '<a href="'+ url +'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>'+deleteOption;
          }
          else
          {
              return deleteOption;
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

// sjr add new function for delete courier 05-11-2023
function deleteOrder($OrderId)
{
  if (confirm("Are you sure?")) 
  {
    $('.deleteOrder').prop('disabled', true);
    $.ajax({
        type: "GET",
        url: "{{ route('admin.deleteOrder') }}",
        data: { 
            id: $OrderId,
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
            alert("Data Delete Successfully.");
            dt_basic.ajax.reload();
          }
          else
          {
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
}
// sjr end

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

// delivery pickup request found
function deliveryPickupShipmentOrder()
{
    $.ajax({
        type: "GET",
        url: "{{ route('admin.deliveryShipmentCount') }}",   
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
          {
            $('.pickupshipmentmodel').modal('toggle');
            $('#pickupcount').val(result.data.count);
            $('#pickupcount').attr("max",result.data.count);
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
</script>
@endsection