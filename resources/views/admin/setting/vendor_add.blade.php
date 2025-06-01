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
                    <div class="col-lg-9">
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

// Add form submission handler
document.getElementById('vendorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    this.submit();
});
</script>
@endsection