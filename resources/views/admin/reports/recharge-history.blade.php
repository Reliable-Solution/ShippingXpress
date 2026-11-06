@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Recharge History'
@endphp

@section('title', 'Recharge History')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .table-container {
        width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        position: relative;
    }
    .card-datatable {
        width: 100% !important;
        overflow-x: hidden;
    }

    /* Fix for large Approve Request button */
    .approve-btn {
        padding: 4px 8px !important;
        font-size: 12px !important;
        white-space: nowrap !important;
    }

    @media (max-width: 575.98px) {
        /* Pagination & Info Styling (Mobile Only) */
        .dataTables_paginate {
            display: flex !important;
            justify-content: center !important;
            flex-wrap: wrap !important;
            gap: 2px !important;
            padding: 10px 5px !important;
            width: 100% !important;
            overflow: hidden !important;
        }

        .dataTables_paginate .paginate_button {
            padding: 5px 8px !important;
            font-size: 10px !important;
            margin: 0 !important;
            border-radius: 4px !important;
            min-width: 30px !important;
            text-align: center !important;
        }

        .dataTables_paginate .paginate_button.previous,
        .dataTables_paginate .paginate_button.next {
            font-weight: bold !important;
            padding: 5px 10px !important;
        }

        /* Hide all page numbers except the active one on mobile to match Pending Client UI */
        .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.active) {
            display: none !important;
        }

        .dataTables_info {
            font-size: 11px !important;
            text-align: center !important;
            margin-bottom: 5px !important;
            width: 100% !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recharge History</h5>
            </div>
            
            <!-- Filter Section -->
            <!-- <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
                    @if(Auth::user()->type == 0 || Auth::user()->type == 2)
                    <div class="col-md-2 col-sm-6">
                        <label for="vendor_filter" class="form-label fw-semibold">Vendor</label>
                        <select class="form-select select2" id="vendor_filter" name="vendor_id">
                            <option value="">All Vendors</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 col-sm-6">
                        <label for="payment_status_filter" class="form-label fw-semibold">Payment Status</label>
                        <select class="form-select" id="payment_status_filter" name="payment_status">
                            <option value="">Select Payment Status</option>
                            <option value="pending">Pending</option>
                            <option value="success">Approved</option>
                            <option value="failed">Rejected</option>
                        </select>
                    </div>  
                    <div class="col-md-2 col-sm-6">
                        <label for="payment_mode" class="form-label fw-semibold">Payment Mode</label>
                        <select class="form-select" id="payment_mode" name="payment_mode">
                            <option value="">Select payment_mode</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="from_date" class="form-label fw-semibold">From Date</label>
                        <input type="date" class="form-control" id="from_date" name="from_date"
                               value="{{ request('from_date') }}" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="to_date" class="form-label fw-semibold">To Date</label>
                        <input type="date" class="form-control" id="to_date" name="to_date"
                               value="{{ request('to_date') }}" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="d-flex gap-2 mt-1">
                            <button type="button" class="btn btn-primary btn-sm" id="apply_filters">
                                <i class="bx bx-search me-1"></i>Apply Filters
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clear_filters">
                                <i class="bx bx-x me-1"></i>Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div> -->
            
            <div class="table-container">
                    <!-- Hidden inputs for pop-over date filters -->
                    <input type="hidden" id="from_date">
                    <input type="hidden" id="to_date">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th style="width:10px;">Sr No</th>
                                <th>
                                    Client Name
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Client"></i>
                                </th>
                                <th>
                                    Date
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="date" data-column="2" data-title="Recharge Date"></i>
                                </th>
                                <th>
                                    Transaction Type
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Type"></i>
                                </th>
                                <th>
                                    Amount
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Amount"></i>
                                </th>
                                <th>
                                    Order Id
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Order Id"></i>
                                </th>
                                <th>
                                    Txn No.
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Txn No."></i>
                                </th>
                                <th>
                                    Payment Method
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="7" data-title="Method"></i>
                                </th>
                                <th>
                                    Company Name
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Company"></i>
                                </th>
                                <th>
                                    Payment Status
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="9" data-title="Status"></i>
                                </th>
                                <th>Notes </th>
                            @if(auth()->user()->type == 0 || auth()->user()->type == 2)
                                <th>Action</th>
                            @endif
                            </tr>
                        </thead>
                    </table>
            </div>
        </div>
    </div>
</div>
<!-- Approve Request Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Approve Request</h5>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <form id="approveForm">
                <div class="modal-body">
                    <input type="hidden" id="recharge_id" name="id">
                    <div class="mb-3">
                        <label for="modal_payment_status" class="form-label">Payment Status</label>
                        <select class="form-select" id="modal_payment_status" name="payment_status" required>
                            <option value="pending">Pending</option>
                            <option value="success">Approved</option>
                            <option value="failed">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Enter notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


@section('page-script')
<script src="{{ asset('assets/js/column-visibility.js') }}"></script>
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
@include('admin.partials._column_filters')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        width: '100%'
    });
});
var dt_basic;
$(function() {
    'use strict';
    
    var dt_basic_table = $('.datatables-basic');
    
    if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.reports.rechargeHistory') }}",
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.vendor_id = $('#vendor_filter').val();
                    d.payment_status = $('#payment_status_filter').val();
                    d.payment_mode = $('#payment_mode').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'vendor_name', name: 'vendor_name', searchable: true },
                { data: 'date_formatted', name: 'date_formatted', searchable: true },
                { data: 'transaction_type', name: 'transaction_type', searchable: true },
                { data: 'amount_formatted', name: 'amount_formatted', searchable: true },
                { data: 'order_id', name: 'order_id', searchable: true },
                { data: 'transaction_no', name: 'transaction_no', searchable: true },
                { data: 'payment_mode', name: 'payment_mode', searchable: true },
                { data: 'payment_company', name: 'payment_company', searchable: true },
                { data: 'payment_status_badge', name: 'payment_status_badge', orderable: false, searchable: true },
                { data: 'notes', name: 'notes', searchable: false },
                @if(in_array(auth()->user()->type, [0, 2]))
                { data: 'action', name: 'action', orderable: false, searchable: false },
                @endif            
            ],
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.childRowImmediate,
                    type: 'none',
                    renderer: function (api, rowIdx, columns) {
                        if ($(window).width() > 767) {
                            return false;
                        }

                        // For mobile → card layout
                        var data = $.map(columns, function (col, i) {
                            return col.title
                                ? `<div class="dt-card-item">
                                    <div class="dt-card-label">${col.title}</div>
                                    <div class="dt-card-value">${col.data}</div>
                                </div>`
                                : '';
                        }).join('');

                        return data ? $('<div class="dt-card"/>').append(data) : false;
                    }
                }
            },
            order: [], 
            ordering: false,
            pageLength: 25,
            lengthMenu: [25, 50, 100, 500, 1000],
            dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            deferRender: true,
            scrollX: false,
            responsive: false,
            pagingType: 'simple_numbers',
            language: {
                processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span>',
                paginate: {
                    previous: 'previous',
                    next: 'next'
                }
            },
            initComplete: function() {
                var dt = this.api();
                initColumnFilters(dt);
                initColumnVisibility(dt);
            }
        });
    }
    
    // Filter functionality
    $('#apply_filters').on('click', function() {
        dt_basic.ajax.reload();
    });

    $('#clear_filters').on('click', function() {
        $('#from_date').val('');
        $('#to_date').val('');
        $('#vendor_filter').val('').trigger('change');
        $('#payment_status_filter').val('');
        $('#payment_mode').val('');
        dt_basic.ajax.reload();
    });

    // Auto-apply filters when date changes
    $('#from_date, #to_date').on('change', function() {
        // Uncomment below line if you want auto-apply on change
        // dt_basic.ajax.reload();
    });
});

// Approve modal connection
// Prevent modal from showing on page load
$('#approveModal').removeClass('show').hide();
$('body').removeClass('modal-open');
$('.modal-backdrop').remove();

$(document).on('click', '.approve-btn', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var id = $(this).data('id');
    var notes = $(this).data('notes');
    var status = $(this).data('status');

    $('#recharge_id').val(id);
    $('#modal_payment_status').val(status || 'pending');
    $('#notes').val(notes || '');
    $('#approveModal').modal('show');
});

$('#approveForm').on('submit', function(e) {
    e.preventDefault();

    var formData = $(this).serialize();
    formData += '&_token={{ csrf_token() }}';

    $.ajax({
        type: 'POST',
        url: "{{ route('admin.reports.updateRechargeStatus') }}",
        data: formData,
        success: function(response) {
            if (response.status) {
                $('#approveModal').modal('hide');
                dt_basic.ajax.reload();
                toastr.success(response.message || 'Status updated!');
            } else {
                toastr.error(response.message || 'Update failed.');
            }
        },
        error: function(xhr) {
            toastr.error('Something went wrong!');
        }
    });
});
</script>
@endsection
