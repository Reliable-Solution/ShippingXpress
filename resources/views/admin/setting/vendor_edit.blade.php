@extends('layouts/contentNavbarLayout')
@php
$moduleName = 'Client Manegement';
@endphp


@section('title', __('Edit Client'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />

<style>
    #rate_cart_id {
        border: 2px solid #ec1842 !important;
        box-shadow: 0 0 5px rgba(236, 24, 66, 0.4);
    }
</style>

@endsection

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
          <div class="head-label text-center">
            <h5 class="card-title mb-0">{{ __('Edit Client') }}</h5>
          </div>
      </div>

      <div class="card-datatable table-responsive">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    <ul>
                        <li>{{ Session::get('success') }}</li>
                    </ul>
                </div>
            @endif
            @if (Session::has('error'))
                <div class="alert alert-danger">
                    <ul>
                        <li>{{ Session::get('error') }}</li>
                    </ul>
                </div>
            @endif
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <form action="{{ route('admin.updateVendor', $vendor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? 'vendorIndex' }}">
                            <div class="row g-3">
                                <!-- Basic Information Section -->
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Basic Information') }}</h5>
                                </div>
                                <div class="col-md-6">
                                    <label for="your-name" class="form-label">{{ __('Name') }}</label>
                                    <input type="text" class="form-control" id="vendorName" name="vendorName" placeholder="Enter VendorName" value="{{ $vendor->name }}" required>
                                    @if($errors->has('vendorName'))
                                        <div class="error">{{ $errors->first('vendorName') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-email" class="form-label">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" id="Email" name="Email" placeholder="Enter Email" value="{{ $vendor->email }}" required>
                                    @if($errors->has('Email'))
                                        <div class="error">{{ $errors->first('Email') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-surname" class="form-label">{{ __('Mobile No.') }}</label>
                                    <input type="number" class="form-control" id="MobileNo" name="MobileNo" placeholder="Enter Mobile No." value="{{ $vendor->mobile_no }}" required>
                                    @if($errors->has('MobileNo'))
                                        <div class="error">{{ $errors->first('MobileNo') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="company" class="form-label">{{ __('Company') }}</label>
                                    <input type="text" class="form-control" id="company" name="company" placeholder="Enter Company Name" value="{{ $vendor->company }}">
                                    @if($errors->has('company'))
                                        <div class="error">{{ $errors->first('company') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">{{ __('Gender') }}</label>
                                    <select class="form-select" id="gender" name="gender">
                                        <option value="">{{ __('Select Gender') }}</option>
                                        <option value="male" {{ $vendor->gender == 'male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                                        <option value="female" {{ $vendor->gender == 'female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                                        <option value="other" {{ $vendor->gender == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                                    </select>
                                    @if($errors->has('gender'))
                                        <div class="error">{{ $errors->first('gender') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                     <label for="password" class="form-label">{{ __('Password') }}</label>
                                     <div class="input-group">
                                         <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" value="{{ $vendor->plain_password }}">
                                         <button class="btn btn-outline-secondary toggle-password" type="button" onclick="togglePasswordVisibility('password')">
                                             <i class="fa fa-eye-slash"></i>
                                         </button>
                                     </div>
                                     @if($errors->has('password'))
                                         <div class="error">{{ $errors->first('password') }}</div>
                                     @endif
                                     <small class="text-muted">Leave blank to keep current password</small>
                                 </div>
                                <div class="col-md-6">
                                    <label for="profile_photo" class="form-label">{{ __('Client Image') }}</label>
                                    <input type="file" class="form-control" id="profile_photo" name="profile_photo_path" accept="image/*" onchange="previewImage(this)">
                                    @if($errors->has('profile_photo_path'))
                                        <div class="error">{{ $errors->first('profile_photo_path') }}</div>
                                    @endif
                                    @if($vendor->profile_photo_path)
                                        <div class="mt-2">
                                            <img src="{{ asset($vendor->profile_photo_path) }}" alt="Current Profile" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="rate_cart_id" class="form-label">Rate Cart</label>
                                    <select name="rate_cart_id" id="rate_cart_id" class="form-select" required>
                                        @foreach($rateCarts as $cart)
                                            <option value="{{ $cart->id }}" data-type="{{ $cart->type }}"
                                                {{ ($vendorRateCartAssignment && $vendorRateCartAssignment->rate_cart_id == $cart->id) ? 'selected' : '' }}>
                                                {{ ucfirst($cart->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="rate_cart_type" id="rate_cart_type" value="">
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="1" {{ $vendor->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $vendor->status == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <!-- Wallet Adjustment Section -->
                                <div class="col-12 mt-4">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Wallet Adjustment') }}</h5>
                                    <div class="alert alert-info py-2 px-3">
                                        <strong>Current Wallet Balance:</strong> {{ number_format($vendor->wallet_balance ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="credit" class="form-label">Credit (Add Money)</label>
                                    <input type="number" step="0.01" class="form-control" id="credit" name="credit" placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label for="debit" class="form-label">Debit (Deduct Money)</label>
                                    <input type="number" step="0.01" class="form-control" id="debit" name="debit" placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label for="wallet_description" class="form-label">Wallet Description</label>
                                    <input type="text" class="form-control" id="wallet_description" name="wallet_description" placeholder="Reason for adjustment">
                                </div>

                                <!-- Address Section -->
                                <div class="col-12 mt-4">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Address') }}</h5>
                                </div>
                                <div class="col-md-6">
                                    <label for="address" class="form-label">{{ __('Address') }}</label>
                                    <textarea class="form-control" id="address" name="address" rows="2" placeholder="Enter Address">{{ $vendor->address }}</textarea>
                                    @if($errors->has('address'))
                                        <div class="error">{{ $errors->first('address') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="zip_code" class="form-label">{{ __('Zip Code') }}</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" placeholder="Enter Zip Code" value="{{ $vendor->zip_code }}">
                                    @if($errors->has('zip_code'))
                                        <div class="error">{{ $errors->first('zip_code') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">{{ __('City') }}</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Enter City" value="{{ $vendor->city }}">
                                    @if($errors->has('city'))
                                        <div class="error">{{ $errors->first('city') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="state" class="form-label">{{ __('State') }}</label>
                                    <input type="text" class="form-control" id="state" name="state" placeholder="Enter State" value="{{ $vendor->state }}">
                                    @if($errors->has('state'))
                                        <div class="error">{{ $errors->first('state') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label">{{ __('Country') }}</label>
                                    <input type="text" class="form-control" id="country" name="country" placeholder="Enter Country" value="{{ $vendor->country }}">
                                    @if($errors->has('country'))
                                        <div class="error">{{ $errors->first('country') }}</div>
                                    @endif
                                </div>

                                <div id="custom-rate-table-section" style="display:none;" class="col-12 mt-4">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="cod_amount" class="form-label">COD Amount</label>
                                            <input type="number" step="0.01" name="cod_amount" id="cod_amount" class="form-control form-control-lg" value="{{ $vendor->cod_amount ?? 0 }}" placeholder="0.00" required>
                                        </div>
                                    </div>
                                    <h6 class="mb-3">Rate Table</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="rate-items-table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="min-width: 120px;">Weight</th>
                                                    <th style="min-width: 140px;">Surface Rate</th>
                                                    <th style="min-width: 140px;">Air Rate</th>
                                                    <th style="min-width: 140px;">COD Charge</th>
                                                    <th style="min-width: 120px;">COD %</th>
                                                    <th style="min-width: 140px;">RTO Amount</th>
                                                    <th style="min-width: 100px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($vendorRateCarts->count() > 0)
                                                    @foreach($vendorRateCarts as $item)
                                                        <tr>
                                                            <td><input type="text" name="weights[]" value="{{ $item->weight }}" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                                            <td><input type="number" step="0.01" name="surface_rates[]" value="{{ $item->surface_rate }}" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="number" step="0.01" name="air_rates[]" value="{{ $item->air_rate }}" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="text" name="cod_charges[]" value="{{ $item->cod_charge }}" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="text" name="cod_percents[]" value="{{ $item->cod_percent }}" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                                            <td><input type="text" name="rto_amounts[]" value="{{ $item->rto_amount }}" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i> Remove</button></td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    @foreach([0.5,1,2,3,5,10,15,20] as $defaultWeight)
                                                        <tr>
                                                            <td><input type="text" name="weights[]" value="{{ $defaultWeight }}" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                                            <td><input type="number" step="0.01" name="surface_rates[]" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="number" step="0.01" name="air_rates[]" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="text" name="cod_charges[]" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><input type="text" name="cod_percents[]" class="form-control form-control-lg" style="min-width: 100px;" required></td>
                                                            <td><input type="text" name="rto_amounts[]" class="form-control form-control-lg" style="min-width: 120px;" required></td>
                                                            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i> Remove</button></td>
                                                            </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm mt-3" id="add-row"><i class="bx bx-plus"></i> Add Row</button>
                                </div>

                                <div class="col-12 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.vendorIndex') }}" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const previewContainer = input.parentElement.querySelector('.mt-2') || document.createElement('div');
        previewContainer.className = 'mt-2';

        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <img src="${e.target.result}" alt="Image Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
            `;
        }

        if (!input.parentElement.querySelector('.mt-2')) {
            input.parentElement.appendChild(previewContainer);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

function toggleCustomRateTable() {
    var select = document.getElementById('rate_cart_id');
    var selectedOption = select.options[select.selectedIndex];
    var type = selectedOption.getAttribute('data-type');
    var customSection = document.getElementById('custom-rate-table-section');
    var rateCartTypeField = document.getElementById('rate_cart_type');

    // Set the hidden field value
    rateCartTypeField.value = type;

    if (type === 'custom') {
        customSection.style.display = '';
        // Enable required validation for custom rate inputs
        var customInputs = customSection.querySelectorAll('input[required]');
        customInputs.forEach(function(input) {
            input.required = true;
        });
    } else {
        customSection.style.display = 'none';
        // Disable required validation for custom rate inputs when not custom
        var customInputs = customSection.querySelectorAll('input[required]');
        customInputs.forEach(function(input) {
            input.required = false;
        });
    }
}
document.getElementById('rate_cart_id').addEventListener('change', toggleCustomRateTable);
document.addEventListener('DOMContentLoaded', function() {
    // Initialize based on current selection
    toggleCustomRateTable();

    // Also handle the case where the page loads with a non-custom selection
    var select = document.getElementById('rate_cart_id');
    var selectedOption = select.options[select.selectedIndex];
    var type = selectedOption.getAttribute('data-type');
    if (type !== 'custom') {
        var customSection = document.getElementById('custom-rate-table-section');
        var customInputs = customSection.querySelectorAll('input[required]');
        customInputs.forEach(function(input) {
            input.required = false;
        });
    }

    // Add form submission debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log('Form submitted');
        console.log('Rate cart ID:', document.getElementById('rate_cart_id').value);
        console.log('Rate cart type:', document.getElementById('rate_cart_type').value);

        // Ensure proper validation before submission
        var select = document.getElementById('rate_cart_id');
        var selectedOption = select.options[select.selectedIndex];
        var type = selectedOption.getAttribute('data-type');
        var customSection = document.getElementById('custom-rate-table-section');

        if (type !== 'custom') {
            // For non-custom rate carts, disable validation on hidden inputs
            var customInputs = customSection.querySelectorAll('input[required]');
            customInputs.forEach(function(input) {
                input.required = false;
            });
        }

        // Log all form data
        var formData = new FormData(this);
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
    });

    document.getElementById('add-row').onclick = function() {
        var table = document.getElementById('rate-items-table').getElementsByTagName('tbody')[0];
        var row = table.insertRow();
        var inputNames = ['weights','surface_rates','air_rates','cod_charges','cod_percents','rto_amounts'];
        var inputTypes = ['text', 'number', 'number', 'text', 'text', 'text'];
        var stepValues = ['', '0.01', '0.01', '', '', ''];
        var minWidths = ['100px', '120px', '120px', '120px', '100px', '120px'];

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
    });
});

window.togglePasswordVisibility = function(inputId) {
    const input = document.getElementById(inputId);
    const button = event.currentTarget;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
};
</script>
@endsection
