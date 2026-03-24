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

<style>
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Passbook</h5>
            </div>
                <div class="card-datatable">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th style="width:10px;">Sr No</th>
                                <th>Vendor Name</th>
                                <th>Email</th>
                                <th>Wallet Balance</th>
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
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
<script>
$(function() {
    'use strict';
    
    $('.datatables-basic').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.reports.passbook') }}"
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'wallet_balance_formatted', name: 'wallet_balance_formatted' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        pageLength: 10,
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        language: {
            processing: '<i class="fa fa-spinner fa-spin"></i>'
        }
    });
});
</script>
@endsection
