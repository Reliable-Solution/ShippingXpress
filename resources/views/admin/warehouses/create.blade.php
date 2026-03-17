@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'create Warehouse';
@endphp

@section('title', 'Add Warehouse')

@section('content')w
<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Add New Warehouse</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.warehouses.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Basic Information --}}
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="CompanyName" class="form-label">Company Name *</label>
                <input type="text" name="CompanyName" id="CompanyName" class="form-control form-control-lg"
                       value="{{ old('CompanyName') }}" required>
                @error('CompanyName')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="warehouse_name" class="form-label">Warehouse Name *</label>
                <input type="text" name="warehouse_name" id="warehouse_name" class="form-control form-control-lg"
                       value="{{ old('warehouse_name') }}" required>
                @error('warehouse_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="logisticsName" class="form-label">Logistics Partner</label>
                <select name="logisticsName" id="logisticsName" class="form-control form-control-lg">
                  <option value="">Select Logistics Partner</option>
                  <option value="xpressbees" {{ old('logisticsName') == 'xpressbees' ? 'selected' : '' }}>Xpressbees</option>
                  <option value="ekart" {{ old('logisticsName') == 'ekart' ? 'selected' : '' }}>Ekart</option>
                  <option value="delhivery" {{ old('logisticsName') == 'delhivery' ? 'selected' : '' }}>Delhivery</option>
                  <option value="dtdc" {{ old('logisticsName') == 'dtdc' ? 'selected' : '' }}>DTDC</option>
                </select>
                @error('logisticsName')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Contact Information --}}
          <div class="row mb-4">
            @if(auth()->user()->type == 0 || auth()->user()->type == 2)
            <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Select Vendor</label>
                <select name="contact_name" id="contact_name" class="form-control form-control-lg">
                  <option value="">Select Vendor</option>
                  @foreach(\App\Models\User::where('type', 1)->get() as $vendor)
                    <option value="{{ $vendor->id }}" {{ old('contact_name') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                  @endforeach
                </select>
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            @else
            <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Contact Name</label>
                <input type="text" class="form-control form-control-lg" value="{{ auth()->user()->name }}" readonly>
                <input type="hidden" name="contact_name" value="{{ auth()->user()->id }}">
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            @endif
            <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_number" class="form-label">Contact Number</label>
                <input type="text" name="contact_number" id="contact_number" class="form-control form-control-lg"
                       value="{{ old('contact_number', auth()->user()->type == 1 ? auth()->user()->mobile_no : '') }}" {{ auth()->user()->type == 1 ? 'readonly' : '' }}>
                @error('contact_number')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Address Information --}}
          <h6 class="mt-4 mb-3">Address Information</h6>
          <div class="row mb-4">
            <div class="col-12">
              <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" id="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                @error('address')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-3">
              <div class="mb-3">
                <label for="zip_code" class="form-label">Zip Code</label>
                <input type="text" name="zip_code" id="zip_code" class="form-control form-control-lg"
                       value="{{ old('zip_code') }}">
                @error('zip_code')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" name="city" id="city" class="form-control form-control-lg"
                       value="{{ old('city') }}">
                @error('city')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="state" class="form-label">State</label>
                <input type="text" name="state" id="state" class="form-control form-control-lg"
                       value="{{ old('state') }}">
                @error('state')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="country" class="form-label">Country *</label>
                <input type="text" name="country" id="country" class="form-control form-control-lg"
                       value="{{ old('country', 'India') }}" required>
                @error('country')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Label Settings --}}
          <h6 class="mt-4 mb-3">Label Settings</h6>
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="label_logo" class="form-label">Label Logo</label>
                <input type="file" name="label_logo" id="label_logo" class="form-control" accept="image/*">
                <small class="text-muted">Supported formats: JPG, JPEG, PNG, WEBP (Max: 2MB)</small>
                @error('label_logo')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="label_note" class="form-label">Label Note</label>
                <input type="text" name="label_note" id="label_note" class="form-control form-control-lg"
                       value="{{ old('label_note') }}" placeholder="Additional note for label">
                @error('label_note')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Label Display Options --}}
          <div class="row mb-4">
            <div class="col-12">
              <label class="form-label">Label Display Options</label>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_end_customer_contact_number]"
                           id="hide_end_customer_contact_number" value="1" {{ old('label_settings.Hide_end_customer_contact_number') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_end_customer_contact_number">Hide End Customer Contact Number in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_warehouse_address]"
                           id="hide_warehouse_address" value="1" {{ old('label_settings.Hide_warehouse_address') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_warehouse_address">Hide Warehouse Address in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_warehouse_mobile_number]"
                           id="hide_warehouse_mobile_number" value="1" {{ old('label_settings.Hide_warehouse_mobile_number') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_warehouse_mobile_number">Hide Warehouse Mobile Number in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_product_details]"
                           id="hide_product_details" value="1" {{ old('label_settings.Hide_product_details') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_product_details">Hide Product Details in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_amount]"
                           id="hide_amount" value="1" {{ old('label_settings.Hide_amount') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_amount">Hide Amount in Label</label>
                  </div>
                </div>
                <div class="col-md-12w">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_dimensions]"
                           id="hide_dimensions" value="1" {{ old('label_settings.Hide_dimensions') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_dimensions">Hide Weight in Label</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="label_settings[Hide_logo]"
                           id="hide_logo" value="1" {{ old('label_settings.Hide_logo') ? 'checked' : '' }}>
                    <label class="form-check-label" for="hide_logo">Hide Logo in Label</label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Status Settings --}}
          <h6 class="mt-4 mb-3">Status Settings</h6>
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-control form-control-lg" required>
                  <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="is_default" class="form-label">Set as Default *</label>
                <select name="is_default" id="is_default" class="form-control form-control-lg" required>
                  <option value="0" {{ old('is_default', '0') == '0' ? 'selected' : '' }}>No</option>
                  <option value="1" {{ old('is_default') == '1' ? 'selected' : '' }}>Yes</option>
                </select>
                @error('is_default')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          {{-- Submit Buttons --}}
          <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bx bx-save"></i> Save Warehouse
            </button>
            <a href="{{ route('admin.warehouses.index') }}" class="btn btn-outline-secondary btn-lg">
              <i class="bx bx-arrow-back"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
