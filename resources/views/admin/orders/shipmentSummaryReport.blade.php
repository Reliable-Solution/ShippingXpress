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
<!-- <div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">

      <div class="card-body" >
          <form   enctype="multipart/form-data" method="POST" action="">
              <div class="card-body">  
                  <div class="row ">
                  <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate">Giver User</label>                                 
                          <select class="select2" name="GiverUser" id="GiverUser">
                            <option value="">Select Giver User</option>
                          </select>
                      </div>
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate">Traker User</label>
                          <select class="select2" name="TrakerUser" id="TrakerUser">
                            <option value="">Select Tracker User</option>
                          </select>
                      </div>
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate">From Date</label> 
                          <input type="date" class="form-control col-md-12" name="fromdate"  id="fromdate">
                      </div>  
                      
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate">To Date</label> 
                          <input type="date" class="form-control col-md-12" name="todate"  id="todate">
                      </div>
                      <div class=" form-group col-md-3  ">
                          <label class=" col-md-12" id="FromDate">Group</label> 
                          <select class="form-control col-md-12 select2" aria-label="Default select example" name="GroupId"  id="GroupId">
                            <option value="">Select One</option>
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
</div> -->

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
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
          <tbody>
            <tr class="custom-table-tr">
                <td class="custom-table-td">1</td>
                <td class="custom-table-td">sa</td>
                <td class="custom-table-td">sa</td>
                <td class="custom-table-td">sa</td>
                <td class="custom-table-td">asa</td>
                <td class="custom-table-td">asas</td>
                <td class="custom-table-td">asas</td>
                <td class="custom-table-td">asas</td>
                <td class="custom-table-td">asas</td>
                <td class="custom-table-td">asas</td>
                <td class="custom-table-td">asas</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>

<!-- <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script> -->
<script>
var dt_basic
$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      'dom': 'Bfrtip',
      'buttons': [
            'copyHtml5',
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