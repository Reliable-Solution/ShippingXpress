@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="https://suratjugaad.com/Adminside/resources/assets/plugins/select2/select2.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
            <a href="{{ route('admin.shipmentSummaryReport',['type' => 'shipmentsummaryreport']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='shipmentsummaryreport'?'btn-dark':'btn-outline-dark'}}">Custom Reports</a>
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
                      <div class=" form-group col-md-12">
                            <label class="col-md-12">Date Range</label>   
                            {{-- <input type="text" id="reportrange" name="daterange" class="form-control col-sm-12" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 50%" /> --}}
                            <div id="reportrange" class="form-control date-range-picker col-sm-12" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 50%">
                              <i class="fa fa-calendar"></i>&nbsp;
                              <span></span> <i class="fa fa-caret-down"></i>
                            </div>
                            <input type="hidden" name="date_range" id="date_range_input" />
                      </div>

                      <div class="col-md-12 mt-3">
                        <div class="form-group">
                          {{-- <label for="fields">Select Fields</label> --}}
                          <div class="row">
                            <div class="col-md-12">
                                <h5 style="display: inline-block; margin-right: 20px;">Orders</h5>
                                <div class="form-check mb-2" style="display: inline-block;">
                                <input class="form-check-input" type="checkbox" id="selectAllOrders">
                                <label class="form-check-label" for="selectAllOrders">Select All</label>
                                </div>
                              <div class="row">
                                @foreach(['#Number', 'Globalship Tracking Number', 'Order Date', 'Amount', 'Payment Type', 'First Name', 'Last Name', 'Address 1', 'Address 2', 'Phone', 'City', 'State', 'Pincode', 'Weight', 'Length', 'Breadth', 'Height', 'Shipment Status', 'Shipping Charges', 'Order COD Charges', 'Discount Applied', 'Total Order Qty', 'Product Details'] as $field)
                                  <div class="col-md-3 col-sm-6">
                                    <div class="form-check mb-2">
                                      <input class="form-check-input order-field" type="checkbox" id="{{ $field }}" name="fields[]" value="{{ $field }}">
                                      <label class="form-check-label" for="{{ $field }}">{{ $field }}</label>
                                    </div>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                      
                            <div class="col-md-12 mt-3">
                              <h5 style="display: inline-block; margin-right: 20px;">Shipment</h5>
                              {{-- <div class="form-check mb-2" style="display: inline-block;">
                                <input class="form-check-input" type="checkbox" id="selectAllShipment">
                                <label class="form-check-label" for="selectAllShipment">Select All</label>
                              </div> --}}
                              <div class="row">
                                @foreach(['AWB Number', 'Courier Name', 'Remittance ID'] as $field)
                                  <div class="col-md-3 col-sm-6">
                                    <div class="form-check mb-2">
                                      <input class="form-check-input shipment-field order-field" id="{{ $field }}" type="checkbox" name="fields[]" value="{{ $field }}">
                                      <label class="form-check-label" for="{{ $field }}">{{ $field }}</label>
                                    </div>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                      
                            {{-- <div class="col-md-12 mt-3">
                              <h5 style="display: inline-block; margin-right: 20px;">Warehouse</h5>
                              <div class="form-check mb-2" style="display: inline-block;">
                                <input class="form-check-input" type="checkbox" id="selectAllWarehouse">
                                <label class="form-check-label" for="selectAllWarehouse">Select All</label>
                              </div>
                              <div class="row">
                                @foreach(['Warehouse Name', 'Contact Name', 'Contact Number', 'Address 1', 'Address 2', 'City', 'State', 'Pincode'] as $field)
                                  <div class="col-md-3 col-sm-6">
                                    <div class="form-check mb-2">
                                      <input class="form-check-input warehouse-field" type="checkbox" name="fields[]" value="{{ $field }}">
                                      <label class="form-check-label">{{ $field }}</label>
                                    </div>
                                  </div>
                                @endforeach
                              </div>
                            </div> --}}
                          </div>
                        </div>
                      </div>                      

                        <div class="form-group col-md-12 text-center">
                          <label class="col-md-12" id="FromDate"></label>
                          <button type="submit" name="btnSubmit" id="btnSubmit" class="btn btn-success">Generate Report</button>
                        </div>
                  </div>
              </div>
          </form>
        </div>
      </div>

    </div>
  </div>
@endif

@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://suratjugaad.com/Adminside/resources/assets/plugins/select2/select2.full.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
document.getElementById('selectAllOrders').addEventListener('change', function() {
  document.querySelectorAll('.order-field').forEach(field => field.checked = this.checked);
});
// document.getElementById('selectAllShipment').addEventListener('change', function() {
//   document.querySelectorAll('.shipment-field').forEach(field => field.checked = this.checked);
// });
// document.getElementById('selectAllWarehouse').addEventListener('change', function() {
//   document.querySelectorAll('.warehouse-field').forEach(field => field.checked = this.checked);
// });

$('.select2').select2();
$(function() {

var start = moment().subtract(29, 'days');
var end = moment();

function cb(start, end) {      
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    $('#date_range_input').val(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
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
</script>
@endsection