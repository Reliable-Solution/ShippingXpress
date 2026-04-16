@extends('layouts/contentNavbarLayout')

@section('title', __('Edit Credit Note'))

@section('vendor-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    .gst-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        padding: 1rem;
        margin-top: 1rem;
    }

    .gst-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .gst-row:last-child {
        margin-bottom: 0;
        font-weight: bold;
        border-top: 1px solid #dee2e6;
        padding-top: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ __('Edit Credit Note') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.credit-notes.update', $creditNote->id) }}" method="POST" id="creditNoteForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">{{ __('Select Vendor') }} <span class="text-danger">*</span></label>
                            <select name="user_id" id="user_id" class="form-select select2" required>
                                <option value="{{ $creditNote->user_id }}" selected>
                                    {{ $creditNote->user->name }}{{ $creditNote->user->company ? ' (' . $creditNote->user->company . ')' : '' }}
                                </option>
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0" value="{{ old('amount', $creditNote->amount) }}" required>
                            @error('amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="awb_numbers" class="form-label">{{ __('AWB Numbers') }} <span class="text-danger">*</span></label>
                            <textarea name="awb_numbers" id="awb_numbers" class="form-control" rows="3" placeholder="Enter AWB numbers separated by commas (e.g., AWB001, AWB002, AWB003)" required>{{ old('awb_numbers', $creditNote->formatted_awb_numbers) }}</textarea>
                            <small class="text-muted">{{ __('Enter multiple AWB numbers separated by commas') }}</small>
                            @error('awb_numbers')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- GST Calculation Display -->
                    <div class="gst-info" id="gstInfo">
                        <h6 class="mb-3">{{ __('GST Calculation') }}</h6>
                        <div class="gst-row">
                            <span>{{ __('Base Amount:') }}</span>
                            <span id="baseAmount">₹{{ number_format($creditNote->amount, 2) }}</span>
                        </div>
                        <div class="gst-row" id="cgstRow" style="display: {{ $creditNote->cgst > 0 ? 'flex' : 'none' }};">
                            <span>{{ __('CGST (9%):') }}</span>
                            <span id="cgstAmount">₹{{ number_format($creditNote->cgst, 2) }}</span>
                        </div>
                        <div class="gst-row" id="sgstRow" style="display: {{ $creditNote->sgst > 0 ? 'flex' : 'none' }};">
                            <span>{{ __('SGST (9%):') }}</span>
                            <span id="sgstAmount">₹{{ number_format($creditNote->sgst, 2) }}</span>
                        </div>
                        <div class="gst-row" id="igstRow" style="display: {{ $creditNote->igst > 0 ? 'flex' : 'none' }};">
                            <span>{{ __('IGST (18%):') }}</span>
                            <span id="igstAmount">₹{{ number_format($creditNote->igst, 2) }}</span>
                        </div>
                        <div class="gst-row">
                            <span>{{ __('Net Amount:') }}</span>
                            <span id="netAmount">₹{{ number_format($creditNote->net_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bx bx-save me-1"></i>{{ __('Update Credit Note') }}
                            </button>
                            <a href="{{ route('admin.credit-notes.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-1"></i>{{ __('Cancel') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for vendor search
    $('#user_id').select2({
        placeholder: 'Search and select vendor...',
        allowClear: true,
        ajax: {
            url: '{{ route("admin.credit-notes.searchVendors") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(vendor) {
                        return {
                            id: vendor.id,
                            text: vendor.name + (vendor.company ? ' (' + vendor.company + ')' : ''),
                            state: vendor.state
                        };
                    })
                };
            },
            cache: true
        }
    });

    // Set initial vendor state data
    var initialVendorData = {
        id: {{ $creditNote->user_id }},
        text: '{{ $creditNote->user->name }}{{ $creditNote->user->company ? " (" . $creditNote->user->company . ")" : "" }}',
        state: '{{ $creditNote->user->state }}'
    };
    
    // Trigger change to set initial data
    $('#user_id').trigger('change');

    // Calculate GST when vendor or amount changes
    function calculateGST() {
        var vendorId = $('#user_id').val();
        var amount = parseFloat($('#amount').val()) || 0;
        
        if (!vendorId || amount <= 0) {
            $('#gstInfo').hide();
            return;
        }

        // Get selected vendor's state
        var selectedVendor = $('#user_id').select2('data')[0];
        var vendorState = '';
        
        if (selectedVendor && selectedVendor.state) {
            vendorState = selectedVendor.state.toLowerCase().trim();
        } else if (vendorId == {{ $creditNote->user_id }}) {
            vendorState = '{{ strtolower(trim($creditNote->user->state ?? "")) }}';
        }

        var isGujarat = vendorState === 'gujarat';

        var cgst = 0, sgst = 0, igst = 0;

        if (isGujarat) {
            cgst = Math.round(amount * 9 / 100 * 100) / 100;
            sgst = Math.round(amount * 9 / 100 * 100) / 100;
            igst = 0;
        } else {
            cgst = 0;
            sgst = 0;
            igst = Math.round(amount * 18 / 100 * 100) / 100;
        }

        var netAmount = Math.round((amount + cgst + sgst + igst) * 100) / 100;

        // Update display
        $('#baseAmount').text('₹' + amount.toFixed(2));
        $('#cgstAmount').text('₹' + cgst.toFixed(2));
        $('#sgstAmount').text('₹' + sgst.toFixed(2));
        $('#igstAmount').text('₹' + igst.toFixed(2));
        $('#netAmount').text('₹' + netAmount.toFixed(2));

        // Show/hide GST rows based on state
        if (isGujarat) {
            $('#cgstRow, #sgstRow').show();
            $('#igstRow').hide();
        } else {
            $('#cgstRow, #sgstRow').hide();
            $('#igstRow').show();
        }

        $('#gstInfo').show();
    }

    // Event listeners
    $('#user_id').on('change', calculateGST);
    $('#amount').on('input', calculateGST);

    // Initial calculation
    calculateGST();

    // Form validation
    $('#creditNoteForm').on('submit', function(e) {
        var vendorId = $('#user_id').val();
        var amount = $('#amount').val();
        var awbNumbers = $('#awb_numbers').val().trim();

        if (!vendorId) {
            e.preventDefault();
            toastr.error('Please select a vendor');
            return false;
        }

        if (!amount || parseFloat(amount) <= 0) {
            e.preventDefault();
            toastr.error('Please enter a valid amount');
            return false;
        }

        if (!awbNumbers) {
            e.preventDefault();
            toastr.error('Please enter AWB numbers');
            return false;
        }

        return true;
    });
});
</script>
@endsection