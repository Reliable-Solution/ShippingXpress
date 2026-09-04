@extends('layouts/contentNavbarLayout')
@php
$moduleName = 'Bulk Order Import';
$is_admin_or_staff = Auth::user()->type == 0 || Auth::user()->type == 2;
$auth_user_id = Auth::user()->id;
@endphp


@section('title', __('Bulk Order Import'))

@section('vendor-style')
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<style>
    .has-error {
        border-color: red;
    }

    .error-message {
        color: red;
        font-size: 0.8em;
    }
</style>
@endsection

@section('vendor-script')
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('Bulk Order Import') }}</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to Order Page
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif

                <div class="row">
                    <!-- Download Sample and Instructions -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="card-title">{{ __('Instructions') }}</h6>
                            </div>
                            <div class="card-body">
                                <p>{{ __('Download the sample CSV file to see the required format.') }}</p>
                                <a href="{{ route('admin.bulkOrder.downloadSample') }}" class="btn btn-primary">
                                    <i class="bx bx-download me-1"></i>
                                    {{ __('Download Sample') }}
                                </a>
                                <hr>
                                <h6>{{ __('Required Fields:') }}</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Order Type:</strong> COD or Prepaid</li>
                                    <li><strong>First Name, Phone, Address, Pin Code, City, State</strong></li>
                                    <li><strong>Product, Quantity, Amount(Rs.), Weight(in KG)</strong></li>
                                    <li><strong>Length, Breadth, Height</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Upload CSV -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title">{{ __('Upload CSV File') }}</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.bulkOrder.process') }}" class="dropzone" id="csvUpload">
                                    @csrf
                                    <div class="dz-message needsclick">
                                        Drop CSV file here or click to upload.
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="bulk-order-success-message"></div>
                <!-- Data Preview Table -->
                <div class="row mt-4" id="preview-container" style="display: none;">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title">{{ __('Preview and Verify Data') }}</h6>
                            </div>
                            <div class="card-body">
                                <form id="import-form" action="{{ route('admin.bulkOrder.import') }}" method="POST">
                                    @csrf

                                    <!-- Warehouse Selection -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="warehouse_id" class="form-label">{{ __('Select Warehouse') }} *</label>
                                            <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                                                <option value="">{{ __('Select Warehouse') }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="preview-table">
                                            <thead></thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-3" id="import-button" disabled>
                                        <i class="bx bx-import me-1"></i>
                                        {{ __('Import Verified Data') }}
                                    </button>
                                </form>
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
    Dropzone.autoDiscover = false;
    var csvUpload = new Dropzone("#csvUpload", {
        paramName: "file",
        maxFilesize: 2, // MB
        acceptedFiles: ".csv",
        addRemoveLinks: true,
        dictDefaultMessage: "Drop CSV file here or click to upload.",
        init: function() {
            this.on("success", function(file, response) {
                try {
                    console.log('Upload success, response:', response);
                    
                    if (!response || !response.header || !response.data) {
                        throw new Error("Invalid response format from server.");
                    }

                    $('#preview-container').show();
                    const tableHead = $('#preview-table thead');
                    const tableBody = $('#preview-table tbody');
                    tableHead.empty();
                    tableBody.empty();

                    let headerRow = '<tr>';
                    response.header.forEach(h => headerRow += `<th>${h}</th>`);
                    headerRow += '<th>Errors</th></tr>';
                    tableHead.append(headerRow);

                    let hasErrors = false;
                    const vendors = response.vendors || [];

                    response.data.forEach((row, index) => {
                        let uniqueKey = (row.data && row.data['order_id']) ? row.data['order_id'] : ('temp_' + index + '_' + Date.now());
                        let tableRow = `<tr data-order-id="${uniqueKey}" data-row-index="${index}" data-unique-key="${uniqueKey}" class="${row.errors ? 'table-danger' : ''}">`;
                        
                        response.header.forEach(h => {
                            if (h === 'Order Type') {
                                const orderType = (row.data[h] && ['COD', 'cod', 'prepaid', 'Prepaid', 'PRIPAID'].includes(row.data[h])) ? row.data[h] : 'COD';
                                tableRow += `<td><select class="form-control" name="orders[${index}][${h}]" style="min-width: 120px; width: 100%;">
                                <option value="COD" ${orderType === 'COD' ? 'selected' : ''}>COD</option>
                                <option value="prepaid" ${orderType === 'Prepaid' || orderType === 'PRIPAID' ? 'selected' : ''}>Prepaid</option>
                            </select></td>`;
                            } else if (h === 'Vendor Name') {
                                tableRow += `<td><select class="form-control" name="orders[${index}][${h}]" style="min-width: 120px; width: 100%;">`;
                                tableRow += `<option value="">Select</option>`;
                                const currentValue = (row.data && row.data[h]) ? row.data[h].toLowerCase().trim() : '';
                                
                                vendors.forEach(vendor => {
                                    if (vendor && vendor.name) {
                                        const vendorName = vendor.name.toLowerCase().trim();
                                        const selected = (currentValue && vendorName.includes(currentValue)) ? 'selected' : '';
                                        tableRow += `<option value="${vendor.name}" ${selected}>${vendor.name}</option>`;
                                    }
                                });
                                tableRow += `</select></td>`;
                            } else {
                                tableRow += `<td><input type="text" class="form-control" name="orders[${index}][${h}]" value="${(row.data && row.data[h]) || ''}" style="min-width: 120px; width: 100%;" autocomplete="off"></td>`;
                            }
                        });

                        tableRow += `<input type="hidden" name="orders[${index}][unique_key]" value="${uniqueKey}">`;
                        if (row.errors && row.errors.length > 0) {
                            hasErrors = true;
                            tableRow += `<td class="error-cell"><ul class="list-unstyled mb-0">`;
                            row.errors.forEach(e => tableRow += `<li>${e}</li>`);
                            tableRow += `</ul></td>`;
                        } else {
                            tableRow += '<td class="error-cell"></td>';
                        }
                        tableRow += '</tr>';
                        tableBody.append(tableRow);
                    });

                    $('#import-button').prop('disabled', false);

                    // Load warehouses after populating current data
                    loadWarehouses();
                } catch (e) {
                    console.error("Preview Rendering Error:", e);
                    toastr.error("A preview error occurred: " + e.message);
                }
            });

            this.on("error", function(file, message) {
                toastr.error(message.error || message || "An error occurred during upload.");
                this.removeFile(file);
            });
        }
    });

    // Function to load warehouses
    function loadWarehouses() {
        var warehouseSelect = $('#warehouse_id');
        warehouseSelect.empty().append('<option value="">Loading...</option>');

        @if($is_admin_or_staff)
        // Admin - load all warehouses with vendor names
        $.ajax({
            url: '/warehouses',
            type: 'GET',
            success: function(response) {
                warehouseSelect.empty().append('<option value="">Select Warehouse</option>');
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(warehouse) {
                        var displayText = warehouse.warehouse_name + ', ' + warehouse.address + ', ' + warehouse.city + ', ' + warehouse.state;
                        if (warehouse.vendor_name) {
                            displayText += ' (' + warehouse.vendor_name + ')';
                        }
                        warehouseSelect.append('<option value="' + warehouse.id + '">' + displayText + '</option>');
                    });
                }
            },
            error: function() {
                warehouseSelect.empty().append('<option value="">Error loading warehouses</option>');
            }
        });
        @else
        // Vendor - load only their warehouses
        console.log('Loading warehouses for vendor, user_id:', {{ $auth_user_id }});
        $.ajax({
            url: '/get-warehouses-by-vendor',
            type: 'Get',
            data: {
                user_id: {{ $auth_user_id }},
                _token: '{{ csrf_token() }}'
            },
            success: function(warehouses) {
                console.log('Warehouses response:', warehouses);
                warehouseSelect.empty().append('<option value="">Select Warehouse</option>');
                if (warehouses.length > 0) {
                    warehouses.forEach(function(warehouse) {
                        var displayText = warehouse.warehouse_name + ', ' + warehouse.address + ', ' + warehouse.city + ', ' + warehouse.state;
                        warehouseSelect.append('<option value="' + warehouse.id + '">' + displayText + '</option>');
                    });
                } else {
                    console.log('No warehouses found for user');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading warehouses:', xhr.responseText, status, error);
                warehouseSelect.empty().append('<option value="">Error loading warehouses</option>');
            }
        });
        @endif
    }

    // AJAX submit for import form
    $(document).on('submit', '#import-form', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $button = $('#import-button');
        $button.prop('disabled', true).text('Importing...');
        var formData = $form.serialize();
        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                // Remove any previous alert
                $('#bulk-order-success-message').empty();

                let totalSuccess = response.success_orders ? response.success_orders.length : 0;
                let totalFailed = response.failed_orders ? response.failed_orders.length : 0;
                let total = totalSuccess + totalFailed;

                if (totalSuccess > 0) {
                    let msg = totalSuccess + ' order' + (totalSuccess > 1 ? 's' : '') + ' imported successfully.';
                    $('#bulk-order-success-message').html(
                        '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        msg +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>'
                    );
                }

                if (response.success_orders && response.success_orders.length > 0) {
                    response.success_orders.forEach(function(uniqueKey) {
                        let $row = $("#preview-table tr[data-unique-key='" + uniqueKey + "']");
                        $row.remove();
                    });
                }
                if (response.failed_orders && response.failed_orders.length > 0) {
                    response.failed_orders.forEach(function(order) {
                        let $row = $("#preview-table tr").filter(function() {
                            return $(this).attr('data-unique-key') === order.unique_key;
                        });
                        $row.addClass('table-danger');
                        let $errorCell = $row.find('.error-cell');
                        if ($errorCell.length === 0) {
                            $row.append('<td class="error-cell"></td>');
                            $errorCell = $row.find('.error-cell');
                        }
                        $errorCell.html('<ul>' + order.errors.map(e => '<li>' + e + '</li>').join('') + '</ul>');
                    });
                }
                // If all rows removed, hide preview and reset form/dropzone
                if ($('#preview-table tbody tr').length === 0) {
                    $('#preview-container').hide();
                    $form[0].reset();
                    if (Dropzone.instances.length > 0) {
                        Dropzone.instances[0].removeAllFiles(true);
                    }
                }
                $button.prop('disabled', false).text('Import Verified Data');
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'An error occurred. Please try again.');
                $button.prop('disabled', false).text('Import Verified Data');
            }
        });
    });
</script>
@endsection