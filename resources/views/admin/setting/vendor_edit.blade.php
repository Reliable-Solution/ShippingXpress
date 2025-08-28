@extends('layouts/contentNavbarLayout')

@section('title', __('Edit Vendor'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
          <div class="head-label text-center">
            <h5 class="card-title mb-0">{{ __('Edit Vendor') }}</h5>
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
                            <div class="row g-3"> 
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
                                    <label for="profile_photo" class="form-label">{{ __('Vendor Image') }}</label>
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

                                <!-- Bank Details Section -->
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Bank Details') }}</h5>
                                </div>
                                <div class="col-md-6">
                                    <label for="account_holder_name" class="form-label">{{ __('Account Holder Name') }}</label>
                                    <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" value="{{ $vendor->vendorDetails->account_holder_name ?? '' }}">
                                    @if($errors->has('account_holder_name'))
                                        <div class="error">{{ $errors->first('account_holder_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="account_number" class="form-label">{{ __('Account Number') }}</label>
                                    <input type="text" class="form-control" id="account_number" name="account_number" value="{{ $vendor->vendorDetails->account_number ?? '' }}">
                                    @if($errors->has('account_number'))
                                        <div class="error">{{ $errors->first('account_number') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="ifsc_code" class="form-label">{{ __('IFSC Code') }}</label>
                                    <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" value="{{ $vendor->vendorDetails->ifsc_code ?? '' }}">
                                    @if($errors->has('ifsc_code'))
                                        <div class="error">{{ $errors->first('ifsc_code') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="bank_name" class="form-label">{{ __('Bank Name') }}</label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ $vendor->vendorDetails->bank_name ?? '' }}">
                                    @if($errors->has('bank_name'))
                                        <div class="error">{{ $errors->first('bank_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="branch_name" class="form-label">{{ __('Branch Name') }}</label>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name" value="{{ $vendor->vendorDetails->branch_name ?? '' }}">
                                    @if($errors->has('branch_name'))
                                        <div class="error">{{ $errors->first('branch_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="account_type" class="form-label">{{ __('Account Type') }}</label>
                                    <select class="form-select" id="account_type" name="account_type">
                                        <option value="">{{ __('Select Account Type') }}</option>
                                        <option value="Savings" {{ ($vendor->vendorDetails->account_type ?? '') == 'Savings' ? 'selected' : '' }}>{{ __('Savings') }}</option>
                                        <option value="Current" {{ ($vendor->vendorDetails->account_type ?? '') == 'Current' ? 'selected' : '' }}>{{ __('Current') }}</option>
                                    </select>
                                    @if($errors->has('account_type'))
                                        <div class="error">{{ $errors->first('account_type') }}</div>
                                    @endif
                                </div>

                                <!-- ID Proof Section -->
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('ID Proof') }}</h5>
                                </div>
                                <div class="col-md-12">
                                    <label for="id_proof" class="form-label">{{ __('Upload ID Proof (Max 2 images)') }}</label>
                                    <input type="file" class="form-control" id="id_proof" name="id_proof[]" accept="image/*" multiple onchange="previewIdProof(this)">
                                    @if($errors->has('id_proof'))
                                        <div class="error">{{ $errors->first('id_proof') }}</div>
                                    @endif
                                    <div id="existingIdProof" class="row mt-2">
                                        @if($vendor->vendorDetails && $vendor->vendorDetails->id_proof_images)
                                            @foreach($vendor->vendorDetails->id_proof_images as $image)
                                                <div class="col-md-6 mb-2">
                                                    <img src="{{ asset($image) }}" alt="ID Proof" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div id="idProofPreview" class="row mt-2" style="display: none;"></div>
                                </div>

                                <!-- Rate Cart Section -->
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Rate Cart') }}</h5>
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

function previewIdProof(input) {
    if (input.files && input.files.length > 0) {
        if (input.files.length > 2) {
            alert('You can only upload a maximum of 2 images');
            input.value = '';
            return;
        }

        // Hide existing ID proof images
        const existingIdProof = document.getElementById('existingIdProof');
        if (existingIdProof) {
            existingIdProof.style.display = 'none';
        }

        const previewContainer = document.getElementById('idProofPreview');
        previewContainer.innerHTML = '';
        previewContainer.style.display = 'block';
        
        for (let i = 0; i < input.files.length; i++) {
            const reader = new FileReader();
            const div = document.createElement('div');
            div.className = 'col-md-6 mb-2';
            
            reader.onload = function(e) {
                div.innerHTML = `
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                `;
            }
            
            reader.readAsDataURL(input.files[i]);
            previewContainer.appendChild(div);
        }
    } else {
        // Show existing ID proof images if no new files selected
        const existingIdProof = document.getElementById('existingIdProof');
        if (existingIdProof) {
            existingIdProof.style.display = 'block';
        }
        const previewContainer = document.getElementById('idProofPreview');
        previewContainer.style.display = 'none';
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
</script>
@endsection 