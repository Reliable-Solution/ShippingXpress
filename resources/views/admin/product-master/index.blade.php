@extends('layouts/contentNavbarLayout')

@php 
$moduleName = "Product Master"
@endphp

@section('title', $moduleName)

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<style>
    .admin-table thead th {
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        font-weight: 500 !important;
        letter-spacing: 1px !important;
    }
    .admin-table tbody td {
        font-size: 0.85rem !important;
        padding: 12px 10px !important;
    }
    .product-img-box {
        width: 40px;
        height: 40px;
        overflow: hidden;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border: 1px solid #eee;
    }
    .product-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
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
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="card-title mb-0">{{ $moduleName }}</h5>
        <a href="{{ route('admin.product-master.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Add New Product
        </a>
    </div>

    <div class="table-container">
        <table id="products-table" class="admin-table table table-bordered border-top" style="width: 100%;">
            <thead class="table-header">
                <tr>
                    <!-- <th style="width: 30px;"><input type="checkbox" id="select-all" class="form-check-input"></th> -->
                    <th>SR NO</th>
                    @if(auth()->user()->type != 1)
                    <th>Vendor</th>
                    @endif
                    <th>Image</th>
                    <th>Product Name <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 3 : 2 }}" data-title="Product Name"></i></th>
                    <th>SKU <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 4 : 3 }}" data-title="SKU"></i></th>
                    <th>Category <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 5 : 4 }}" data-title="Category"></i></th>
                    <th>Price <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 6 : 5 }}" data-title="Price"></i></th>
                    <th>Type <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 7 : 6 }}" data-title="Type"></i></th>
                    <th>Status <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ auth()->user()->type != 1 ? 8 : 7 }}" data-title="Status"></i></th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@include('admin.partials._column_filters')
@endsection

@section('page-script')
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
<script>
    $(function() {
        'use strict';
        var dt_products_table = $('#products-table');

        if (dt_products_table.length) {
            dt_products = dt_products_table.DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.product-master.index') }}"
                },
                columns: [
                    // { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, class: 'text-center' },
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, class: 'text-center' },
                    @if(auth()->user()->type != 1)
                    { data: 'vendor_name', name: 'vendor_name' },
                    @endif
                    { data: 'image', name: 'image', orderable: false, searchable: false },
                    { data: 'product_name_styled', name: 'product_name' },
                    { data: 'product_sku_styled', name: 'product_sku' },
                    { data: 'product_category', name: 'product_category' },
                    { data: 'product_price_formatted', name: 'product_price' },
                    { data: 'virtual_product_badge', name: 'virtual_product' },
                    { data: 'status_badge', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, class: 'text-center' }
                ],
                ordering: false,
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                pagingType: 'simple_numbers',
                language: {
                    search: "Search:",
                    searchPlaceholder: "Search products...",
                    processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> ',
                    paginate: {
                        previous: 'previous',
                        next: 'next'
                    }
                },
            });

            // Initialize Column Filters with the current table instance
            initColumnFilters(dt_products);

            // Select all functionality
            $('#select-all').on('change', function() {
                $('.row-checkbox').prop('checked', this.checked);
            });
        }
    });

    var dt_products;
</script>
@endsection
