@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<style>
  @media (max-width: 360px) {
    .btn-add-vendor {
      padding: 6px !important;
      margin-top: 0px !important;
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
      <div class="card-header border-bottom dataTables_custom_header">
        <div class="head-label text-center">
          <h5 class="card-title mb-0">{{ __('Vendors') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            @if(session()->has('vendor_session'))
            <a href="{{ route('admin.switchBackToAdmin') }}">
              <button class="btn btn-secondary create-new btn-warning me-2" type="button">
                <span><i class="bx bx-user me-1"></i> <span class="d-none d-lg-inline-block">Switch Back to Admin</span></span>
              </button>
            </a>
            @endif
            <a href="{{ route('admin.vendorAdd')}}">
              <button class="btn btn-secondary create-new btn-primary btn-add-vendor" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                <span><i class="bx bx-plus me-1"></i> <span class="d-lg-inline-block">Add New Vendor</span></span>
              </button>
            </a>
          </div>
        </div>
      </div>

      <!-- sjr add 01 apr 2023 -->

      <!-- sjr end -->

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('Name') }}</th>
              <th>{{ __('Email') }}</th>
              <th>{{ __('Mobile No') }}</th>
              <!-- <th>{{ __('Type') }}</th> -->
              <th>{{ __('Created At') }}</th>
              <th>{{ __('Action') }}</th>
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
<style>
  /* Apply only on small screens */
  @media (max-width: 576px) {

    table.dataTable th,
    table.dataTable td {
      white-space: nowrap !important;
      padding: 8px 30px !important;
      font-size: 13px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
      flex-direction: column;
      align-items: flex-start;
    }

    .dt-buttons .btn {
      margin-top: 10px;
    }
  }
</style>
<script>
  $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      var dt_basic = dt_basic_table.DataTable({
        ajax: "{{ route('admin.vendorIndex') }}",
        deferRender: true,
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
          },
          {
            data: 'name',
            name: 'name'
          },
          {
            data: 'email',
            name: 'email'
          },
          {
            data: 'mobile_no',
            name: 'mobile_no'
          },
          {
            data: 'created_at',
            name: 'created_at'
          },
          {
            data: 'id',
            name: 'id',
            "render": function(data, type, row, meta) {
              var url = "{{ route('admin.vendorRange','vendorId=:id') }}";
              url = url.replace(':id', row.id);
              var loginUrl = "{{ route('admin.loginAsVendor', ':id') }}";
              loginUrl = loginUrl.replace(':id', row.id);
              var editUrl = "{{ route('admin.vendorEdit', ':id') }}";
              editUrl = editUrl.replace(':id', row.id);
              return '<a href="' + editUrl + '"><button type="button" class="btn btn-outline-primary btn-sm me-1">Edit</button></a>' +
                     '<a href="' + url + '"><button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Add / View Range</button></a>' +
                     ' <a href="' + loginUrl + '"><button type="button" class="btn btn-outline-info btn-sm">Login as Vendor</button></a>';
            }
          },
        ],
        displayLength: 50,
        lengthMenu: [50, 75, 100, 250],
        scrollX: true
        // responsive: {
        //   details: {
        //     display: $.fn.dataTable.Responsive.display.modal({
        //       header: function(row) {
        //         var data = row.data();
        //         return 'Details of ' + data['full_name'];
        //       }
        //     }),
        //     type: 'column',
        //     renderer: function(api, rowIdx, columns) {
        //       var data = $.map(columns, function(col, i) {
        //         return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
        //           ? '<tr data-dt-row="' +
        //               col.rowIndex +
        //               '" data-dt-column="' +
        //               col.columnIndex +
        //               '">' +
        //               '<td>' +
        //               col.title +
        //               ':' +
        //               '</td> ' +
        //               '<td>' +
        //               col.data +
        //               '</td>' +
        //               '</tr>'
        //           : '';
        //       }).join('');

        //       return data ? $('<table class="table"/><tbody />').append(data) : false;
        //     }
        //   }
        // }
      });
      // $('div.head-label').html('<h5 class="card-title mb-0">{{ __("Orders") }}</h5>');
    }
  });
</script>
@endsection