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
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
          <div class="head-label text-center">
            <h5 class="card-title mb-0">{{ __('Orders') }}</h5>
          </div>
          <div class="dt-action-buttons text-end">
              <div class="dt-buttons btn-group flex-wrap">
                  <div class="btn-group disabled">
                    <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                      <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
                      <span class="dt-down-arrow"></span>
                    </button>
                  </div>
                  {{-- <button class="btn btn-secondary create-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                    <span><i class="bx bx-plus me-1"></i> <span class="d-none d-lg-inline-block">Add New Order</span></span>
                  </button> --}}
                  <div class="dropdown">
                    <a href="javascript:;" class="btn btn-primary create-new dropdown-toggle" role="button" tabindex="0" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">{{ __('Create Order') }}</a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                      <li><a href="{{ route('admin.orders.create') }}" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;{{ __('Create Forward Order') }}</a></li>
                      <li><a href="javascript:;" class="dropdown-item disabled" disabled> <i class="fas fa-plus"></i>&nbsp;{{ __('Create Reverse Order') }}</a></li>
                      {{-- <li><a href="orders/reverse_qc_create" class="dropdown-item"> <i class="fas fa-plus"></i>&nbsp;Create Reverse QC Order</a></li> --}}
                    </div>
                  </div>
              </div>
          </div>
      </div>

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('Order') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }}</th>
              <th>{{ __('Weight') }}</th>
              {{-- <th>{{ __('Action') }}</th> --}}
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
<script>
$(function() {
  'use strict';

  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
    var dt_basic = dt_basic_table.DataTable({
      ajax: "{{ route('admin.orders.index') }}",
      deferRender: true,
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'order_id', name: 'order_id', "render": function ( data, type, row, meta ) {
          var url = "{{ route('admin.orders.show', ':id') }}";
          url = url.replace(':id', row.id);
          return '<a href="'+ url +'">' + data + '</a>';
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
        // { data: 'action' },
      ],
      // order: [[1, 'desc']],
      // dom:
      //   '<"card-header"<"head-label text-center"><"dt-action-buttons text-end"B>><"d-flex justify-content-between align-items-center row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 50,
      lengthMenu: [50, 75, 100, 250],
      // buttons: [
      //   {
      //     extend: 'collection',
      //     className: 'btn btn-label-primary dropdown-toggle me-2',
      //     text: '<i class="bx bx-show me-1"></i>Export',
      //     buttons: [
      //       {
      //         extend: 'print',
      //         text: '<i class="bx bx-printer me-1" ></i>Print',
      //         className: 'dropdown-item',
      //         exportOptions: { columns: [3, 4, 5, 6, 7] }
      //       },
      //       {
      //         extend: 'csv',
      //         text: '<i class="bx bx-file me-1" ></i>Csv',
      //         className: 'dropdown-item',
      //         exportOptions: { columns: [3, 4, 5, 6, 7] }
      //       },
      //       {
      //         extend: 'excel',
      //         text: 'Excel',
      //         className: 'dropdown-item',
      //         exportOptions: { columns: [3, 4, 5, 6, 7] }
      //       },
      //       {
      //         extend: 'pdf',
      //         text: '<i class="bx bxs-file-pdf me-1"></i>Pdf',
      //         className: 'dropdown-item',
      //         exportOptions: { columns: [3, 4, 5, 6, 7] }
      //       },
      //       {
      //         extend: 'copy',
      //         text: '<i class="bx bx-copy me-1" ></i>Copy',
      //         className: 'dropdown-item',
      //         exportOptions: { columns: [3, 4, 5, 6, 7] }
      //       }
      //     ]
      //   },
      //   {
      //     text: '<i class="bx bx-plus me-1"></i> <span class="d-none d-lg-inline-block">{{ __("Add New Order") }}</span>',
      //     className: 'create-new btn btn-primary',
      //     action: function (e, dt, node, config)
      //     {
      //       //This will send the page to the location specified
      //       window.location.href = '{{ route("admin.orders.create") }}';
      //     }
      //   }
      // ],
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