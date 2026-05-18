@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Order Report"
@endphp

@section('title', __('Order Report'))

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
    
    @media (max-width: 575.98px) {
        .order-card-header {
            padding: 15px 0px !important;
        }
    }

    /* ---------- MOBILE DATATABLE CARD DESIGN ---------- */
    @media (max-width: 767px) {
        .dtr-details {
            padding: 0 !important;
        }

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

        table.dataTable {
            margin-bottom: 0 !important;
        }

        /* Horizontal Scroll Styling */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .dataTables_wrapper .dataTables_scroll {
            overflow-x: auto;
        }

        .dataTables_wrapper .dataTables_scrollBody {
            overflow-x: auto !important;
        }
    }

    /* ✅ For tablet & desktop, keep default table style */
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
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom dataTables_custom_header order-card-header">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-between gx-0 px-0">
                        <div class="col-12 d-flex justify-content-between align-items-center mb-2 d-lg-none">
                            <h5 class="card-title mb-0">{{ __('Order Report') }}</h5>
                        </div>
                        <div class="col-12 d-none d-lg-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="card-title mb-0">{{ __('Order Report') }}</h5>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-danger btn-sm" id="exportPDF" >
                                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" id="exportExcel">
                                    <i class="bx bxs-file me-1"></i> Export Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section (below title) -->
            <!-- <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
                    @if(Auth::user()->type == 0 || Auth::user()->type == 2)
                    <div class="col-md-2 col-sm-6">
                        <label for="vendor_filter" class="form-label fw-semibold">Vendor</label>
                        <select class="form-select select2" id="vendor_filter" name="vendor_id">
                            <option value="">All Vendors</option>
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 col-sm-6">
                        <label for="from_date" class="form-label fw-semibold">From Date</label>
                        <input type="date" class="form-control" id="from_date" name="from_date">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="to_date" class="form-label fw-semibold">To Date</label>
                        <input type="date" class="form-control" id="to_date" name="to_date">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="courier_status_filter" class="form-label fw-semibold">Courier Status</label>
                        <select class="form-select" id="courier_status_filter" name="courier_status">
                            <option value="">All Status</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="payment_method_filter" class="form-label fw-semibold">Payment Method</label>
                        <select class="form-select" id="payment_method_filter" name="payment_method">
                            <option value="">All Methods</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="courier_category_filter" class="form-label fw-semibold">Courier Category</label>
                        <select class="form-select" id="courier_category_filter" name="courier_category">
                            <option value="">All Categories</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="courier_company_filter" class="form-label fw-semibold">Courier Company</label>
                        <select class="form-select" id="courier_company_filter" name="courier_company">
                            <option value="">All Companies</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="d-flex gap-2 mt-1">
                            <button type="button" class="btn btn-primary btn-sm" id="applyFilters">
                                <i class="bx bx-search me-1"></i>Apply Filters
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFilters">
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
                                <th style="width:10px;">{{__('Sr No')}}</th>
                                <th>
                                    {{ __('Seller Details') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Seller"></i>
                                </th>
                                <th>
                                    {{ __('Order Details') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Order/AWB"></i>
                                </th>
                                <th>
                                    {{ __('Customer Details') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Customer"></i>
                                </th>
                                <th>
                                    {{ __('Address') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Address"></i>
                                </th>
                                <th>
                                    {{ __('City') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="City"></i>
                                </th>
                                <th>
                                    {{ __('State') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="State"></i>
                                </th>
                                <th>{{ __('Country') }}</th>
                                <th>
                                    {{ __('Pincode') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Pincode"></i>
                                </th>
                                <th>{{ __('Package Details')}}  <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="9" data-title="Package Details"></i></th>
                                <th>{{ __('Payment') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="10" data-title="Payment"></i></th>
                                <th>{{ __('Pickup Address') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="11" data-title="Pickup Address"></i></th>
                                <th>
                                    {{ __('Courier Status') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="12" data-title="Status"></i>
                                </th>
                                <th>
                                    {{ __('Created At') }}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="created_at" data-column="13" data-title="Created Date"></i>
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
                    url: "{{ route('admin.reports.orderReport') }}",
                    type: 'POST',
                    data: function(d) {
                        // Add filter data to every request
                        var filterData = {};
                        $('input[name], select[name]').each(function() {
                            var name = $(this).attr('name');
                            var value = $(this).val();
                            if (name && (value !== '' && value !== null && value.length > 0)) {
                                filterData[name] = value;
                            }
                        });
                        // Ensure pop-over date filters are included
                        filterData.from_date = $('#from_date').val();
                        filterData.to_date = $('#to_date').val();

                        // console.log('Filter data being sent:', filterData); // Debug log
                        $.extend(d, filterData);
                    }
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'seller_details',
                        name: 'seller_details',
                        orderable: false
                    },
                    {
                        data: 'order_details',
                        name: 'order_details',
                        orderable: false
                    },
                    {
                        data: 'customer_details',
                        name: 'customer_details',
                        orderable: false
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'state',
                        name: 'state'
                    },
                    {
                        data: 'country',
                        name: 'country'
                    },
                    {
                        data: 'pincode',
                        name: 'pincode'
                    },
                    {
                        data: 'package_details',
                        name: 'package_details',
                        orderable: false
                    },
                    {
                        data: 'payment',
                        name: 'payment',
                        orderable: false
                    },
                    {
                        data: 'warehouse_name',
                        name: 'warehouse_name',
                        orderable: false
                    },
                    {
                        data: 'courier_status',
                        name: 'courier_status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    }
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
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                deferRender: true,
                scrollX: false,
                responsive: false,
                pagingType: 'simple_numbers',
                language: {
                    processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> ',
                    paginate: {
                        previous: 'previous',
                        next: 'next'
                    }
                },
                initComplete: function() {
                    initColumnFilters(dt_basic);
                    initColumnVisibility(dt_basic);
                }
            });

            // Filter functionality
            loadFilterOptions();
            
            $('#applyFilters').on('click', function() {
                dt_basic.ajax.reload();
            });
            
            $('#resetFilters').on('click', function() {
                $('input[type="date"], .form-select').val('');
                dt_basic.ajax.reload();
            });

            // Export functionality
            $('#exportPDF, #exportExcel').on('click', function() {
                var format = $(this).attr('id') === 'exportPDF' ? 'pdf' : 'excel';
                var filters = {};
                
                // Get current filters
                $('input[name], select[name]').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    if (name && (value !== '' && value !== null)) {
                        filters[name] = value;
                    }
                });

                // Add current table length (pagination limit)
                if (typeof dt_basic !== 'undefined') {
                    filters['limit'] = dt_basic.page.len();
                }
                
                // Build Export URL
                var baseUrl = "{{ route('admin.reports.orderReport.export') }}";
                var params = $.extend({
                    format: format,
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, filters);
                
                // Redirect to download
                window.location.href = baseUrl + '?' + $.param(params);
            });

            function loadFilterOptions() {
                // Load all filter options
                loadFilterData('vendors', '#vendor_filter');
                loadFilterData('courier_statuses', '#courier_status_filter');
                loadFilterData('payment_methods', '#payment_method_filter');
                loadFilterData('courier_categories', '#courier_category_filter');
                loadFilterData('courier_companies', '#courier_company_filter');
            }

            function loadFilterData(type, selector) {
                $.ajax({
                    url: "{{ route('admin.reports.orderReport.filters') }}",
                    method: 'POST',
                    data: { type: type, _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(data) {
                        var $select = $(selector);
                        if (type === 'vendors') {
                            data.forEach(function(vendor) {
                                $select.append(`<option value="${vendor.id}">${vendor.name}</option>`);
                            });
                        } else if (type === 'courier_statuses') {
                            Object.entries(data).forEach(([key, value]) => {
                                $select.append(`<option value="${key}">${value}</option>`);
                            });
                        } else {
                            data.forEach(function(item) {
                                if (item) $select.append(`<option value="${item}">${item}</option>`);
                            });
                        }
                    }
                });
            }
        }
    });
</script>
@endsection
