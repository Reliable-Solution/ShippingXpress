@extends('layouts/contentNavbarLayout')

@section('title', 'Pincode Serviceability')

@section('page-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
<style>
    .service-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .service-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    .service-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .service-logo {
        width: 40px;
        height: 40px;
        margin-right: 15px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: bold;
        color: white;
    }
    
    .xpressbees-logo {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .delhivery-logo {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .service-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }
    
    .pincode-input {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 16px;
        width: 100%;
        transition: border-color 0.3s ease;
    }
    
    .pincode-input:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .check-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .check-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .check-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .result-box {
        margin-top: 20px;
        padding: 20px;
        border-radius: 10px;
        background: #f8f9fa;
        border-left: 4px solid #28a745;
    }
    
    .result-box.error {
        border-left-color: #dc3545;
        background: #f8d7da;
    }
    
    .result-box.loading {
        border-left-color: #ffc107;
        background: #fff3cd;
    }
    
    .service-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-serviceable {
        background: #d4edda;
        color: #155724;
    }
    
    .status-not-serviceable {
        background: #f8d7da;
        color: #721c24;
    }
    
    .services-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }
    
    .service-tag {
        background: #e9ecef;
        color: #495057;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .location-info {
        background: #e3f2fd;
        color: #1565c0;
        padding: 10px 15px;
        border-radius: 8px;
        margin-top: 15px;
        font-size: 14px;
    }
    
    .bulk-upload-section {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        margin-top: 30px;
    }
    
    .bulk-upload-section:hover {
        border-color: #667eea;
        background: #f0f2ff;
    }
    
    .export-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .export-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }
    
    .export-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
        margin-right: 8px;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-map-pin me-2"></i>
                        Pincode Serviceability
                    </h4>
                    <button class="export-btn" id="exportBtn" style="display: none;">
                        <i class="fas fa-download me-2"></i>
                        Export Results
                    </button>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Check last-mile serviceability by entering a pincode for both Xpressbees and Delhivery services.</p>
                    
                    <!-- Pincode Input Section -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <input type="text" 
                                   class="pincode-input" 
                                   id="pincodeInput" 
                                   placeholder="Enter 6-digit pincode" 
                                   maxlength="6" 
                                   value="">
                        </div>
                        <div class="col-md-4">
                            <button class="check-btn w-100" id="checkBtn">
                                <i class="fas fa-search me-2"></i>
                                Check Serviceability
                            </button>
                        </div>
                    </div>

                    <!-- Results Section -->
                    <div class="row" id="resultsSection" style="display: none;">
                        <!-- Xpressbees Result -->
                        <div class="col-md-6">
                            <div class="service-card">
                                <div class="service-header">
                                    <div class="service-logo xpressbees-logo">X</div>
                                    <h5 class="service-title">Xpressbees</h5>
                                </div>
                                <div id="xpressbeesResult"></div>
                            </div>
                        </div>

                        <!-- Delhivery Result -->
                        <div class="col-md-6">
                            <div class="service-card">
                                <div class="service-header">
                                    <div class="service-logo delhivery-logo">D</div>
                                    <h5 class="service-title">Delhivery</h5>
                                </div>
                                <div id="delhiveryResult"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Upload Section -->
                    <div class="bulk-upload-section d-none">
                        <h5 class="mb-3">
                            <i class="fas fa-upload me-2"></i>
                            Bulk Pincode Check
                        </h5>
                        <p class="text-muted mb-3">Upload a CSV file with multiple pincodes to check serviceability in bulk</p>
                        <div class="row">
                            <div class="col-md-8">
                                <input type="file" 
                                       class="form-control" 
                                       id="bulkFileInput" 
                                       accept=".csv"
                                       placeholder="Choose CSV file">
                            </div>
                            <div class="col-md-4">
                                <button class="check-btn w-100" id="bulkCheckBtn">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Process Bulk
                                </button>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            CSV should contain a column named "pincode" with 6-digit pincodes
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
$(document).ready(function() {
    let bulkResults = [];
    
    // Check single pincode
    $('#checkBtn').click(function() {
        const pincode = $('#pincodeInput').val().trim();
        
        if (pincode.length !== 6 || !/^\d{6}$/.test(pincode)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Pincode',
                text: 'Please enter a valid 6-digit pincode'
            });
            return;
        }
        
        checkServiceability(pincode);
    });
    
    // Enter key press
    $('#pincodeInput').keypress(function(e) {
        if (e.which === 13) {
            $('#checkBtn').click();
        }
    });
    
    // Bulk file processing
    $('#bulkCheckBtn').click(function() {
        const fileInput = $('#bulkFileInput')[0];
        if (!fileInput.files.length) {
            Swal.fire({
                icon: 'warning',
                title: 'No File Selected',
                text: 'Please select a CSV file to process'
            });
            return;
        }
        
        processBulkFile(fileInput.files[0]);
    });
    
    // Export results
    $('#exportBtn').click(function() {
        if (bulkResults.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Data to Export',
                text: 'Please process some pincodes first'
            });
            return;
        }
        
        exportResults();
    });
    
    function checkServiceability(pincode) {
        // Show loading state
        $('#resultsSection').show();
        $('#checkBtn').prop('disabled', true).html('<span class="loading-spinner"></span>Checking...');
        
        // Reset results
        // $('#xpressbeesResult').html('<div class="result-box loading"><i class="fas fa-spinner fa-spin me-2"></i>Checking Xpressbees serviceability...</div>');
        $('#xpressbeesResult').html('<div class="result-box loading">This module is in-progress</div>');
        $('#delhiveryResult').html('<div class="result-box loading"><i class="fas fa-spinner fa-spin me-2"></i>Checking Delhivery serviceability...</div>');
        
        // Check Xpressbees
        // $.ajax({
        //     url: '{{ route("admin.xpressbees.serviceability") }}',
        //     method: 'POST',
        //     data: {
        //         pincode: pincode,
        //         _token: '{{ csrf_token() }}'
        //     },
        //     success: function(response) {
        //         if (response.success) {
        //             displayXpressbeesResult(response.data);
        //         } else {
        //             $('#xpressbeesResult').html('<div class="result-box error"><i class="fas fa-times-circle me-2"></i>' + response.message + '</div>');
        //         }
        //     },
        //     error: function() {
        //         $('#xpressbeesResult').html('<div class="result-box error"><i class="fas fa-times-circle me-2"></i>Failed to check Xpressbees serviceability</div>');
        //     }
        // });
        
        // Check Delhivery
        $.ajax({
            url: '{{ route("admin.delhivery.serviceability") }}',
            method: 'POST',
            data: {
                pincode: pincode,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    displayDelhiveryResult(response.data);
                } else {
                    $('#delhiveryResult').html('<div class="result-box error"><i class="fas fa-times-circle me-2"></i>' + response.message + '</div>');
                }
            },
            error: function() {
                $('#delhiveryResult').html('<div class="result-box error"><i class="fas fa-times-circle me-2"></i>Failed to check Delhivery serviceability</div>');
            },
            complete: function() {
                $('#checkBtn').prop('disabled', false).html('<i class="fas fa-search me-2"></i>Check Serviceability');
            }
        });
    }
    
    function displayXpressbeesResult(data) {
        const statusClass = data.serviceable ? 'status-serviceable' : 'status-not-serviceable';
        const statusText = data.serviceable ? 'Serviceable' : 'Not Serviceable';
        
        let servicesHtml = '';
        if (data.services && data.services.length > 0) {
            servicesHtml = '<div class="services-list">';
            data.services.forEach(service => {
                servicesHtml += `<span class="service-tag">${service}</span>`;
            });
            servicesHtml += '</div>';
        }
        
        $('#xpressbeesResult').html(`
            <div class="result-box">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="mb-0">Pincode: <strong>${data.pincode}</strong></h6>
                    <span class="service-status ${statusClass}">${statusText}</span>
                </div>
                <p class="mb-2">${data.message}</p>
                ${servicesHtml}
            </div>
        `);
    }
    
    function displayDelhiveryResult(data) {
        const statusClass = data.serviceable ? 'status-serviceable' : 'status-not-serviceable';
        const statusText = data.serviceable ? 'Serviceable' : 'Not Serviceable';
        
        let servicesHtml = '';
        if (data.services && data.services.length > 0) {
            servicesHtml = '<div class="services-list">';
            data.services.forEach(service => {
                servicesHtml += `<span class="service-tag">${service}</span>`;
            });
            servicesHtml += '</div>';
        }
        
        let locationHtml = '';
        if (data.city && data.state) {
            locationHtml = `<div class="location-info">
                <i class="fas fa-map-pin me-2"></i>
                <strong>${data.city}, ${data.state}</strong>
            </div>`;
        }
        
        $('#delhiveryResult').html(`
            <div class="result-box">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="mb-0">Pincode: <strong>${data.pincode}</strong></h6>
                    <span class="service-status ${statusClass}">${statusText}</span>
                </div>
                <p class="mb-2">${data.message}</p>
                ${servicesHtml}
                ${locationHtml}
            </div>
        `);
    }
    
    function processBulkFile(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const csv = e.target.result;
                const lines = csv.split('\n');
                const headers = lines[0].split(',').map(h => h.trim().toLowerCase());
                const pincodeIndex = headers.indexOf('pincode');
                
                if (pincodeIndex === -1) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid CSV Format',
                        text: 'CSV must contain a "pincode" column'
                    });
                    return;
                }
                
                const pincodes = [];
                for (let i = 1; i < lines.length; i++) {
                    if (lines[i].trim()) {
                        const values = lines[i].split(',');
                        const pincode = values[pincodeIndex]?.trim();
                        if (pincode && /^\d{6}$/.test(pincode)) {
                            pincodes.push(pincode);
                        }
                    }
                }
                
                if (pincodes.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Valid Pincodes',
                        text: 'No valid 6-digit pincodes found in the CSV file'
                    });
                    return;
                }
                
                Swal.fire({
                    title: 'Process Bulk Pincodes?',
                    text: `Found ${pincodes.length} valid pincodes. This may take a few minutes.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Process',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        processBulkPincodes(pincodes);
                    }
                });
                
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Processing Error',
                    text: 'Failed to process the CSV file. Please check the format.'
                });
            }
        };
        reader.readAsText(file);
    }
    
    function processBulkPincodes(pincodes) {
        $('#bulkCheckBtn').prop('disabled', true).html('<span class="loading-spinner"></span>Processing...');
        bulkResults = [];
        
        let processed = 0;
        const total = pincodes.length;
        
        pincodes.forEach((pincode, index) => {
            setTimeout(() => {
                // Check both services for each pincode
                Promise.all([
                    checkXpressbeesBulk(pincode),
                    checkDelhiveryBulk(pincode)
                ]).then(([xpressbeesResult, delhiveryResult]) => {
                    bulkResults.push({
                        pincode: pincode,
                        xpressbees: xpressbeesResult,
                        delhivery: delhiveryResult
                    });
                    
                    processed++;
                    
                    if (processed === total) {
                        $('#bulkCheckBtn').prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i>Process Bulk');
                        $('#exportBtn').show();
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Bulk Processing Complete!',
                            text: `Processed ${total} pincodes successfully. You can now export the results.`
                        });
                    }
                });
            }, index * 1000); // Delay each request by 1 second to avoid rate limiting
        });
    }
    
    function checkXpressbeesBulk(pincode) {
        return new Promise((resolve) => {
            $.ajax({
                url: '{{ route("admin.xpressbees.serviceability") }}',
                method: 'POST',
                data: {
                    pincode: pincode,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    resolve(response.success ? response.data : { error: response.message });
                },
                error: function() {
                    resolve({ error: 'API Error' });
                }
            });
        });
    }
    
    function checkDelhiveryBulk(pincode) {
        return new Promise((resolve) => {
            $.ajax({
                url: '{{ route("admin.delhivery.serviceability") }}',
                method: 'POST',
                data: {
                    pincode: pincode,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    resolve(response.success ? response.data : { error: response.message });
                },
                error: function() {
                    resolve({ error: 'API Error' });
                }
            });
        });
    }
    
    function exportResults() {
        const csvContent = generateCSV(bulkResults);
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        
        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `pincode_serviceability_${new Date().toISOString().slice(0,10)}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
    
    function generateCSV(results) {
        const headers = ['Pincode', 'Xpressbees Serviceable', 'Xpressbees Services', 'Delhivery Serviceable', 'Delhivery Services', 'City', 'State'];
        const csvRows = [headers.join(',')];
        
        results.forEach(result => {
            const row = [
                result.pincode,
                result.xpressbees.serviceable || 'N/A',
                (result.xpressbees.services || []).join('; ') || 'N/A',
                result.delhivery.serviceable || 'N/A',
                (result.delhivery.services || []).join('; ') || 'N/A',
                result.delhivery.city || 'N/A',
                result.delhivery.state || 'N/A'
            ];
            csvRows.push(row.join(','));
        });
        
        return csvRows.join('\n');
    }
});
</script>
@endsection
