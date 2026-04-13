@extends('layouts/contentNavbarLayout')


@php
$moduleName = "PassBook"
@endphp

@section('title',__('Passbook'))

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
        /* ... other mobile styles from order-report ... */
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                <h5 class="card-title mb-0">Passbook</h5>
            </div>

            <!-- Filters Section -->
            <!-- <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3 col-sm-6">
                        <label for="vendor_id" class="form-label fw-semibold">Vendor/Client</label>
                        <select class="form-select select2" id="vendor_id" name="vendor_id">
                            <option value="">All Clients</option>
                            @foreach($allVendorData as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm" id="apply_filters">
                                <i class="bx bx-search me-1"></i>Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="reset_filters">
                                <i class="bx bx-x me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div> -->
                <div class="card-datatable">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th style="width:10px;">Sr No</th>
                                <th>
                                    Vendor Name
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="1" data-title="Vendor"></i>
                                </th>
                                <th>
                                    Email
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Email"></i>
                                </th>
                                <th>
                                    Wallet Balance
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Balance"></i>
                                </th>
                                <th style="width:150px;">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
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
$(function() {
    'use strict';
    
    $('.datatables-basic').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.reports.passbook') }}",
            data: function (d) {
                d.vendor_id = $('#vendor_id').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'wallet_balance_formatted', name: 'wallet_balance_formatted' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        ordering: false,
        order: [],
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>'
        },
        initComplete: function() {
            var dt = this.api();
            initColumnFilters(dt);
            initColumnVisibility(dt);
        }
    });

    $('#apply_filters').on('click', function() {
        $('.datatables-basic').DataTable().ajax.reload();
    });

    $('#reset_filters').on('click', function() {
        $('#vendor_id').val('').trigger('change');
        $('.datatables-basic').DataTable().ajax.reload();
    });
});
</script>
@endsection
