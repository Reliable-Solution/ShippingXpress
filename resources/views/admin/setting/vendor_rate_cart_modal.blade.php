@if($vendorRateCarts->count() > 0)
    <div class="alert alert-info mb-3">
        <i class="bx bx-info-circle me-2"></i>
        <strong>Custom Rate Cart</strong> - This vendor has custom rates configured.
    </div>
    
    <div class="row mb-3">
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
@elseif($vendorRateCartAssignment && !$vendorRateCartAssignment->is_custom)
    <div class="alert alert-success mb-3">
        <i class="bx bx-check-circle me-2"></i>
        <strong>Assigned Rate Cart:</strong> {{ $vendorRateCartAssignment->rateCart->name ?? 'Unknown' }}
    </div>
    
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-2"><i class="bx bx-money me-2"></i>COD Amount</h6>
                    <p class="card-text h5 text-primary mb-0">₹{{ number_format($vendorRateCartAssignment->rateCart->cod_amount ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    @if($vendorRateCartAssignment->rateCart && $vendorRateCartAssignment->rateCart->items->count() > 0)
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
                    @foreach($vendorRateCartAssignment->rateCart->items as $rate)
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
        <div class="text-center py-4">
            <i class="bx bx-exclamation-triangle bx-lg mb-3 text-warning"></i>
            <h6 class="text-warning">Rate Cart Empty</h6>
            <p class="text-muted small">The assigned rate cart doesn't have any rates configured.</p>
        </div>
    @endif
@else
    <div class="text-center py-4">
        <i class="bx bx-cart bx-lg mb-3 text-muted"></i>
        <h6 class="text-muted">No Rate Cart Found</h6>
        <p class="text-muted small">This vendor doesn't have any rate cart configured yet.</p>
        <a href="{{ route('admin.vendorEdit', $vendor->id) }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus me-1"></i>Configure Rate Cart
        </a>
    </div>
@endif
