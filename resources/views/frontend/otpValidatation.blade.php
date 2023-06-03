@extends('layouts/blankLayout')

@section('title', 'Login')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Login -->
            <div class="card">
                <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <a href="{{ url('/') }}" class="app-brand-link gap-2">
                    <span class="app-brand-logo demo">@include('_partials.macros',["width"=>25,"withbg"=>'#696cff'])</span>
                    <span class="app-brand-text demo text-body fw-bolder">{{config('variables.name')}}</span>
                    </a>
                </div>

                <!-- error msg print -->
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
                <!-- error msg end -->

                <!-- /Logo -->
                <h4 class="mb-2">Welcome to {{config('variables.name')}}! 👋</h4>
                <p class="mb-4">{{ __('Otp Verification') }}</p>

                <form class="mb-3" action="{{ route('userotpverification') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Mobile No') }}</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter your mobile no." autofocus value="{{ isset($mobileNo)?$mobileNo:old('phone') }}" autocomplete="phone" required/>
                        @error('phone')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div> 
                    <div class="mb-3">
                        <label for="otp" class="form-label">{{ __('Enter Otp') }}</label>
                        <input type="text" class="form-control" id="otp" name="otp" placeholder="Enter Otp" autofocus value="{{ old('otp') }}" autocomplete="otp" required/>
                        @error('otp')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>                    
                    <div class="mb-3">                    
                    </div>
                    <div class="mb-3">
                    <button class="btn btn-primary d-grid w-100" type="submit">{{ __('Log in') }}</button>
                    </div>
                </form>                
                </div>
            </div>
        </div>
        <!-- /Login -->
    </div>
</div>
</div>
@endsection
