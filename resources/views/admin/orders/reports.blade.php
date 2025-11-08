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
              </div>
          </div>
      </div>   
      <!-- sjr end -->

      <div class="card-header border-bottom order-type dataTables_custom_header">
          <div class="row col-12 text-center">
            <form method="get" action="#">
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
    locale: {
            format: 'DD/MM/YYYY'
        },
    ranges: {
       'Today': [moment(), moment()],
       'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
       'Last 30 Days': [moment().subtract(29, 'days'), moment()],
       'This Month': [moment().startOf('month'), moment().endOf('month')],
       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
       'Lifetime': [moment("2023-01-01", "YYYY-MM-DD"), moment()]
    }
}, cb);

cb(start, end);

});

$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');
  var rangeDate = $('#reportrange').val();
  var url = "{{ route('admin.dailyReport',['type' => $type]) }}";
  if (dt_basic_table.length) {
    var dt_basic = dt_basic_table.DataTable({
      ajax: url+'&range='+rangeDate,
      data : {'range' : rangeDate},
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);
          return '<a href="'+ url +'">' + data + '</a>';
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


</script>
@endsection