@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Rate Cart')

@section('content')
<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Edit Rate Cart</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.rate_carts.update', $rateCart->id) }}" method="POST">
          @csrf
          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control form-control-lg" value="{{ $rateCart->name }}" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" name="type" id="type" class="form-control form-control-lg" value="{{ $rateCart->type }}" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="cod_amount" class="form-label">COD Amount</label>
                <input type="number" step="0.01" name="cod_amount" id="cod_amount" class="form-control form-control-lg" value="{{ $rateCart->cod_amount ?? 0 }}" required placeholder="0.00">
              </div>
            </div>
          </div>

          <h6 class="mt-4 mb-3">Rate Table</h6>
          
          <div class="table-responsive">
            <table class="table table-bordered" id="rate-items-table">
                <thead class="table-light">
                    <tr>
                        <th style="min-width: 100px;">Weight</th>
                        <th style="min-width: 120px;">Surface Rate</th>
                        <th style="min-width: 120px;">Air Rate</th>
                        <th style="min-width: 130px;">COD Charge</th>
                        <th style="min-width: 100px;">COD %</th>
                        <th style="min-width: 130px;">RTO Amount</th>
                        <th style="min-width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($items) && count($items))
                        @foreach($items as $item)
                            <tr>
                                <td><input type="text" name="weights[]" value="{{ rtrim(rtrim($item->weight, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 80px;" required></td>
                                <td><input type="number" step="0.01" name="surface_rates[]" value="{{ rtrim(rtrim($item->surface_rate, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                <td><input type="number" step="0.01" name="air_rates[]" value="{{ rtrim(rtrim($item->air_rate, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                <td><input type="text" name="cod_charges[]" value="{{ rtrim(rtrim($item->cod_charge, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 110px;" required></td>
                                <td><input type="text" name="cod_percents[]" value="{{ rtrim(rtrim($item->cod_percent, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 80px;" required></td>
                                <td><input type="text" name="rto_amounts[]" value="{{ rtrim(rtrim($item->rto_amount, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 110px;" required></td>
                                <td>
                                  <button type="button" class="btn btn-danger btn-sm remove-row">
                                    <i class="bx bx-trash"></i> Remove
                                  </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        @php
                            $default_weights = [0.5, 1, 2, 3, 5, 10, 15, 20];
                        @endphp
                        @foreach($default_weights as $weight)
                            <tr>
                                <td><input type="text" name="weights[]" value="{{ rtrim(rtrim($weight, '0'), '.') }}" class="form-control form-control-lg" style="min-width: 80px;" required></td>
                                <td><input type="number" step="0.01" name="surface_rates[]" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                <td><input type="number" step="0.01" name="air_rates[]" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                <td><input type="text" name="cod_charges[]" class="form-control form-control-lg" style="min-width: 110px;" required></td>
                                <td><input type="text" name="cod_percents[]" class="form-control form-control-lg" style="min-width: 80px;" required></td>
                                <td><input type="text" name="rto_amounts[]" class="form-control form-control-lg" style="min-width: 110px;" required></td>
                                <td>
                                  <button type="button" class="btn btn-danger btn-sm remove-row">
                                    <i class="bx bx-trash"></i> Remove
                                  </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
          </div>
          
          <div class="mb-4">
            <button type="button" class="btn btn-secondary btn-sm" id="add-row">
              <i class="bx bx-plus"></i> Add Row
            </button>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="d-flex gap-2 justify-content-start">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="bx bx-save"></i> Update Rate Cart
                </button>
                <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-outline-secondary btn-lg">
                  <i class="bx bx-arrow-back"></i> Cancel
                </a>
              </div>
            </div>
          </div>
        </form>
        
        <script>
        document.getElementById('add-row').onclick = function() {
            var table = document.getElementById('rate-items-table').getElementsByTagName('tbody')[0];
            var row = table.insertRow();
            var inputNames = ['weights','surface_rates','air_rates','cod_charges','cod_percents','rto_amounts'];
            var minWidths = ['80px', '100px', '100px', '110px', '80px', '110px'];
            var inputTypes = ['text', 'number', 'number', 'text', 'text', 'text'];
            var stepValues = ['', '0.01', '0.01', '', '', ''];
            
            for (let i = 0; i < 7; i++) {
                let cell = row.insertCell(i);
                if (i < 6) {
                    let stepAttr = stepValues[i] ? ' step="' + stepValues[i] + '"' : '';
                    cell.innerHTML = '<input type="' + inputTypes[i] + '"' + stepAttr + ' name="' + inputNames[i] + '[]" class="form-control form-control-lg" style="min-width: ' + minWidths[i] + ';" required>';
                } else {
                    cell.innerHTML = '<button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i> Remove</button>';
                }
            }
        };
        
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
            }
            // Handle click on icon inside button
            if (e.target && e.target.closest('.remove-row')) {
                e.target.closest('tr').remove();
            }
        });
        </script>
      </div>
    </div>
  </div>
</div>
@endsection