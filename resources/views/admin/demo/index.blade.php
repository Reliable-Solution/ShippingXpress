@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Demo Video";
@endphp

@section('title', __('Demo Videos'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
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
<div class="card">
    <div class="card-header border-bottom dataTables_custom_header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ __('Demo Videos') }}</h5>
        <a href="{{ route('admin.demo-videos.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> {{ __('Add New Video') }}
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success mx-3 mt-3">
        {{ session('success') }}
    </div>
    @endif

    <div class="table-container">
        <table id="demo-videos-table" class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
            <thead>
                <tr>
                    <th>{{ __('SR NO') }}</th>
                    <th>{{ __('Title') }}</th>
                    <th>{{ __('Video') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
<script>
    $(function() {
        'use strict';

        var dt_table = $('#demo-videos-table');

        if (dt_table.length) {
            var dt_basic = dt_table.DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.demo-videos.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'video', name: 'video', orderable: false, searchable: false },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                ordering: false,
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                pagingType: 'simple_numbers',
                language: {
                    search: '',
                    searchPlaceholder: 'Search Videos',
                    paginate: {
                        previous: 'previous',
                        next: 'next'
                    }
                },
            });

            // Adjust search field style to match layout
            $('div.head-label').html('<h6 class="mb-0">DataTable</h6>');
        }
    });
</script>
@endsection
