@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Add Rate Card';
@endphp


@section('title', 'Add Rate Cart')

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
$companies = ['Xpressbees','Ekart Logistics','Delhivery Surface','Delhivery Air', 'Delhivery B2B', 'DTDC Surface', 'DTDC AIR', 'Amazon Shipping', 'Shadowfax'];
@endphp

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">Add New Rate Card</h5></div>
      <div class="card-body">
        <form action="{{ route('admin.rate_carts.store') }}" method="POST">
          @csrf

          {{-- Rate Cart Name and Status --}}
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="name" class="form-label">Rate Card Name</label>
                <input type="text" name="name" id="name" class="form-control form-control-lg" required>
                @error('name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control form-control-lg" required>
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
                </select>
              </div>
            </div>
          </div>

          {{-- Company Rate Tables --}}
          <h6 class="mt-4 mb-3">Rate Tables</h6>

          @foreach($companies as $companyIndex => $company)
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
                      <th style="min-width: 100px;">Weight</th>
                      <th style="min-width: 100px;">Within City</th>
                      <th style="min-width: 100px;">Within State</th>
                      <th style="min-width: 100px;">Regional</th>
                      <th style="min-width: 100px;">Metro to Metro</th>
                      <th style="min-width: 100px;">Rest of India</th>
                      <th style="min-width: 100px;">North East & JK</th>
                      <th style="min-width: 100px;">COD Charges</th>
                      <th style="min-width: 50px;">COD Disabled</th>
                      <th style="min-width: 50px;">RTO Disabled</th>
                      <th style="min-width: 50px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <input type="number" step="0.1"
                          name="companies[{{ $companyIndex }}][rate_details][0.5][weight]"
                          value="0.5"
                          class="form-control weight-input"
                          required>
                      </td>

                      @foreach(['within_city','within_state','regional','metro','roi','ne_jk','cod_charges'] as $zone)
                        <td>
                            <input type="text"
                            name="companies[{{ $companyIndex }}][rate_details][0.5][{{ $zone }}]"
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
          <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <button type="submit" class="btn btn-primary btn-lg flex-fill">
              <i class="bx bx-save me-1"></i> Save 
            </button>
            <a href="{{ route('admin.rate_carts.index') }}" class="btn btn-outline-secondary btn-lg flex-fill">
              <i class="bx bx-arrow-back me-1"></i> Cancel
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
    const uniqueKey = 'new_' + Date.now(); // 🔥 create ONCE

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

      ${['within_city','within_state','regional','metro','roi','ne_jk','cod_charges'].map(zone => `
        <td>
          <input type="text"
            name="companies[${companyIndex}][rate_details][${uniqueKey}][${zone}]"
            class="form-control"
            placeholder="00|00"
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
  if (target.matches('input[name*="rate_details"][name*="[within_city]"], input[name*="rate_details"][name*="[within_state]"], input[name*="rate_details"][name*="[regional]"], input[name*="rate_details"][name*="[metro]"], input[name*="rate_details"][name*="[roi]"], input[name*="rate_details"][name*="[ne_jk]"], input[name*="rate_details"][name*="[cod_charges]"]')) {
    let value = target.value;
    const inputId = target.name;
    const prevValue = lastInputValues[inputId] || '';
    lastInputValues[inputId] = value;

    // Convert space to |
    if (value.includes(' ')) {
      value = value.replace(/\s/g, '|');
      target.value = value;
    }

    // Prevent multiple pipes
    if ((value.match(/\|/g) || []).length > 1) {
      const parts = value.split('|');
      target.value = parts[0] + '|' + parts.slice(1).join('');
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
