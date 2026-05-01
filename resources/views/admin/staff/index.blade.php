@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Staff Management";
@endphp

@section('title', 'Staff Management')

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
        <h5 class="mb-0">Staff Management</h5>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add Staff
        </a>
      </div>
      <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Date Range Filter -->
        <!-- <div class="card-header border-bottom">
          <form method="GET" action="{{ route('admin.staff.index') }}">
            <div class="row g-3 align-items-end">
              <div class="col-md-3 col-sm-6">
                <label for="from_date" class="form-label fw-semibold">From Date</label>
                <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date') }}" max="{{ date('Y-m-d') }}">
              </div>
              <div class="col-md-3 col-sm-6">
                <label for="to_date" class="form-label fw-semibold">To Date</label>
                <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date') }}" max="{{ date('Y-m-d') }}">
              </div>
              <div class="col-md-2 col-sm-4">
                <div class="d-flex gap-2 mt-1 align-items-center flex-nowrap">
                  <button type="submit" class="btn btn-primary btn-sm flex-shrink-0" id="apply_filters">
                    <i class="bx bx-search me-1"></i>Apply Filters
                  </button>
                  <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm flex-shrink-0" id="clear_filters">
                    <i class="bx bx-x me-1"></i>Clear Filters
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div> -->

        <!-- Hidden Filter Persistence -->
        <input type="hidden" id="date_field" name="date_field" value="created_at">
        <input type="hidden" id="from_date" name="from_date" value="">
        <input type="hidden" id="to_date" name="to_date" value="">

        <div class="table-container">
          <table class="admin-table table table-bordered table-hover border-top" id="staffTable">
            <thead class="table-header">
              <tr>
                <th>SR No</th>
                <th>
                  Name
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Name"></i>
                </th>
                <th>
                  Mobile
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Mobile"></i>
                </th>
                <th>
                  Email
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Email"></i>
                </th>
                <th>
                  Role
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Role"></i>
                </th>
                <th>
                  Status
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Status"></i>
                </th>
                <th>
                  Created At
                  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="6" data-date-field="created_at" data-title="Created Date"></i>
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
    var table = $('#staffTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('admin.staff.index') }}",
        data: function(d) {
          d.date_field = $('#date_field').val();
          d.from_date = $('#from_date').val();
          d.to_date = $('#to_date').val();
        }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'mobile_no', name: 'mobile_no' },
        { data: 'email', name: 'email' },
        { data: 'role_name', name: 'role_name' },
        { data: 'status', name: 'status' },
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