@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Ticket';
@endphp

@section('title', 'Tickets')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Tickets</h5>
        @if(auth()->user()->type == 1)
        <a href="{{ route('admin.tickets.create') }}" class="btn btn-primary">
          <i class="bx bx-plus"></i> Add New Ticket
        </a>
        @endif
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <div class="table-responsive">
          <table class="datatables-basic admin-table table table-bordered table-hover border-top">
            <thead class="table-header">
              <tr>
                <th>Sr</th>
                <th>AWB Number</th>
                <th>Contact</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
$(document).ready(function() {
  $('.datatables-basic').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.tickets.index') }}",
      data: function (d) {
        d.from_date = $('#from_date').val();
        d.to_date = $('#to_date').val();
      }
    },
    columns: [
      {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
      {data: 'awb_number', name: 'awb_number'},
      {data: 'contact', name: 'user_name', orderable: false},
      {data: 'description', name: 'description'},
      {data: 'status', name: 'status'},
      {data: 'created_at', name: 'created_at'},
      {data: 'action', name: 'action', orderable: false, searchable: false}
    ],
    responsive: true,
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000],
    buttons: [],
    language: {
      paginate: {
        previous: 'previous',
        next: 'next'
      }
    }
  });
});
</script>
@endsection
