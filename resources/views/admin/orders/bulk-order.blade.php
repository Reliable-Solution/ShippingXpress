@extends('layouts/contentNavbarLayout')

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
                <div class="head-label text-center">
                    <h5 class="card-title mb-0">{{ __('Bulk Order Import') }}</h5>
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
                                <form action="{{ route('admin.bulkOrder.process') }}" class="dropzone" id="csv-upload">
                                    @csrf
                                    <div class="dz-message needsclick">
                                        Drop CSV file here or click to upload.
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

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
Dropzone.options.csvUpload = {
    paramName: "csv_file",
    maxFilesize: 2, // MB
    acceptedFiles: ".csv",
    addRemoveLinks: true,
    init: function() {
        this.on("success", function(file, response) {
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
            response.data.forEach((row, index) => {
                let tempOrderId = 'temp_' + index + '_' + Date.now();
                let tableRow = `<tr data-order-id="${tempOrderId}" class="${row.errors ? 'table-danger' : ''}">`;
                response.header.forEach(h => {
                    if (h === 'Order Type') {
                        const orderType = (row.data[h] && ['COD', 'Prepaid'].includes(row.data[h])) ? row.data[h] : 'COD';
                        tableRow += `<td><select class="form-control" name="orders[${index}][${h}]" style="min-width: 120px; width: 100%;">
                            <option value="COD" ${orderType === 'COD' ? 'selected' : ''}>COD</option>
                            <option value="prepaid" ${orderType === 'Prepaid' ? 'selected' : ''}>Prepaid</option>
                        </select></td>`;
                    } else if (h === 'Vendor Name') {
                        tableRow += `<td><select class="form-control" name="orders[${index}][${h}]" style="min-width: 120px; width: 100%;">`;

                        // Add default option
                        tableRow += `<option value="">Select</option>`;

                        const currentValue = row.data[h] ? row.data[h].toLowerCase().trim() : '';

                        response.vendors.forEach(vendor => {
                            const vendorName = vendor.name.toLowerCase().trim();
                            const selected = currentValue && vendorName.includes(currentValue) ? 'selected' : '';
                            tableRow += `<option value="${vendor.name}" ${selected}>${vendor.name}</option>`;
                        });

                        tableRow += `</select></td>`;
                    } else {
                        tableRow += `<td><input type="text" class="form-control" name="orders[${index}][${h}]" value="${row.data[h] || ''}" style="min-width: 120px; width: 100%;" autocomplete="off"></td>`;
                    }
                });
                if (row.errors) {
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
            $('#import-button').prop('disabled', hasErrors);
        });

        this.on("error", function(file, message) {
            alert(message.error || "An error occurred during upload.");
            this.removeFile(file);
        });
    }
};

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
            // Remove successful rows
            if (response.success_orders && response.success_orders.length > 0) {
                response.success_orders.forEach(function(orderId) {
                    // Remove by data-order-id (orderId is generated in backend, so match by index if needed)
                    $("#preview-table tr").filter(function() {
                        return $(this).data('order-id') == orderId;
                    }).remove();
                });
            }
            // Show errors for failed orders
            if (response.failed_orders && response.failed_orders.length > 0) {
                response.failed_orders.forEach(function(order) {
                    // Try to find the row by order_id, fallback to first row with error-cell empty
                    let $row = $("#preview-table tr[data-order-id='"+order.order_id+"']");
                    if ($row.length === 0) {
                        $row = $("#preview-table tr").filter(function() {
                            return $(this).find('.error-cell').is(':empty');
                        }).first();
                        $row.attr('data-order-id', order.order_id);
                    }
                    $row.addClass('table-danger');
                    let $errorCell = $row.find('.error-cell');
                    if ($errorCell.length === 0) {
                        $row.append('<td class="error-cell"></td>');
                        $errorCell = $row.find('.error-cell');
                    }
                    $errorCell.html('<ul>' + order.errors.map(e => '<li>'+e+'</li>').join('') + '</ul>');
                });
            }
            // If all rows removed, hide preview
            if ($('#preview-table tbody tr').length === 0) {
                $('#preview-container').hide();
            }
            $button.prop('disabled', false).text('Import Verified Data');
        },
        error: function(xhr) {
            alert('An error occurred. Please try again.');
            $button.prop('disabled', false).text('Import Verified Data');
        }
    });
});
</script>
@endsection 