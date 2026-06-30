@extends('layouts/contentNavbarLayout')

@section('title', __('Create Credit Note'))

@section('vendor-style')
<style>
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
                <h5 class="card-title mb-0">{{ __('Create Credit Note') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.credit-notes.store') }}" method="POST" id="creditNoteForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="awb_numbers" class="form-label">{{ __('AWB Number') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" name="awb_numbers" id="awb_numbers" class="form-control" placeholder="Enter AWB Number" required value="{{ old('awb_numbers') }}">
                                <button class="btn btn-outline-primary" type="button" id="btn-fetch-details"><i class="bx bx-search-alt"></i> Fetch</button>
                            </div>
                            @error('awb_numbers')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0" value="{{ old('amount') }}" required readonly>
                            @error('amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2" id="details-section" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('Client / Vendor') }}</label>
                            <input type="text" id="vendor_name" class="form-control" readonly>
                            <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id') }}">
                            <input type="hidden" id="vendor_state">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('Product Details') }}</label>
                            <textarea id="product_details" class="form-control" rows="2" readonly></textarea>
                        </div>
                    </div>

                    <!-- GST Calculation Display -->
                    <div class="gst-info mb-4" id="gstInfo" style="display: none;">
                        <h6 class="mb-3">{{ __('GST Calculation') }}</h6>
                        <div class="gst-row">
                            <span>{{ __('Base Amount:') }}</span>
                            <span id="baseAmount">₹0.00</span>
                        </div>
                        <div class="gst-row" id="cgstRow" style="display: none;">
                            <span>{{ __('CGST (9%):') }}</span>
                            <span id="cgstAmount">₹0.00</span>
                        </div>
                        <div class="gst-row" id="sgstRow" style="display: none;">
                            <span>{{ __('SGST (9%):') }}</span>
                            <span id="sgstAmount">₹0.00</span>
                        </div>
                        <div class="gst-row" id="igstRow" style="display: none;">
                            <span>{{ __('IGST (18%):') }}</span>
                            <span id="igstAmount">₹0.00</span>
                        </div>
                        <div class="gst-row">
                            <span>{{ __('Net Amount:') }}</span>
                            <span id="netAmount">₹0.00</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                            <button type="submit" class="btn btn-primary btn-md flex-fill">
                                <i class="bx bx-save me-1"></i>{{ __('Create Credit Note') }}
                            </button>
                            <a href="{{ route('admin.credit-notes.index') }}" class="btn btn-outline-secondary btn-md flex-fill">
                                <i class="bx bx-x me-1"></i>{{ __('Cancel') }}
                            </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    var fetchedState = '';

    function fetchAwbDetails() {
        var awb = $('#awb_numbers').val().trim();
        if (!awb) {
            toastr.error('Please enter an AWB number');
            return;
        }

        $.ajax({
            url: '{{ route("admin.credit-notes.getAwbDetails") }}',
            type: 'GET',
            data: { awb: awb },
            beforeSend: function() {
                $('.loader-main').show();
            },
            success: function(response) {
                $('.loader-main').hide();
                if (response.status) {
                    $('#user_id').val(response.vendor_id);
                    $('#vendor_name').val(response.vendor_name);
                    $('#vendor_state').val(response.vendor_state);
                    fetchedState = response.vendor_state;
                    $('#product_details').val(response.product_details);
                    
                    // Enable amount field but leave it empty for admin input
                    $('#amount').val('').prop('readonly', false).focus();
                    
                    // Show details section
                    $('#details-section').slideDown();
                    
                    toastr.success('AWB details fetched successfully');
                } else {
                    toastr.error(response.message || 'AWB not found');
                    resetFormDetails();
                }
            },
            error: function() {
                $('.loader-main').hide();
                toastr.error('Failed to fetch AWB details');
                resetFormDetails();
            }
        });
    }

    // Trigger fetch on button click
    $('#btn-fetch-details').on('click', fetchAwbDetails);
    
    // Also trigger on change/blur if the field has content
    $('#awb_numbers').on('change', function() {
        if ($(this).val().trim() !== '') {
            fetchAwbDetails();
        }
    });

    function resetFormDetails() {
        $('#user_id').val('');
        $('#vendor_name').val('');
        $('#vendor_state').val('');
        fetchedState = '';
        $('#product_details').val('');
        $('#amount').val('').prop('readonly', true);
        $('#details-section').slideUp();
        $('#gstInfo').hide();
    }

    // Calculate GST when amount changes
    function calculateGST() {
        var vendorId = $('#user_id').val();
        var amount = parseFloat($('#amount').val()) || 0;
        
        if (!vendorId || amount <= 0) {
            $('#gstInfo').hide();
            return;
        }

        var vendorState = fetchedState ? fetchedState.toLowerCase().trim() : '';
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

    $('#amount').on('input', calculateGST);

    // Form validation
    $('#creditNoteForm').on('submit', function(e) {
        var vendorId = $('#user_id').val();
        var amount = $('#amount').val();
        var awbNumbers = $('#awb_numbers').val().trim();

        if (!awbNumbers) {
            e.preventDefault();
            toastr.error('Please enter AWB number');
            return false;
        }

        if (!vendorId) {
            e.preventDefault();
            toastr.error('Please fetch valid AWB details first');
            return false;
        }

        if (!amount || parseFloat(amount) <= 0) {
            e.preventDefault();
            toastr.error('Please enter a valid amount');
            return false;
        }

        return true;
    });

    // Check if there's old input to pre-fill and trigger search
    if ($('#awb_numbers').val().trim() !== '') {
        fetchAwbDetails();
    }
});
</script>
@endsection