@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Rate Calculator"
@endphp

@section('title', __('Rate Calculator'))

@section('page-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #d9dee3;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
</style>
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
                        @if(isset($vendors) && count($vendors) > 0)
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="vendor_id" class="form-label">Select Vendor</label>
                                <div class="input-group">
                                    <!-- <span class="input-group-text"><i class="fas fa-user"></i></span> -->
                                    <select class="form-select select2" id="vendor_id" name="vendor_id">
                                        <option value="">Select Vendor</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }} ({{ $vendor->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback" id="vendor_id_error"></div>
                            </div>
                        </div>
                        @endif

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
                            <div class="col-12 d-flex flex-column flex-sm-row justify-content-center align-items-stretch align-items-sm-center gap-2">
                                <button type="submit" class="btn btn-primary btn-lg px-4" id="calculateBtn">
                                    <i class="fas fa-calculator me-2"></i>Calculate
                                </button>
                                <button type="button" class="btn btn-secondary btn-lg px-4" id="resetBtn">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Results Section -->
                    <div id="results-container" class="mt-4" style="display: none;">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white"><i class="fas fa-check-circle me-2"></i>Rate Calculation Results</h5>
                                <span class="badge bg-light text-primary" id="result-order-type-badge"></span>
                            </div>
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <p class="mb-1 text-muted small">Route</p>
                                        <h6 class="fw-bold"><span id="result-origin"></span> <i class="fas fa-arrow-right mx-2 text-primary small"></i> <span id="result-destination"></span></h6>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="mb-1 text-muted small">Weight & Dimensions</p>
                                        <h6 class="fw-bold"><span id="result-weight"></span> (<span id="result-dimensions"></span>)</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="mb-1 text-muted small">Order Value</p>
                                        <h6 class="fw-bold" id="result-cod-amount"></h6>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover border">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Courier Partner</th>
                                                <th>Shipping Type</th>
                                                <th class="text-end">Rate (incl. all charges)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="rates-table-body">
                                            <!-- Dynamic rows will be inserted here -->
                                        </tbody>
                                    </table>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        width: '100%'
    });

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
        $('#rates-table-body').empty();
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
        $('#result-order-type-badge').text(data.order_type);
        $('#result-cod-amount').text(data.cod_amount > 0 ? '₹' + data.cod_amount : 'N/A');

        var couriers = [
            { key: 'ekart', name: 'Ekart Logistics', type: 'Surface' },
            { key: 'xpressbees', name: 'Xpressbees', type: 'Surface' },
            { key: 'delhivery_air', name: 'Delhivery Air', type: 'Air' },
            { key: 'delhivery_surface', name: 'Delhivery Surface', type: 'Surface' },
            { key: 'dtdc_air', name: 'DTDC Air', type: 'Air' },
            { key: 'dtdc_surface', name: 'DTDC Surface', type: 'Surface' }
        ];

        var html = '';
        couriers.forEach(function(courier) {
            if (data[courier.key]) {
                html += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <span class="avatar-initial rounded bg-label-primary"><i class="fas fa-truck"></i></span>
                                </div>
                                <span class="fw-bold text-dark">${courier.name}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-label-${courier.type === 'Air' ? 'info' : 'warning'}">${courier.type}</span></td>
                        <td class="text-end fw-bold text-primary" style="font-size: 1.1rem;">₹${data[courier.key].price}</td>
                    </tr>
                `;
            }
        });

        if (html === '') {
            html = '<tr><td colspan="3" class="text-center text-muted">No rates found for the selected criteria.</td></tr>';
        }

        $('#rates-table-body').html(html);
        $('#results-container').show();
    }
});
</script>
@endsection
