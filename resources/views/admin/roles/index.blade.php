@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Roles"
@endphp

@section('title', 'Roles Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<style>
  .table-container {
    width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    position: relative;
  }
  .card-datatable {
    width: 100% !important;
    overflow-x: hidden;
  }

  @media (max-width: 575.98px) {
    /* Pagination & Info Styling (Mobile Only) */
    .dataTables_paginate {
      display: flex !important;
      justify-content: center !important;
      flex-wrap: wrap !important;
      gap: 2px !important;
      padding: 10px 5px !important;
      width: 100% !important;
      overflow: hidden !important;
    }

    .dataTables_paginate .paginate_button {
      padding: 5px 8px !important;
      font-size: 10px !important;
      margin: 0 !important;
      border-radius: 4px !important;
      min-width: 30px !important;
      text-align: center !important;
    }

    .dataTables_paginate .paginate_button.previous,
    .dataTables_paginate .paginate_button.next {
      font-weight: bold !important;
      padding: 5px 10px !important;
    }

    /* Hide all page numbers except the active one on mobile to match Pending Client UI */
    .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.active) {
      display: none !important;
    }

    .dataTables_info {
      font-size: 11px !important;
      text-align: center !important;
      margin-bottom: 5px !important;
      width: 100% !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Roles Management</h5>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add Role
        </a>
      </div>
      <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <!-- Hidden Filter Persistence -->
        <input type="hidden" id="date_field" name="date_field" value="created_at">
        <input type="hidden" id="from_date" name="from_date" value="">
        <input type="hidden" id="to_date" name="to_date" value="">

        <div class="table-container">
          <table class="admin-table table table-bordered table-hover border-top" id="rolesTable">
            <thead class="table-header">
              <tr>
                <th>SR No</th>
                <th>
                  Role Name
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Role Name"></i>
                </th>
                <th>Staff Count</th>
                <th>
                  Created At
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="3" data-date-field="created_at" data-title="Created At"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
  $(document).ready(function() {
    var table = $('#rolesTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('admin.roles.index') }}",
        data: function(d) {
          d.date_field = $('#date_field').val();
          d.from_date = $('#from_date').val();
          d.to_date = $('#to_date').val();
        }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'staff_count', name: 'staff_count', orderable: false },
        { data: 'created_at', name: 'created_at' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      responsive: false,
      scrollX: false,
      dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 25,
      lengthMenu: [25, 50, 100, 500, 1000],
      pagingType: 'simple_numbers',
      language: {
        paginate: {
          previous: 'previous',
          next: 'next'
        }
      }
    });

    initColumnFilters(table);
  });
</script>
@endsection