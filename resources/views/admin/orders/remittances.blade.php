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
            <h5 class="card-title mb-0">{{ __('Remittances') }}</h5>
          </div>
          <div class="dt-action-buttons text-end">
              <div class="dt-buttons btn-group flex-wrap">
                  <div class="btn-group disabled">
                    <!-- <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                      <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
                      <span class="dt-down-arrow"></span>
                    </button> -->
                  </div>
              </div>
          </div>
      </div>

      <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
          <div class="head-label text-center">
              <div class="btn-group" role="group">
                  <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Print Label</a>
                  <a href="javascript:void(0)" class="btn btn-outline-dark invoice-print"><i class="fa fa-id-card" aria-hidden="true"></i>&nbsp; Print Invoice</a>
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
              <!-- <th></th> -->
              @if(Auth::user()->type ==0)
              <th>{{ __('REMITTANCE NUMBER') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }}</th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('Transaction Id') }}</th>
              <th>{{ __('Action') }}</th>
              @else
              <th>{{ __('REMITTANCE NUMBER') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Transaction Id') }}</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Image') }}</th>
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
                    <input class="form-control form-input" type="file" id="transactionSlipImage" name="transactionSlipImage" >
                </div>
            </div>
        </div>
        </div>
      </div>
      <div class="modal-footer" style="display: -webkit-inline-box; !important">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary btn-disable">Add Remittances</button>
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
var dt_basic;
var user_type = "{{Auth::user()->type}}"
$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');
  if(user_type == 0)
  {
    if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
        ajax: "{{ route('admin.remittances') }}",      
        deferRender: true,
        columns: [
          { data: 'order_id', name: 'id' },
          { data: 'created_date', name: 'created_date' },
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
          { data: 'bank_transaction_id', name: 'bank_transaction_id' },
          { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
            if(row.remittances_status == 'Pending')
            {
              return '<button type="button" onclick="showRemittancesModel('+row.id+')" class="btn btn-outline-primary btn-sm btn-disable">Add Remittances</button>';
            }
            else
            {
              var url = "{{asset('storage/remittances_img/:id')}}";
              url = url.replace(':id', row.transaction_image);
              return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>&nbsp;&nbsp;<a href="'+ url +'" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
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
  }
  else
  {
    if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
        ajax: "{{ route('admin.remittances') }}",      
        deferRender: true,
        columns: [
          { data: 'order_id', name: 'id' },
          { data: 'created_date', name: 'created_date' },
          { data: 'bank_transaction_id', name: 'bank_transaction_id' },
          { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
            if(row.remittances_status == 'Pending')
            {
              return '<button type="button" class="btn btn-outline-primary btn-sm btn-disable">Pending</button>';
            }
            else
            {
              var url = "{{asset('storage/remittances_img/:id')}}";
              url = url.replace(':id', row.transaction_image);
              return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>';
            }
            
          } },
          { data: 'grand_total', name: 'grand_total' },
          { data: 'payment_method', name: 'payment_method' },
          { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
            if(row.remittances_status == 'Pending')
            {
              return '';
            }
            else
            {
              var url = "{{asset('storage/remittances_img/:id')}}";
              url = url.replace(':id', row.transaction_image);
              return '<a href="'+ url +'" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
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
    }
  }
});

// show pop up
function showRemittancesModel($OrderId)
{
  $('#remittancesOrderId').val($OrderId);
  $('.remittancesModel').modal('toggle');
}

$("#idForm").submit(function(e) 
{
  e.preventDefault();
  $('.btn-disable').prop('disabled', true);
  var form = $(this);
  var formData = new FormData();

  let remittancesOrderId = $("input[name=remittancesOrderId]").val();
  let transactionId = $("input[name=transactionId]").val();
  let _token = $('meta[name="csrf-token"]').attr('content');
  var transactionSlipImage = $('#transactionSlipImage').prop('files')[0];
  formData.append('transactionSlipImage', transactionSlipImage);
  formData.append('remittancesOrderId', remittancesOrderId);
  formData.append('transactionId', transactionId);
  $.ajax({
      type: "POST",
      url: "{{ route('admin.addRemittances') }}",
      contentType: 'multipart/form-data',
      cache: false,
      contentType: false,
      processData: false,
      data: formData,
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