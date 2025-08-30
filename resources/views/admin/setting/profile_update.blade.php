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
            <h5 class="card-title mb-0">{{ __('Profile Update') }}</h5>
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
                    <div class="col-lg-9">
                        <form action="{{ route('admin.updateProfile', $vendor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="row g-3"> 
                                <div class="col-md-6">
                                    <label for="your-name" class="form-label">{{ __('Name') }}</label>
                                    <input type="text" class="form-control" id="vendorName" name="vendorName" placeholder="Enter Your Name" value="{{ $vendor->name }}" required>
                                    @if($errors->has('vendorName'))
                                        <div class="error">{{ $errors->first('vendorName') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-email" class="form-label">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" id="Email" name="Email" placeholder="Enter Email" value="{{ $vendor->email }}" readonly required style="filter: blur(0.5px);">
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
                                    <label for="your-surname" class="form-label">{{ __('New Password') }}</label>
                                    <input type="text" class="form-control" id="newPassword" name="newPassword" placeholder="Enter New Password">
                                    @if($errors->has('newPassword'))
                                        <div class="error">{{ $errors->first('newPassword') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="profile_photo" class="form-label">{{ __('Profile Image') }}</label>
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

                                <div class="col-12 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back</a>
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

// Add form submission handler
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    this.submit();
});
</script>
@endsection 