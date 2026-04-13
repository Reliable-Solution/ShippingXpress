@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Billing Invoice'
@endphp

@section('title', 'Billing Invoice')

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
    }
</style>
@endsection


@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Billing Invoice</h5>
            </div>

            <!-- Filter Section -->
            <!-- <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
                    @if(auth()->user()->type == 0 || auth()->user()->type == 2)
                    <div class="col-md-3 col-sm-6">
                        <label for="vendor_filter" class="form-label fw-semibold">Client</label>
                        <select class="form-select select2" id="vendor_filter" name="vendor_id">
                            <option value="">All Clients</option>
                            @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-3 col-sm-6">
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

            <div class="card-datatable">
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
                                Client Email
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Email"></i>
                            </th>
                            <th>
                                Invoice Number
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Invoice #"></i>
                            </th>
                            <th>
                                Invoice State
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="State"></i>
                            </th>
                            <th>
                                Invoice Date
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="invoice_date" data-column="5" data-title="Date"></i>
                            </th>
                            <th>
                                Invoice Period
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Period"></i>
                            </th>
                            <th>
                                Invoice Amount
                                <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="7" data-title="Amount"></i>
                            </th>
                            <th> Action </th>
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
                    url: "{{ route('admin.reports.billingInvoice') }}",
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'vendor_name',
                        name: 'vendor_name',
                        searchable: true
                    },
                    {
                        data: 'vendor_email',
                        name: 'vendor_email',
                        searchable: true
                    },
                    {
                        data: 'invoice_number',
                        name: 'invoice_number',
                        searchable: true
                    },
                    {
                        data: 'invoice_state',
                        name: 'invoice_state',
                        searchable: true
                    },
                    {
                        data: 'invoice_date_formatted',
                        name: 'invoice_date_formatted',
                        searchable: true
                    },
                    {
                        data: 'invoice_period',
                        name: 'invoice_period',
                        searchable: true
                    },
                    {
                        data: 'invoice_amount_formatted',
                        name: 'invoice_amount_formatted',
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.childRowImmediate,
                        type: 'none',
                        renderer: function(api, rowIdx, columns) {
                            if ($(window).width() > 767) {
                                return false;
                            }

                            var data = $.map(columns, function(col, i) {
                                return col.title ?
                                    `<div class="dt-card-item">
                                    <div class="dt-card-label">${col.title}</div>
                                    <div class="dt-card-value">${col.data}</div>
                                </div>` :
                                    '';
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
            $('#vendor_filter').val('').trigger('change');
            $('#invoice_period_filter').val('');
            dt_basic.ajax.reload();
        });
    });
</script>
@endsection