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
            <h5 class="card-title mb-0">{{ __('General Setting') }}</h5>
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
                        <!-- <h1 class="mb-3">Contact Us</h1> -->                        
                        <form action="{{ route('admin.add_Setting') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="row g-3"> 
                                <div class="col-md-6">
                                    <label for="your-name" class="form-label">{{ __('Company Name') }}</label>
                                    <input type="text" class="form-control" id="companyName" name="companyName" placeholder="Enter Company Name" value="{{ isset($SettingData[0]['company_name'])?$SettingData[0]['company_name']:'';}}" required>
                                    @if($errors->has('companyName'))
                                        <div class="error">{{ $errors->first('companyName') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-surname" class="form-label">{{ __('Mobile No.') }}</label>
                                    <input type="number" class="form-control" id="companyMobileNo" name="companyMobileNo" placeholder="Enter Mobile No." value="{{ isset($SettingData[0]['company_mobile_no'])?$SettingData[0]['company_mobile_no']:'';}}">
                                    @if($errors->has('companyMobileNo'))
                                        <div class="error">{{ $errors->first('companyMobileNo') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="your-email" class="form-label">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" id="companyEmail" name="companyEmail" placeholder="Enter Email" value="{{ isset($SettingData[0]['company_email'])?$SettingData[0]['company_email']:'';}}">
                                </div>                                                                
                                <div class="col-md-6">
                                    <label for="your-subject" class="form-label">{{ __('Gst No.') }}</label>
                                    <input type="text" class="form-control" id="companyGstNo" name="companyGstNo" placeholder="Enter GST No." value="{{ isset($SettingData[0]['company_gst_no'])?$SettingData[0]['company_gst_no']:'';}}">
                                </div>
                                <div class="col-md-6">
                                    <label for="your-subject" class="form-label">{{ __('Logo') }}</label>
                                    <input type="file" class="form-control" id="companyLogo" name="companyLogo" accept="image/png, image/jpg, image/jpeg">
                                </div>
                                <div class="col-md-6">
                                    @php
                                        $imageName="";    
                                        $imageName=isset($SettingData[0]['company_logo'])?$SettingData[0]['company_logo']:''; 
                                    @endphp
                                    <img src="{{ asset('storage/img/'.$imageName);}}" width="100" height="100" id="companyLogoPreview">
                                </div>
                                <div class="col-12">
                                    <label for="your-message" class="form-label">{{ __('Address') }}</label>
                                    <textarea class="form-control" id="companyAddress" name="companyAddress" rows="5" placeholder="Enter Address">{{ isset($SettingData[0]['company_address'])?$SettingData[0]['company_address']:'';}}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="xpressbessLiveAPI" class="form-check-label">{{ __('Xpressbees Live API') }}</label>
                                    <input type="checkbox" class="form-check-input" id="xpressbessLiveAPI" name="xpressbessLiveAPI" {{ isset($SettingData[0]['xpressbess_live_api_use']) && $SettingData[0]['xpressbess_live_api_use'] == 1?'checked':'';}}>
                                </div>
                                <div class="col-md-6">
                                    <label for="delhiveryLiveAPI" class="form-check-label">{{ __('Delhivery Live API') }}</label>
                                    <input type="checkbox" class="form-check-input" id="delhiveryLiveAPI" name="delhiveryLiveAPI" {{ isset($SettingData[0]['delhivery_live_api_use']) && $SettingData[0]['delhivery_live_api_use'] == 1?'checked':'';}}>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-dark w-100 fw-bold" >Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>                
            <!-- end form -->
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
    function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#companyLogoPreview').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$("#companyLogo").change(function(){
    readURL(this);
});
</script>
@endsection