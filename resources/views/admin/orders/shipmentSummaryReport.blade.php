@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="https://suratjugaad.com/Adminside/resources/assets/plugins/select2/select2.css">

<style>
  .select2-selection--single
    {
      height: 38px !important;
    }
    .select2{
      width: 240px !important;
    }

    .dt-buttons{
      display: block !important;
    }
</style>
@endsection

@section('content')

@if (\Session::has('success') && !\Session::has('error'))
    <div class="alert alert-success">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
@endif

@if (\Session::has('error'))
    <div class="alert alert-danger">
        <ul>
            <li>{!! \Session::get('error') !!}</li>
        </ul>
    </div>
@endif
<!-- sjr add 01 apr 2023 -->
<div class="card-header border-bottom order-type dataTables_custom_header" style="background-color: white;margin-bottom: 12px;border-radius: 10px;">
    <div class="head-label text-center">
        <div class="btn-group" role="group">
            <a href="{{ route('admin.shipmentSummaryReport',['type' => 'shipmentsummaryreport']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='shipmentsummaryreport'?'btn-dark':'btn-outline-dark'}}">Shipment Summary Report</a>
            <a href="{{ route('admin.orders.index',['type' => 'not-ship']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='not-ship'?'btn-dark':'btn-outline-dark'}}">Daily Summary</a>
            <a href="{{ route('admin.orders.index',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">State Summary</a>
            <a href="{{ route('admin.orders.index',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Product Summary</a>
            <a href="{{ route('admin.orders.index',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Courier Summary</a>
        </div>
    </div>
</div>      
<!-- sjr end -->
@if(isset($_GET['type']) && $_GET['type']=='shipmentsummaryreport')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">

      <div class="card-body" >
          <div class="col-lg-12 mb-4 order-0">
            <h4>Shipment Summary Report</h4>
          </div>
          <form enctype="multipart/form-data" method="POST" action="{{ route('admin.shipmentSummaryReport') }}">
              @csrf
              <div class="card-body">  
                  <div class="row ">
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12">Shipment Type</label>                                 
                          <select class="select2" name="ShipmentType" id="ShipmentType">
                            <option value="">Select Shipment Type</option>
                            <option value="BOOKED">BOOKED</option>
                            <option value="PENDING_PICKED">PENDING PICKED</option>
                            <option value="IN_TRANSIT">IN TRANSIT</option>
                            <option value="OUT_FOR_DELIVERY">OUT FOR DELIVERY</option>
                            <option value="DELIVERED">DELIVERED</option>
                            <option value="CANCEL">CANCEL</option>
                          </select>
                      </div>
                      
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate"></label>
                          <button type="submit" name="btnSubmit" id="btnSubmit" class="btn btn-success">Submit</button>
                      </div>
                  </div>
              </div>
          </form>
        </div>
      </div>

    </div>
  </div>


<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card" style="padding: 10px;">
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th>{{ __('Order') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('AWS No.') }}</th>
            </tr>
          </thead>
          <tbody>
          @for ($i = 0; $i < count($data); $i++)
            <tr class="custom-table-tr">
                <td class="custom-table-td">{{ $data[$i]->order_id}}</td>
                <td class="custom-table-td">{{ $data[$i]->vendor_order_no}}</td>
                <td class="custom-table-td">{{ $data[$i]->created_date}}</td>
                <td class="custom-table-td">{{ $data[$i]->grand_total}}</td>
                <td class="custom-table-td">{{ $data[$i]->payment_method}}</td>
                <td class="custom-table-td">{{ ($data[$i]->weight/1000)}} Kg</td>
                <td class="custom-table-td">{{ $data[$i]->awb_number}}</td>
            </tr>
          @endfor
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://suratjugaad.com/Adminside/resources/assets/plugins/select2/select2.full.min.js"></script>
<!-- <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script> -->
<script>
$('.select2').select2();
var dt_basic
$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      'dom': 'Bfrtip',
      'buttons': [
            //'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
      ],
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],
    });
  }
});
</script>
@endsection