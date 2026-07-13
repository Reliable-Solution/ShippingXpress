@php
    $originCity = $courier->warehouse->city ?? '';
    $originState = $courier->warehouse->state ?? '';
    $deliverCity = $courier->shippingDetail->city ?? '';
    $deliverState = $courier->shippingDetail->state ?? '';
    
    if (!$originCity || !$originState) {
        $originData = getCityState($courier->warehouse->zip_code ?? '');
        $originCity = $originData['city'] ?? '';
        $originState = $originData['state'] ?? '';
    }
    if (!$deliverCity || !$deliverState) {
        $destData = getCityState($courier->shippingDetail->pin_code ?? '');
        $deliverCity = $destData['city'] ?? '';
        $deliverState = $destData['state'] ?? '';
    }

    $zone = \App\Helpers\ShippingZoneHelper::determineZone(
        $originCity,
        $originState,
        $deliverCity,
        $deliverState,
        $courier->warehouse->zip_code ?? $courier->warehouse->pin_code ?? '',
        $courier->shippingDetail->pin_code ?? ''
    );
    
    $estimatedDays = '5–7 days';
    $zoneLabel = 'Rest of India (ROI)';
    if ($zone === 'within_city') {
        $estimatedDays = '1–2 days';
        $zoneLabel = 'Within City';
    } elseif ($zone === 'within_state') {
        $estimatedDays = '3–5 days';
        $zoneLabel = 'Within State';
    } elseif ($zone === 'regional') {
        $estimatedDays = '3–4 days';
        $zoneLabel = 'Regional';
    } elseif ($zone === 'metro') {
        $estimatedDays = '3–4 days';
        $zoneLabel = 'Metro to Metro';
    } elseif ($zone === 'ne_jk') {
        $estimatedDays = '8–10 days';
        $zoneLabel = 'North East';
    }
@endphp

<div class="tracking-history-card">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0">Tracking Details</h3>
        <span class="badge bg-primary fs-6">AWB: {{ $courier->awb_number }}</span>
    </div>

    <!-- Courier Summary Info -->
    <div class="row mb-4 courier-summary-info">
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Courier ID</div>
            <div class="info-value fw-bold">#{{ $courier->id }}</div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Courier Company</div>
            <div class="info-value fw-bold text-uppercase">{{ $courier->courier_company ?? 'N/A' }}</div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Order ID</div>
            <div class="info-value fw-bold">{{ $courier->order_id }}</div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Payment Method</div>
            <div class="info-value fw-bold">
                {{ $courier->payment_method }} 
                @if($courier->payment_method == 'COD')
                    (₹{{ number_format($courier->cod_amt, 2) }})
                @endif
            </div>
        </div>
        <!-- <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Seller Name</div>
            <div class="info-value fw-bold">{{ $courier->seller_name ?? 'N/A' }}</div>
        </div> -->
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Weight</div>
            <div class="info-value fw-bold">{{ $courier->weight }} grams</div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-label text-muted small uppercase">Estimated Delivery</div>
            <div class="info-value fw-bold text-dark">{{ $estimatedDays }} ({{ $zoneLabel }})</div>
        </div>
    </div>
    
    @if($histories->isEmpty())
        <div class="alert alert-info">No tracking history found for this shipment.</div>
    @else
        <div class="timeline-container">
            <div class="timeline">
                @foreach($histories as $history)
                    <div class="timeline-event">
                        <div class="timeline-icon">
                            <i class="bx bx-check"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="event-title">{{ $controller->getStatusName($history->new_status) }}</div>
                            <div class="event-desc">{{ $history->status_message }}</div>
                            @if($history->tracking_data)
                                @php 
                                    $data = $history->tracking_data;
                                    if (is_string($data)) {
                                        $data = json_decode($data, true);
                                    }
                                @endphp
                                @if(is_array($data) && isset($data['location']))
                                    <div class="event-location"><i class="bx bx-map"></i> {{ $data['location'] }}</div>
                                @endif
                            @endif
                        </div>
                        <div class="event-time text-muted">
                            {{ \Carbon\Carbon::parse($history->created_at)->format('d M Y, h:i A') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
    .tracking-history-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 30px;
        margin-top: 20px;
        width: 100%;
    }
    .courier-summary-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #2196f3;
        row-gap: 20px;
    }
    .info-label {
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 15px;
        color: #333;
    }
    .timeline-container {
        padding: 20px 0;
    }
    .timeline {
        position: relative;
        padding-left: 50px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 17px;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background: #e0e6ed;
        z-index: 1;
    }
    .timeline-event {
        position: relative;
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .timeline-event:last-child {
        margin-bottom: 0;
    }
    .timeline-icon {
        position: absolute;
        left: -50px;
        width: 36px;
        height: 36px;
        background: #2196f3;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        border: 4px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .timeline-content {
        flex: 1;
        padding-right: 30px;
    }
    .event-title {
        font-weight: 700;
        font-size: 16px;
        color: #222;
        margin-bottom: 4px;
    }
    .event-desc {
        font-size: 14px;
        color: #666;
        margin-bottom: 4px;
        line-height: 1.4;
    }
    .event-location {
        font-size: 13px;
        color: #2196f3;
        font-weight: 600;
        margin-top: 4px;
    }
    .event-time {
        font-size: 13px;
        white-space: nowrap;
        padding-top: 3px;
        font-weight: 500;
    }
</style>
