@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Rate Cart')

@section('content')
<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-header"><h5>Edit Rate Cart</h5></div>
      <div class="card-body">
        <form action="{{ route('admin.rate_carts.update', $rateCart->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $rateCart->name }}" required>
          </div>
          <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ $rateCart->type }}" required>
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
                  @if(isset($items) && count($items))
                      @foreach($items as $item)
                          <tr>
                              <td><input type="text" name="weights[]" value="{{ rtrim(rtrim($item->weight, '0'), '.') }}" class="form-control" required></td>
                              <td><input type="text" name="rates[]" value="{{ rtrim(rtrim($item->rate, '0'), '.') }}" class="form-control" required></td>
                              <td><input type="text" name="cod_charges[]" value="{{ rtrim(rtrim($item->cod_charge, '0'), '.') }}" class="form-control" required></td>
                              <td><input type="text" name="cod_percents[]" value="{{ rtrim(rtrim($item->cod_percent, '0'), '.') }}" class="form-control" required></td>
                              <td><input type="text" name="rto_amounts[]" value="{{ rtrim(rtrim($item->rto_amount, '0'), '.') }}" class="form-control" required></td>
                              <td><button type="button" class="btn btn-danger btn-sm remove-row">Remove</button></td>
                          </tr>
                      @endforeach
                  @else
                      @php
                          $default_weights = [0.5, 1, 2, 3, 5, 10, 15, 20];
                      @endphp
                      @foreach($default_weights as $weight)
                          <tr>
                              <td><input type="text" name="weights[]" value="{{ rtrim(rtrim($weight, '0'), '.') }}" class="form-control" required></td>
                              <td><input type="text" name="rates[]" class="form-control" required></td>
                              <td><input type="text" name="cod_charges[]" class="form-control" required></td>
                              <td><input type="text" name="cod_percents[]" class="form-control" required></td>
                              <td><input type="text" name="rto_amounts[]" class="form-control" required></td>
                              <td><button type="button" class="btn btn-danger btn-sm remove-row">Remove</button></td>
                          </tr>
                      @endforeach
                  @endif
              </tbody>
          </table>
          <button type="button" class="btn btn-secondary btn-sm" id="add-row">Add Row</button>

          <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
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
      </div>
    </div>
  </div>
</div>
@endsection 