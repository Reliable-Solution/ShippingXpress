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
                    <span class="app-brand-logo demo">@include('_partials.macros',["width"=>150,"withbg"=>'#ec1842'])</span>
                    {{-- <span class="app-brand-text demo text-body fw-bolder">{{ucwords(config('variables.name'))}}</span> --}}
                    </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-2">Welcome to {{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : config('variables.name') }}! 👋</h4>
                <p class="mb-4">{{ __('Please sign-in to your account and start the adventure') }}</p>

                <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" autofocus value="{{ old('email') }}" autocomplete="username" />
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3 form-password-toggle">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">{{ __('Password') }}</label>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                            <small>{{ __('Forgot your password?') }}</small>
                            </a>
                            @endif
                        </div>
                        <div class="input-group input-group-merge">
                            <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" autocomplete="current-password" />
                            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                        </div>
                        @error('password')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            {{ __('Remember me') }}
                        </label>
                    </div>
                    </div>
                    <div class="mb-3">
                    <button class="btn btn-primary d-grid w-100" type="submit">{{ __('Log in') }}</button>
                    </div>
                </form>

                @if (Route::has('register'))
                <p class="text-center">
                    <span>{{ __('New on our platform?') }}</span>
                    <a href="{{ route('register') }}">
                    <span>{{ __('Create an account') }}</span>
                    </a>
                </p>
                @endif
                </div>
            </div>
        </div>
        <!-- /Login -->
    </div>
</div>
</div>
@endsection
