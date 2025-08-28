@extends('layouts/contentNavbarLayout')

@section('title', 'Vendor Rate Cart')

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
    
    .back-btn {
        margin-bottom: 20px;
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
        <div class="back-btn">
            <a href="{{ route('admin.vendorIndex') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Vendors
            </a>
        </div>
        
        <div class="vendor-info">
            <h6><i class="bx bx-user me-2"></i>Vendor Information</h6>
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Name:</strong> {{ $vendor->name }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Email:</strong> {{ $vendor->email }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Mobile:</strong> {{ $vendor->mobile_no }}</p>
                </div>
            </div>
        </div>

        <div class="card rate-cart-card">
            <div class="rate-cart-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="bx bx-cart me-2"></i>Rate Cart Details</h4>
                        <p class="mb-0 mt-1">Shipping rates and charges for {{ $vendor->name }}</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.vendorEdit', $vendor->id) }}" class="btn btn-light btn-sm">
                            <i class="bx bx-edit me-1"></i>Edit Rate Cart
                        </a>
                    </div>
                </div>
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
                                    <th class="text-center">Weight (kg)</th>
                                    <th class="text-center">Surface Rate (₹)</th>
                                    <th class="text-center">Air Rate (₹)</th>
                                    <th class="text-center">COD Charge (₹)</th>
                                    <th class="text-center">COD %</th>
                                    <th class="text-center">RTO Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vendorRateCarts as $rate)
                                    <tr>
                                        <td class="text-center fw-bold">{{ number_format($rate->weight, 2) }}</td>
                                        <td class="text-center text-success fw-bold">₹{{ number_format($rate->surface_rate, 2) }}</td>
                                        <td class="text-center text-info fw-bold">₹{{ number_format($rate->air_rate, 2) }}</td>
                                        <td class="text-center">{{ $rate->cod_charge > 0 ? '₹' . number_format($rate->cod_charge, 2) : '-' }}</td>
                                        <td class="text-center">{{ $rate->cod_percent > 0 ? number_format($rate->cod_percent, 2) . '%' : '-' }}</td>
                                        <td class="text-center">{{ $rate->rto_amount > 0 ? '₹' . number_format($rate->rto_amount, 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="no-rates">
                        <i class="bx bx-cart bx-lg mb-3 text-muted"></i>
                        <h5>No Rate Cart Found</h5>
                        <p>This vendor doesn't have any rate cart configured yet.</p>
                        <a href="{{ route('admin.vendorEdit', $vendor->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>Configure Rate Cart
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    $(function() {
        'use strict';
        
        // Add any additional JavaScript functionality here
        console.log('Vendor Rate Cart page loaded');
    });
</script>
@endsection
