@extends('layouts/contentNavbarLayout')

@section('title', 'Staff Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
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
        <div class="card-header border-bottom">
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
              <div class="col-md-3 col-sm-6">
                <div class="d-flex gap-2 mt-1">
                  <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bx bx-search me-1"></i>Apply Filters
                  </button>
                  <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-x me-1"></i>Clear Filters
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover" id="staffTable">
            <thead class="table-light">
              <tr>
                <th>SR No</th>
                <th>Name</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($staff as $index => $member)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->mobile_no }}</td>
                <td>{{ $member->email }}</td>
                <td>
                  @if($member->role)
                    <span class="badge bg-primary">{{ $member->role->name }}</span>
                  @else
                    <span class="badge bg-secondary">No Role</span>
                  @endif
                </td>
                <td>
                  @if($member->status == 1)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-danger">Inactive</span>
                  @endif
                </td>
                <td>{{ $member->created_at->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('admin.staff.edit', $member->id) }}" class="btn btn-sm btn-icon btn-primary">
                    <i class="bx bx-edit"></i>
                  </a>
                  <form action="{{ route('admin.staff.destroy', $member->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-icon btn-danger">
                      <i class="bx bx-trash"></i>
                    </button>
                  </form>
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
  $('#staffTable').DataTable({
    responsive: true,
    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    displayLength: 10,
    lengthMenu: [10, 25, 50, 75, 100],
  });
});
</script>
@endsection
