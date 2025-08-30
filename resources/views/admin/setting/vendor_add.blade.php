@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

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
            <h5 class="card-title mb-0">{{ __('Vendor Add') }}</h5>
          </div>
      </div>      

      <div class="card-datatable table-responsive">
            <!-- add form -->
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
                        <form action="{{ route('admin.storeVendor') }}" method="POST" enctype="multipart/form-data" id="vendorForm">
                            @csrf
                            <div class="row g-3"> 
                                <div class="col-md-6">
                                    <label for="your-name" class="form-label">{{ __('Name') }}</label>
                                    <input type="text" class="form-control" id="vendorName" name="vendorName" placeholder="Enter VendorName" value="{{ isset($SettingData[0]['company_name'])?$SettingData[0]['company_name']:'';}}" required>
                                    @if($errors->has('vendorName'))
                                        <div class="error">{{ $errors->first('vendorName') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-email" class="form-label">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" id="Email" name="Email" placeholder="Enter Email" value="{{ isset($SettingData[0]['company_email'])?$SettingData[0]['company_email']:'';}}" required>
                                    @if($errors->has('Email'))
                                        <div class="error">{{ $errors->first('Email') }}</div>
                                    @endif
                                </div>                                                                
                                <div class="col-md-6">
                                    <label for="your-surname" class="form-label">{{ __('Mobile No.') }}</label>
                                    <input type="number" class="form-control" id="MobileNo" name="MobileNo" placeholder="Enter Mobile No." value="{{ isset($SettingData[0]['company_mobile_no'])?$SettingData[0]['company_mobile_no']:'';}}" required>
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
                                    <div id="imagePreview" class="mt-2" style="display: none;">
                                        <img id="preview" src="#" alt="Image Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>

                                <!-- Bank Details Section -->
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">{{ __('Bank Details') }}</h5>
                                </div>
                                <div class="col-md-6">
                                    <label for="account_holder_name" class="form-label">{{ __('Account Holder Name') }}</label>
                                    <input type="text" class="form-control" id="account_holder_name" name="account_holder_name">
                                    @if($errors->has('account_holder_name'))
                                        <div class="error">{{ $errors->first('account_holder_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="account_number" class="form-label">{{ __('Account Number') }}</label>
                                    <input type="text" class="form-control" id="account_number" name="account_number">
                                    @if($errors->has('account_number'))
                                        <div class="error">{{ $errors->first('account_number') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="ifsc_code" class="form-label">{{ __('IFSC Code') }}</label>
                                    <input type="text" class="form-control" id="ifsc_code" name="ifsc_code">
                                    @if($errors->has('ifsc_code'))
                                        <div class="error">{{ $errors->first('ifsc_code') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="bank_name" class="form-label">{{ __('Bank Name') }}</label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name">
                                    @if($errors->has('bank_name'))
                                        <div class="error">{{ $errors->first('bank_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="branch_name" class="form-label">{{ __('Branch Name') }}</label>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name">
                                    @if($errors->has('branch_name'))
                                        <div class="error">{{ $errors->first('branch_name') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="account_type" class="form-label">{{ __('Account Type') }}</label>
                                    <select class="form-select" id="account_type" name="account_type">
                                        <option value="">{{ __('Select Account Type') }}</option>
                                        <option value="Savings">{{ __('Savings') }}</option>
                                        <option value="Current">{{ __('Current') }}</option>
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
                                    <div id="idProofPreview" class="mt-2 row" style="display: none;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="rate_cart_id" class="form-label">Rate Cart</label>
                                    <select name="rate_cart_id" id="rate_cart_id" class="form-select" required>
                                        @foreach($rateCarts as $cart)
                                            <option value="{{ $cart->id }}" data-type="{{ $cart->type }}">{{ ucfirst($cart->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="custom-rate-table-section" style="display:none;" class="col-12 mt-4">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="cod_amount" class="form-label">COD Amount</label>
                                            <input type="number" step="0.01" name="cod_amount" id="cod_amount" class="form-control form-control-lg" placeholder="0.00" required>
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
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm mt-3" id="add-row"><i class="bx bx-plus"></i> Add Row</button>
                                </div>

                                <div class="col-12 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.vendorIndex') }}" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Submit</button>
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
    const preview = document.getElementById('preview');
    const imagePreview = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            imagePreview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '#';
        imagePreview.style.display = 'none';
    }
}

function previewIdProof(input) {
    const previewContainer = document.getElementById('idProofPreview');
    previewContainer.innerHTML = '';
    previewContainer.style.display = 'none';

    if (input.files && input.files.length > 0) {
        if (input.files.length > 2) {
            alert('You can only upload a maximum of 2 images');
            input.value = '';
            return;
        }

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
    }
}

function toggleCustomRateTable() {
    var select = document.getElementById('rate_cart_id');
    var selectedOption = select.options[select.selectedIndex];
    var type = selectedOption.getAttribute('data-type');
    var customSection = document.getElementById('custom-rate-table-section');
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

// Add form submission handler
document.getElementById('vendorForm').addEventListener('submit', function(e) {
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
    
    // Allow form submission
    return true;
});
</script>
@endsection