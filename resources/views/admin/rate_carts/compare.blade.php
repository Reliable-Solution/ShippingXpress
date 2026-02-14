@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Rate Card Group";
@endphp

@section('title', 'Rate Comparison')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rate Comparison</h5>
        <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-outline-secondary">
          <i class="bx bx-arrow-back"></i> Back to Rate Card
        </a>
      </div>
      <div class="card-body">

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('admin.rate_carts.compare') }}" class="mb-4">
          <div class="row g-3">
            <div class="col-md-4">
              <label for="rate_cart_id" class="form-label">Select Rate Card</label>
              <select name="rate_cart_id" id="rate_cart_id" class="form-control form-control-lg" required>
                <option value="">Choose Rate Card...</option>
                @foreach($rateCarts as $rateCart)
                  <option value="{{ $rateCart->id }}" {{ $request->rate_cart_id == $rateCart->id ? 'selected' : '' }}>
                    {{ $rateCart->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label for="weight" class="form-label">Select Weight</label>
              <select name="weight" id="weight" class="form-control form-control-lg" {{ empty($weights) ? 'disabled' : '' }}>
                <option value="">Choose Weight...</option>
                @foreach($weights as $weight)
                  <option value="{{ $weight }}" {{ $request->weight == $weight ? 'selected' : '' }}>
                    {{ $weight }} KG
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4 d-flex align-items-end">
              <button type="submit" class="btn btn-primary btn-lg me-2">
                <i class="bx bx-search"></i> Compare Rates
              </button>
              @if($request->rate_cart_id || $request->weight)
                <a href="{{ route('admin.rate_carts.compare') }}" class="btn btn-outline-secondary btn-lg">
                  <i class="bx bx-refresh"></i> Clear
                </a>
              @endif
            </div>
          </div>
        </form>

        {{-- Comparison Results --}}
        @if(!empty($comparisonData))
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h6 class="mb-0">
                    Rate Comparison for Weight: <span class="badge bg-primary">{{ $request->weight }} KG</span>
                  </h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                      <thead class="table-light">
                        <tr>
                          <th class="text-center">Company</th>
                          <th class="text-center">Within City</th>
                          <th class="text-center">Within State</th>
                          <th class="text-center">Metro to Metro</th>
                          <th class="text-center">Rest of India</th>
                          <th class="text-center">North East & JK</th>
                          <th class="text-center">Cod Charges </th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($comparisonData as $data)
                          <tr>
                            <td class="fw-bold">{{ $data['company_name'] }}</td>
                            <td class="text-center">
                              <span class="badge bg-info">{{ $data['rates']['within_city'] ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-success">{{ $data['rates']['within_state'] ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-warning">{{ $data['rates']['metro'] ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-primary">{{ $data['rates']['roi'] ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-secondary">{{ $data['rates']['ne_jk'] ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-secondary">{{ $data['rates']['cod_charges'] ?? 'N/A' }}</span>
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
        @elseif($request->rate_cart_id && $request->weight)
          <div class="alert alert-warning" role="alert">
            <i class="bx bx-info-circle me-2"></i>
            No rate data found for the selected weight <strong>{{ $request->weight }} KG</strong> in this rate cart.
          </div>
        @elseif($request->rate_cart_id)
          <div class="alert alert-info" role="alert">
            <i class="bx bx-info-circle me-2"></i>
            Please select a weight to view the rate comparison.
          </div>
        @else
          <div class="text-center py-5">
            <i class="bx bx-search-alt-2 display-1 text-muted"></i>
            <h4 class="text-muted mt-3">Select Rate Cart and Weight to Compare</h4>
            <p class="text-muted">Choose a rate cart and weight from the dropdowns above to view detailed rate comparison across all courier companies.</p>
          </div>
        @endif

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('rate_cart_id').addEventListener('change', function() {
  if (this.value) {
    // Auto-submit form to load weights
    const form = this.closest('form');
    const weightSelect = document.getElementById('weight');
    weightSelect.value = ''; // Clear weight selection
    form.submit();
  } else {
    // Disable weight dropdown if no rate cart selected
    document.getElementById('weight').disabled = true;
  }
});
</script>
@endpush
