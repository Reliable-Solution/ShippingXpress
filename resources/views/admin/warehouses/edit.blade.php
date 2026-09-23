@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Warehouse')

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
@if (\Session::has('success') && !\Session::has('error'))
<div class="alert alert-success alert-dismissible" role="alert">
    {!! \Session::get('success') !!}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (\Session::has('error'))
<div class="alert alert-danger alert-dismissible" role="alert">
    {!! \Session::get('error') !!}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Edit Warehouse</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.warehouses.update', $warehouse->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')



          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="CompanyName" class="form-label">Company Name *</label>
                <input type="text" name="CompanyName" id="CompanyName" class="form-control form-control-lg"
                       value="{{ old('CompanyName', $warehouse->CompanyName) }}" required readonly>
                @error('CompanyName')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="warehouse_name" class="form-label">Warehouse Name *</label>
                <input type="text" name="warehouse_name" id="warehouse_name" class="form-control form-control-lg"
                       value="{{ old('warehouse_name', $warehouse->warehouse_name) }}" required readonly>
                @error('warehouse_name')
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

                  {{-- Hidden input to actually submit the value --}}
                  <input type="hidden" name="contact_name" value="{{ old('contact_name', $warehouse->contact_name ?? '') }}">

                  {{-- Disabled select for display only --}}
                  <select id="contact_name" class="form-control form-control-lg" disabled>
                    <option value="">Select Vendor</option>
                    @foreach(\App\Models\User::where('type', 1)->get() as $vendor)
                      <option value="{{ $vendor->id }}" {{ old('contact_name', $warehouse->contact_name ?? '') == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->name }}
                      </option>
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
                       value="{{ old('contact_number', $warehouse->contact_number ?? (auth()->user()->type == 1 ? auth()->user()->mobile_no : '')) }}" {{ auth()->user()->type == 1 ? 'readonly' : '' }}>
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
                <textarea name="address" id="address" class="form-control" rows="3" readonly>{{ old('address', $warehouse->address) }}</textarea>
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
                       value="{{ old('zip_code', $warehouse->zip_code) }}" readonly>
                @error('zip_code')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" name="city" id="city" class="form-control form-control-lg"
                       value="{{ old('city', $warehouse->city) }}" readonly>
                @error('city')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="state" class="form-label">State</label>
                <input type="text" name="state" id="state" class="form-control form-control-lg"
                       value="{{ old('state', $warehouse->state) }}" readonly>
                @error('state')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-3">
              <div class="mb-3">
                <label for="country" class="form-label">Country *</label>
                <input type="text" name="country" id="country" class="form-control form-control-lg"
                       value="{{ old('country', $warehouse->country) }}" required readonly>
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
                @if($warehouse->label_logo)
                  <div class="mb-2">
                    <img src="{{ asset($warehouse->label_logo) }}" alt="Current Logo" class="img-thumbnail" style="max-height: 100px;">
                    <small class="text-muted d-block">Current logo</small>
                  </div>
                @endif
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
                       value="{{ old('label_note', $warehouse->label_note) }}" placeholder="Additional note for label">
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
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_end_customer_contact_number]"
                           id="Hide_end_customer_contact_number" value="1"
                           {{ old('label_settings.Hide_end_customer_contact_number', isset($warehouse->label_settings['Hide_end_customer_contact_number']) ? $warehouse->label_settings['Hide_end_customer_contact_number'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_end_customer_contact_number">Hide End Customer Contact Number in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_warehouse_address]"
                           id="Hide_warehouse_address" value="1"
                           {{ old('label_settings.Hide_warehouse_address', isset($warehouse->label_settings['Hide_warehouse_address']) ? $warehouse->label_settings['Hide_warehouse_address'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_warehouse_address">Hide Warehouse Address in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_warehouse_mobile_number]"
                           id="Hide_warehouse_mobile_number" value="1"
                           {{ old('label_settings.Hide_warehouse_mobile_number', isset($warehouse->label_settings['Hide_warehouse_mobile_number']) ? $warehouse->label_settings['Hide_warehouse_mobile_number'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_warehouse_mobile_number">Hide Warehouse Mobile Number in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_product_details]"
                           id="Hide_product_details" value="1"
                           {{ old('label_settings.Hide_product_details', isset($warehouse->label_settings['Hide_product_details']) ? $warehouse->label_settings['Hide_product_details'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_product_details">Hide Product Details in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_sku]"
                           id="Hide_sku" value="1"
                           {{ old('label_settings.Hide_sku', isset($warehouse->label_settings['Hide_sku']) ? $warehouse->label_settings['Hide_sku'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_sku">Hide SKU in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_quantity]"
                           id="Hide_quantity" value="1"
                           {{ old('label_settings.Hide_quantity', isset($warehouse->label_settings['Hide_quantity']) ? $warehouse->label_settings['Hide_quantity'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_quantity">Hide Quantity in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_discount]"
                           id="Hide_discount" value="1"
                           {{ old('label_settings.Hide_discount', isset($warehouse->label_settings['Hide_discount']) ? $warehouse->label_settings['Hide_discount'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_discount">Hide Discount in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_amount]"
                           id="Hide_amount" value="1"
                           {{ old('label_settings.Hide_amount', isset($warehouse->label_settings['Hide_amount']) ? $warehouse->label_settings['Hide_amount'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_amount">Hide Amount in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_dimensions]"
                           id="Hide_dimensions" value="1"
                           {{ old('label_settings.Hide_dimensions', isset($warehouse->label_settings['Hide_dimensions']) ? $warehouse->label_settings['Hide_dimensions'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_dimensions">Hide Weight in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_logo]"
                           id="Hide_logo" value="1"
                           {{ old('label_settings.Hide_logo', isset($warehouse->label_settings['Hide_logo']) ? $warehouse->label_settings['Hide_logo'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_logo">Hide Logo in Label</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-check">
                    <input class="form-check-input label-setting-check" type="checkbox" name="label_settings[Hide_GST]"
                           id="Hide_GST" value="1"
                           {{ old('label_settings.Hide_GST', isset($warehouse->label_settings['Hide_GST']) ? $warehouse->label_settings['Hide_GST'] : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="Hide_GST">Hide GST in Label</label>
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
                  <option value="1" {{ old('status', $warehouse->status) == '1' ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status', $warehouse->status) == '0' ? 'selected' : '' }}>Inactive</option>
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
                  <option value="0" {{ old('is_default', $warehouse->is_default) == '0' ? 'selected' : '' }}>No</option>
                  <option value="1" {{ old('is_default', $warehouse->is_default) == '1' ? 'selected' : '' }}>Yes</option>
                </select>
                @error('is_default')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <button type="submit" class="btn btn-primary btn-lg flex-fill">
              <i class="bx bx-save me-1"></i> Update Warehouse
            </button>
            <a href="{{ route('admin.warehouses.index') }}" class="btn btn-outline-secondary btn-lg flex-fill">
              <i class="bx bx-arrow-back me-1"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    @include('admin.warehouses._label_preview', ['warehouse' => $warehouse])
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const previewFields = {
        'label_note': 'preview-note-text',
        'warehouse_name': 'preview-warehouse-name-val',
        'address': 'preview-warehouse-address-val',
        'city': 'preview-warehouse-city-val',
        'state': 'preview-warehouse-state-val',
        'zip_code': 'preview-warehouse-pin-val',
        'contact_number': 'preview-warehouse-phone-val'
    };

    const settingChecks = {
        'Hide_end_customer_contact_number': 'preview-customer-contact',
        'Hide_warehouse_address': 'preview-warehouse-address',
        'Hide_warehouse_mobile_number': 'preview-warehouse-mobile',
        'Hide_product_details': 'preview-product-section',
        'Hide_sku': 'preview-sku-span',
        'Hide_quantity': 'preview-qty-span',
        'Hide_amount': 'preview-amount-box',
        'Hide_dimensions': 'preview-weight-box',
        'Hide_logo': 'preview-logo-box',
        'Hide_GST': 'preview-gst-box'
    };

    // Update text fields
    Object.keys(previewFields).forEach(fieldId => {
        const input = document.getElementById(fieldId);
        const previewEl = document.getElementById(previewFields[fieldId]);
        if (input && previewEl) {
            input.addEventListener('input', function() {
                previewEl.textContent = this.value;
                if (fieldId === 'label_note') {
                    document.getElementById('preview-note-section').style.display = this.value ? 'table-row' : 'none';
                }
            });
        }
    });

    // Update checkboxes
    Object.keys(settingChecks).forEach(checkId => {
        const checkbox = document.getElementById(checkId);
        const previewSection = document.getElementById(settingChecks[checkId]);
        if (checkbox && previewSection) {
            const updatePreview = () => {
                if (checkId === 'Hide_product_details') {
                    previewSection.style.display = checkbox.checked ? 'none' : 'table-row';
                } else if (checkId === 'Hide_sku' || checkId === 'Hide_quantity') {
                    previewSection.style.display = checkbox.checked ? 'none' : 'inline';
                } else {
                    previewSection.style.display = checkbox.checked ? 'none' : 'block';
                }
            };
            checkbox.addEventListener('change', updatePreview);
            updatePreview(); // Initial state
        }
    });

    // Handle discount hide in preview table
    const hideDiscountCheck = document.getElementById('Hide_discount');
    const previewDiscountTh = document.getElementById('preview-discount-th');
    const previewDiscountTd = document.getElementById('preview-discount-td');
    if (hideDiscountCheck && previewDiscountTh && previewDiscountTd) {
        const updateDiscountPreview = () => {
            const displayVal = hideDiscountCheck.checked ? 'none' : '';
            previewDiscountTh.style.display = displayVal;
            previewDiscountTd.style.display = displayVal;
        };
        hideDiscountCheck.addEventListener('change', updateDiscountPreview);
        updateDiscountPreview();
    }

    // Handle logo preview
    const logoInput = document.getElementById('label_logo');
    const previewLogoImg = document.getElementById('preview-logo-img');
    if (logoInput && previewLogoImg) {
        logoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewLogoImg.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initial check for label note
    const labelNoteInput = document.getElementById('label_note');
    if (labelNoteInput) {
        document.getElementById('preview-note-section').style.display = labelNoteInput.value ? 'table-row' : 'none';
    }

    // Auto-fetch City and State from Pincode/Zip Code
    $('#zip_code').on('input keyup change', function() {
        var pincode = $(this).val();
        if (pincode && pincode.length === 6) {
            $.ajax({
                type: 'POST',
                url: "{{ route('get_city_state', ':pincode') }}".replace(':pincode', pincode),
                data: { 'pincode': pincode, '_token': "{{ csrf_token() }}" },
                success: function(data) {
                    if (data && typeof data === 'object') {
                        if (data.city) {
                            $('#city').val(data.city);
                            var previewCity = document.getElementById('preview-warehouse-city-val');
                            if (previewCity) previewCity.textContent = data.city;
                        }
                        if (data.state) {
                            $('#state').val(data.state);
                            var previewState = document.getElementById('preview-warehouse-state-val');
                            if (previewState) previewState.textContent = data.state;
                        }
                    }
                }
            });
        }
    });
});
</script>
@endsection
