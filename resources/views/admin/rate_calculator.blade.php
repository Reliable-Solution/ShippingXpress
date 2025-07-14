@extends('layouts/contentNavbarLayout')

@section('title', __('Rate Calculator'))

@section('page-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
@endsection

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4 text-center fw-bold">Rate Calculator</h4>
                    
                    <!-- Alert for displaying messages -->
                    <div id="alert-container"></div>
                    
                    <form id="rateCalculatorForm">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="origin_pincode" class="form-label">Origin Pincode</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" class="form-control" id="origin_pincode" name="origin_pincode" placeholder="395009" value="{{ old('origin_pincode', '395009') }}">
                                </div>
                                <div class="invalid-feedback" id="origin_pincode_error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="destination_pincode" class="form-label">Destination Pincode</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" class="form-control" id="destination_pincode" name="destination_pincode" placeholder="110001" value="{{ old('destination_pincode','110001') }}">
                                </div>
                                <div class="invalid-feedback" id="destination_pincode_error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="weight" class="form-label">Weight (KG)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Kg</span>
                                    <input type="number" step="0.01" class="form-control" id="weight" name="weight" placeholder="0.5" value="{{ old('weight','0.5') }}">
                                </div>
                                <div class="invalid-feedback" id="weight_error"></div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label for="length" class="form-label">L(cm)</label>
                                <input type="number" class="form-control" id="length" name="length" placeholder="10" value="{{ old('length','10') }}">
                                <div class="invalid-feedback" id="length_error"></div>
                            </div>
                            <div class="col-md-2">
                                <label for="height" class="form-label">H(cm)</label>
                                <input type="number" class="form-control" id="height" name="height" placeholder="10" value="{{ old('height','10') }}">
                                <div class="invalid-feedback" id="height_error"></div>
                            </div>
                            <div class="col-md-2">
                                <label for="breadth" class="form-label">B(cm)</label>
                                <input type="number" class="form-control" id="breadth" name="breadth" placeholder="10" value="{{ old('breadth','10') }}">
                                <div class="invalid-feedback" id="breadth_error"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="order_value" class="form-label">Order Value</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="order_value" name="order_value" placeholder="e.g 1000" value="{{ old('order_value') }}">
                                </div>
                                <div class="invalid-feedback" id="order_value_error"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="order_type" class="form-label">Order type</label>
                                <select class="form-select" id="order_type" name="order_type">
                                    <option value="Prepaid" {{ old('order_type') == 'Prepaid' ? 'selected' : '' }}>Prepaid</option>
                                    <option value="Cod" {{ old('order_type') == 'Cod' ? 'selected' : '' }}>Cod</option>
                                </select>
                                <div class="invalid-feedback" id="order_type_error"></div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col text-center">
                                <button type="submit" class="btn btn-primary px-4 py-2" id="calculateBtn">
                                    <i class="fas fa-calculator me-2"></i>Calculate
                                </button>
                                <button type="button" class="btn btn-secondary px-4 py-2 ms-2" id="resetBtn">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Results Section -->
                    <div id="results-container" class="mt-4" style="display: none;">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Rate Calculation Results</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold">Shipment Details:</h6>
                                        <table class="table table-sm">
                                            <tr><td><strong>Origin:</strong></td><td id="result-origin"></td></tr>
                                            <tr><td><strong>Destination:</strong></td><td id="result-destination"></td></tr>
                                            <tr><td><strong>Weight:</strong></td><td id="result-weight"></td></tr>
                                            <tr><td><strong>Dimensions:</strong></td><td id="result-dimensions"></td></tr>
                                            <tr><td><strong>Order Type:</strong></td><td id="result-order-type"></td></tr>
                                            <tr><td><strong>COD Amount:</strong></td><td id="result-cod-amount"></td></tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-center">
                                            <h6 class="fw-bold text-success">Calculated Rate</h6>
                                            <div class="display-4 text-success" id="result-xpressbee-price">₹0</div>
                                            <p class="text-muted" id="result-xpressbee-courier-name">Xpressbee</p>
                                            <div class="display-4 text-primary mt-4" id="result-delhivery-express-price">₹0</div>
                                            <p class="text-muted" id="result-delhivery-express-courier-name">Delhivery Express</p>
                                            <div class="display-4 text-info mt-4" id="result-delhivery-surface-price">₹0</div>
                                            <p class="text-muted" id="result-delhivery-surface-courier-name">Delhivery Surface</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Handle order type change to show/hide order value requirement
    $('#order_type').change(function() {
        if ($(this).val() === 'Cod') {
            $('#order_value').prop('required', true);
            $('#order_value').attr('placeholder', 'Required for COD orders');
        } else {
            $('#order_value').prop('required', false);
            $('#order_value').attr('placeholder', 'e.g 1000');
        }
    });

    // Handle form submission
    $('#rateCalculatorForm').submit(function(e) {
        e.preventDefault();
        
        // Clear previous errors
        clearErrors();
        clearResults();
        
        // Show loading state
        $('#calculateBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Calculating...');
        
        // Get form data
        var formData = $(this).serialize();
        
        // Make AJAX request
        $.ajax({
            url: '{{ route("admin.rate_calculate") }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    showSuccess('Rate calculated successfully!');
                    displayResults(response.data);
                } else {
                    showError(response.message || 'Failed to calculate rate');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    var errors = xhr.responseJSON.errors;
                    displayValidationErrors(errors);
                } else {
                    showError('An error occurred while calculating the rate. Please try again.');
                }
            },
            complete: function() {
                // Reset button state
                $('#calculateBtn').prop('disabled', false).html('<i class="fas fa-calculator me-2"></i>Calculate');
            }
        });
    });

    // Handle reset button
    $('#resetBtn').click(function() {
        $('#rateCalculatorForm')[0].reset();
        clearErrors();
        clearResults();
        showSuccess('Form has been reset');
    });

    // Function to clear validation errors
    function clearErrors() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#alert-container').empty();
    }

    // Function to clear results
    function clearResults() {
        $('#results-container').hide();
    }

    // Function to display validation errors
    function displayValidationErrors(errors) {
        $.each(errors, function(field, messages) {
            var input = $('#' + field);
            input.addClass('is-invalid');
            $('#' + field + '_error').text(messages[0]);
        });
    }

    // Function to show success message
    function showSuccess(message) {
        $('#alert-container').html(`
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }

    // Function to show error message
    function showError(message) {
        $('#alert-container').html(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }

    // Function to display results
    function displayResults(data) {
        $('#result-origin').text(data.origin);
        $('#result-destination').text(data.destination);
        $('#result-weight').text(data.weight + ' KG');
        $('#result-dimensions').text(data.dimensions);
        $('#result-order-type').text(data.order_type);
        $('#result-cod-amount').text(data.cod_amount > 0 ? '₹' + data.cod_amount : 'N/A');

        // Xpressbee
        if (typeof data.xpressbee_price !== 'undefined') {
            $('#result-xpressbee-price').text('₹' + data.xpressbee_price);
            $('#result-xpressbee-courier-name').text(data.xpressbee_name);
        } else {
            $('#result-xpressbee-price').text('Not available');
            $('#result-xpressbee-courier-name').text('Xpressbee');
        }

        // Delhivery Express
        if (typeof data.delhivery_express_price !== 'undefined') {
            $('#result-delhivery-express-price').text('₹' + data.delhivery_express_price).show();
            $('#result-delhivery-express-courier-name').text(data.delhivery_express_name).show();
        } else {
            $('#result-delhivery-express-price').text('Not available');
            $('#result-delhivery-express-courier-name').text('Delhivery Express');
        }

        // Delhivery Surface
        if (typeof data.delhivery_surface_price !== 'undefined') {
            $('#result-delhivery-surface-price').text('₹' + data.delhivery_surface_price).show();
            $('#result-delhivery-surface-courier-name').text(data.delhivery_surface_name).show();
        } else {
            $('#result-delhivery-surface-price').text('Not available');
            $('#result-delhivery-surface-courier-name').text('Delhivery Surface');
        }

        $('#results-container').show();
    }
});
</script>
@endsection