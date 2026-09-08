@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Credit Notes';
@endphp

@section('title', __('Credit Notes'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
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
        .row>* {
            /* padding-left: 0px !important; */
        }

        .delvery-btn {
            padding: 6px !important;
            font-size: 11px !important;
        }

        .order-card-header {
            padding: 15px 0px !important;
        }

        .all-order {
            padding: 10px !important;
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
    @media (min-width: 768px) {
        .dt-card {
            display: none !important;
        }
    }

    /* Completely disable column reordering */
    .dataTables_wrapper .no-reorder {
        cursor: default !important;
    }
    
    .dataTables_wrapper th {
        cursor: default !important;
    }
    
    /* Disable any ColReorder styling */
    .DTCR_clonedTable,
    .DTCR_pointer {
        display: none !important;
    }
</style>
@endsection

@section('content')

@if (Session::has('success') && !Session::has('error'))
<div class="alert alert-success">
    <ul>
        <li>{!! Session::get('success') !!}</li>
    </ul>
</div>
@endif

@if (Session::has('error'))
<div class="alert alert-danger">
    <ul>
        <li>{!! Session::get('error') !!}</li>
    </ul>
</div>
@endif

<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom dataTables_custom_header order-card-header">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-between gx-0 px-0">

                        <!-- Credit Notes and + Button ---->
                        <div class="col-6 d-flex justify-content-between align-items-center mb-2 d-md-none">
                            <h5 class="card-title mb-0">{{ __('Credit Notes') }}</h5>
                        </div>

                        <!-- Credit Notes and Buttons on Desktop ---->
                        <div class="col-12 d-none d-md-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="card-title mb-0">{{ __('Credit Notes') }}</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <!-- Export Buttons -->
                                <div class="dropdown">
                                    <button class="btn btn-md btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bx bx-download me-1"></i>{{ __('Export') }}
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)" id="exportPDFDesktop">
                                                <i class="bx bxs-file-pdf me-1 text-danger"></i>{{ __('Export PDF') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)" id="exportExcelDesktop">
                                                <i class="bx bxs-file me-1 text-success"></i>{{ __('Export Excel') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                
                                @if(Auth::user()->type == 0)
                                <!-- Create Credit Note Button ---->
                                <a href="{{ route('admin.credit-notes.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Create Credit Note') }}
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Export and Create Credit Note in Mobile View ---->
                        <div class="col-6 d-md-none d-flex justify-content-between align-items-center mt-2">
                            <!-- <div class="dropdown">
                                <button class="btn btn-md btn-outline-primary dropdown-toggle me-2" data-bs-toggle="dropdown">
                                    <i class="bx bx-download me-1"></i>{{ __('Export') }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="exportPDF">
                                            <i class="bx bxs-file-pdf me-1 text-danger"></i>{{ __('Export PDF') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" id="exportExcel">
                                            <i class="bx bxs-file me-1 text-success"></i>{{ __('Export Excel') }}
                                        </a>
                                    </li>
                                </ul>
                            </div> -->

                            @if(Auth::user()->type == 0)
                            <a href="{{ route('admin.credit-notes.create') }}" class="btn btn-sm btn-primary" style="margin-bottom: 10px !important;">
                                <i class="bx bx-plus me-1"></i>{{ __('Create Credit Note') }}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden Filter State ---->
            <input type="hidden" id="from_date" name="from_date" value="">
            <input type="hidden" id="to_date" name="to_date" value="">
            <input type="hidden" id="vendor_id" name="vendor_id" value="">

            <div class="card-datatable">
                <table id="credit-notes-table" class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                    <thead class="table-header">
                        <tr>
                            <th>{{__('Sr')}}</th>
                            <th>{{ __('Vendor Name') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Vendor Name"></i></th>
                            <th>{{ __('Company') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Company"></i></th>
                            <th style="width:45px">{{ __('AWB Numbers') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="AWB Numbers"></i></th>
                            <th >{{ __('Amount') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Amount"></i></th>
                            <th >{{ __('CGST') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="CGST"></i></th>
                            <th >{{ __('SGST') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="SGST"></i></th>
                            <th >{{ __('IGST') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="7" data-title="IGST"></i></th>
                            <th > {{ __('Net Amount') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Net Amount"></i></th>
                            <th >{{ __('Created Date') }} <i class="bx bx-calendar filter-icon ms-1" data-filter="date" data-column="9" data-title="Created Date"></i></th>
                            <th data-orderable="false">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    var dt_basic;

    $(function() {
        'use strict';
        
        $('.select2').select2({
            width: '100%'
        });

        var dt_basic_table = $('.datatables-basic');

        if (dt_basic_table.length) {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable(dt_basic_table)) {
                dt_basic_table.DataTable().destroy();
            }
            
            // Disable ColReorder globally before initialization
            $.fn.dataTable.ColReorder = function() { return this; };
            
            dt_basic = dt_basic_table.DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                fixedColumns: false,
                colReorder: false,
                stateSave: false,
                autoWidth: false,
                retrieve: false,
                destroy: true,
                ajax: {
                    url: "{{ route('admin.credit-notes.index') }}",
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.vendor_id = $('#vendor_id').val();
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
                        data: 'user_name',
                        name: 'user.name'
                    },
                    {
                        data: 'user_company',
                        name: 'user.company'
                    },
                    {
                        data: 'awb_number',
                        name: 'awb_number',
                        render: function(data, type, row) {
                            if (data && data.length > 50) {
                                return '<span title="' + data + '">' + data.substring(0, 50) + '...</span>';
                            }
                            return data || '';
                        }
                    },
                    {
                        data: 'amount',
                        name: 'amount',
                        render: function(data, type, row) {
                            return '₹' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'cgst',
                        name: 'cgst',
                        render: function(data, type, row) {
                            return '₹' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'sgst',
                        name: 'sgst',
                        render: function(data, type, row) {
                            return '₹' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'igst',
                        name: 'igst',
                        render: function(data, type, row) {
                            return '₹' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'net_amount',
                        name: 'net_amount',
                        render: function(data, type, row) {
                            return '<strong>₹' + parseFloat(data).toFixed(2) + '</strong>';
                        }
                    },
                    {
                        data: 'created_date',
                        name: 'created_at'
                    },
                    @if(Auth::user()->type == 0)
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                    @else
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                    @endif
                ],
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.childRowImmediate,
                        type: 'none',
                        renderer: function(api, rowIdx, columns) {
                            if ($(window).width() > 767) {
                                return false;
                            }

                            // For mobile → card layout
                            var data = $.map(columns, function(col, i) {
                                return col.title ?
                                    '<div class="dt-card-item">' +
                                        '<div class="dt-card-label">' + col.title + '</div>' +
                                        '<div class="dt-card-value">' + col.data + '</div>' +
                                    '</div>' :
                                    '';
                            }).join('');

                            return data ? $('<div class="dt-card"/>').append(data) : false;
                        }
                    }
                },
                order: [[9, 'desc']],
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                deferRender: true,
                scrollX: false,
                responsive: false,
                columnDefs: [
                    { "orderable": false, "targets": "_all" }
                ],
                language: {
                    processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
                }
            });

            // Initialize Column Filters with the current table instance
            initColumnFilters(dt_basic);
        }

        // --- Export Actions ---
        function exportCreditNotes(format) {
            var queryParams = $.param({
                format: format,
                from_date: $('#from_date').val(),
                to_date: $('#to_date').val(),
                vendor_id: $('#vendor_id').val(),
                search: dt_basic ? dt_basic.search() : ''
            });
            
            var url = format === 'pdf' 
                ? "{{ route('admin.credit-notes.exportPdf') }}?" + queryParams
                : "{{ route('admin.credit-notes.exportExcel') }}?" + queryParams;
            
            window.open(url, '_blank');
        }

        $('#exportPDF, #exportPDFDesktop').on('click', function() {
            exportCreditNotes('pdf');
        });

        $('#exportExcel, #exportExcelDesktop').on('click', function() {
            exportCreditNotes('excel');
        });

        // --- Filter Actions ---
        $('#apply_filters').on('click', function() {
            if (dt_basic) dt_basic.ajax.reload();
        });

        $('#clear_filters').on('click', function() {
            $('#from_date').val('');
            $('#to_date').val('');
            $('#vendor_id').val('').trigger('change');
            if (dt_basic) dt_basic.ajax.reload();
        });
    });

    // Delete credit note
    function deleteCreditNote(id) {
        Swal.fire({
            title: 'Delete Credit Note',
            text: "Are you sure you want to delete this credit note?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('admin.credit-notes.destroy', ':id') }}".replace(':id', id),
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        if (result.success) {
                            toastr.success(result.message);
                            dt_basic.ajax.reload(null, false);
                        } else {
                            toastr.error(result.message);
                        }
                    },
                    error: function(result) {
                        toastr.error('Error occurred while deleting credit note');
                    }
                });
            }
        });
    }
</script>
@endsection