@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Roles"
@endphp

@section('title', 'Roles Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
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

        <div class="table-responsive">
          <table class="admin-table table table-bordered table-hover border-top" id="rolesTable">
            <thead class="table-header">
              <tr>
                <th>SR No</th>
                <th>Role Name</th>
                <th>Staff Count</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($roles as $index => $role)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $role->name }}</td>
                <td>{{ $role->staff_count }}</td>
                <td>{{ $role->created_at->format('d M Y') }}</td>
                <td>
                  <div class="action-buttons">
                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn-action btn-edit" title="Edit">
                      <i class="bx bx-edit"></i>
                    </a>
                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this role?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-action btn-delete" title="Delete">
                        <i class="bx bx-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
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
    $('#rolesTable').DataTable({
      responsive: true,
      dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 25,
      lengthMenu: [25, 50, 100, 500, 1000],
    });
  });
</script>
@endsection