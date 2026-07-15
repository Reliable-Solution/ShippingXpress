@extends('layouts/contentNavbarLayout')

@php
$moduleName = "WhatsApp Services"
@endphp

@section('title', __('WhatsApp Services'))

@section('vendor-style')
<style>
    .card { border-radius: 12px; transition: all 0.2s ease-in-out; }
    .stat-card {
        border: none;
    }
    .stat-card.blue { background-color: #e8f0fe; color: #1a73e8; }
    .stat-card.pink { background-color: #fce8e6; color: #d93025; }
    .stat-card.cyan { background-color: #e6f4ea; color: #137333; }
    .stat-number { font-size: 2.2rem; font-weight: 700; margin-bottom: 0.5rem; }
    
    .service-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        background-color: #fff;
    }
    .service-card:hover {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
    .badge-recommended {
        background-color: #e8f0fe;
        color: #1a73e8;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        margin-left: 0.5rem;
    }
    .btn-remove-service {
        background-color: transparent;
        color: #EC1842;
        border: 1px solid #EC1842;
        transition: all 0.2s ease-in-out;
    }
    .btn-remove-service:hover {
        background-color: #EC1842;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h4 class="fw-bold mb-4">{{ __('WhatsApp Services') }}</h4>
        
        <!-- Stats Container -->
        <h5 class="mb-3 text-muted">{{ __('Your WhatsApp Services') }}</h5>
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card stat-card blue p-4 text-center">
                    <div class="stat-number" id="stat-total">{{ $totalPurchased }}</div>
                    <div class="fw-semibold">{{ __('Total Services Purchased') }}</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card pink p-4 text-center">
                    <div class="stat-number" id="stat-active">{{ $activeServices }}</div>
                    <div class="fw-semibold">{{ __('Active Services') }}</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card cyan p-4 text-center">
                    <div class="stat-number" id="stat-available">{{ $availableToPurchase }}</div>
                    <div class="fw-semibold">{{ __('Available to Purchase') }}</div>
                </div>
            </div>
        </div>

        <!-- Forward Shipment Services -->
        <h5 class="mb-4 text-muted fw-bold">{{ __('FORWARD SHIPMENT SERVICES') }}</h5>
        <div class="services-list">
            @forelse($statusTypes as $type)
                @php
                    $isPurchased = in_array($type->id, $purchasedIds);
                @endphp
                <div class="service-card d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark">{{ $type->name }}</h6>
                            @if($type->is_recommended)
                                <span class="badge-recommended">{{ __('Recommended') }}</span>
                            @endif
                        </div>
                        <p class="text-muted mb-0 small">
                            {{ $type->message_template ?: __('Your order status update notification.') }}
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <span class="fw-bold text-dark fs-5">₹{{ number_format($type->price, 2) }}</span>
                        @if($isPurchased)
                            <button class="btn btn-remove-service btn-sm px-4 rounded-pill toggle-service-btn" data-id="{{ $type->id }}" data-action="remove">
                                <i class="bx bx-trash me-1"></i> {{ __('Remove Service') }}
                            </button>
                        @else
                            <button class="btn btn-outline-success btn-sm px-4 rounded-pill toggle-service-btn" data-id="{{ $type->id }}" data-action="add">
                                <i class="bx bx-plus me-1"></i> {{ __('Add Service') }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    {{ __('No WhatsApp services available at the moment.') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    $(document).ready(function() {
        $(document).on('click', '.toggle-service-btn', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const statusTypeId = $btn.data('id');
            const action = $btn.data('action');

            $btn.prop('disabled', true);

            if (action === 'add') {
                $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...');
                $.ajax({
                    url: "{{ route('admin.whatsapp.services.add') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status_type_id: statusTypeId
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || 'Service added successfully');
                            
                            $btn.removeClass('btn-outline-success')
                                .addClass('btn-remove-service')
                                .data('action', 'remove')
                                .attr('data-action', 'remove')
                                .prop('disabled', false)
                                .html('<i class="bx bx-trash me-1"></i> Remove Service');
                            
                            let total = parseInt($('#stat-total').text());
                            let active = parseInt($('#stat-active').text());
                            let available = parseInt($('#stat-available').text());

                            $('#stat-total').text(total + 1);
                            $('#stat-active').text(active + 1);
                            $('#stat-available').text(Math.max(0, available - 1));
                        } else {
                            toastr.error(response.message || 'Failed to add service');
                            $btn.prop('disabled', false).html('<i class="bx bx-plus me-1"></i> Add Service');
                        }
                    },
                    error: function(xhr) {
                        toastr.error('An error occurred. Please try again.');
                        $btn.prop('disabled', false).html('<i class="bx bx-plus me-1"></i> Add Service');
                    }
                });
            } else if (action === 'remove') {
                $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Removing...');
                $.ajax({
                    url: "{{ route('admin.whatsapp.services.remove') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status_type_id: statusTypeId
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || 'Service removed successfully');
                            
                            $btn.removeClass('btn-remove-service')
                                .addClass('btn-outline-success')
                                .data('action', 'add')
                                .attr('data-action', 'add')
                                .prop('disabled', false)
                                .html('<i class="bx bx-plus me-1"></i> Add Service');
                            
                            let total = parseInt($('#stat-total').text());
                            let active = parseInt($('#stat-active').text());
                            let available = parseInt($('#stat-available').text());

                            $('#stat-total').text(Math.max(0, total - 1));
                            $('#stat-active').text(Math.max(0, active - 1));
                            $('#stat-available').text(available + 1);
                        } else {
                            toastr.error(response.message || 'Failed to remove service');
                            $btn.prop('disabled', false).html('<i class="bx bx-trash me-1"></i> Remove Service');
                        }
                    },
                    error: function(xhr) {
                        toastr.error('An error occurred. Please try again.');
                        $btn.prop('disabled', false).html('<i class="bx bx-trash me-1"></i> Remove Service');
                    }
                });
            }
        });
    });
</script>
@endsection
