@extends('layouts/contentNavbarLayout')

@section('title', 'My Rate Cart')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<style>
    .rate-cart-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .rate-cart-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
    }
    
    .rate-table {
        background: white;
        border-radius: 0 0 8px 8px;
    }
    
    .rate-table th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
    }
    
    .rate-table td {
        vertical-align: middle;
        border-bottom: 1px solid #dee2e6;
    }
    
    .rate-table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .no-rates {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
        font-style: italic;
    }
    
    .vendor-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .vendor-info h6 {
        color: #495057;
        margin-bottom: 10px;
    }
    
    .vendor-info p {
        margin-bottom: 5px;
        color: #6c757d;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <div class="vendor-info">
            <h6><i class="bx bx-user me-2"></i>My Information</h6>
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Name:</strong> {{ $vendor->name }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Email:</strong> {{ $vendor->email }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Mobile:</strong> {{ $vendor->mobile_no ?? 'Not available' }}</p>
                </div>
            </div>
        </div>

        <div class="card rate-cart-card">
            <div class="rate-cart-header">
                <h4 class="mb-0"><i class="bx bx-cart me-2"></i>My Rate Cart</h4>
                <p class="mb-0 mt-2">Your current shipping rates and charges</p>
            </div>
            
            <div class="rate-table">
                @if($vendorRateCarts->count() > 0)
                    <div class="row mb-3 p-3">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title mb-2"><i class="bx bx-money me-2"></i>COD Amount</h6>
                                    <p class="card-text h5 text-primary mb-0">₹{{ number_format($vendor->cod_amount ?? 0, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Weight (kg)</th>
                                    <th>Surface Rate (₹)</th>
                                    <th>Air Rate (₹)</th>
                                    <th>COD Charge (₹)</th>
                                    <th>COD Percentage (%)</th>
                                    <th>RTO Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vendorRateCarts as $rate)
                                    <tr>
                                        <td>{{ $rate->weight }}</td>
                                        <td class="text-success fw-bold">₹{{ number_format($rate->surface_rate, 2) }}</td>
                                        <td class="text-info fw-bold">₹{{ number_format($rate->air_rate, 2) }}</td>
                                        <td>₹{{ number_format($rate->cod_charge, 2) }}</td>
                                        <td>{{ $rate->cod_percent }}%</td>
                                        <td>₹{{ number_format($rate->rto_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-body bg-light">
                        <div class="row">
                            <div class="col-md-4">
                                <h6 class="text-muted">Summary</h6>
                                <p class="mb-1"><strong>Total Weight Slabs:</strong> {{ $vendorRateCarts->count() }}</p>
                                <p class="mb-1"><strong>Lowest Surface Rate:</strong> ₹{{ number_format($vendorRateCarts->min('surface_rate'), 2) }}</p>
                                <p class="mb-1"><strong>Highest Surface Rate:</strong> ₹{{ number_format($vendorRateCarts->max('surface_rate'), 2) }}</p>
                                <p class="mb-0"><strong>Lowest Air Rate:</strong> ₹{{ number_format($vendorRateCarts->min('air_rate'), 2) }}</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-muted">Rate Cart Type</h6>
                                @if($vendorRateCartAssignment && $vendorRateCartAssignment->is_custom)
                                    <p class="mb-0"><strong>Type:</strong> Custom Rate Cart</p>
                                @elseif($vendorRateCartAssignment && !$vendorRateCartAssignment->is_custom)
                                    <p class="mb-0"><strong>Type:</strong> Assigned Rate Cart</p>
                                    <p class="mb-0"><strong>Name:</strong> {{ $vendorRateCartAssignment->rateCart->name ?? 'Unknown' }}</p>
                                @else
                                    <p class="mb-0"><strong>Type:</strong> Not assigned</p>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-muted">Last Updated</h6>
                                <p class="mb-0">{{ $vendorRateCarts->first()->updated_at ? $vendorRateCarts->first()->updated_at->format('d M Y, h:i A') : 'Not available' }}</p>
                            </div>
                        </div>
                    </div>
                @elseif($vendorRateCartAssignment && !$vendorRateCartAssignment->is_custom && $vendorRateCartAssignment->rateCart)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Weight (kg)</th>
                                    <th>Surface Rate (₹)</th>
                                    <th>Air Rate (₹)</th>
                                    <th>COD Charge (₹)</th>
                                    <th>COD Percentage (%)</th>
                                    <th>RTO Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($vendorRateCartAssignment->rateCart && $vendorRateCartAssignment->rateCart->items->count() > 0)
                                    @foreach($vendorRateCartAssignment->rateCart->items as $rate)
                                        <tr>
                                            <td>{{ $rate->weight }}</td>
                                            <td class="text-success fw-bold">₹{{ number_format($rate->surface_rate, 2) }}</td>
                                        <td class="text-info fw-bold">₹{{ number_format($rate->air_rate, 2) }}</td>
                                            <td>₹{{ number_format($rate->cod_charge, 2) }}</td>
                                            <td>{{ $rate->cod_percent }}%</td>
                                            <td>₹{{ number_format($rate->rto_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            <div class="py-4">
                                                <i class="bx bx-cart bx-lg text-muted mb-3"></i>
                                                <p class="mb-0">No rate cart items found.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-body bg-light">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Rate Cart Information</h6>
                                <p class="mb-1"><strong>Type:</strong> Assigned Rate Cart</p>
                                <p class="mb-1"><strong>Name:</strong> {{ $vendorRateCartAssignment->rateCart->name ?? 'Unknown' }}</p>
                                <p class="mb-0"><strong>Total Items:</strong> {{ $vendorRateCartAssignment->rateCart->items->count() }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Last Updated</h6>
                                <p class="mb-0">{{ $vendorRateCartAssignment->rateCart->updated_at ? $vendorRateCartAssignment->rateCart->updated_at->format('d M Y, h:i A') : 'Not available' }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="no-rates">
                        <i class="bx bx-cart bx-lg text-muted mb-3"></i>
                        <h5 class="text-muted">No Rate Cart Found</h5>
                        <p class="text-muted">You don't have any rate cart configured yet.</p>
                        <small class="text-muted">Please contact the administrator to set up your rate cart.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

