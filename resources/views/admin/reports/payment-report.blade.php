@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Payment Report'
@endphp

@section('title', 'Payment Report')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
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

    /* Copy order-report mobile styles */
    @media (max-width: 767px) {
        .dt-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 12px 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
            border-right: 4px solid #007bff;
        }
        
        .dt-card-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #dee2e6;
            padding: 6px 0;
        }

        .dt-card-item:last-child {
            border-bottom: none;
        }

        .dt-card-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 13px;
        }

        .dt-card-value {
            font-weight: 500;
            color: #212529;
            text-align: right;
            font-size: 13px;
        }

        .dt-card-value span.badge {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 6px;
        }
    }
</style>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Payment Report</h5>
            </div>
            
            <!-- Filter Section -->
            <!-- <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
                    @if(auth()->user()->type == 0 || auth()->user()->type == 2)
                    <div class="col-md-2 col-sm-6">
                        <label for="vendor_filter" class="form-label fw-semibold">Client</label>
                        <select class="form-select select2" id="vendor_filter" name="vendor_id">
                            <option value="">All Clients</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 col-sm-6">
                        <label for="courier_company_filter" class="form-label fw-semibold">Courier Company</label>
                        <select class="form-select" id="courier_company_filter" name="courier_company">
                            <option value="">All Companies</option>
                            <option value="Xpressbees">Xpressbees</option>
                            <option value="DTDC">DTDC</option>
                            <option value="Delhivery">Delhivery</option>
                            <option value="Ekart">Ekart</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="date_type_filter" class="form-label fw-semibold">Date Type</label>
                        <select class="form-select" id="date_type_filter" name="date_type">
                            <option value="order_date">Order Date</option>
                            <option value="delivery_date">Delivery Date</option>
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
                                <i class="bx bx-search me-1"></i>Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clear_filters">
                                <i class="bx bx-x me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div> -->
            
            <div class="card-datatable">
                    <!-- Hidden inputs for pop-over date filters -->
                    <input type="hidden" id="from_date">
                    <input type="hidden" id="to_date">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th style="width:10px;">Sr No</th>
                                <th>
                                    Seller Details
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Seller"></i>
                                </th>
                                <th>
                                    Order Details
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Order/AWB"></i>
                                </th>
                                <th>
                                    Courier Company
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Courier"></i>
                                </th>
                                <th>
                                    Order Date
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="4" data-title="Order Date"></i>
                                </th>
                                <th>
                                    Delivery Date
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="5" data-title="Delivery Date"></i>
                                </th>
                                <th>
                                    Shipping Charges
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Charges"></i>
                                </th>
                            </tr>
                        </thead>
                    </table>
            </div>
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
                url: "{{ route('admin.reports.paymentReport') }}",
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.vendor_id = $('#vendor_filter').val();
                    d.courier_company = $('#courier_company_filter').val();
                    d.date_type = $('#date_type_filter').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'seller_details', name: 'seller_details', orderable: false, searchable: true },
                { data: 'order_details', name: 'order_details', orderable: false, searchable: true },
                { data: 'courier_company', name: 'courier_company', searchable: true },
                { data: 'order_date', name: 'order_date', searchable: true },
                { data: 'delivery_date', name: 'delivery_date', searchable: true },
                { data: 'shipping_charges_formatted', name: 'shipping_charges_formatted', searchable: true },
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
            dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            deferRender: true,
            scrollX: false,
            responsive: false,
            language: {
                processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span>'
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
        $('#courier_company_filter').val('');
        $('#date_type_filter').val('order_date');
        dt_basic.ajax.reload();
    });
});
</script>
@endsection