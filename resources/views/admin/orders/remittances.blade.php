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
<style>
  .dt-buttons {
    display: block !important;
  }

  .select2-selection--single {
    height: 38px !important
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
      <div class="card-header border-bottom dataTables_custom_header" style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 10px; @media (max-width: 767px) { flex-direction: column; align-items: stretch; }">
        <div class="head-label text-center" style="flex: 1 0 auto; @media (max-width: 767px) { order: 1; width: 100%; }">
          <h5 class="card-title mb-0 me-2" style="float: inline-start;">{{ __(' Remittances') }}</h5>
        </div>
        @if(auth()->user()->type == 0)
        <div class="vendor-dropdown" style="flex: 1 0 auto; min-width: 150px; @media (max-width: 767px) { order: 2; width: 100%; }">
          <select class="form-select js-example-basic-single" id="vendorSelect" name="vendorSelect" onchange="filterByVendor(this.value)" style="width: 100%; @media (max-width: 767px) { flex-grow: 1; }">
            <option value="">{{ __('Select Vendor') }}</option>
            @foreach($allVendorData as $vendor)
            <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
            @endforeach
          </select>
        </div>
        <a href="{{ route('admin.remittances.import.show') }}" class="btn btn-primary" style="flex: 0 0 auto; @media (max-width: 767px) { order: 3; align-self: flex-end; }">
          <i class="bx bx-import me-1"></i> Import Shipments
        </a>
        @endif
        {{-- <script>
          function filterByVendor(vendorId) {
            if (vendorId) {
              window.location.href = "{{ route('admin.remittances') }}?vendor_id=" + vendorId;
            } else {
              window.location.href = "{{ route('admin.remittances') }}";
            }
          }
        </script> --}}
        <script>
          function filterByVendor(vendorId) {
            const url = new URL(window.location.href);
            const params = new URLSearchParams(url.search);

            if (vendorId) {
              params.set('vendor_id', vendorId);
            } else {
              params.delete('vendor_id');
            }

            url.search = params.toString();
            window.location.href = url.toString();
          }
        </script>
        <div class="dt-action-buttons text-end" style="flex: 1 0 auto; @media (max-width: 767px) { order: 4; width: 100%; text-align: right; }">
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

      <!--  -->
      <div class="card-header border-bottom row remittances_row">
        <div class="head-label text-center">
          <!--  -->
          <div class="row m-b-20">
            <div class="col-sm-2 text-center remittances_col">
              <a href="{{ route('admin.remittances')}}">
                <h5>Remitted Till Date</h5>
                <h5><b>₹</b>{{ isset($RemittedTillDate[0]->RemittedTillDate)?$RemittedTillDate[0]->RemittedTillDate:0; }}</h5>
              </a>
            </div>
            <div class="col-sm-2 text-center remittances_col">
              <h5>Last Remittance</h5>
              <h5><b>₹</b>{{ isset($LastRemittance[0]->LastRemittance)?$LastRemittance[0]->LastRemittance:0; }}</h5>
            </div>
            <div class="col-sm-3 text-center remittances_col">
              <a href="{{ route('admin.remittances',['remittance_type' => 'today'])}}">
                <h5>Today Expected Remittance</h5>
                <h5><b>₹</b>{{ isset($TodayExpectedRemittance[0]->TodayExpectedRemittance)?$TodayExpectedRemittance[0]->TodayExpectedRemittance:0; }}</h5>
              </a>
            </div>
            {{-- <div class="col-sm-3 text-center remittances_col">
              <h5>Next Remittance<small>(Expected - {{ \Carbon\Carbon::now()->addMonth()->format('F') }})</small></h5>
              <h5><b>₹</b>{{ isset($NextRemittance[0]->NextRemittance)?$NextRemittance[0]->NextRemittance:0; }}</h5>
            </div> --}}
            <div class="col-sm-2 text-center">
              <h5>Total Remittance Due</h5>
              <h5><b>₹</b>{{ isset($RemittedPendingTill[0]->RemittedPendingTill)?$RemittedPendingTill[0]->RemittedPendingTill:0; }}</h5>
            </div>
          </div>
          <!--  -->
        </div>
      </div>
      <!--  -->
      <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
        <div class="head-label text-center">
          <div class="btn-group" role="group">
            <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
            <a href="javascript:void(0)" type="button" onclick="showRemittancesModelAll()" class="btn btn-outline-dark btn-sm btn-disable" class=" label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Add Multiple Remittances</a>
            <a href="javascript:void(0)" type="button" onclick="todayExpectedRemittance()" class="btn btn-outline-dark btn-sm btn-disable" class=" label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Today Expected Remittance</a>
          </div>
        </div>
      </div>
      <!-- Place this just above <div class="card-datatable table-responsive" ... -->
      {{-- <div style="display: flex; justify-content: flex-end; align-items: center; margin: 10px 0;">
        <span id="selectedTotal" style="color:#0d6efd; font-size:1.1em; font-weight:bold; background: #f8f9fa; padding: 8px 18px; border-radius: 6px; border: 1px solid #e3e6ea;"></span>
      </div> --}}
      <!-- sjr end -->
      <div class="card-datatable table-responsive" style="padding: 13px;">
        <table class="datatables-basic table table-bordered admin-table border-top">
          <thead class="table-header">
            <tr>
              @if(Auth::user()->type ==0)
              <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);"></th>
              <th>{{ __('REMITTANCE NUMBER') }}</th>
              <th>{{ __('Vendor Name') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Shipping Charge') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              {{-- <th>{{ __('Phone') }}</th>
              <th>{{ __('Weight') }}</th> --}}
              <th>{{ __('Transaction Id') }}</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Action') }}</th>
              @else
              <th>{{ __('REMITTANCE NUMBER') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('RTO Amount') }}</th>
              <th>{{ __('Shipping Charge') }}</th>
              {{-- <th>{{ __('Method') }}</th> --}}
              {{-- <th>{{ __('Transaction Id') }}</th> --}}
              {{-- <th>{{ __('Image') }}</th> --}}
              <th>{{ __('Action') }}</th>
              @endif
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Show total selected amount -->
<div id="selectedTotal" style="margin-top:10px;font-weight:bold;font-size:1.1em;"></div>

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
        <input type="hidden" name="next_remittance" id="next_remittance" value="{{$remittance_type}}">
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
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    $('.js-example-basic-single').select2();
  });
  var dt_basic;
  var user_type = "{{Auth::user()->type}}"
  // $(function() {
  //   'use strict';

  //   var dt_basic_table = $('.datatables-basic');
  //   if (user_type == 0) {
  //     if (dt_basic_table.length) {
  //       dt_basic = dt_basic_table.DataTable({
  //         dom: 'Bfrtip',
  //         buttons: [
  //           'excel', 'pageLength'
  //         ],
  //         ajax: "{{ route('admin.remittances') }}?remittance_type={{ $remittance_type }}&vendor_id={{ request('vendor_id') }}",
  //         deferRender: true,
  //         columns: [{
  //             data: "",
  //             visible: true,
  //             searchable: false,
  //             sortable: false,
  //             render: function(data, type, row, meta) {
  //               var button = '';
  //               if (row.remittances_status == 'Pending') {
  //                 button = '<input type="checkbox" class="checkbox styled order-check-box"  name="delete"  id="' + row.id + '">';
  //               } else {
  //                 button = 'Done';
  //               }
  //               return button;
  //             }
  //           },
  //           {
  //             data: 'order_id',
  //             name: 'id'
  //           },
  //           {
  //             data: 'vendor_order_no',
  //             name: 'vendor_order_no',
  //             "render": function(data, type, row, meta) {
  //               var url = "{{ route('admin.track_order', 'awbno=:id') }}";
  //               url = url.replace(':id', row.vendor_order_no);
  //               if (row.vendor_order_no != null && row.vendor_order_no > 0)
  //                 return '<a href="' + url + '" target="_blank">' + row.vendor_order_no + '</a>';
  //               else
  //                 return '';
  //             }
  //           },
  //           {
  //             data: 'created_date',
  //             name: 'created_date'
  //           },
  //           {
  //             data: 'grand_total',
  //             name: 'grand_total'
  //           },
  //           {
  //             data: 'payment_method',
  //             name: 'payment_method'
  //           },
  //           {
  //             data: 'billing_detail.first_name',
  //             name: 'billing_detail.first_name'
  //           },
  //           {
  //             data: 'billing_detail.phone',
  //             name: 'billing_detail.phone'
  //           },
  //           {
  //             data: 'weight',
  //             name: 'weight',
  //             "render": function(data, type, row, meta) {
  //               var value = parseInt(data);
  //               value = value / 1000; // Convert grams to kg
  //               value = roundToTwo(value);
  //               return value + ' Kg';
  //             }
  //           },
  //           {
  //             data: 'bank_transaction_id',
  //             name: 'bank_transaction_id'
  //           },
  //           {
  //             data: 'order_id',
  //             name: 'order_id',
  //             "render": function(data, type, row, meta) {
  //               if (row.remittances_status == 'Pending') {
  //                 return '<button type="button" onclick="showRemittancesModel(' + row.id + ')" class="btn btn-outline-primary btn-sm btn-disable">Add Remittances</button>';
  //               } else {
  //                 var url = "{{asset('storage/remittances_img/:id')}}";
  //                 url = url.replace(':id', row.transaction_image);
  //                 return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>&nbsp;&nbsp;<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
  //               }

  //             }
  //           },
  //         ],
  //         displayLength: 50,
  //         lengthMenu: [50, 100, 250, 500, 1000],
  //         scrollX: true,
  //         // responsive: {
  //         //   details: {
  //         //     display: $.fn.dataTable.Responsive.display.modal({
  //         //       header: function(row) {
  //         //         var data = row.data();
  //         //         return 'Details of ' + data['full_name'];
  //         //       }
  //         //     }),
  //         //     type: 'column',
  //         //     renderer: function(api, rowIdx, columns) {
  //         //       var data = $.map(columns, function(col, i) {
  //         //         return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
  //         //           ? '<tr data-dt-row="' +
  //         //               col.rowIndex +
  //         //               '" data-dt-column="' +
  //         //               col.columnIndex +
  //         //               '">' +
  //         //               '<td>' +
  //         //               col.title +
  //         //               ':' +
  //         //               '</td> ' +
  //         //               '<td>' +
  //         //               col.data +
  //         //               '</td>' +
  //         //               '</tr>'
  //         //           : '';
  //         //       }).join('');

  //         //       return data ? $('<table class="table"/><tbody />').append(data) : false;
  //         //     }
  //         //   }
  //         // }
  //       });
  //       // $('div.head-label').html('<h5 class="card-title mb-0">{{ __("Orders") }}</h5>');
  //     }
  //   } else {
  //     if (dt_basic_table.length) {
  //       dt_basic = dt_basic_table.DataTable({
  //         dom: 'Bfrtip',
  //         buttons: [
  //           'excel', 'pageLength'
  //         ],
  //         ajax: "{{ route('admin.remittances') }}",
  //         deferRender: true,
  //         columns: [{
  //             data: 'order_id',
  //             name: 'id'
  //           },
  //           {
  //             data: 'vendor_order_no',
  //             name: 'vendor_order_no',
  //             "render": function(data, type, row, meta) {
  //               var url = "{{ route('admin.track_order', 'awbno=:id') }}";
  //               url = url.replace(':id', row.vendor_order_no);
  //               if (row.vendor_order_no != null && row.vendor_order_no > 0)
  //                 return '<a href="' + url + '" target="_blank">' + row.vendor_order_no + '</a>';
  //               else
  //                 return '';
  //             }
  //           },
  //           {
  //             data: 'created_date',
  //             name: 'created_date'
  //           },
  //           {
  //             data: 'bank_transaction_id',
  //             name: 'bank_transaction_id'
  //           },
  //           {
  //             data: 'order_id',
  //             name: 'order_id',
  //             "render": function(data, type, row, meta) {
  //               if (row.remittances_status == 'Pending') {
  //                 return '<button type="button" class="btn btn-outline-primary btn-sm btn-disable">Pending</button>';
  //               } else {
  //                 var url = "{{asset('storage/remittances_img/:id')}}";
  //                 url = url.replace(':id', row.transaction_image);
  //                 return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>';
  //               }

  //             }
  //           },
  //           {
  //             data: 'grand_total',
  //             name: 'grand_total'
  //           },
  //           {
  //             data: 'payment_method',
  //             name: 'payment_method'
  //           },
  //           {
  //             data: 'order_id',
  //             name: 'order_id',
  //             "render": function(data, type, row, meta) {
  //               if (row.remittances_status == 'Pending') {
  //                 return '';
  //               } else {
  //                 var url = "{{asset('storage/remittances_img/:id')}}";
  //                 url = url.replace(':id', row.transaction_image);
  //                 return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
  //               }

  //             }
  //           },
  //         ],
  //         displayLength: 50,
  //         lengthMenu: [50, 100, 250, 500, 1000],

  //         responsive: {
  //           details: {
  //             display: $.fn.dataTable.Responsive.display.modal({
  //               header: function(row) {
  //                 var data = row.data();
  //                 return 'Details of ' + data['full_name'];
  //               }
  //             }),
  //             type: 'column',
  //             renderer: function(api, rowIdx, columns) {
  //               var data = $.map(columns, function(col, i) {
  //                 return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
  //                   ?
  //                   '<tr data-dt-row="' +
  //                   col.rowIndex +
  //                   '" data-dt-column="' +
  //                   col.columnIndex +
  //                   '">' +
  //                   '<td>' +
  //                   col.title +
  //                   ':' +
  //                   '</td> ' +
  //                   '<td>' +
  //                   col.data +
  //                   '</td>' +
  //                   '</tr>' :
  //                   '';
  //               }).join('');

  //               return data ? $('<table class="table"/><tbody />').append(data) : false;
  //             }
  //           }
  //         }
  //       });
  //     }
  //   }
  // });
  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (user_type == 0) {
      if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
          dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          ajax: "{{ route('admin.remittances') }}?remittance_type={{ $remittance_type }}&vendor_id={{ request('vendor_id') }}",
          deferRender: true,
          columns: [{
              data: "",
              visible: true,
              searchable: false,
              sortable: false,
              render: function(data, type, row, meta) {
                if (row.courier.remittances_status == 'Pending') {
                  return '<input type="checkbox" class="checkbox styled order-check-box" name="delete" id="' + row.courier.id + '">';
                } else {
                  return 'Done';
                }
              }
            },
            {
              data: 'courier.order_id',
              name: 'courier.order_id'
            },
            {
              data: 'courier.vendor.name',
              name: 'courier.vendor.name',
              render: function(data, type, row, meta) {
                return (row.courier && row.courier.vendor && row.courier.vendor.name) ? row.courier.vendor.name : 'N/A';
              }
            },
            {
              data: 'courier.vendor_order_no',
              name: 'courier.vendor_order_no',
              render: function(data, type, row, meta) {
                if (row.courier && row.courier.vendor_order_no != null && row.courier.vendor_order_no > 0) {
                  var url = "{{ route('admin.track_order', 'awbno=:id') }}";
                  url = url.replace(':id', row.courier.vendor_order_no);
                  return '<a href="' + url + '" target="_blank">' + row.courier.vendor_order_no + '</a>';
                } else {
                  return '';
                }
              }
            },
            {
              data: 'courier.created_date',
              name: 'courier.created_date'
            },
            {
              data: 'courier.grand_total',
              name: 'courier.grand_total',
              render: function(data, type, row, meta) {
                var grandTotal = parseFloat(data) || 0;
                var rtoAmount = parseFloat(row.shipping_charge) || 0;
                if (rtoAmount > 0) {
                  var totalAfterRto = grandTotal - rtoAmount;
                  return totalAfterRto + '<br/><small>(' + grandTotal + ' - ' + rtoAmount + ')</small>';
                } else {
                  return grandTotal;
                }
              }
            },
            {
              data: 'shipping_charge',
              name: 'shipping_charge'
            },
            {
              data: 'courier.payment_method',
              name: 'courier.payment_method'
            },
            // { data: 'courier.billing_detail.first_name', name: 'courier.billing_detail.first_name' },
            // { data: 'courier.billing_detail.phone', name: 'courier.billing_detail.phone' },
            {
              data: null,
              name: 'courier.billing_detail.first_name',
              render: function(data, type, row, meta) {
                return '<span title="' + row.courier.billing_detail.first_name + '\n' +
                  row.courier.billing_detail.phone + '">' +
                  row.courier.billing_detail.first_name +
                  '</span>';
              }
            },
            // {
            //   data: 'courier.weight', name: 'courier.weight',
            //   render: function (data, type, row, meta) {
            //     var value = parseInt(data || 0);
            //     value = value / 1000;
            //     value = roundToTwo(value);
            //     return value + ' Kg';
            //   }
            // },
            {
              data: 'courier.bank_transaction_id',
              name: 'courier.bank_transaction_id'
            },
            {
              data: 'courierorder_id',
              name: 'courierorder_id',
              "render": function(data, type, row, meta) {

                if (row.courier.courier_status == 8) {
                  return '<button type="button" class="btn btn-outline-success shipnowbtn btn-sm btn-disable">Delivered</button>';
                } else if (row.courier.courier_status == 9) {
                  return '<button type="button" class="btn btn-outline-warning shipnowbtn btn-sm btn-disable">RTO Order created</button>';
                } else if (row.courier.courier_status == 10) {
                  return '<button type="button" class="btn btn-outline-warning shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                } else if (row.courier.courier_status == 11) {
                  return '<button type="button" class="btn btn-outline-warning shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                } else if (row.courier.courier_status == 13) {
                  return '<button type="button" class="btn btn-outline-warning shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                } else {
                  return '';
                }
              }
            },
            {
              data: 'courier.order_id',
              name: 'courier.order_id',
              render: function(data, type, row, meta) {
                if (row.courier.remittances_status == 'Pending') {
                  return '<button type="button" onclick="showRemittancesModel(' + row.courier.id + ')" class="btn btn-outline-primary btn-sm btn-disable">Add Remittances</button>';
                } else {
                  var url = "{{asset('storage/remittances_img/:id')}}";
                  url = url.replace(':id', row.courier.transaction_image);
                  return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>&nbsp;&nbsp;<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
                }
              }
            },
          ],
          displayLength: 50,
          lengthMenu: [50, 100, 250, 500, 1000],
          scrollX: true
        });
      }
    } else {
      if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
          dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          ajax: "{{ route('admin.remittances') }}?remittance_type={{ $remittance_type }}",
          deferRender: true,
          columns: [{
              data: 'courier.order_id',
              name: 'courier.order_id'
            },
            {
              data: 'courier.vendor_order_no',
              name: 'courier.vendor_order_no',
              render: function(data, type, row, meta) {
                if (row.courier && row.courier.vendor_order_no != null && row.courier.vendor_order_no > 0) {
                  var url = "{{ route('admin.track_order', 'awbno=:id') }}";
                  url = url.replace(':id', row.courier.vendor_order_no);
                  return '<a href="' + url + '" target="_blank">' + row.courier.vendor_order_no + '</a>';
                } else {
                  return '';
                }
              }
            },
            {
              data: 'date',
              name: 'date',
              render: function(data, type, row, meta) {
                if (!data) return '';
                var dateObj = new Date(data);
                if (isNaN(dateObj.getTime())) return data;
                var day = ('0' + dateObj.getDate()).slice(-2);
                var month = ('0' + (dateObj.getMonth() + 1)).slice(-2);
                var year = dateObj.getFullYear();
                return day + '-' + month + '-' + year;
              }
            },
            {
              data: 'courier.order_id',
              name: 'courier.order_id',
              render: function(data, type, row, meta) {
                if (row.status == 'pending') {
                  return '<button type="button" class="btn btn-outline-primary btn-sm btn-disable">Pending</button>';
                } else if (row.status == 'today') {
                  return '<button type="button" class="btn btn-outline-primary btn-sm btn-disable">Today</button>';
                } else {
                  var url = "{{asset('storage/remittances_img/:id')}}";
                  url = url.replace(':id', row.transaction_image);
                  return '<button type="button" class="btn btn-success btn-sm btn-disable">Completed</button>';
                }
              }
            },
            {
              data: 'delivery_total',
              name: 'delivery_total',
              render: function(data, type, row, meta) {
                var grandTotal = parseFloat(row.delivery_total) || 0;
                var shipping_charge_amount = parseFloat(row.shipping_charge_amount) || 0;
                var rto_total = parseFloat(row.rto_total) || 0;
                // if (rtoAmount > 0) {
                var totalAfterRto = (grandTotal - shipping_charge_amount);
                return totalAfterRto;
                // return totalAfterRto + '<br/><small>((' + grandTotal + ' + ' + shipping_charge_amount + ') - ' + rto_total + ')</small>';
                // } else {
                //   return grandTotal;
                // }
              }
            },
            // { data: 'total_amount', name: 'total_amount' },
            {
              data: 'rto_total',
              name: 'rto_total'
            },
            {
              data: 'shipping_charge_amount',
              name: 'shipping_charge_amount'
            },
            // { data: 'courier.payment_method', name: 'courier.payment_method' },
            // { data: 'courier.bank_transaction_id', name: 'courier.bank_transaction_id' },
            // {
            //   data: 'courier.order_id', name: 'courier.order_id',
            //   render: function (data, type, row, meta) {
            //     if (row.remittances_status == 'Pending') {
            //       return '';
            //     } else {
            //       var url = "{{asset('storage/remittances_img/:id')}}";
            //       url = url.replace(':id', row.transaction_image);
            //       return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
            //     }
            //   }
            // },
            {
              data: null,
              name: 'downloads',
              orderable: false,
              searchable: false,
              render: function(data, type, row, meta) {
                var buttons = '';

                // Add eye icon to view remittance details
                var viewUrl = "{{ route('admin.remittancesDetailVednorShow') }}?date=" + row.date;
                buttons += '<a href="' + viewUrl + '" title="View Remittance" target="_blank" class="btn btn-outline-info btn-sm me-1"><i class="fa fa-eye"></i></a>';

                // Add regular download icon if status is done
                if (row.status == 'done') {
                  // Add PDF download button
                  var pdfUrl = "{{ route('admin.download.remittances_pdf', ':id') }}";
                  pdfUrl = pdfUrl.replace(':id', row.date);
                  buttons += '<a href="' + pdfUrl + '" title="Download PDF" class="btn btn-outline-danger btn-sm me-1"><i class="fa fa-file-pdf"></i></a>';

                  var downloadUrl = "{{ route('admin.download.remittances') }}?remittance_type=" + row.date;
                  buttons += '<a href="' + downloadUrl + '" title="Download Excel" class="btn btn-outline-primary btn-sm"><i class="fa fa-download"></i></a>';
                }

                return buttons;
              }
            }
          ],
          displayLength: 50,
          lengthMenu: [50, 100, 250, 500, 1000],
          scrollX: true,
          // responsive: {
          //   details: {
          //     display: $.fn.dataTable.Responsive.display.modal({
          //       header: function (row) {
          //         var data = row.data();
          //         return 'Details of ' + (data.courier ? data.courier.order_id : 'Order');
          //       }
          //     }),
          //     type: 'column',
          //     renderer: function (api, rowIdx, columns) {
          //       var data = $.map(columns, function (col, i) {
          //         return col.title !== ''
          //           ? '<tr data-dt-row="' +
          //           col.rowIndex +
          //           '" data-dt-column="' +
          //           col.columnIndex +
          //           '">' +
          //           '<td>' +
          //           col.title +
          //           ':' +
          //           '</td> ' +
          //           '<td>' +
          //           col.data +
          //           '</td>' +
          //           '</tr>'
          //           : '';
          //       }).join('');
          //       return data ? $('<table class="table"/><tbody />').append(data) : false;
          //     }
          //   }
          // }
        });
      }
    }
  });

  // show pop up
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
    formData.append('next_remittance', $("input[name=next_remittance]").val());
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

  // Helper to get payment amount from row
  function getPaymentFromRow($row) {
    // Get the 6th cell (index 5) for admin
    var paymentCell = $row.find('td').eq(5);
    var html = paymentCell.html() || '';
    // Extract only the number before any <br> or <small>
    var mainValue = html.split('<')[0];
    var payment = parseFloat(mainValue.replace(/[^\d.-]/g, '')) || 0;
    return payment;
  }

  // Update total when checkboxes change
  function updateSelectedTotal() {
    var total = 0;
    $('.order-check-box:checked').each(function() {
      var $row = $(this).closest('tr');
      total += getPaymentFromRow($row);
    });
    // $('#selectedTotal').text('Total Payment: ₹' + total.toLocaleString('en-IN'));
  }

  // Listen for checkbox changes (including select all)
  $(document).on('change', '.order-check-box, #select_all', function() {
    setTimeout(updateSelectedTotal, 50); // Wait for all checkboxes to update
  });

  // Optionally, update total on table redraw (pagination, search, etc.)
  $('.datatables-basic').on('draw.dt', function() {
    updateSelectedTotal();
  });
</script>
@endsection
