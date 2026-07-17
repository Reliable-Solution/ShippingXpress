@extends('layouts/contentNavbarLayout')

@section('title', 'Add Pickup Request')

@section('vendor-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .select2-container--default .select2-selection--single {
    height: 48px;
    border: 1px solid #d9dee3;
    border-radius: 0.5rem;
    padding-top: 10px;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 46px;
  }
</style>
@endsection

@section('vendor-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Add New Pickup Request</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.pickup-requests.store') }}" method="POST">
          @csrf

          {{-- User Selection for Admin --}}
          @if(auth()->user()->type == 0 || auth()->user()->type == 2)
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="user_id" class="form-label">Select Client *</label>
                <select name="user_id" id="user_id" class="form-control form-control-lg" required>
                  <option value="">Select Client</option>
                  @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                  @endforeach
                </select>
                @error('user_id')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
          @endif

          {{-- Basic Information --}}
          <div class="row mb-4">
            @if(auth()->user()->type == 0 || auth()->user()->type == 2)
            {{-- <div class="col-md-6">
              <div class="mb-3">
                <label for="user_id" class="form-label">User *</label>
                <select name="user_id" id="user_id" class="form-control form-control-lg" required>
                  <option value="">Select User</option>
                  @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                      {{ $user->name }} ({{ $user->email }})
                    </option>
                  @endforeach
                </select>
                @error('user_id')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div> --}}
            <div class="col-md-6">
            @else
            <div class="col-md-6">
            @endif
            <div class="mb-3">
                <label for="shipping_company" class="form-label">Shipping Company *</label>
              <select name="shipping_company" id="shipping_company" class="form-control form-control-lg" required>
                  <option value="">Select Shipping Company</option>                  <option value="delhivery" {{ old('shipping_company') == 'delhivery' ? 'selected' : '' }}>Delhivery</option>
                </select>
                @error('shipping_company')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            </div>
            @if(auth()->user()->type == 0)
            <div class="col-md-6">
            @else
            <div class="col-md-6">
            @endif
              <div class="mb-3">
                <label for="warehouse_location" class="form-label">Warehouse Location *</label>
                <select name="warehouse_location" id="warehouse_location" class="form-control form-control-lg" required>
                  <option value="">Select Warehouse</option>
                  @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->warehouse_name }}" {{ old('warehouse_location') == $warehouse->warehouse_name ? 'selected' : '' }}>
                      {{ $warehouse->warehouse_name }}, {{ $warehouse->address }}, {{ $warehouse->city }}, {{ $warehouse->state }}
                    </option>
                  @endforeach
                </select>
                @error('warehouse_location')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Package Information --}}
          <div class="row mb-4">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="expected_package" class="form-label">Expected Packages *</label>
                <input type="number" name="expected_package" id="expected_package" class="form-control form-control-lg"
                       value="{{ old('expected_package') }}" min="1" required>
                @error('expected_package')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="type" class="form-label">Type *</label>
                <select name="type" id="type" class="form-control form-control-lg" required>
                  <option value="">Select Type</option>
                  <option value="B2B" {{ old('type') == 'B2B' ? 'selected' : '' }}>B2B</option>
                  <option value="B2C" {{ old('type') == 'B2C' ? 'selected' : '' }}>B2C</option>
                </select>
                @error('type')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-control form-control-lg" required>
                  <option value="open" {{ old('status', 'open') == 'open' ? 'selected' : '' }}>Open</option>
                  <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Pickup Schedule --}}
          <h6 class="mt-4 mb-3">Pickup Schedule</h6>
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="pickup_date" class="form-label">Pickup Date *</label>
                <input type="date" name="pickup_date" id="pickup_date" class="form-control form-control-lg"
                       value="{{ old('pickup_date') }}" min="{{ date('Y-m-d') }}" required>
                @error('pickup_date')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="pickup_time" class="form-label">Pickup Time *</label>
                <input type="time" name="pickup_time" id="pickup_time" class="form-control form-control-lg"
                       value="{{ old('pickup_time') }}" required>
                @error('pickup_time')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
            <button type="submit" class="btn btn-primary btn-md flex-fill">
              <i class="bx bx-save me-1"></i> Save Pickup Request
            </button>
            <a href="{{ route('admin.pickup-requests.index') }}" class="btn btn-outline-secondary btn-md flex-fill">
              <i class="bx bx-arrow-back me-1"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('#user_id').select2({
        placeholder: 'Select Client',
        allowClear: true
    });

    $('#warehouse_location').select2({
        placeholder: 'Select Warehouse',
        allowClear: true
    });

    @if(auth()->user()->type == 0)
    $('#user_id').change(function() {
        var userId = $(this).val();
        var warehouseSelect = $('#warehouse_location');

        if (userId) {
            warehouseSelect.html('<option value="">Loading...</option>');
            warehouseSelect.trigger('change');

            $.ajax({
                url: '/pickup-requests/get-warehouses',
                type: 'GET',
                data: { user_id: userId },
                success: function(data) {
                    warehouseSelect.html('<option value="">Select Warehouse</option>');
                    $.each(data, function(index, warehouse) {
                        var displayText = warehouse.warehouse_name + ', ' + warehouse.address + ', ' + warehouse.city + ', ' + warehouse.state;
                        warehouseSelect.append('<option value="' + warehouse.warehouse_name + '">' + displayText + '</option>');
                    });
                    warehouseSelect.trigger('change');
                },
                error: function() {
                    warehouseSelect.html('<option value="">Error loading warehouses</option>');
                    warehouseSelect.trigger('change');
                }
            });
        } else {
            warehouseSelect.html('<option value="">Select Warehouse</option>');
            warehouseSelect.trigger('change');
        }
    });
    @endif
});
</script>
@endsection
