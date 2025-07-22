@extends('layouts/contentNavbarLayout')

@section('title', 'Add Rate Cart')

@section('content')
<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-header"><h5>Add New Rate Cart</h5></div>
      <div class="card-body">
        <form action="{{ route('admin.rate_carts.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" id="type" class="form-control" required placeholder="e.g. regular, flat, custom">
          </div>
          <h6 class="mt-4">Rate Table</h6>
<table class="table table-bordered" id="rate-items-table">
    <thead>
        <tr>
            <th>Weight</th>
            <th>Rate</th>
            <th>COD Charge</th>
            <th>COD %</th>
            <th>RTO Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach([0.5,1,2,3,5,10,15,20] as $defaultWeight)
            <tr>
                <td><input type="text" name="weights[]" value="{{ $defaultWeight }}" class="form-control" required></td>
                <td><input type="text" name="rates[]" class="form-control" required></td>
                <td><input type="text" name="cod_charges[]" class="form-control" required></td>
                <td><input type="text" name="cod_percents[]" class="form-control" required></td>
                <td><input type="text" name="rto_amounts[]" class="form-control" required></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">Remove</button></td>
            </tr>
        @endforeach
    </tbody>
</table>
<button type="button" class="btn btn-secondary btn-sm" id="add-row">Add Row</button>

@push('scripts')
<script>
document.getElementById('add-row').onclick = function() {
    var table = document.getElementById('rate-items-table').getElementsByTagName('tbody')[0];
    var row = table.insertRow();
    for (let i = 0; i < 6; i++) {
        let cell = row.insertCell(i);
        if (i < 5) {
            cell.innerHTML = '<input type="text" name="' + ['weights','rates','cod_charges','cod_percents','rto_amounts'][i] + '[]" class="form-control" required>';
        } else {
            cell.innerHTML = '<button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>';
        }
    }
};
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
    }
});
</script>
@endpush
          <button type="submit" class="btn btn-primary">Create</button>
          <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection 