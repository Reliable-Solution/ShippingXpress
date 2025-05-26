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

// Add form submission handler
document.getElementById('vendorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    this.submit();
});
</script>
@endsection