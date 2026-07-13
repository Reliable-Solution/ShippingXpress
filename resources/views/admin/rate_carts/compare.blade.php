@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Rate Card Group";
@endphp

@section('title', 'Rate Comparison')

@section('vendor-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #d9dee3;
    border-radius: 0.375rem;
  }

  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px;
    padding-left: 12px;
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
  }

  /* Premium Table Styling */
  .comparison-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
  }

  .comparison-table thead th {
    background-color: #f5f5f9;
    color: #566a7f;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8125rem;
    letter-spacing: 1px;
    border-top: none;
    padding: 1rem;
    vertical-align: middle;
  }

  .comparison-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #e1e4e8;
    color: #697a8d;
    font-size: 0.9375rem;
  }

  .comparison-table tbody tr:hover {
    background-color: rgba(105, 108, 255, 0.04);
  }

  /* Uniform Rate Badges */
  .rate-badge {
    display: inline-block;
    padding: 0.45em 0.8em;
    font-size: 0.85rem;
    font-weight: 600;
    line-height: 1;
    color: #000000;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.375rem;
    background: linear-gradient(72.47deg, #f8f8faff 22.16%, #eef0f2 76.47%);
    box-shadow: 0 0.125rem 0.25rem 0 rgba(247, 247, 248, 0.4);
    min-width: 60px;
  }

  .rate-badge.n-a {
    background: #8592a3;
    box-shadow: none;
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rate Comparison</h5>
        <!-- <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-outline-secondary">
          <i class="bx bx-arrow-back"></i> Back to Rate Card
        </a> -->
      </div>
      <div class="card-body">

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('admin.rate_carts.compare') }}" class="mb-4">
          <div class="row g-3">
            <div class="col-md-4">
              <label for="vendor_id" class="form-label">Select Vendor</label>
              @if(auth()->user()->type == 1)
                <select name="vendor_id" id="vendor_id" class="form-control" readonly>
                  <option value="{{ auth()->id() }}" selected>{{ auth()->user()->name }} ({{ auth()->user()->client_code }})</option>
                </select>
              @else
                <select name="vendor_id" id="vendor_id" class="form-control select2" required>
                  <option value="">Choose Vendor...</option>
                  @foreach($vendors as $vendor)
                  <option value="{{ $vendor->id }}" {{ ($vendor_id ?? $request->vendor_id) == $vendor->id ? 'selected' : '' }}>
                    {{ $vendor->name }} ({{ $vendor->client_code }})
                  </option>
                  @endforeach
                </select>
              @endif
            </div>

            <div class="col-md-4">
              <label for="weight" class="form-label">Select Weight</label>
              <select name="weight" id="weight" class="form-control select2" {{ empty($weights) ? 'disabled' : '' }}>
                <option value="">Choose Weight...</option>
                @foreach($weights as $weight)
                <option value="{{ $weight }}" {{ $request->weight == $weight ? 'selected' : '' }}>
                  {{ $weight }} KG
                </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-end gap-2">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bx bx-search"></i> Compare Rates
              </button>
              @if($request->vendor_id || $request->weight)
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
                  Rate Comparison for Weight: <span class="rate-badge">{{ $request->weight }} KG</span>
                </h6>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table comparison-table">
                    <thead>
                      <tr>
                        <th class="text-center">Company</th>
                        <th class="text-center">Within City</th>
                        <th class="text-center">Within State</th>
                        <th class="text-center">Regional</th>
                        <th class="text-center">Metro to Metro</th>
                        <th class="text-center">Rest of India</th>
                        <th class="text-center">North East & JK</th>
                        <th class="text-center">Cod Charges </th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($comparisonData as $data)
                      <tr>
                        <td class="fw-bold text-dark">{{ $data['company_name'] }}</td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['within_city']) ? '' : 'n-a' }}">
                            {{ $data['rates']['within_city'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['within_state']) ? '' : 'n-a' }}">
                            {{ $data['rates']['within_state'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['regional']) ? '' : 'n-a' }}">
                            {{ $data['rates']['regional'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['metro']) ? '' : 'n-a' }}">
                            {{ $data['rates']['metro'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['roi']) ? '' : 'n-a' }}">
                            {{ $data['rates']['roi'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['ne_jk']) ? '' : 'n-a' }}">
                            {{ $data['rates']['ne_jk'] ?? 'N/A' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="rate-badge {{ isset($data['rates']['cod_charges']) ? '' : 'n-a' }}">
                            {{ $data['rates']['cod_charges'] ?? 'N/A' }}
                          </span>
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
        @elseif($vendor_id && $request->weight)
        <div class="alert alert-warning" role="alert">
          <i class="bx bx-info-circle me-2"></i>
          No rate data found for the selected weight <strong>{{ $request->weight }} KG</strong> in this rate cart.
        </div>
        @elseif($vendor_id)
        @if($rate_cart_id)
        <div class="alert alert-info" role="alert">
          <i class="bx bx-info-circle me-2"></i>
          Please select a weight to view the rate comparison.
        </div>
        @else
        <div class="alert alert-danger" role="alert">
          <i class="bx bx-error me-2"></i>
          No rate card assigned to this vendor.
        </div>
        @endif
        @else
        <div class="text-center py-5">
          <i class="bx bx-search-alt-2 display-1 text-muted"></i>
          <h4 class="text-muted mt-3">Select Vendor and Weight to Compare</h4>
          <p class="text-muted">Choose a vendor and weight from the dropdowns above to view detailed rate comparison from their assigned rate card.</p>
        </div>
        @endif

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
      placeholder: "Search...",
      allowClear: true,
      width: '100%'
    });

    // Handle Vendor Change
    $('#vendor_id').on('change', function() {
      if (this.value) {
        // Auto-submit form to load weights
        const form = this.closest('form');
        const weightSelect = document.getElementById('weight');
        if (weightSelect) {
          weightSelect.value = ''; // Clear weight selection
        }
        form.submit();
      } else {
        // Disable weight dropdown if no vendor selected
        const weightSelect = document.getElementById('weight');
        if (weightSelect) {
          weightSelect.disabled = true;
        }
      }
    });
  });
</script>
@endpush