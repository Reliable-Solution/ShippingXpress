@extends('layouts/contentNavbarLayout')
@php
$moduleName = 'Edit Rate Card';
@endphp


@section('title', 'Edit Rate Cart')

@section('content')
<style>
  @media (max-width: 768px) {
    .rate-table th, .rate-table td {
      padding: 0.5rem 0.25rem !important;
      font-size: 0.75rem !important;
    }
    .rate-table input.form-control {
      padding: 0.4rem 0.5rem !important;
      font-size: 0.8rem !important;
      min-width: 80px;
    }
    .card-header h6 {
      font-size: 0.9rem;
    }
  }
</style>

@php
$companies = ['Xpressbees','Ekart Logistics','Delhivery Surface','Delhivery Air', 'DTDC Surface', 'DTDC AIR'];
@endphp

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">Edit Rate Cart</h5></div>
      <div class="card-body">
        <form action="{{ route('admin.rate_carts.update', $rateCart->id) }}" method="POST">
          @csrf

          {{-- Rate Cart Name and Status --}}
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="name" class="form-label">Rate Cart Name</label>
                <input type="text" name="name" id="name" class="form-control form-control-lg" value="{{ $rateCart->name }}" required>
                @error('name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control form-control-lg" required>
                  <option value="1" {{ $rateCart->status == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ $rateCart->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
          </div>

          {{-- Company Rate Tables --}}
          <h6 class="mt-4 mb-3">Rate Tables</h6>

          @foreach($companies as $companyIndex => $company)
          @php
            $companyData = $items->where('company_name', $company)->first();
            $rateDetails = $companyData ? $companyData->rate_details : [];
          @endphp
          <div class="card mb-4">
            <div class="card-header">
              <h6 class="mb-0">{{ $company }}</h6>
            </div>

            <div class="card-body">
              {{-- Hidden company name for backend --}}
              <input type="hidden" name="companies[{{ $companyIndex }}][company_name]" value="{{ $company }}">

              <div class="table-responsive">
                <table class="table table-bordered rate-table" data-company="{{ $companyIndex }}">
                  <thead class="table-light">
                    <tr>
                      <th>Weight</th>
                      <th>Within City</th>
                      <th>Within State</th>
                      <th>Metro to Metro</th>
                      <th>Rest of India</th>
                      <th>North East & JK</th>
                      <th>COD Charges</th>
                      <th>COD Disabled</th>
                      <th>RTO Disabled</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if(!empty($rateDetails))
                      @foreach($rateDetails as $weight => $rates)
                      <tr>
                        <td>
                          <input type="number" step="0.1"
                            name="companies[{{ $companyIndex }}][rate_details][{{ $weight }}][weight]"
                            value="{{ $weight }}"
                            class="form-control weight-input"
                            required>
                        </td>

                        @foreach(['within_city','within_state','metro','roi','ne_jk','cod_charges'] as $zone)
                          <td>
                              <input type="text"
                              name="companies[{{ $companyIndex }}][rate_details][{{ $weight }}][{{ $zone }}]"
                              value="{{ $rates[$zone] ?? '' }}"
                              class="form-control"
                              placeholder="00|00"
                              required>
                          </td>
                          @endforeach

                          <td>
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" name="companies[{{ $companyIndex }}][rate_details][{{ $weight }}][cod_disabled]" value="1" {{ isset($companyData->cod_disabled) && $companyData->cod_disabled ? 'checked' : '' }}>
                            </div>
                          </td>
                          <td>
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" name="companies[{{ $companyIndex }}][rate_details][{{ $weight }}][rto_disabled]" value="1" {{ isset($companyData->rto_disabled) && $companyData->rto_disabled ? 'checked' : '' }}>
                            </div>
                          </td>

                          <td>
                              <button type="button" class="btn btn-danger btn-sm remove-row">
                              <i class="bx bx-trash"></i>
                              </button>
                          </td>
                          </tr>
                      @endforeach
                    @else
                      <tr>
                        <td>
                          <input type="number" step="0.1"
                            name="companies[{{ $companyIndex }}][rate_details][{{ $weight ?? '0.5' }}][weight]"
                            value="{{ $weight ?? '0.5' }}"
                            class="form-control weight-input"
                            required>
                        </td>

                        @foreach(['within_city','within_state','metro','roi','ne_jk','cod_charges'] as $zone)
                          <td>
                              <input type="text"
                              name="companies[{{ $companyIndex }}][rate_details][{{ $weight ?? '0.5' }}][{{ $zone }}]"
                              value="{{ $rates[$zone] ?? '' }}"
                              class="form-control"
                              placeholder="00|00"
                              required>
                          </td>
                          @endforeach

                          <td>
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" name="companies[{{ $companyIndex }}][rate_details][0.5][cod_disabled]" value="1">
                            </div>
                          </td>
                          <td>
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" name="companies[{{ $companyIndex }}][rate_details][0.5][rto_disabled]" value="1">
                            </div>
                          </td>

                          <td>
                              <button type="button" class="btn btn-danger btn-sm remove-row">
                              <i class="bx bx-trash"></i>
                              </button>
                          </td>
                          </tr>
                    @endif
                  </tbody>
                </table>
              </div>

              <button type="button"
                class="btn btn-secondary btn-sm add-row" style="margin-top: 15px;"
                data-company="{{ $companyIndex }}">
                <i class="bx bx-plus"></i> Add Row
              </button>
            </div>
          </div>
          @endforeach

          {{-- Submit buttons --}}
          <div class="mt-3">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bx bx-save"></i> Update Rate Cart
            </button>
            <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-outline-secondary btn-lg">
              <i class="bx bx-arrow-back"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.add-row').forEach(button => {
  button.addEventListener('click', function () {
    const companyIndex = this.dataset.company;
    const table = document.querySelector(`table[data-company="${companyIndex}"] tbody`);
    const uniqueKey = 'new_' + Date.now();

    let row = document.createElement('tr');

    row.innerHTML = `
      <td>
        <input type="number" step="0.1"
          name="companies[${companyIndex}][rate_details][${uniqueKey}][weight]"
          class="form-control weight-input"
          placeholder="0.5"
          data-key="${uniqueKey}"
          required>
      </td>

      ${['within_city','within_state','metro','roi','ne_jk','cod_charges'].map(zone => `
        <td>
          <input type="text"
            name="companies[${companyIndex}][rate_details][${uniqueKey}][${zone}]"
            class="form-control"
            placeholder="20|12"
            required>
        </td>
      `).join('')}

      <td>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="companies[${companyIndex}][rate_details][${uniqueKey}][cod_disabled]" value="1">
        </div>
      </td>
      <td>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="companies[${companyIndex}][rate_details][${uniqueKey}][rto_disabled]" value="1">
        </div>
      </td>

      <td>
        <button type="button" class="btn btn-danger btn-sm remove-row">
          <i class="bx bx-trash"></i>
        </button>
      </td>
    `;

    table.appendChild(row);
  });
});

let lastInputValues = {};

document.addEventListener('input', function (e) {
  const target = e.target;
  
  // Handle weight input changes
  if (target.classList.contains('weight-input')) {
    const row = target.closest('tr');
    const companyIndex = row.closest('table').dataset.company;
    const weight = target.value || 'temp_' + Date.now();

    row.querySelectorAll('input[name*="[rate_details]"]').forEach(input => {
      const nameMatch = input.name.match(/\[([^\]]+)\]$/);
      if (nameMatch) {
        const fieldName = nameMatch[1];
        input.name = `companies[${companyIndex}][rate_details][${weight}][${fieldName}]`;
      }
    });
    return;
  }

  // Auto-format rate inputs with | separator
  if (target.matches('input[name*="rate_details"][name*="[within_city]"], input[name*="rate_details"][name*="[within_state]"], input[name*="rate_details"][name*="[metro]"], input[name*="rate_details"][name*="[roi]"], input[name*="rate_details"][name*="[ne_jk]"], input[name*="rate_details"][name*="[cod_charges]"]')) {
    let value = target.value;
    const inputId = target.name;
    const prevValue = lastInputValues[inputId] || '';
    lastInputValues[inputId] = value;

    // Determine if we are deleting
    const isDeleting = value.length < prevValue.length;

    if (!isDeleting) {
      // 1. If user typed 2 digits and no | exists, append |
      if (value.length === 2 && !value.includes('|') && /^\d+$/.test(value)) {
        target.value = value + '|';
      }
      
      // 2. Prevent multiple pipes
      if ((value.match(/\|/g) || []).length > 1) {
        target.value = value.replace(/\|$/, '');
      }
    }
  }
});

document.addEventListener('click', function (e) {
  if (e.target.closest('.remove-row')) {
    e.target.closest('tr').remove();
  }
});
</script>
@endpush
