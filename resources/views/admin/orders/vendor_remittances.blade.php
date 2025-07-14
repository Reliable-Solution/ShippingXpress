@extends('layouts/contentNavbarLayout')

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
      <!-- sjr end -->
      <div class="card-datatable table-responsive" style="padding: 13px;">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th>{{ __('REMITTANCE NUMBER') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Shipping Charge') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Status') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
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
  
  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
        dom: 'Bfrtip',
        buttons: ['excel', 'pageLength'],
        ajax: "{{ route('admin.remittancesDetailVednorShow') }}?date={{ $remittance_type }}",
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
            }
        ],
        displayLength: 50,
        lengthMenu: [50, 100, 250, 500, 1000],
        scrollX: true,
      });
    }
  });
</script>
@endsection