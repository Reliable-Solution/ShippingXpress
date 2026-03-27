@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Vendor Payment';
@endphp

@section('title', 'Vendor Payment')

@section('content')
@if (Session::has('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {!! Session::get('success') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (Session::has('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        {!! Session::get('error') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Vendor Payment / Wallet Adjustment</h5>
                <small class="text-muted float-end">Manual credit to vendor wallet</small>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.vendor-payments.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="user_id">Select Vendor <span class="text-danger">*</span></label>
                        <select name="user_id" id="user_id" class="form-select form-select-lg @error('user_id') is-invalid @enderror" required>
                            <option value="">-- Select Vendor --</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ old('user_id') == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->name }} ({{ $vendor->email }}) - Bal: ₹{{ number_format($vendor->wallet_balance ?? 0, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="amount">Balance Amount (Credit) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">₹</span>
                            <input type="number" step="0.01" name="amount" id="amount" 
                                   class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                   placeholder="0.00" value="{{ old('amount') }}" required>
                        </div>
                        @error('amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-info">This amount will be added to the vendor's current wallet balance.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                        <input type="text" name="description" id="description" 
                               class="form-control @error('description') is-invalid @enderror" 
                               placeholder="e.g. Offline Payment Received, Manual Adjustment" 
                               value="{{ old('description', 'Manual Payment Added') }}" required>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pt-2 text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bx bx-check-circle me-1"></i> Add Balance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
