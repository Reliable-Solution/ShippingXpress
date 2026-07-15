@extends('layouts/contentNavbarLayout')

@php
$moduleName = "WhatsApp Configuration"
@endphp

@section('title', __('WhatsApp Setting'))
@section('vendor-style')
<style>
    .card { border-radius: 12px; transition: all 0.2s ease-in-out; }
    .notification-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    .btn-label-secondary {
        background-color: #ffe8e0;
        color: #ff8c61;
        border: none;
    }
    .btn-label-secondary:hover { background-color: #ffd8cc; color: #ff7b4d; }
    .bg-label-primary { background-color: #e7e7ff; color: #696cff; }
    
    /* Improved Switch Styling */
    .form-switch .form-check-input { 
        width: 3.5em; 
        height: 1.7em; 
        cursor: pointer; 
        margin-top: 0;
    }
    .form-switch {
        padding-left: 1px;
        min-height: 1.7rem;
    }
    .form-switch .form-check-label {
        margin-top: 0.2rem;
    }

    .modal-backdrop.show { opacity: 0.2; }
    .form-control:focus, .form-select:focus { border-color: #ff2d55; box-shadow: 0 0 0 0.25rem rgba(255, 45, 85, 0.1); }

    /* Responsive adjustments for service cards */
    @media (max-width: 767.98px) {
        .notification-card .card-body {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1.5rem;
        }
        .service-actions {
            width: 100%;
            justify-content: space-between !important;
            gap: 1rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <!-- WhatsApp API Configuration -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title fw-bold mb-0">{{ __('WhatsApp API Configuration') }}</h5>
            </div>
            <div class="card-body px-4 pb-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="whatsappSettingForm" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="api_key" name="api_key" value="{{ old('api_key', $setting->api_key) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="api_url">{{ __('API URL') }} <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" id="api_url" name="api_url" value="{{ old('api_url', $setting->api_url) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="api_phone_number">{{ __('WhatsApp Phone Number') }}</label>
                            <input type="text" class="form-control" id="api_phone_number" name="api_phone_number" value="{{ old('api_phone_number', $setting->api_phone_number) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold d-block mb-2" for="is_enabled">{{ __('Enable WhatsApp Notifications') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_enabled" name="is_enabled" {{ $setting->is_enabled ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 fw-bold" for="is_enabled">{{ __('Enabled') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-md px-5 fw-bold">{{ __('Save Settings') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Forward Shipment Services -->
        <h5 class="text-danger fw-bold mb-3 mt-5 px-2">{{ __('Forward Shipment Services') }}</h5>
        
        <div class="notifications-list">
            @foreach($statusTypes as $type)
                <div class="card mb-3 shadow-sm border-0 notification-card">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;">{{ $type->name }}</h6>
                                @if($type->is_recommended)
                                    <span class="badge bg-label-primary rounded-pill px-3" style="font-size: 0.75rem;">{{ __('Recommended') }}</span>
                                @endif
                            </div>
                            <p class="text-muted mb-0 small">{{ $type->message_template }}</p>
                        </div>
                        
                    <div class="service-actions d-flex align-items-center gap-4 me-md-5">
                        <div class="fw-bold text-dark h5 mb-0">₹{{ number_format($type->price, 2) }}</div>
                        
                        <button class="btn btn-label-secondary btn-sm edit-status-type px-3 py-1 fw-semibold" 
                                data-id="{{ $type->id }}" 
                                data-name="{{ $type->name }}"
                                data-template="{{ $type->message_template }}"
                                data-price="{{ $type->price }}"
                                data-free="{{ $type->is_free ? 'Free' : 'Paid' }}"
                                data-enabled="{{ $type->is_enabled ? 1 : 0 }}"
                                data-recommended="{{ $type->is_recommended ? 1 : 0 }}">
                            <i class="bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                        </button>
                        
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input toggle-status" type="checkbox" data-id="{{ $type->id }}" {{ $type->is_enabled ? 'checked' : '' }}>
                            <label class="form-check-label ms-2 fw-bold small text-uppercase">{{ $type->is_enabled ? 'ON' : 'OFF' }}</label>
                        </div>
                    </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Edit Notification Modal -->
<div class="modal fade" id="editNotificationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4 pb-0">
                <h4 class="modal-title fw-bold text-dark">{{ __('Edit Notification Type') }}</h4>
                <button type="button" class="btn-close bg-dark rounded-circle p-2 opacity-100" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
            </div>
            <form id="editStatusTypeForm">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="edit_name">{{ __('Notification Name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="edit_template">{{ __('Message Preview') }}</label>
                        <textarea class="form-control" id="edit_template" name="message_template" rows="3"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="edit_pricing">{{ __('Pricing Type') }} <span class="text-danger">*</span></label>
                            <select class="form-select py-2" id="edit_pricing" name="is_free">
                                <option value="Paid">Paid</option>
                                <option value="Free">Free</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="edit_price">{{ __('Price (₹)') }} <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control py-2" id="edit_price" name="price" required>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_is_enabled" name="is_enabled">
                                <label class="form-check-label ms-2 fw-semibold" for="edit_is_enabled">{{ __('Enable this notification') }}</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_is_recommended" name="is_recommended">
                                <label class="form-check-label ms-2 fw-semibold" for="edit_is_recommended">{{ __('Mark as Recommended') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 gap-2">
                    <button type="button" class="btn btn-dark fw-bold px-5 py-2 flex-grow-1 border-0" data-bs-dismiss="modal" style="background: black;">{{ __('Close') }}</button>
                    <button type="submit" class="btn btn-primary fw-bold px-5 py-2 flex-grow-1 border-0" style="background: #ff2d55;">{{ __('Save Changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


@section('page-script')
<script>
    $(document).ready(function() {
        // Global toggle listener
        $('#is_enabled').on('change', function() {
            const isEnabled = $(this).is(':checked') ? 1 : 0;
            const $this = $(this);

            $.ajax({
                url: "{{ route('admin.whatsapp.toggle_global_status') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    is_enabled: isEnabled
                },
                success: function(data) {
                    if (data.success) {
                        toastr.success(data.message);
                    } else {
                        toastr.error(data.message || 'Failed to update status');
                        $this.prop('checked', !isEnabled);
                    }
                },
                error: function() {
                    toastr.error('An error occurred');
                    $this.prop('checked', !isEnabled);
                }
            });
        });

        // WhatsApp Setting Form Submission
        $('#whatsappSettingForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('admin.whatsapp.update_setting') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(data) {
                    if (data.success) {
                        toastr.success(data.message);
                    } else {
                        toastr.error(data.message || 'Failed to update settings');
                    }
                },
                error: function(xhr) {
                        toastr.error('An error occurred. Please try again.');
                }
            });
        });

        // Edit button click
        $('.edit-status-type').on('click', function() {
            const data = $(this).data();
            $('#edit_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_template').val(data.template);
            $('#edit_price').val(data.price);
            $('#edit_pricing').val(data.free);
            $('#edit_is_enabled').prop('checked', data.enabled == 1);
            $('#edit_is_recommended').prop('checked', data.recommended == 1);
            
            $('#editNotificationModal').modal('show');
        });

        // Modal Form Submission
        $('#editStatusTypeForm').on('submit', function(e) {
            e.preventDefault();
            const id = $('#edit_id').val();
            let url = "{{ route('admin.whatsapp.update_status_type', ':id') }}";
            url = url.replace(':id', id);

            $.ajax({
                url: url,
                method: "POST",
                data: $(this).serialize(),
                success: function(data) {
                    if (data.success) {
                        toastr.success(data.message);
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        toastr.error(data.message || 'Something went wrong');
                    }
                },
                error: function(xhr) {
                        toastr.error('An error occurred. Please try again.');
                }
            });
        });

        // Toggle Status
        $('.toggle-status').on('change', function() {
            const id = $(this).data('id');
            const isEnabled = $(this).is(':checked') ? 1 : 0;
            const $label = $(this).next();
            const $this = $(this);
            
            let url = "{{ route('admin.whatsapp.toggle_status_type', ':id') }}";
            url = url.replace(':id', id);

            $.ajax({
                url: url,
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    is_enabled: isEnabled
                },
                success: function(data) {
                    if (data.success) {
                        toastr.success(data.message);
                        $label.text(isEnabled ? 'ON' : 'OFF');
                    } else {
                        toastr.error(data.message || 'Failed to update status');
                        $this.prop('checked', !isEnabled);
                    }
                },
                error: function() {
                    toastr.error('An error occurred');
                    $this.prop('checked', !isEnabled);
                }
            });
        });
    });
</script>
@endsection
