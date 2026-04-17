@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Edit Courier Credentials";
@endphp

@section('title', __('Edit Courier Credentials'))

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ __('Edit Credentials for') }} {{ strtoupper($credential->courier_name) }}</h5>
                <a href="{{ route('admin.courier-credentials.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i> {{ __('Back to List') }}
                </a>
            </div>

            <div class="card-body mt-4">
                <form action="{{ route('admin.courier-credentials.update', $credential->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="courier_name">{{ __('Courier Name') }}</label>
                            <input type="text" class="form-control" id="courier_name" name="courier_name" value="{{ old('courier_name', $credential->courier_name) }}" required>
                            @error('courier_name')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="status">{{ __('Status') }}</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="1" {{ old('status', $credential->status) == 1 ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="0" {{ old('status', $credential->status) == 0 ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label" for="api_url">{{ __('API URL') }}</label>
                            <input type="url" class="form-control" id="api_url" name="api_url" value="{{ old('api_url', $credential->api_url) }}">
                            @error('api_url')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="api_key">{{ __('API Key') }} ({{ __('If this is a logo, enter the filename from public/img/') }})</label>
                            <input type="text" class="form-control" id="api_key" name="api_key" value="{{ old('api_key', $credential->api_key) }}">
                            @error('api_key')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                            @if($credential->api_key && file_exists(public_path('img/' . $credential->api_key)))
                                <div class="mt-2 text-center border p-2 rounded bg-light" style="width: 150px;">
                                    <img src="{{ asset('img/' . $credential->api_key) }}" alt="Logo" class="img-fluid" style="max-height: 50px;">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="api_secret">{{ __('API Secret') }}</label>
                            <input type="text" class="form-control" id="api_secret" name="api_secret" value="{{ old('api_secret', $credential->api_secret) }}">
                            @error('api_secret')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="username">{{ __('Username') }}</label>
                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $credential->username) }}">
                            @error('username')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="password">{{ __('Password') }}</label>
                            <input type="text" class="form-control" id="password" name="password" value="{{ old('password', $credential->password) }}">
                            @error('password')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="clientId">{{ __('Client ID') }}</label>
                            <input type="text" class="form-control" id="clientId" name="clientId" value="{{ old('clientId', $credential->clientId) }}">
                            @error('clientId')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bx bx-save me-1"></i> {{ __('Save Changes') }}
                            </button>
                            <a href="{{ route('admin.courier-credentials.index') }}" class="btn btn-outline-secondary">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
