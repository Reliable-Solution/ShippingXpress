@extends('layouts/contentNavbarLayout')

@php
$moduleName = " General Settings";
@endphp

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
                                <div class="col-md-12">
                                    <label for="companyName" class="form-label">{{ __('Company Name') }}</label>
                                    <input type="text" class="form-control" id="companyName" name="companyName" placeholder="Enter Company Name" value="{{ isset($SettingData[0]['company_name']) ? $SettingData[0]['company_name'] : '' }}" required>
                                    @if($errors->has('companyName'))
                                        <div class="error text-danger">{{ $errors->first('companyName') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="companyLogo" class="form-label">{{ __('Company Logo') }}</label>
                                    <input type="file" class="form-control" id="companyLogo" name="companyLogo" accept="image/png, image/jpg, image/jpeg">
                                    <div class="mt-2">
                                        @php
                                            $logoName = isset($SettingData[0]['company_logo']) ? $SettingData[0]['company_logo'] : '';
                                        @endphp
                                        <img src="{{ !empty($logoName) ? asset('img/'.$logoName) : asset('img/logo-dark.png') }}" width="100" height="100" id="companyLogoPreview" class="border rounded p-1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="faviconLogo" class="form-label">{{ __('Favicon Logo') }}</label>
                                    <input type="file" class="form-control" id="faviconLogo" name="faviconLogo" accept="image/png, image/jpg, image/jpeg, image/x-icon">
                                    <div class="mt-2">
                                        @php
                                            $faviconName = isset($SettingData[0]['favicon_logo']) ? $SettingData[0]['favicon_logo'] : '';
                                        @endphp
                                        <img src="{{ !empty($faviconName) ? asset('img/'.$faviconName) : asset('img/logo-white.png') }}" width="40" height="40" id="faviconLogoPreview" class="border rounded p-1">
                                    </div>
                                </div>
                                <div class="col-12 mt-4 text-center">
                                    <button type="submit" class="btn btn-primary px-5 fw-bold">{{ __('Update Settings') }}</button>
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
$("#companyLogo").change(function(){
    readURL(this, '#companyLogoPreview');
});

$("#faviconLogo").change(function(){
    readURL(this, '#faviconLogoPreview');
});

function readURL(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $(previewId).attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
