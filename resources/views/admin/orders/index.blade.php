@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Orders';
@endphp

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />

<style>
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

    /* Modern Modal Styling */
    .bulk-ship-modal .modal-content {
        transition: transform 0.3s ease-out;
    }
    .bulk-ship-modal.show .modal-content {
        transform: scale(1);
    }
    .bulk-ship-modal .input-group-merge:focus-within {
        border-color: #8b8b8b !important;
        box-shadow: 0 0 0 0.15rem rgba(105, 108, 255, 0.1);
        background-color: #fff !important;
    }
    .bulk-ship-modal .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(105, 108, 255, 0.3) !important;
    }
    .bulk-ship-modal .btn-outline-secondary:hover {
        background-color: #f8f9fa;
        border-color: #d9dade !important;
    }
    .bg-label-primary {
        background-color: #e7e7ff !important;
        color: #8b8b8b !important;
    }
    .fs-tiny {
        font-size: 0.75rem !important;
    }
</style>
@endsection


@section('content')

@if (\Session::has('success') && !\Session::has('error'))
<div class="alert alert-success">
    <ul>
        <li>{!! \Session::get('success') !!}</li>
    </ul>
</div>
@endif

@if (\Session::has('error'))
<div class="alert alert-danger">
    <ul>
        <li>{!! \Session::get('error') !!}</li>
    </ul>
</div>
@endif
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom dataTables_custom_header order-card-header">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-between gx-0 px-0">

                        <!-- Orders and + Button -->
                        <div class="col-12 d-flex justify-content-between align-items-center mb-2 d-md-none">
                            <h5 class="card-title mb-0">{{ Auth::user()->type == 1 ? __('Vendor Orders') : __('Orders') }}</h5>
                            <!-- @if(Auth::user()->type == 0)
                            <button class="btn btn-primary p-1 d-flex align-items-center justify-content-center" onclick="deliveryPickupShipmentOrder()">
                                <i class="bx bx-plus"></i><span>{{ __('Delivery Mode') }}</span>
                            </button>
                            @endif -->
                        </div>

                        <!-- Orders and Buttons on Desktop -->
                        <div class="col-12 d-none d-md-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="card-title mb-0">{{ Auth::user()->type == 1 ? __('Vendor Orders') : __('Orders') }}</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <!-- @if(Auth::user()->type == 0 || (Auth::user()->type == 1 && Auth::user()->booking_enable == 1)) -->
                                <!-- Create Order Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        {{ __('Create Order') }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.orders.create', ['category' => 'B2C']) }}">
                                                <i class="fas fa-plus me-1"></i>{{ __('Create B2C Order') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.orders.create', ['category' => 'B2B']) }}">
                                                <i class="fas fa-plus me-1"></i>{{ __('Create B2B Order') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- @endif -->
                            </div>
                        </div>

                        <!-- Export and Create Order in Mobile View -->
                        <div class="col-12 d-md-none d-flex justify-content-between align-items-center mt-2">
                            <!-- Export Button -->
                            <button class="btn btn-primary d-flex align-items-center me-2 me-sm-0">
                                <i class="bx bx-show me-1"></i>
                                {{ __('Export') }}
                            </button>

                            <!-- Create Order Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    {{ __('Create Order') }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.orders.create', ['category' => 'B2C']) }}">
                                            <i class="fas fa-plus me-1"></i>{{ __('Create B2C Order') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.orders.create', ['category' => 'B2B']) }}">
                                            <i class="fas fa-plus me-1"></i>{{ __('Create B2B Order') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="card-header border-bottom order-type dataTables_custom_header tab-1">
                <div class="head-label text-center" style="overflow-x: auto; padding-left: 1rem; padding-right: 1rem; max-width: 100%;">
                    <div class="btn-group" role="group" style="white-space: nowrap;">
                        <a href="{{ route('admin.orders.index') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}} all-order">All Orders ({{$allCount}})</a>
                        <a href="{{ route('admin.orders.index',['type' => 'not-ship']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='not-ship'?'btn-dark':'btn-outline-dark'}} all-order">Not Shipped ({{$nonShipCount}})</a>
                        <a href="{{ route('admin.orders.index',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}} all-order">Cancelled ({{$cancelCount}})</a>
                    </div>
                </div>
            </div>
 --}}
            <!-- Filter Section -->
            <div class="card-header border-bottom">
                <div class="row g-3 align-items-end">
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
                    @if(Auth::user()->type == 0 || Auth::user()->type == 2)
                    <div class="col-md-2 col-sm-6">
                        <label for="vendor_id" class="form-label fw-semibold">Vendor</label>
                        <select class="form-select" id="vendor_id" name="vendor_id">
                            <option value="">All Vendors</option>
                            @foreach($vendors ?? [] as $vendor)
                                <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 col-sm-6">
                        <label for="payment_method" class="form-label fw-semibold">Payment Method</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="">All Methods</option>
                            <option value="COD" {{ request('payment_method') == 'COD' ? 'selected' : '' }}>COD</option>
                            <option value="Prepaid" {{ request('payment_method') == 'Prepaid' ? 'selected' : '' }}>Prepaid</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label for="courier_category" class="form-label fw-semibold">Courier Category</label>
                        <select class="form-select" id="courier_category" name="courier_category">
                            <option value="">All Categories</option>
                            <option value="B2B" {{ request('courier_category') == 'B2B' ? 'selected' : '' }}>B2B</option>
                            <option value="B2C" {{ request('courier_category') == 'B2C' ? 'selected' : '' }}>B2C</option>
                        </select>
                    </div>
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
            </div>

            <div class="card-datatable">
                <div id="bulk-actions" class="mb-3 p-3" style="display: none;">
                    <button type="button" class="btn btn-primary" id="bulk-ship-btn">
                        <i class="bx bx-package me-1"></i>Bulk Ship Now
                    </button>
                </div>
                <table id="orders-table"  class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                    <thead class="table-header">
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>{{__('Sr')}}</th>
                            <th>{{ __('Shopify ID') }}</th>
                            <th>{{ __('Order ID') }}</th>
                            <th>{{ __('AWB Number') }}</th>
                            <th>{{ __('Order Date') }}</th>
                            <th>{{ __('Client Name') }}</th>
                            <th>{{ __('Product') }}</th>
                            <th>{{ __('SKU') }}</th>
                            <th>{{ __('Payment') }}</th>
                            <th>{{ __('Shipping Charges') }}</th>
                            <th>{{ __('Method') }}</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Weight') }}</th>
                            <th>{{ __('label') }}</th>
                            <th>{{ __('Action') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Shipment Modal -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Package Now</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="idForm" action="" method="POST">
                @csrf
                <input type="hidden" name="courier_id" id="courier_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="warehouse_id" class="form-label">Warehouse</label>
                            <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                                <option value="">Select Warehouse</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label">Weight (KG)</label>
                            <input type="number" name="weight" id="weight" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="length" class="form-label">Length (CM)</label>
                            <input type="number" name="length" id="length" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="breadth" class="form-label">Breadth (CM)</label>
                            <input type="number" name="breadth" id="breadth" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="height" class="form-label">Height (CM)</label>
                            <input type="number" name="height" id="height" class="form-control" required>
                        </div>
                    </div>
                    <div class='row array-append'>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-disable">Update order</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Shipment Modal End -->

<!-- Delivery Pickup Request Modal -->
<div class="modal fade pickupshipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Delivery Shipment Request</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="deliveryPickupForm" action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class='row'>
                        <div class="form-check col-md-6">
                            <div style="margin-left:20px;margin-top:20px;">
                                <label class="form-check-label" for="flexCheckDefault">
                                    Pickup Time
                                </label>
                                <input class="form-control form-input" type="time" id="pickuptime" name="pickuptime" required>
                            </div>
                        </div>
                        <div class="form-check col-md-6">
                            <div style="margin-left:20px;margin-top:20px;">
                                <label class="form-check-label" for="flexCheckDefault">
                                    Pickup Date
                                </label>
                                <input class="form-control form-input" type="date" id="pickupdate" name="pickupdate" min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="form-check col-md-6">
                            <div style="margin-left:20px;margin-top:20px;">
                                <label class="form-check-label" for="flexCheckDefault">
                                    Pickup Shipment Count
                                </label>
                                <input class="form-control form-input" type="number" id="pickupcount" name="pickupcount" min="1" max="" value="" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="display: -webkit-inline-box !important;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-disable">Pickup Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Delivery Pickup Request Modal End -->

<!-- Bulk Ship Modal -->
<div class="modal fade bulk-ship-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white rounded-circle p-2 me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bx bx-package text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white mb-0 fw-bold" style="letter-spacing: 0.5px;">Logistics Selection</h5>
                        <p class="text-white-50 mb-0 small">Select provider for bulk shipment</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label for="logistics-company" class="form-label fw-bold text-dark mb-2" style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Logistics Provider</label>
                    <div class="input-group input-group-merge border rounded-3 p-1 bg-light" style="transition: all 0.3s ease;">
                        <span class="input-group-text border-0 bg-transparent ps-3">
                            <i class="bx bx-buildings text-primary fs-5"></i>
                        </span>
                        <select class="form-select border-0 shadow-none ps-2 py-2 bg-transparent" id="logistics-company" style="font-size: 1rem; font-weight: 500;">
                            <option value="" disabled selected>Choose a Logistics Company</option>
                            <option value="xpressbees">Xpressbees Logistics</option>
                            <option value="ekart">Ekart Logistics</option>
                            <option value="delhivery">Delhivery</option>
                            <option value="dtdc_surface">DTDC Surface</option>
                            <option value="dtdc_air">DTDC Air</option>
                        </select>
                    </div>
                </div>
                
                <div class="alert alert-primary d-flex align-items-start border-0 bg-label-primary p-3 mb-0" style="border-radius: 10px;">
                    <i class="bx bx-info-circle fs-4 me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <p class="mb-0 fs-tiny text-body opacity-75">All selected orders will be updated and processed with the chosen logistics partner. This action cannot be undone once confirmed.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold border-2" data-bs-dismiss="modal" style="min-width: 120px;">
                    Cancel
                </button>
                <button type="button" class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm" id="update-courier-company-btn" style="min-width: 140px; background: linear-gradient(135deg, #8b8b8b 0%, #3f42ef 100%); border: none;">
                    <i class="bx bx-check-double me-1"></i> Confirm & Ship
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Bulk Ship Modal End -->

<!-- Sticky Horizontal Scrollbar -->
<div id="sticky-scrollbar-container" class="sticky-scrollbar-container">
    <div id="sticky-scrollbar-inner"></div>
</div>

<style>
    .sticky-scrollbar-container {
        position: fixed;
        bottom: 0;
        height: 12px;
        overflow-x: auto;
        overflow-y: hidden;
        background: #ffffff;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        z-index: 2147483647;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s;
        /* scrollbar-width: thin; */
        scrollbar-color: #8b8b8b #f1f3f5;
    }
    .sticky-scrollbar-container::-webkit-scrollbar {
        height: 8px;
    }
    .sticky-scrollbar-container::-webkit-scrollbar-track {
        background: #f1f3f5;
    }
    .sticky-scrollbar-container::-webkit-scrollbar-thumb {
        background: #8b8b8b;
        border-radius: 5px;
    }
    #sticky-scrollbar-inner {
        height: 1px;
    }
</style>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/datatables-bootstrap5.js') }}"></script>
<script>
    var dt_basic;
    $(function() {
    'use strict';

    var dt_basic_table = $('.datatables-basic');

        if (dt_basic_table.length) {
            dt_basic = dt_basic_table.DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                fixedColumns: false,
                ajax: {
                    url: "{{ route('admin.orders.index') }}",
                    data: function(d) {
                        d.type = "{{ $type }}";
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.status == 0) {
                                return '<input type="checkbox" class="row-checkbox" value="' + data + '">';
                            }
                            return '';
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'shopify_id',
                        name: 'shopify_id'
                    },
                    {
                        data: 'order_id',
                        name: 'order_id'
                    },
                    {
                        data: 'awb_number',
                        name: 'awb_number',
                        // render: function(data, type, row, meta) {
                        //     if(type === 'display'){
                        //         return '<div class="editable-cell" data-id="' + row.id + '" data-field="awb_number" data-table="couriers">' +
                        //             '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                        //             '<input type="text" class="form-control cell-input d-none" value="' + data + '" style="width:100px;display:inline-block;">' +
                        //             '</div>';
                        //     }
                        //     return data;
                        // }
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                    },
                    {
                        data: 'vendor_order_no',
                        name: 'vendor_order_no',
                        render: function(data, type, row, meta) {
                            return row.vendor && row.vendor.name ? row.vendor.name : '-';
                        }
                    },
                    {
                        data: 'products',
                        name: 'products',
                        orderable: true,
                        searchable: true,
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="editable-cell" data-id="' + row.id + '" data-field="name" data-table="courier_products">' +
                                    '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                                    '<input type="text" class="form-control cell-input d-none" value="' + data + '" style="width:200px;display:inline-block;">' +
                                    '</div>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'sku',
                        name: 'sku',
                        orderable: true,
                        searchable: true,
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="editable-cell" data-id="' + row.id + '" data-field="sku" data-table="courier_products">' +
                                    '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                                    '<input type="text" class="form-control cell-input d-none" value="' + data + '" style="width:200px;display:inline-block;">' +
                                    '</div>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'grand_total',
                        name: 'grand_total',
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="editable-cell" data-id="' + row.id + '" data-field="amount" data-table="courier_products">' +
                                    '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                                    '<input type="number" class="form-control cell-input d-none" value="' + data + '" style="width:100px;display:inline-block;" min="0">' +
                                    '</div>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'shipping_charges',
                        name: 'shipping_charges',
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="editable-cell" data-id="' + row.id + '" data-field="shipping_charges" data-table="couriers">' +
                                    '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                                    '<input type="number" class="form-control cell-input d-none" value="' + data + '" style="width:100px;display:inline-block;" min="0">' +
                                    '</div>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'payment_method',
                        name: 'payment_method',
                        render: function(data, type, row) {
                            if (row.transport_mode == 'SURFACE') {
                                return data + ' <br><i class="fa fa-truck" style="color: #ec1842;" aria-hidden="true"></i>';
                            } else if (row.transport_mode == 'AIR') {
                                return data + ' <br><i class="fa fa-plane" style="color: #ec1842;" aria-hidden="true"></i>';
                            } else {
                                return data;
                            }
                        }
                    },
                    {
                        data: 'billing_detail.first_name',
                        name: 'billingDetail.first_name',
                        render: function(data, type, row, meta) {
                            var displayName = data ? data : '—';
                            var tooltip = 'Name: '+displayName+'\nMobile: '+row.billing_detail.phone+'\nAddress: '+row.billing_detail.address_1+'\n '+row.billing_detail.city+', '+row.billing_detail.state+', '+row.billing_detail.pin_code;
                            return '<div class="editable-cell" data-id="' + row.id + '" data-field="first_name" data-table="courier_billing_details" title="' + tooltip + '">' +
                                    '<span class="cell-value" style="cursor: help; text-decoration: underline; color: #000000;">' + displayName + '</span>' +
                                    '<input type="text" class="form-control cell-input d-none" value="' + displayName + '" style="width:150px;display:inline-block;">' +
                                    '</div>';
                        }
                    },
                    {
                        data: 'billing_detail.phone',
                        name: 'billingDetail.phone',
                        render: function(data, type, row, meta) {
                            if (!data) return '';
                            var phoneVal = data;
                            return '<div class="editable-cell" data-id="' + row.id + '" data-field="phone" data-table="courier_billing_details">' +
                                    '<span class="cell-value" style="color: #000000; ">' + data + '</span>' +
                                    '<input type="text" class="form-control cell-input d-none" value="' + phoneVal + '" style="width:120px;display:inline-block;">' +
                                    '</div>';
                        }
                    },
                    {
                        data: 'weight',
                        name: 'weight',
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                var weightVal = (typeof data === "string" ? data.replace(/[^\d.]/g, '') : data);
                                return '<div class="editable-cell" data-id="' + row.id + '" data-field="weight" data-table="couriers">' +
                                    '<span class="cell-value" style="cursor:pointer;">' + data + '</span>' +
                                    '<input type="number" class="form-control cell-input d-none" value="' + weightVal + '" style="width:100px;display:inline-block;" min="0" step="0.1">' +
                                    '</div>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'label',
                        name: 'label',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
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
                order: [[3, 'desc']],
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                deferRender: true,
                scrollX: false,
                responsive: false,
                language: {
                    processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
                }
            });
        }
    });

    function formatDate(dateStr,timeSet="") {
        if (!dateStr) return '';
        const date = new Date(dateStr);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        const hours = date.getHours();
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const formattedHours = hours % 12 || 12;
        const time = `${formattedHours}:${minutes} ${ampm}`;
        if(timeSet != ""){
            return `${day}-${month}-${year}`;
        }else{
            return `${day}-${month}-${year} ${time}`;
        }
    }
    // AJAX call for courier API
    function myAjax(orderId) {
        $('.btn-disable').prop('disabled', true);
        $.ajax({
            type: "GET",
            url: "{{ route('admin.orders.show', ':id') }}".replace(':id', orderId),
            dataType: "json",
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.btn-disable').prop('disabled', false);
                $('.loader-main').hide();

                // Pre-fill modal fields
                $('#courier_id').val(result.id);
                $('#weight').val(result.weight / 1000); // Convert grams to kg
                $('#length').val(result.length);
                $('#breadth').val(result.breadth);
                $('#height').val(result.height);

                // Load warehouses for vendor
                if (result.vendor_id) {
                    $.ajax({
                        url: "{{ route('admin.getWarehousesByVendor') }}",
                        type: 'GET',
                        data: { user_id: result.vendor_id },
                        success: function(warehouses) {
                            $('#warehouse_id').empty().append('<option value="">Select Warehouse</option>');
                            warehouses.forEach(function(warehouse) {
                                var selected = warehouse.id == result.warehouse_id ? 'selected' : '';
                                $('#warehouse_id').append('<option value="' + warehouse.id + '" ' + selected + '>' + warehouse.warehouse_name + '</option>');
                            });
                        }
                    });
                }

                $('.shipmentmodel').modal('show');
            },
            error: function(result) {
                $('.btn-disable').prop('disabled', false);
                $('.loader-main').hide();
                alert('Error occurred');
            }
        });
    }

    // Delete order
    function deleteOrder(orderId) {
        if (confirm("Are you sure you want to delete this order?")) {
            $('.deleteOrder').prop('disabled', true);
        $.ajax({
            type: "GET",
            url: "{{ route('admin.deleteOrder') }}",
            data: {
                id: orderId,
            },
            dataType: "json",
            beforeSend: function() {
                $('.deleteOrder').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.deleteOrder').prop('disabled', false);
                if (result.status) {
                    alert("Data Deleted Successfully.");
                    dt_basic.ajax.reload(null, false);
                } else {
                    alert("Data Not Deleted, Please Try Again.");
                }
                $('.loader-main').hide();
            },
            error: function(result) {
                $('.deleteOrder').prop('disabled', false);
                    toastr.error('Error occurred');
                $('.loader-main').hide();
            }
        });
        }
    }

    // Order create
    $("#idForm").submit(function(e) {
        e.preventDefault();
        $('.btn-disable').prop('disabled', true);
        var form = $(this);
        var courierId = $('#courier_id').val();

        $.ajax({
            type: "POST",
            url: "{{ route('admin.orders.updateShipmentDetails') }}",
            data: form.serialize(),
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                if (result.status) {
                    toastr.success(result.message);
                    $('.shipmentmodel').modal('hide');
                    dt_basic.ajax.reload(null, false);
                } else {
                    toastr.error(result.message);
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                toastr.error('Error occurred');
            }
        });
    });

    // Order cancel
    function cancelOrder(orderId) {
        $.ajax({
            type: "GET",
            url: "{{ route('admin.cancel_order') }}",
            data: {
                id: orderId,
            },
            dataType: "json",
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert(result.message);
                if (result.status) {
                    location.reload();
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert('Error occurred');
            }
        });
    }

    // Pickup shipment
    function pickupShipment(orderId) {
        $.ajax({
            type: "GET",
            url: "{{ route('admin.pickup_shipment') }}",
            data: {
                id: orderId,
            },
            dataType: "json",
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert(result.message);
                if (result.status) {
                    location.reload();
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert('Error occurred');
            }
        });
    }

    // Delivery pickup request
    function deliveryPickupShipmentOrder() {
        $.ajax({
            type: "GET",
            url: "{{ route('admin.deliveryShipmentCount') }}",
            dataType: "json",
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert(result.message);
                if (result.status) {
                    $('.pickupshipmentmodel').modal('toggle');
                    $('#pickupcount').val(result.data.count);
                    $('#pickupcount').attr("max", result.data.count);
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert('Error occurred');
            }
        });
    }

    // Delivery pickup form submission
    $("#deliveryPickupForm").submit(function(e) {
        e.preventDefault();
        $('.btn-disable').prop('disabled', true);
        var form = $(this);

        $.ajax({
            type: "POST",
            url: "{{ route('admin.delhivery_pickup_shipment_request') }}",
            data: form.serialize(),
            beforeSend: function() {
                $('.btn-disable').prop('disabled', true);
                $('.loader-main').show();
            },
            success: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert(result.message);
                if (result.status) {
                    location.reload();
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                alert(result.message || 'Error occurred');
            }
        });
    });

    // Generic dynamic inline editing
    $(document).on('click', '.editable-cell .cell-value', function() {
        var span = $(this);
        var container = span.closest('.editable-cell');
        var input = container.find('.cell-input');
        span.hide();
        input.removeClass('d-none').show().focus();
    });

    $(document).on('blur', '.cell-input', function() {
        var input = $(this);
        var container = input.closest('.editable-cell');
        var span = container.find('.cell-value');
        var newValue = input.val();
        var id = container.data('id');
        var field = container.data('field');
        var table = container.data('table');

        // Basic validation for numeric fields
        if (field === 'shipping_charges' || field === 'weight' || field === 'amount') {
            if (isNaN(newValue) || newValue === '' || Number(newValue) < 0) {
                toastr.info('Please enter a valid number.');
                input.val(span.text().replace(/[^\d.]/g, ''));
                input.addClass('d-none').hide();
                span.show();
                return;
            }
        }

        if (newValue == span.text() && field != 'weight') {
            input.addClass('d-none').hide();
            span.show();
            return;
        }

        $.ajax({
            url: "{{ route('admin.orders.dynamicUpdate') }}",
            type: 'POST',
            data: {
                id: id,
                field: field,
                value: newValue,
                table: table,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status) {
                    toastr.success(response.message);
                    span.text(response.new_value);
                } else {
                    toastr.error(response.message);
                    input.val(span.text().replace(/[^\d.]/g, ''));
                }
                input.addClass('d-none').hide();
                span.show();
            },
            error: function(xhr) {
                var msg = 'Update failed.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                toastr.error(msg);
                input.val(span.text().replace(/[^\d.]/g, ''));
                input.addClass('d-none').hide();
                span.show();
            }
        });
    });

    $(document).on('keydown', '.cell-input', function(e) {
        if (e.key === 'Enter') {
            $(this).blur();
        } else if (e.key === 'Escape') {
            var input = $(this);
            var container = input.closest('.editable-cell');
            var span = container.find('.cell-value');
            input.val(span.text().replace(/[^\d.]/g, ''));
            input.addClass('d-none').hide();
            span.show();
        }
    });
    // Filter functionality
    $('#apply_filters').on('click', function() {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        var vendorId = $('#vendor_id').val();
        var paymentMethod = $('#payment_method').val();
        var courierCategory = $('#courier_category').val();

        // Build query parameters
        var params = {};
        if (fromDate) params.from_date = fromDate;
        if (toDate) params.to_date = toDate;
        if (vendorId) params.vendor_id = vendorId;
        if (paymentMethod) params.payment_method = paymentMethod;
        if (courierCategory) params.courier_category = courierCategory;

        // Add current type if exists
        var currentType = "{{ $type }}";
        if (currentType) params.type = currentType;

        // Reload DataTable with filters
        dt_basic.ajax.url("{{ route('admin.orders.index') }}?" + $.param(params)).load();
    });

    $('#clear_filters').on('click', function() {
        $('#from_date').val('');
        $('#to_date').val('');
        $('#vendor_id').val('');
        $('#payment_method').val('');
        $('#courier_category').val('');

        // Reload DataTable without filters
        var params = {};
        var currentType = "{{ $type }}";
        if (currentType) params.type = currentType;

        dt_basic.ajax.url("{{ route('admin.orders.index') }}?" + $.param(params)).load();
    });

    // Auto-apply filters when date/vendor/payment method/courier category changes (optional)
    $('#from_date, #to_date, #vendor_id, #payment_method, #courier_category').on('change', function() {
        // Uncomment below line if you want auto-apply on change
        // $('#apply_filters').click();
    });

    // Checkbox functionality
    $(document).on('change', '#select-all', function() {
        $('.row-checkbox').prop('checked', this.checked);
        toggleBulkActions();
    });

    $(document).on('change', '.row-checkbox', function() {
        var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
        $('#select-all').prop('checked', allChecked);
        toggleBulkActions();
    });

    function toggleBulkActions() {
        var checkedCount = $('.row-checkbox:checked').length;
        if (checkedCount > 0) {
            $('#bulk-actions').show();
        } else {
            $('#bulk-actions').hide();
        }
    }

    // Bulk ship functionality
    $('#bulk-ship-btn').on('click', function() {
        var selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) {
            toastr.error('Please select at least one order');
            return;
        }

        $('.bulk-ship-modal').modal('show');
    });

    $('#update-courier-company-btn').on('click', function() {
        var selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        var logisticsCompany = $('#logistics-company').val();
        if (!logisticsCompany) {
            toastr.error('Please select a logistics company');
            return;
        }

        // If Ekart is selected, call createEkartShipment
        if (logisticsCompany === 'ekart') {
            createEkartShipment(selectedIds, logisticsCompany);
            return;
        }

        // If Xpressbees is selected, call createXpressbeeShipment
        if (logisticsCompany === 'xpressbees') {
            createXpressbeeShipment(selectedIds, logisticsCompany);
            return;
        }

        // If Delhivery is selected, call createDelhiveryShipment
        if (logisticsCompany === 'delhivery') {
            createDelhiveryShipment(selectedIds, logisticsCompany);
            return;
        }

        // For other courier companies, update courier company
        $.ajax({
            url: "{{ route('admin.orders.bulkUpdateCourierCompany') }}",
            type: 'POST',
            data: {
                order_ids: selectedIds,
                courier_company: logisticsCompany,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('.loader-main').show();
            },
            success: function(response) {
                $('.loader-main').hide();
                if (response.status) {
                    toastr.success(response.message);
                    $('.bulk-ship-modal').modal('hide');
                    $('#logistics-company').val('');
                    $('.row-checkbox').prop('checked', false);
                    $('#select-all').prop('checked', false);
                    $('#bulk-actions').hide();
                    dt_basic.ajax.reload(null, false);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                $('.loader-main').hide();
                toastr.error('Failed to update courier company');
            }
        });
    });

    // Create Ekart Shipment function
    function createEkartShipment(orderIds, courierCompany) {
        $.ajax({
            url: "{{ route('admin.orders.createEkartShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('.loader-main').show();
                $('#update-courier-company-btn').prop('disabled', true);
            },
            success: function(response) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
            if (response.success_count > 0) {
                toastr.success(response.message);
            }

            // Always show failed orders if they exist
            if (response.failed_orders && response.failed_orders.length > 0) {
                var failedMsg = 'Failed orders: ';
                response.failed_orders.forEach(function(order) {
                    failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                });
                toastr.error(failedMsg);
            }

            if (response.success_count > 0) {
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload(null, false);
            }

            if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                toastr.error(response.message || 'Failed to create shipments');
            }            
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
                var errorMsg = 'Failed to create Ekart shipments';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }

    function createXpressbeeShipment(orderIds, courierCompany) {
        $.ajax({
            url: "{{ route('admin.orders.createXpressbeeShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('.loader-main').show();
                $('#update-courier-company-btn').prop('disabled', true);
            },
            success: function(response) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
            if (response.success_count > 0) {
                toastr.success(response.message);
            }

            // Always show failed orders if they exist
            if (response.failed_orders && response.failed_orders.length > 0) {
                var failedMsg = 'Failed orders: ';
                response.failed_orders.forEach(function(order) {
                    failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                });
                toastr.error(failedMsg);
            }

            if (response.success_count > 0) {
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload(null, false);
            }

            if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                toastr.error(response.message || 'Failed to create shipments');
            }            
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
                var errorMsg = 'Failed to create Xpressbee shipments';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }

    function createDelhiveryShipment(orderIds, courierCompany) {
        var transportMode = courierCompany === 'delhivery' ? 'Air' : 'Surface';
        
        $.ajax({
            url: "{{ route('admin.orders.createDelhiveryShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                transport_mode: transportMode,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('.loader-main').show();
                $('#update-courier-company-btn').prop('disabled', true);
            },
            success: function(response) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
            if (response.success_count > 0) {
                toastr.success(response.message);
            }

            // Always show failed orders if they exist
            if (response.failed_orders && response.failed_orders.length > 0) {
                var failedMsg = 'Failed orders: ';
                response.failed_orders.forEach(function(order) {
                    failedMsg += '\nOrder: ' + order.order_id + ' - ' + order.message;
                });
                toastr.error(failedMsg);
            }

            if (response.success_count > 0) {
                $('.bulk-ship-modal').modal('hide');
                $('#logistics-company').val('');
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('#bulk-actions').hide();
                dt_basic.ajax.reload(null, false);
            }

            if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                toastr.error(response.message || 'Failed to create shipments');
            }            
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);
                
                var errorMsg = 'Failed to create Delhivery shipments';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }

    // update shipping charges and weight

    // Sticky Horizontal Scrollbar Logic
    $(function() {
        var $stickyContainer = $('#sticky-scrollbar-container');
        var $stickyInner = $('#sticky-scrollbar-inner');

        function updateStickyScrollbar() {
            // Target DataTables scroll body if available, otherwise table-responsive
            var $tableWrapper = $('.dataTables_scrollBody').length ? $('.dataTables_scrollBody') : $('.table-responsive');
            
            if ($tableWrapper.length === 0) return;

            var scrollWidth = $tableWrapper[0].scrollWidth;
            var clientWidth = $tableWrapper[0].clientWidth;

            if (scrollWidth > clientWidth + 1) { // +1 for subpixel rounding
                $stickyInner.css('width', scrollWidth + 'px');
                
                var rect = $tableWrapper[0].getBoundingClientRect();
                var viewportHeight = window.innerHeight;
                
                // Show if ANY part of the table is visible in the viewport
                if (rect.top < viewportHeight && rect.bottom > 0) {
                    $stickyContainer.css({
                        'visibility': 'visible',
                        'opacity': '1',
                        'display': 'block',
                        'left': rect.left + 'px',
                        'width': clientWidth + 'px'
                    });
                    $stickyContainer.scrollLeft($tableWrapper.scrollLeft());
                    attachTableScroll(); // Ensure attachment
                } else {
                    $stickyContainer.css({
                        'visibility': 'hidden',
                        'opacity': '0'
                    });
                }
            } else {
                $stickyContainer.css({
                    'visibility': 'hidden',
                    'opacity': '0'
                });
            }
        }

        $stickyContainer.on('scroll', function() {
            var $tableWrapper = $('.dataTables_scrollBody').length ? $('.dataTables_scrollBody') : $('.table-responsive');
            $tableWrapper.scrollLeft($(this).scrollLeft());
        });

        function attachTableScroll() {
            var $tableWrapper = $('.dataTables_scrollBody').length ? $('.dataTables_scrollBody') : $('.table-responsive');
            $tableWrapper.off('scroll.sync').on('scroll.sync', function() {
                $stickyContainer.scrollLeft($(this).scrollLeft());
            });
        }

        $(window).on('scroll resize load', function() {
            updateStickyScrollbar();
        });

        $(document).on('scroll', function() {
            updateStickyScrollbar();
        });

        // DataTable draw event to re-calculate - wait for it to be ready
        // DataTable draw event to re-calculate
        function listenToDataTable() {
            if (typeof dt_basic !== 'undefined') {
                dt_basic.on('draw', function() {
                    attachTableScroll();
                    setTimeout(updateStickyScrollbar, 200);
                });
                return true;
            }
            return false;
        }

        if (!listenToDataTable()) {
            var checkInterval = setInterval(function() {
                if (listenToDataTable()) clearInterval(checkInterval);
            }, 1000);
        }

        // MutationObserver to watch for layout changes
        if (window.MutationObserver) {
            var observer = new MutationObserver(function() {
                updateStickyScrollbar();
            });
            var observerTarget = $('.card-datatable')[0];
            if (observerTarget) {
                observer.observe(observerTarget, { attributes: true, childList: true, subtree: true });
            }
        }

        setTimeout(updateStickyScrollbar, 2000);
    });
</script>
@endsection
