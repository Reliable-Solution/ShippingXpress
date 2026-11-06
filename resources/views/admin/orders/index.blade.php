@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Orders';
@endphp

@section('title', __('Orders'))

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
            padding: 15px 10px !important;
        }

        .all-order {
            padding: 10px !important;
        }

        /* Pagination Mobile Fix */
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

        @media (max-width: 380px) {
            .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.active) {
                display: none !important;
            }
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

        /* Move floating settings button higher on mobile to avoid overlap */
        .column-config-btn {
            bottom: 20px !important;
            right: 20px !important;
            width: 50px !important;
            height: 50px !important;
        }

        .column-config-btn i {
            font-size: 22px !important;
        }

        .card-datatable {
            padding-bottom: 80px !important;
            /* Space for floating button */
        }

        /* Status Filter Mobile Tweaks */
        .status-filter-card {
            min-width: 130px !important;
        }

        .status-filter-container {
            padding-bottom: 5px !important;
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

    /* Status Filter Cards */
    .status-filter-container {
        padding: 5px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .status-filter-container::-webkit-scrollbar {
        display: none;
    }

    .status-filter-card {
        cursor: pointer;
        border: 2px solid #f0f2f4;
        border-radius: 12px;
        background: #fff;
        transition: all 0.2s ease;
        min-width: 150px;
        flex: 0 0 auto;
    }

    .status-filter-card:hover {
        border-color: #696cff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(105, 108, 255, 0.1);
    }

    .status-filter-card.active {
        border-color: #696cff;
        background: #f8f9ff;
        box-shadow: 0 4px 12px rgba(105, 108, 255, 0.15);
    }

    .status-filter-card.active h6 {
        color: #696cff;
    }

    .status-filter-card .avatar-initial {
        width: 32px;
        height: 32px;
    }

    .more-status-dropdown .btn {
        border-radius: 12px;
        border: 2px solid #f0f2f4;
        font-weight: 600;
    }

    .more-status-dropdown .btn:hover,
    .more-status-dropdown.show .btn {
        border-color: #696cff;
        background: #f8f9ff;
        color: #696cff;
    }

    /* Fix for dropdown being cut off */
    .order-status-header {
        overflow: visible !important;
        z-index: 10;
        position: relative;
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

    /* Fix dropdown clipping in datatables */
    div.dataTables_scrollBody {
        overflow: visible !important;
    }

    div.dataTables_scroll {
        overflow: visible !important;
    }

    .dataTables_wrapper {
        overflow: visible !important;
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
                            <h5 class="card-title mb-0">{{ Auth::user()->type == 1 ? __('Orders') : __('Orders') }}</h5>
                            <!-- @if(Auth::user()->type == 0)
                            <button class="btn btn-primary p-1 d-flex align-items-center justify-content-center" onclick="deliveryPickupShipmentOrder()">
                                <i class="bx bx-plus"></i><span>{{ __('Delivery Mode') }}</span>
                            </button>
                            @endif -->
                        </div>

                        <!-- Orders and Buttons on Desktop -->
                        <div class="col-12 d-none d-md-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="card-title mb-0">{{ Auth::user()->type == 1 ? __('Orders') : __('Orders') }}</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <!-- B2B/B2C Filter Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryFilterBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-filter-alt me-1"></i><span id="categoryFilterLabel">{{ request('courier_category') === 'B2B' ? __('B2B Orders') : (request('courier_category') === 'B2C' ? __('B2C Orders') : __('All Orders')) }}</span>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="categoryFilterBtn">
                                        <li><a class="dropdown-item category-filter-item" href="javascript:void(0)" data-value="">{{ __('All Orders') }}</a></li>
                                        <li><a class="dropdown-item category-filter-item" href="javascript:void(0)" data-value="B2C">{{ __('B2C Orders') }}</a></li>
                                        <li><a class="dropdown-item category-filter-item" href="javascript:void(0)" data-value="B2B">{{ __('B2B Orders') }}</a></li>
                                    </ul>
                                </div>

                                <!-- Export Buttons -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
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

                                <!-- Update Status Button -->
                                <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                                    <i class="bx bx-refresh me-1"></i>{{ __('Update Status') }}
                                </button>

                                <!-- Sync Orders Button -->
                                @if(!empty($shopifyIntegration) && !empty($wordpressIntegration))
                                <div class="dropdown">
                                    <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="syncOrdersBtnDropdown">
                                        <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item btn-sync-channel" href="javascript:void(0)" data-channel="shopify" data-url="{{ route('shopify.sync') }}">
                                                <i class="bx bxl-shopify me-2 text-success"></i>{{ __('Sync Shopify Orders') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item btn-sync-channel" href="javascript:void(0)" data-channel="woocommerce" data-url="{{ route('wordpress.sync') }}">
                                                <i class="bx bxl-wordpress me-2 text-info"></i>{{ __('Sync WooCommerce Orders') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                @elseif(!empty($shopifyIntegration))
                                <button type="button" class="btn btn-outline-success btn-sync-channel" data-channel="shopify" data-url="{{ route('shopify.sync') }}">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </button>
                                @elseif(!empty($wordpressIntegration))
                                <button type="button" class="btn btn-outline-success btn-sync-channel" data-channel="woocommerce" data-url="{{ route('wordpress.sync') }}">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </button>
                                @else
                                <a href="{{ route('admin.integrations') }}" class="btn btn-outline-success" title="{{ __('Connect Store to Sync Orders') }}">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </a>
                                @endif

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

                        <!-- Export, Update Status, and Create Order in Mobile View -->
                        <div class="col-12 d-md-none mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div class="row g-2 px-0 mx-0">
                                    <!-- Export Buttons -->
                                    <div class="col-6 px-0 pe-1">
                                        <button type="button" class="btn btn-outline-primary w-100 px-1" onclick="toastr.error('This feature not for mobile view')" style="font-size: 0.85rem;">
                                            <i class="bx bx-download me-1"></i>{{ __('Export') }}
                                        </button>
                                    </div>

                                    <!-- Update Status Button -->
                                    <div class="col-6 px-0 ps-1">
                                        <button  type="button" class="btn btn-outline-warning1 btn-md w-100 px-1" data-bs-toggle="modal" data-bs-target="#updateStatusModal" style="font-size: 0.82rem;">
                                            <i class="bx bx-refresh me-1"></i>{{ __('Update Status') }}
                                        </button>
                                    </div>
                                </div>

                                <!-- Sync Orders Button in Mobile View -->
                                @if(!empty($shopifyIntegration) && !empty($wordpressIntegration))
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-success dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                    </button>
                                    <ul class="dropdown-menu w-100">
                                        <li>
                                            <a class="dropdown-item btn-sync-channel" href="javascript:void(0)" data-channel="shopify" data-url="{{ route('shopify.sync') }}">
                                                <i class="bx bxl-shopify me-2 text-success"></i>{{ __('Sync Shopify Orders') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item btn-sync-channel" href="javascript:void(0)" data-channel="woocommerce" data-url="{{ route('wordpress.sync') }}">
                                                <i class="bx bxl-wordpress me-2 text-info"></i>{{ __('Sync WooCommerce Orders') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                @elseif(!empty($shopifyIntegration))
                                <button type="button" class="btn btn-outline-success w-100 btn-sync-channel" data-channel="shopify" data-url="{{ route('shopify.sync') }}">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </button>
                                @elseif(!empty($wordpressIntegration))
                                <button type="button" class="btn btn-outline-success w-100 btn-sync-channel" data-channel="woocommerce" data-url="{{ route('wordpress.sync') }}">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </button>
                                @else
                                <a href="{{ route('admin.integrations') }}" class="btn btn-outline-success w-100">
                                    <i class="bx bx-sync me-1"></i>{{ __('Sync Orders') }}
                                </a>
                                @endif

                                <!-- Create Order Dropdown -->
                                <div class="dropdown w-100">
                                    <button class="btn btn-primary btn-lg dropdown-toggle w-100" data-bs-toggle="dropdown">
                                        <i class="bx bx-plus me-1"></i>{{ __('Create Order') }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end w-100">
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
            </div>

            <!-- Status Toggles -->
            <div class="card-header border-bottom py-2 order-status-header">
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center gap-3 status-filter-container flex-grow-1 overflow-auto">
                        @php
                        $activeStatus = request('courier_status', '0');
                        @endphp
                        @foreach([
                        ['label' => 'New', 'status' => '0', 'count' => $statusCounts['new'], 'icon' => 'bx-plus-circle', 'color' => 'primary'],
                        ['label' => 'Ready To Ship', 'status' => 'ready_to_ship', 'count' => $statusCounts['ready_to_ship'], 'icon' => 'bx-package', 'color' => 'info'],
                        ['label' => 'Pending Pickup', 'status' => 'pending_pickup', 'count' => $statusCounts['pending_pickup'] ?? 0, 'icon' => 'bx-time-five', 'color' => 'warning'],
                        ['label' => 'In Transit', 'status' => '5,6', 'count' => $statusCounts['in_transit'], 'icon' => 'bx-transfer', 'color' => 'secondary'],
                        ['label' => 'Out For Delivery', 'status' => '7', 'count' => $statusCounts['out_for_delivery'], 'icon' => 'bx-cycling', 'color' => 'warning'],
                        ['label' => 'Delivered', 'status' => '8', 'count' => $statusCounts['delivered'], 'icon' => 'bx-check-double', 'color' => 'success'],
                        ['label' => 'RTO All', 'status' => '9,10,11,12', 'count' => $statusCounts['rto_all'], 'icon' => 'bx-undo', 'color' => 'danger'],
                        ['label' => 'RTO Delivered', 'status' => '13', 'count' => $statusCounts['rto_delivered'], 'icon' => 'bx-check-double', 'color' => 'success'],
                        ['label' => 'NDR', 'status' => '14', 'count' => $statusCounts['ndr'], 'icon' => 'bx-x-circle', 'color' => 'danger'],
                        ['label' => 'All', 'status' => 'all', 'count' => $statusCounts['all'], 'icon' => 'bx-list-ul', 'color' => 'dark'],
                        ] as $filter)
                        <div class="status-filter-card @if($filter['status'] == $activeStatus) active @endif" data-status="{{ $filter['status'] }}">
                            <div class="card-body p-2 d-flex align-items-center gap-2">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-{{ $filter['color'] }}"><i class="bx {{ $filter['icon'] }} fs-5"></i></span>
                                </div>
                                <div class="d-flex flex-column">
                                    <small class="text-muted text-nowrap" style="font-size: 0.7rem;">{{ $filter['label'] }}</small>
                                    <h6 class="mb-0 fw-bold">{{ $filter['count'] }}</h6>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="dropdown more-status-dropdown ms-2">
                        <button class="btn btn-outline-secondary dropdown-toggle py-2 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-dots-horizontal-rounded"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="15">Lost ({{ $statusCounts['lost'] }})</a></li>
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="2">Cancelled ({{ $statusCounts['cancelled'] }})</a></li>
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="16">Damaged ({{ $statusCounts['damaged'] }})</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="10,11,12">RTO In Transit ({{ $statusCounts['rto_in_transit'] }})</a></li>
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="13">RTO Delivered ({{ $statusCounts['rto_delivered'] }})</a></li>
                            <li><a class="dropdown-item status-filter-item" href="javascript:void(0)" data-status="14">NDR ({{ $statusCounts['ndr'] }})</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Courier Sub-filters -->
            <div class="card-header py-2 border-bottom courier-filter-header" style="display: none; background-color: #f8f9fa;">
                <div class="d-flex align-items-center gap-2 overflow-auto courier-filter-container px-2 pb-1" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <span class="text-muted small fw-bold me-2 text-nowrap">COURIER:</span>
                    <button class="btn btn-sm btn-outline-primary courier-filter-btn active text-nowrap" data-courier="">All</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="xpressbees">Xpressbees (<span class="count">0</span>)</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="delhivery">Delhivery (<span class="count">0</span>)</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="ekart">Ekart (<span class="count">0</span>)</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="dtdc_surface">DTDC (<span class="count">0</span>)</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="amazon">Amazon (<span class="count">0</span>)</button>
                    <button class="btn btn-sm btn-outline-secondary courier-filter-btn text-nowrap" data-courier="shadowfax">Shadowfax (<span class="count">0</span>)</button>
                </div>
            </div>

            <!-- Hidden Filter State -->
            <input type="hidden" id="from_date" name="from_date" value="{{ request('from_date') }}">
            <input type="hidden" id="to_date" name="to_date" value="{{ request('to_date') }}">
            <input type="hidden" id="vendor_id" name="vendor_id" value="{{ request('vendor_id') }}">
            <input type="hidden" id="payment_method" name="payment_method" value="{{ request('payment_method') }}">
            <input type="hidden" id="courier_category" name="courier_category" value="{{ request('courier_category') }}">
            <input type="hidden" id="courier_company" name="courier_company" value="">
            <!-- Filter Section Removed - Now using Popovers -->

            <div class="card-datatable">
                <div id="bulk-actions" class="mb-3 p-3 overflow-auto gap-2 pb-2 d-none" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <button type="button" class="btn btn-primary text-nowrap" id="bulk-ship-btn">
                        <i class="bx bx-package me-1"></i>Bulk Ship
                    </button>
                    <button type="button" class="btn btn-primary text-nowrap" id="bulk-label-btn">
                        <i class="bx bx-printer me-1"></i>Bulk Label
                    </button>
                    <button type="button" class="btn btn-primary text-nowrap" id="bulk-cancel-btn">
                        <i class="bx bx-x-circle me-1"></i>Bulk Cancel
                    </button>
                    <button type="button" class="btn btn-primary text-nowrap" id="bulk-update-btn">
                        <i class="bx bx-refresh me-1"></i>Bulk Update
                    </button>
                    <button type="button" class="btn btn-primary text-nowrap" id="bulk-manifest-btn">
                        <i class="bx bx-file me-1"></i>Manifest
                    </button>
                </div>
                <table id="orders-table" class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                    <thead class="table-header">
                        <tr>
                            <th data-orderable="false"><input type="checkbox" id="select-all"></th>
                            <th>{{__('Sr')}}</th>
                            <th>{{ __('Channels') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="select" data-column="2" data-title="Channels" data-options='{"Shopify":"Shopify","WooCommerce":"WooCommerce","Panel":"Shipping Xpress"}'></i></th>
                            <th>{{ __('Order Details') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Order Details"></i></th>
                            <th>{{ __('Order Date') }} <i class="bx bx-calendar filter-icon ms-1" data-filter="date" data-column="4" data-title="Order Date"></i></th>
                            @if(Auth::user()->type != 1)
                            <th>{{ __('Client Name') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Client Name"></i></th>
                            @endif
                            <th>{{ __('Product Details') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ Auth::user()->type != 1 ? 6 : 5 }}" data-title="Product Details"></i></th>
                            <th>{{ __('Payment Details') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ Auth::user()->type != 1 ? 7 : 6 }}" data-title="Payment Details"></i></th>
                            @if(Auth::user()->type != 1)
                            <th>{{ __('Transport Mode') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Transport Mode"></i></th>
                            <th>{{ __('Shipping Charges') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="9" data-title="Shipping Charges"></i></th>
                            @endif
                            <th>{{ __('Customer Details') }} <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="{{ Auth::user()->type != 1 ? 10 : 7 }}" data-title="Customer Details"></i></th>
                            <th style="min-width: 200px;">{{ __('Address') }} <i class="bx bx-filter-alt filter-icon ms-1" data-column="{{ Auth::user()->type != 1 ? 11 : 8 }}" data-title="Address"></i></th>
                            <th>{{ __('Weight') }} <i class="bx bx-filter-alt filter-icon ms-1" data-column="{{ Auth::user()->type != 1 ? 12 : 9 }}" data-title="Weight"></i></th>
                            <th data-orderable="false">{{ __('Shipment') }}</th>
                            <th data-orderable="false">{{ __('Action') }}</th>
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
                <!-- <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> -->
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
                            <input type="number" name="weight" id="weight" class="form-control" step="any" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="length" class="form-label">Length (CM)</label>
                            <input type="number" name="length" id="length" class="form-control" step="any" required>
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
                <!-- <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button> -->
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
                            <option value="delhivery">Delhivery Surface</option>
                            <option value="delhivery_air">Delhivery Air</option>
                            <option value="dtdc_surface">DTDC Surface</option>
                            <option value="dtdc_air">DTDC Air</option>
                            <option value="amazon">Amazon Shipping</option>
                            <option value="shadowfax">Shadowfax</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4" id="eway-bill-container" style="display: none;">
                    <div class="mb-3">
                        <label for="eway-no" class="form-label fw-bold text-dark mb-2" style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; color: #000 !important;">E-way Bill Number</label>
                        <div class="input-group input-group-merge border rounded-3 p-1 bg-light" style="transition: all 0.3s ease;">
                            <span class="input-group-text border-0 bg-transparent ps-3">
                                <i class="bx bx-receipt text-primary fs-5"></i>
                            </span>
                            <input type="text" class="form-control border-0 shadow-none ps-2 py-2 bg-transparent" id="eway-no" placeholder="Enter E-way Bill Number" style="font-size: 1rem; font-weight: 500;">
                        </div>
                    </div>
                    <div>
                        <label for="transport-id" class="form-label fw-bold text-dark mb-2" style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; color: #000 !important;">Transport ID</label>
                        <div class="input-group input-group-merge border rounded-3 p-1 bg-light" style="transition: all 0.3s ease;">
                            <span class="input-group-text border-0 bg-transparent ps-3">
                                <i class="bx bx-truck text-primary fs-5"></i>
                            </span>
                            <input type="text" class="form-control border-0 shadow-none ps-2 py-2 bg-transparent" id="transport-id" placeholder="Enter Transport ID" style="font-size: 1rem; font-weight: 500;">
                        </div>
                    </div>
                </div>
                <div class="mb-4 p-3 bg-light rounded-3 border">
                    <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Estimated Delivery Timings</label>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">Within City</span>
                            <span class="badge bg-label-dark fw-bold">1–2 days</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">Within State</span>
                            <span class="badge bg-label-dark fw-bold">3–5 days</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">Regional</span>
                            <span class="badge bg-label-dark fw-bold">3-5 days</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">Metro to Metro</span>
                            <span class="badge bg-label-dark fw-bold">3–4 days</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">Rest of India (ROI)</span>
                            <span class="badge bg-label-dark fw-bold">5–7 days</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">North East</span>
                            <span class="badge bg-label-dark fw-bold">8–10 days</span>
                        </div>
                    </div>
                </div>

                <div class="alert alert-primary d-flex align-items-start border-0 bg-label-primary p-3 mb-0" style="border-radius: 10px;">
                    <i class="bx bx-info-circle fs-4 me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <p class="mb-0 fs-tiny text-body opacity-75">All selected orders will be updated and processed with the chosen logistics partner. This action cannot be undone once confirmed.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary flex-fill py-2 rounded-3 fw-semibold border-2" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-primary flex-fill py-2 rounded-3 fw-bold shadow-sm" id="update-courier-company-btn" style="background: linear-gradient(135deg, #8b8b8b 0%, #3f42ef 100%); border: none;">
                    <i class="bx bx-check-double me-1"></i> Confirm & Ship
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Bulk Ship Modal End -->

<!-- Bulk Label Modal -->
<div class="modal fade" id="bulkLabelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3 border-0">
                <h5 class="modal-title mb-0 fw-bold text-white small" style="text-transform: uppercase; letter-spacing: 0.5px;">Select Label Size</h5>
                <!-- <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div class="modal-body p-4">
                <div class="mb-0">
                    <label for="label-size" class="form-label fw-bold small text-muted text-uppercase mb-2" style="font-size: 0.7rem;">Label Dimensions</label>
                    <select class="form-select border shadow-none" id="label-size" style="padding: 0.6rem 1rem; font-weight: 500;">
                        <option value="4x4">4 x 4 (Standard)</option>
                        <option value="4x6">4 x 6 (Large)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary px-4" id="download-bulk-labels">
                    <i class="bx bx-download me-1"></i> Download
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Bulk Label Modal End -->

<!-- Single Shipment Selection Modal -->
<div class="modal fade" id="shipmentPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white rounded-circle p-2 me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bx bx-package text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white mb-0 fw-bold">Select Courier Partner</h5>
                        <p class="text-white-50 mb-0 small">Compare rates and ship your order</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="overflow-x: hidden;">
                <div class="row g-0">
                    <!-- Left Side: Order Details -->
                    <div class="col-lg-4 bg-light p-4 border-end">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Order Details</h6>

                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Pickup From</label>
                            <p id="modal-pickup-from" class="mb-0 fw-semibold text-dark">Loading...</p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Deliver To</label>
                            <p id="modal-deliver-to" class="mb-0 fw-semibold text-dark">Loading...</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6 border-end">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Order Value</label>
                                <p id="modal-order-value" class="mb-0 fw-bold text-primary">Loading...</p>
                            </div>
                            <div class="col-6 ps-3">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Payment Mode</label>
                                <p id="modal-payment-mode" class="mb-0 fw-bold text-dark">Loading...</p>
                            </div>
                        </div>

                        <div class="mb-3 bg-white p-3 rounded-3 shadow-sm border mt-3">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Estimated Delivery Time</label>
                            <p id="modal-est-delivery" class="mb-0 fw-bold text-dark">Loading...</p>
                        </div>

                        <div class="bg-white p-3 rounded-3 shadow-sm border mt-3" id="modal-eway-bill-container" style="display: none;">
                            <div class="mb-3">
                                <label class="text-dark small text-uppercase fw-bold d-block mb-1" style="color: #000 !important;">E-way Bill Number</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-receipt text-primary"></i></span>
                                    <input type="text" id="modal-eway-no" class="form-control" placeholder="Enter E-way Bill No.">
                                </div>
                                <small class="text-info fs-tiny mt-1 d-block"><i class="bx bx-info-circle me-1"></i>Required for orders above ₹50,000</small>
                            </div>
                            <div>
                                <label class="text-dark small text-uppercase fw-bold d-block mb-1" style="color: #000 !important;">Transport ID</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-truck text-primary"></i></span>
                                    <input type="text" id="modal-transport-id" class="form-control" placeholder="Enter Transport ID">
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="modal-order-id">
                    </div>

                    <!-- Right Side: Courier List -->
                    <div class="col-lg-8 p-0">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white sticky-top">
                            <h6 class="mb-0 fw-bold"><span id="courier-count">0</span> Couriers Found</h6>
                            <span class="badge bg-label-info">Real-time Rates</span>
                        </div>

                        <div id="courier-list-container" class="p-0" style="max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                            <!-- Courier rows will be appended here -->
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2 text-muted">Fetching live rates...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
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

    /* Shipment Selection Modal Styles */
    #shipmentPartnerModal .courier-row {
        transition: all 0.2s ease-in-out;
        cursor: default;
    }

    #shipmentPartnerModal .courier-row:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }

    #shipmentPartnerModal .courier-logo-container {
        border: 1px solid #eee;
        transition: border-color 0.2s;
    }

    #shipmentPartnerModal .courier-row:hover .courier-logo-container {
        border-color: #696cff;
    }

    #shipmentPartnerModal .badge {
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    #shipmentPartnerModal .sticky-top {
        z-index: 10;
        top: 0;
    }

    /* Ensure SweetAlert appears above Bootstrap modals */
    .swal2-container {
        z-index: 100000 !important;
    }

    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }

    .transition-all {
        transition: all 0.3s ease;
    }
</style>

<!-- Delhivery Update Modal -->
<div class="modal fade" id="updateDelhiveryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Delhivery Shipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateDelhiveryForm">
                @csrf
                <input type="hidden" name="order_id" id="update_order_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" id="update_order_identifier_label">Shopify Id</label>
                            <input type="text" name="spid" id="update_spid" class="form-control" readonly tabindex="-1" style="background-color: #e9ecef; cursor: not-allowed; pointer-events: none;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waybill (AWB)</label>
                            <input type="text" name="waybill" id="update_waybill" class="form-control" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Consignee Name</label>
                            <input type="text" name="name" id="update_name" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Consignee Phone</label>
                            <input type="text" name="phone" id="update_phone" class="form-control" placeholder="Optional">
                        </div>
                        <!-- <div class="col-md-6">
                            <label class="form-label">Payment Mode (pt)</label>
                            <select name="pt" id="update_pt" class="form-select">
                                <option value="">Select Mode (Optional)</option>
                                <option value="Prepaid">Prepaid</option>
                                <option value="COD">COD</option>
                            </select>
                        </div> -->
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="add" id="update_add" class="form-control" rows="2" placeholder="Optional"></textarea>
                        </div>
                        <!-- <div class="col-12">
                            <label class="form-label">Product Description</label>
                            <input type="text" name="products_desc" id="update_products_desc" class="form-control" placeholder="Optional">
                        </div> -->
                        <div class="col-md-3">
                            <label class="form-label">Weight (gms)</label>
                            <input type="number" name="gm" id="update_gm" class="form-control" step="any" placeholder="Optional">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Height (cm)</label>
                            <input type="number" name="shipment_height" id="update_height" class="form-control" step="any" placeholder="Optional">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Width (cm)</label>
                            <input type="number" name="shipment_width" id="update_width" class="form-control" step="any" placeholder="Optional">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Length (cm)</label>
                            <input type="number" name="shipment_length" id="update_length" class="form-control" step="any" placeholder="Optional">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="updateDelhiverySubmitBtn">Update Shipment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-refresh me-2"></i>{{ __('Update Order Status') }}
                </h5>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <form id="updateStatusForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="awb_number_input" class="form-label">{{ __('AWB Number') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="awb_number_input" name="awb_number" placeholder="{{ __('Enter AWB Number') }}" required>
                        <div class="form-text">{{ __('Enter the AWB number to update its status') }}</div>
                    </div>
                    <div class="mb-3">
                        <label for="courier_status_select" class="form-label">{{ __('Courier Status') }} <span class="text-danger">*</span></label>
                        <select class="form-select" id="courier_status_select" name="courier_status" required>
                            <option value="">{{ __('Select Status') }}</option>
                            <option value="0">{{ __('New Order') }}</option>
                            <option value="1">{{ __('Ready to Ship') }}</option>
                            <option value="2">{{ __('Cancelled') }}</option>
                            <option value="3">{{ __('Pickup Scheduled') }}</option>
                            <option value="4">{{ __('Pickup Done') }}</option>
                            <option value="5">{{ __('In Transit') }}</option>
                            <option value="6">{{ __('Reached Destination') }}</option>
                            <option value="7">{{ __('Out for Delivery') }}</option>
                            <option value="8">{{ __('Delivered') }}</option>
                            <option value="9">{{ __('RTO Initiated') }}</option>
                            <option value="10">{{ __('RTO In Transit') }}</option>
                            <option value="11">{{ __('RTO Reached Origin') }}</option>
                            <option value="12">{{ __('RTO Out for Delivery') }}</option>
                            <option value="13">{{ __('RTO Delivered') }}</option>
                            <option value="14">{{ __('NDR') }}</option>
                            <option value="15">{{ __('Lost') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer d-flex gap-2">
                    <button type="button" class="btn btn-secondary flex-fill" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary flex-fill" id="updateStatusBtn">
                        <i class="bx bx-check me-1"></i>{{ __('Update Status') }}
                    </button>
                </div>
            </form>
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
    var currentStatus = '{{ request("courier_status", request("awbno") ? "all" : "0") }}';
    var globalSelectedIds = new Set();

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
            $.fn.dataTable.ColReorder = function() {
                return this;
            };

            dt_basic = dt_basic_table.DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                fixedColumns: false,
                colReorder: true, // Disable column reordering to prevent the error
                stateSave: false, // Disable state saving
                autoWidth: false, // Disable auto width calculation
                retrieve: false, // Don't retrieve existing instance
                destroy: true, // Destroy existing instance
                drawCallback: function() {
                    $('.row-checkbox').each(function() {
                        if (globalSelectedIds.has($(this).val())) {
                            $(this).prop('checked', true);
                        }
                    });
                    
                    // Update select-all state for the current page
                    var allChecked = $('.row-checkbox').length > 0 && $('.row-checkbox:checked').length === $('.row-checkbox').length;
                    $('#select-all').prop('checked', allChecked);
                    
                    toggleBulkActions();
                },
                initComplete: function() {
                    // Ensure ColReorder is not initialized after table creation
                    if (this.api().colReorder) {
                        this.api().colReorder.disable();
                    }
                },
                ajax: {
                    url: "{{ route('admin.orders.index') }}",
                    data: function(d) {
                        d.type = "{{ $type }}";
                        d.courier_status = currentStatus;
                        d.awbno = "{{ request('awbno') }}";
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.vendor_id = $('#vendor_id').val();
                        d.payment_method = $('#payment_method').val();
                        d.courier_category = $('#courier_category').val();
                        d.courier_company = $('#courier_company').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.status == 0 || row.status == 1) {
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
                        data: 'channels',
                        name: 'channels',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'order_id',
                        name: 'order_id'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                    },
                    @if(auth()->user()->type == 0)
                    {
                        data: 'vendor_order_no',
                        name: 'vendor_order_no',
                        render: function(data, type, row, meta) {
                            var name = row.vendor && row.vendor.name ? row.vendor.name : '-';
                            var mobile = row.vendor && row.vendor.mobile_no ? row.vendor.mobile_no : '';
                            var company = row.vendor && row.vendor.company ? row.vendor.company : '';

                            var result = '<strong>' + name + '</strong>';
                            if (mobile) result += '<br><small class="text-muted">' + mobile + '</small>';
                            if (company) result += '<br><small class="text-muted">' + company + '</small>';

                            return result;
                        }
                    },
                    @endif
                    {
                        data: 'products',
                        name: 'products',
                        orderable: true,
                        searchable: true,
                        render: function(data, type, row, meta) {
                            return data;
                        }
                    },
                    {
                        data: 'grand_total',
                        name: 'grand_total',
                        render: function(data, type, row, meta) {
                            return data;
                        }
                    },
                    @if(auth()->user()->type == 0)
                    {
                        data: 'transport_mode',
                        name: 'transport_mode',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    @endif
                    @if(auth()->user()->type == 0)
                    {
                        data: 'shipping_charges',
                        name: 'shipping_charges',
                        render: function(data, type, row, meta) {
                            return data;
                        }
                    },
                    @endif
                    {
                        data: 'customer_details',
                        name: 'customer_details',
                        render: function(data, type, row, meta) {
                            return data;
                        }
                    },
                    {
                        data: 'billing_detail.address_1',
                        name: 'billingDetail.address_1',
                        render: function(data, type, row, meta) {
                            if (!data) return '';
                            var addressVal = data;
                            if (row.courier_status == 0 || row.courier_status == 1 || row.courier_status == 3 || row.courier_status == 4) {
                                return '<div class="editable-cell d-flex align-items-center justify-content-between w-100" data-id="' + row.id + '" data-field="address_1" data-table="courier_billing_details">' +
                                    '<span class="cell-value" style="color: #000000; text-align: left;">' + data + '</span>' +
                                    '<span class="edit-trigger ms-2 text-primary" style="cursor:pointer;"><i class="bx bx-pencil" style="font-size: 0.85rem; pointer-events: none;"></i></span>' +
                                    '<input type="text" class="form-control cell-input d-none" value="' + addressVal + '" style="width:120px;display:inline-block;">' +
                                    '</div>';
                            }
                            return '<span style="color: #000000;">' + data + '</span>';
                        }
                    },
                    {
                        data: 'weight',
                        name: 'weight',
                        render: function(data, type, row, meta) {
                            if (type === 'display') {
                                var weightVal = (typeof data === "string" ? data.replace(/[^\d.]/g, '') : data);
                                if (row.courier_status == 0 || row.courier_status == 1 || row.courier_status == 3 || row.courier_status == 4) {
                                    return '<div class="editable-cell d-flex align-items-center justify-content-between w-100" data-id="' + row.id + '" data-field="weight" data-table="couriers">' +
                                        '<span class="cell-value" style="text-align: left;">' + data + '</span>' +
                                        '<span class="edit-trigger ms-2 text-primary" style="cursor:pointer;"><i class="bx bx-pencil" style="font-size: 0.85rem; pointer-events: none;"></i></span>' +
                                        '<input type="number" class="form-control cell-input d-none" value="' + weightVal + '" style="width:100px;display:inline-block;" min="0" step="0.1">' +
                                        '</div>';
                                }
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
                order: [
                    [4, 'desc']
                ],
                displayLength: 25,
                lengthMenu: [25, 50, 100, 500, 1000],
                dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                deferRender: true,
                scrollX: false,
                responsive: false,
                columnDefs: [{
                        "orderable": false,
                        "targets": "_all"
                    } // Disable header click sorting to prevent conflicts with filter icons
                ],
                language: {
                    processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span> '
                }
            });

            // Initialize Column Filters with the current table instance
            initColumnFilters(dt_basic);
        }

        // --- Status Toggle Handlers ---
        $('.status-filter-card').on('click', function() {
            $('.status-filter-card').removeClass('active');
            $('.status-filter-item').removeClass('active');
            $(this).addClass('active');
            currentStatus = $(this).data('status');
            globalSelectedIds.clear();
            $('#select-all').prop('checked', false);
            updateCourierFilters();
            if (dt_basic) dt_basic.ajax.reload();
        });

        $('.status-filter-item').on('click', function() {
            $('.status-filter-card').removeClass('active');
            $('.status-filter-item').removeClass('active');
            $(this).addClass('active');
            currentStatus = $(this).data('status');
            globalSelectedIds.clear();
            $('#select-all').prop('checked', false);
            updateCourierFilters();
            if (dt_basic) dt_basic.ajax.reload();
        });

        // Courier Filter Click
        $(document).on('click', '.courier-filter-btn', function() {
            $('.courier-filter-btn').removeClass('active btn-outline-primary').addClass('btn-outline-secondary');
            $(this).addClass('active btn-outline-primary').removeClass('btn-outline-secondary');
            $('#courier_company').val($(this).data('courier'));
            globalSelectedIds.clear();
            $('#select-all').prop('checked', false);
            if (dt_basic) dt_basic.ajax.reload();
        });

        function updateCourierFilters() {
            // Hide courier filters for "New" (0) and "All" (all) potentially, but user said mostly based on stage
            if (currentStatus == '0') {
                $('.courier-filter-header').hide();
                $('#courier_company').val('');
                return;
            }

            $('.courier-filter-header').show();

            // Fetch counts
            $.ajax({
                url: "{{ route('admin.orders.getCourierCounts') }}",
                type: 'GET',
                data: {
                    courier_status: currentStatus,
                    vendor_id: $('#vendor_id').val()
                },
                success: function(counts) {
                    $('.courier-filter-btn').each(function() {
                        var courier = $(this).data('courier');
                        if (courier) {
                            var count = counts[courier] || 0;
                            // Special case for DTDC which might be split in DB
                            if (courier === 'dtdc_surface') {
                                count = (counts['dtdc_surface'] || 0) + (counts['dtdc_air'] || 0) + (counts['dtdc'] || 0);
                            }
                            // Special case for Delhivery
                            if (courier === 'delhivery') {
                                count = (counts['delhivery'] || 0) + (counts['delhivery_air'] || 0);
                            }
                            $(this).find('.count').text(count);
                        }
                    });
                }
            });
        }

        // Initial call
        updateCourierFilters();

        // --- Filter Actions ---
        $('.category-filter-item').on('click', function() {
            var value = $(this).data('value');
            var label = $(this).text();
            $('#courier_category').val(value);
            $('#categoryFilterLabel').text(label);
            if (dt_basic) dt_basic.ajax.reload();
            updateCourierFilters(); // update company filter counts as well
        });

        $('#apply_filters').on('click', function() {
            if (dt_basic) dt_basic.ajax.reload();
        });

        $('#clear_filters').on('click', function() {
            $('#from_date').val('');
            $('#to_date').val('');
            $('#vendor_id, #payment_method, #courier_category').val('').trigger('change');
            $('#categoryFilterLabel').text("{{ __('All Orders') }}");
            currentStatus = 'all';
            $('.status-filter-card').removeClass('active');
            $('.status-filter-card[data-status="all"]').addClass('active');
            if (dt_basic) dt_basic.ajax.reload();
        });

        // --- Export Actions ---
        function exportOrders(format) {
            var queryParams = $.param({
                format: format,
                courier_status: currentStatus,
                from_date: $('#from_date').val(),
                to_date: $('#to_date').val(),
                vendor_id: $('#vendor_id').val(),
                payment_method: $('#payment_method').val(),
                courier_category: $('#courier_category').val(),
                search: dt_basic ? dt_basic.search() : '',
                type: "{{ $type }}"
            });
            var url = "{{ route('admin.orders.export') }}?" + queryParams;
            window.open(url, '_blank');
        }

        $('#exportPDF, #exportPDFDesktop').on('click', function() {
            exportOrders('pdf');
        });

        $('#exportExcel, #exportExcelDesktop').on('click', function() {
            exportOrders('excel');
        });

        // --- Checkbox/Bulk Actions ---
        $(document).on('change', '#select-all', function() {
            var isChecked = this.checked;
            $('.row-checkbox').each(function() {
                $(this).prop('checked', isChecked);
                if (isChecked) {
                    globalSelectedIds.add($(this).val());
                } else {
                    globalSelectedIds.delete($(this).val());
                }
            });
            toggleBulkActions();
        });

        $(document).on('change', '.row-checkbox', function() {
            if (this.checked) {
                globalSelectedIds.add($(this).val());
            } else {
                globalSelectedIds.delete($(this).val());
            }
            
            var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
            $('#select-all').prop('checked', allChecked);
            toggleBulkActions();
        });
    });

    function formatDate(dateStr, timeSet = "") {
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
        if (timeSet != "") {
            return `${day}-${month}-${year}`;
        } else {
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
                        data: {
                            user_id: result.vendor_id
                        },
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
                toastr.error('Error occurred loading shipment details');
            }
        });
    }

    // Single Shipment Modal
    function openShipModal(orderId) {
        $('#modal-order-id').val(orderId);
        $('#shipmentPartnerModal').modal('show');

        // Reset modal state
        $('#courier-list-container').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Fetching live rates...</p>
            </div>
        `);
        $('#courier-count').text('0');

        $.ajax({
            url: "{{ route('admin.orders.getOrderShipmentRates') }}",
            type: "GET",
            data: {
                id: orderId
            },
            success: function(response) {
                if (response.status) {
                    // Update Order Details
                    $('#modal-pickup-from').text(response.order_details.pickup);
                    $('#modal-deliver-to').text(response.order_details.deliver);
                    $('#modal-order-value').text(response.order_details.value);
                    $('#modal-payment-mode').text(response.order_details.payment_mode);
                    $('#modal-applicable-weight').text(response.order_details.weight);
                    $('#modal-est-delivery').text(response.order_details.est_delivery_days + ' (' + response.order_details.zone_label + ')');

                    // Show/Hide E-way Bill Field
                    if (response.order_details.raw_value > 50000) {
                        $('#modal-eway-bill-container').show();
                        $('#modal-eway-no').val(''); // Reset
                        $('#modal-transport-id').val(''); // Reset
                    } else {
                        $('#modal-eway-bill-container').hide();
                    }

                    $('#courier-count').text(response.rates.length);

                    // Update Courier List
                    let courierHtml = '';
                    response.rates.forEach(function(courier) {
                        let logoClass = courier.key.includes('ekart') ? 'ekart' :
                            (courier.key.includes('delhivery') ? 'delhivery' :
                                (courier.key.includes('xpressbees') ? 'xpressbees' : 
                                    (courier.key.includes('amazon') ? 'amazon' : 
                                        (courier.key.includes('shadowfax') ? 'shadowfax' : 'dtdc'))));

                        let logoPath = "{{ asset('img/') }}/" + (
                            logoClass === 'delhivery' ? 'delhivery-logo-png_seeklogo-356432.png' :
                            (logoClass === 'ekart' ? 'ekart-logo-png_seeklogo-664179.png' :
                                (logoClass === 'xpressbees' ? 'Logo.png' : 
                                    (logoClass === 'amazon' ? 'amazon.png' : 
                                        (logoClass === 'shadowfax' ? 'shadowfax.png' : 'file-5fd13c93-273e-47f7-9e9d-2c24c1c6f3d8.jpg'))))
                        );

                        courierHtml += `
                            <div class="courier-row p-3 border-bottom hover-bg-light transition-all d-flex align-items-center">
                                <div class="courier-logo-container me-3 bg-white rounded p-1 shadow-sm d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                    <img src="${logoPath}" alt="${courier.name}" class="img-fluid" style="max-height: 40px;">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold text-dark">${courier.name}</h6>
                                    <span class="small text-muted">Chargeable Weight: <strong>${courier.weight}</strong></span>
                                </div>
                                <div class="text-end me-4">
                                    <div class="fs-5 fw-bold text-primary">₹${courier.rate}</div>
                                    ${courier.cod_charges > 0 ? `<span class="badge bg-label-warning py-0" style="font-size: 0.65rem;">COD Charges: ₹${courier.cod_charges}</span>` : ''}
                                </div>
                                <button class="btn btn-primary btn-sm px-3 rounded-pill fw-bold" onclick="confirmShipment(${orderId}, '${courier.key}')">
                                    Ship Now
                                </button>
                            </div>
                        `;
                    });
                    $('#courier-list-container').html(courierHtml);
                } else {
                    toastr.error(response.message);
                    $('#shipmentPartnerModal').modal('hide');
                }
            },
            error: function() {
                toastr.error('Failed to fetch rates');
                $('#shipmentPartnerModal').modal('hide');
            }
        });
    }

    function confirmShipment(orderId, courierCompany) {
        let ewayNo = $('#modal-eway-no').val();
        let transportId = $('#modal-transport-id').val();

        if ($('#modal-eway-bill-container').is(':visible')) {
            if (!ewayNo) {
                toastr.error('Please enter the E-way bill number (Required for orders > ₹50,000)');
                return;
            }
            if (!transportId) {
                toastr.error('Please enter the Transport ID (Required for orders > ₹50,000)');
                return;
            }
        }

        Swal.fire({
            title: 'Ship Order?',
            text: 'Are you sure you want to ship this order with ' + courierCompany + '?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#696cff',
            cancelButtonColor: '#8592a3',
            confirmButtonText: 'Yes, Ship Now',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('admin.orders.processSingleShipment') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        order_id: orderId,
                        courier_company: courierCompany,
                        eway_no: ewayNo,
                        transport_id: transportId
                    },
                    beforeSend: function() {
                        $('.loader-main').show();
                    },
                    success: function(response) {
                        $('.loader-main').hide();
                        var isSuccess = response.status || response.success;
                        if (isSuccess) {
                            toastr.success(response.message || 'Shipment created successfully');
                            $('#shipmentPartnerModal').modal('hide');
                            dt_basic.ajax.reload(null, false);
                        } else {
                            var errMsg = response.message || 'Shipment creation failed';
                            if (response.failed_orders && response.failed_orders.length > 0 && response.failed_orders[0].message) {
                                errMsg = response.failed_orders[0].message;
                            }
                            toastr.error(errMsg);
                        }
                    },
                    error: function() {
                        $('.loader-main').hide();
                        toastr.error('Shipment creation failed');
                    }
                });
            }
        });
    }

    // Delete order
    function deleteOrder(orderId, courierStatus) {
        var isInTransitOrOFD = (courierStatus !== undefined && [5, 6, 7, '5', '6', '7'].includes(courierStatus));

        var title = isInTransitOrOFD ? 'Order In Transit / Out for Delivery' : 'Cancel Order?';
        var text = isInTransitOrOFD
            ? 'This order is already in transit or out for delivery. Cancelling it will mark this order as RTO (Return to Origin) and return it back to your warehouse/pickup address. Do you want to proceed?'
            : 'Are you sure you want to cancel this order?';
        var confirmBtnText = isInTransitOrOFD ? 'Yes, Mark as RTO' : 'Yes, Cancel Order';

        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff3e1d',
            cancelButtonColor: '#8592a3',
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'No, Keep Order'
        }).then((swalResult) => {
            if (swalResult.isConfirmed) {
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
                            var successMsg = isInTransitOrOFD ? "Order marked as RTO successfully." : (result.message || "Order Cancelled Successfully.");
                            toastr.success(successMsg);
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            toastr.error(result.message || "Order Not Cancelled, Please Try Again.");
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
        });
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
                    setTimeout(function() { location.reload(); }, 1000);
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
                if (result.status) {
                    toastr.success(result.message || 'Order cancelled successfully');
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    toastr.error(result.message || 'Failed to cancel order');
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                toastr.error('Error occurred');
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
                if (result.status) {
                    toastr.success(result.message || 'Pickup scheduled successfully');
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    toastr.error(result.message || 'Failed to schedule pickup');
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                toastr.error('Error occurred');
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
                if (result.status) {
                    toastr.success(result.message);
                    $('.pickupshipmentmodel').modal('toggle');
                    $('#pickupcount').val(result.data.count);
                    $('#pickupcount').attr("max", result.data.count);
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
                if (result.status) {
                    toastr.success(result.message || 'Pickup request submitted successfully');
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    toastr.error(result.message || 'Failed to submit pickup request');
                }
            },
            error: function(result) {
                $('.loader-main').hide();
                $('.btn-disable').prop('disabled', false);
                toastr.error(result.responseJSON?.message || result.message || 'Error occurred');
            }
        });
    });

    // Generic dynamic inline editing
    $(document).on('click', '.editable-cell .edit-trigger', function() {
        var trigger = $(this);
        var container = trigger.closest('.editable-cell');
        var span = container.find('.cell-value');
        var input = container.find('.cell-input');
        span.hide();
        trigger.hide();
        input.removeClass('d-none').show().focus();
    });

    $(document).on('blur', '.cell-input', function() {
        var input = $(this);
        var container = input.closest('.editable-cell');
        var span = container.find('.cell-value');
        var trigger = container.find('.edit-trigger');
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
                trigger.show();
                return;
            }
        }

        if (newValue == span.text() && field != 'weight') {
            input.addClass('d-none').hide();
            span.show();
            trigger.show();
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
                trigger.show();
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
                trigger.show();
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
            var trigger = container.find('.edit-trigger');
            input.val(span.text().replace(/[^\d.]/g, ''));
            input.addClass('d-none').hide();
            span.show();
            trigger.show();
        }
    });

    function toggleBulkActions() {
        var checkedCount = globalSelectedIds.size;

        if (checkedCount > 0) {
            $('#bulk-actions').removeClass('d-none').addClass('d-flex');

            // Logic for Bulk Manifest and Bulk Ship buttons
            var showManifest = true;
            var showBulkShip = true;
            var showBulkLabel = true;
            var showBulkCancel = true;

            var checkedRows = $('.row-checkbox:checked');
            checkedRows.each(function() {
                var rowData = dt_basic.row($(this).closest('tr')).data();
                if (rowData) {
                    // Manifest button should only show for status >= 1 (shipped)
                    if (rowData.courier_status == 0 || rowData.courier_status == "0") {
                        showManifest = false;
                    }

                    // Bulk Ship Now button should only show if warehouse_id, weight, length, breadth, height are all filled and courier_status == 0
                    var isReady = rowData.warehouse_id && rowData.weight && rowData.length && rowData.breadth && rowData.height;
                    if (!isReady || (rowData.courier_status != 0 && rowData.courier_status != "0")) {
                        showBulkShip = false;
                    }
                }
            });

            if (showManifest) {
                $('#bulk-manifest-btn').show();
            } else {
                $('#bulk-manifest-btn').hide();
            }

            if (showBulkShip) {
                $('#bulk-ship-btn').show();
            } else {
                $('#bulk-ship-btn').hide();
            }
        } else {
            $('#bulk-actions').removeClass('d-flex').addClass('d-none');
        }
    }

    // Bulk ship functionality
    // Bulk Label Button Click
    $('#bulk-label-btn').on('click', function() {
        $('#bulkLabelModal').modal('show');
    });

    // Handle Bulk Label Download
    $('#download-bulk-labels').on('click', function() {
        var checkedIds = Array.from(globalSelectedIds);

        if (checkedIds.length === 0) {
            toastr.error('Please select at least one order.');
            return;
        }

        var labelSize = $('#label-size').val();

        // Disable button and show loading
        var $btn = $(this);
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Generating...');

        // Use the labelPrintAll route with orderId and label_size parameters
        var orderIds = checkedIds.join(',');
        var url = "{{ route('admin.labelPrintAll') }}?orderId=" + orderIds + "&label_size=" + labelSize;

        window.open(url, '_blank');

        // Close modal and reset button after a delay
        setTimeout(function() {
            $('#bulkLabelModal').modal('hide');
            $btn.prop('disabled', false).html(originalHtml);
        }, 2000);
    });

    // Bulk Manifest Button Click
    $('#bulk-manifest-btn').on('click', function() {
        var selectedIds = Array.from(globalSelectedIds);

        if (selectedIds.length === 0) {
            toastr.error('Please select at least one order');
            return;
        }

        // Create a hidden form and submit it to trigger download
        var form = $('<form>', {
            action: "{{ route('admin.orders.downloadManifest') }}",
            method: 'POST',
            target: '_blank'
        }).append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: '{{ csrf_token() }}'
        })).append($('<input>', {
            type: 'hidden',
            name: 'ids',
            value: selectedIds.join(',')
        }));

        $('body').append(form);
        form.submit();
        form.remove();
    });

    // Bulk Update Button Click
    $('#bulk-update-btn').on('click', function() {
        var selectedIds = Array.from(globalSelectedIds);

        if (selectedIds.length === 0) {
            toastr.error('Please select at least one order');
            return;
        }

        $('#courier_id').val(selectedIds.join(','));
        $('#weight').val('');
        $('#length').val('');
        $('#breadth').val('');
        $('#height').val('');

        // Load warehouses for the first selected order's vendor
        var firstOrderId = selectedIds[0];
        $.ajax({
            type: "GET",
            url: "{{ route('admin.orders.show', ':id') }}".replace(':id', firstOrderId),
            dataType: "json",
            success: function(result) {
                if (result.vendor_id) {
                    $.ajax({
                        url: "{{ route('admin.getWarehousesByVendor') }}",
                        type: 'GET',
                        data: {
                            user_id: result.vendor_id
                        },
                        success: function(warehouses) {
                            $('#warehouse_id').empty().append('<option value="">Select Warehouse</option>');
                            warehouses.forEach(function(warehouse) {
                                $('#warehouse_id').append('<option value="' + warehouse.id + '">' + warehouse.warehouse_name + '</option>');
                            });
                        }
                    });
                }
            }
        });

        $('.shipmentmodel').modal('show');
        $('#exampleModalLongTitle').text('Bulk Update Shipments (' + selectedIds.length + ' orders)');
    });

    // Bulk Cancel Button Click
    $('#bulk-cancel-btn').on('click', function() {
        var selectedIds = Array.from(globalSelectedIds);

        if (selectedIds.length === 0) {
            toastr.error('Please select at least one order');
            return;
        }

        var inTransitOrOFDCount = 0;
        if (typeof dt_basic !== 'undefined') {
            var rows = dt_basic.rows().data();
            for (var i = 0; i < rows.length; i++) {
                if (selectedIds.includes(String(rows[i].id)) || selectedIds.includes(Number(rows[i].id))) {
                    if ([5, 6, 7, '5', '6', '7'].includes(rows[i].courier_status)) {
                        inTransitOrOFDCount++;
                    }
                }
            }
        }

        var alertText = 'Are you sure you want to cancel the selected ' + selectedIds.length + ' orders?';
        if (inTransitOrOFDCount > 0) {
            alertText += '<br><br><span class="text-warning fw-semibold">Note: ' + inTransitOrOFDCount + ' of the selected order(s) are already In Transit / Out for Delivery and will be marked as RTO (Return to Origin).</span>';
        }

        Swal.fire({
            title: 'Cancel Selected Orders?',
            html: alertText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff3e1d',
            cancelButtonColor: '#8592a3',
            confirmButtonText: 'Yes, Proceed',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $('.deleteOrder, #bulk-cancel-btn').prop('disabled', true);
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.deleteOrder') }}",
                    data: {
                        id: selectedIds.join(','),
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('.loader-main').show();
                    },
                    success: function(result) {
                        $('.deleteOrder, #bulk-cancel-btn').prop('disabled', false);
                        if (result.status) {
                            toastr.success("Orders Cancelled Successfully.");
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            toastr.error("Orders Not Cancelled, Please Try Again.");
                        }
                        $('.loader-main').hide();
                    },
                    error: function(result) {
                        $('.deleteOrder, #bulk-cancel-btn').prop('disabled', false);
                        toastr.error('Error occurred while cancelling orders');
                        $('.loader-main').hide();
                    }
                });
            }
        });
    });

    $('#bulk-ship-btn').on('click', function() {
        var selectedIds = Array.from(globalSelectedIds);
        var transportModes = new Set();
        var courierCategories = new Set();
        var totalValue = 0;

        $('.row-checkbox:checked').each(function() {
            var orderId = $(this).val();
            // We already have all IDs in selectedIds array

            // Get transport mode and amount from DataTables row data
            var rowData = dt_basic.row($(this).closest('tr')).data();
            if (rowData) {
                if (rowData.transport_mode) {
                    transportModes.add(rowData.transport_mode.toUpperCase());
                }
                if (rowData.courier_category) {
                    courierCategories.add(rowData.courier_category.toUpperCase());
                } else {
                    courierCategories.add('B2C'); // Default
                }

                // Calculate total value based on payment method
                var amount = 0;
                var rawVal = rowData.payment_method === 'COD' ? rowData.cod_amt : rowData.grand_total;
                if (rawVal) {
                    if (typeof rawVal === 'string') {
                        var match = rawVal.match(/Amount:<\/strong>\s*([0-9.]+)/i);
                        if (match) {
                            amount = parseFloat(match[1]) || 0;
                        } else {
                            var cleanVal = rawVal.replace(/<[^>]*>/g, '').replace(/[^0-9.]/g, '');
                            amount = parseFloat(cleanVal) || 0;
                        }
                    } else {
                        amount = parseFloat(rawVal) || 0;
                    }
                }
                totalValue += amount;
            }
        });

        if (selectedIds.length === 0) {
            toastr.error('Please select at least one order');
            return;
        }

        if (courierCategories.size > 1) {
            toastr.error('Selected orders have mixed B2B and B2C categories. Please select orders with the same category.');
            return;
        }

        if (transportModes.size > 1) {
            toastr.error('Selected orders have mixed transport modes. Please select orders with the same transport mode.');
            return;
        }

        var commonCategory = courierCategories.values().next().value;
        var commonMode = transportModes.values().next().value;
        console.log('Common transport mode:', commonMode, 'Total Value:', totalValue);

        // Show/Hide E-way bill field based on total value
        if (totalValue > 50000) {
            $('#eway-bill-container').show();
        } else {
            $('#eway-bill-container').hide();
        }
        $('#eway-no').val(''); // Reset eway-no
        $('#transport-id').val(''); // Reset transport-id

        // Filter logistics company dropdown
        $('#logistics-company option').each(function() {
            var value = $(this).val();
            if (value === "") {
                $(this).show(); // "Choose a Logistics Company"
                return;
            }

            if (commonCategory === 'B2B') {
                if (['ekart', 'delhivery'].includes(value)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            } else {
                if (commonMode === 'SURFACE') {
                    if (['xpressbees', 'ekart', 'delhivery', 'dtdc_surface', 'amazon', 'shadowfax'].includes(value)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                } else if (commonMode === 'AIR' || commonMode === 'EXPRESS') {
                    if (['delhivery_air', 'dtdc_air', 'amazon'].includes(value)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                } else {
                    $(this).show(); // Default behavior if mode is unknown
                }
            }
        });

        // Reset and show modal
        $('#logistics-company').val("");
        $('.bulk-ship-modal').modal('show');
    });

    $('#update-courier-company-btn').on('click', function() {
        var selectedIds = Array.from(globalSelectedIds);

        var logisticsCompany = $('#logistics-company').val();
        var ewayNo = $('#eway-no').val();
        var transportId = $('#transport-id').val();
        if (!logisticsCompany) {
            toastr.error('Please select a logistics company');
            return;
        }

        // Check if E-way bill and Transport ID are required
        if ($('#eway-bill-container').is(':visible')) {
            if (!ewayNo) {
                toastr.error('Please enter the E-way bill number (Required for orders > ₹50,000)');
                return;
            }
            if (!transportId) {
                toastr.error('Please enter the Transport ID (Required for orders > ₹50,000)');
                return;
            }
        }

        // If Ekart is selected, call createEkartShipment
        if (logisticsCompany === 'ekart') {
            createEkartShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If Xpressbees is selected, call createXpressbeeShipment
        if (logisticsCompany === 'xpressbees') {
            createXpressbeeShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If Delhivery is selected, call createDelhiveryShipment
        if (logisticsCompany === 'delhivery') {
            createDelhiveryShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If Delhivery Air is selected, call createDelhiveryShipment
        if (logisticsCompany === 'delhivery_air') {
            createDelhiveryShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If DTDC Surface or Air is selected, call createDtdcShipment
        if (logisticsCompany === 'dtdc_surface' || logisticsCompany === 'dtdc_air') {
            createDtdcShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If Amazon is selected, call createAmazonShipment
        if (logisticsCompany === 'amazon') {
            createAmazonShipment(selectedIds, logisticsCompany, ewayNo, transportId);
            return;
        }

        // If Shadowfax is selected, call createShadowfaxShipment
        if (logisticsCompany === 'shadowfax') {
            createShadowfaxShipment(selectedIds, logisticsCompany, ewayNo, transportId);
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
    function createEkartShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        $.ajax({
            url: "{{ route('admin.orders.createEkartShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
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

    function createXpressbeeShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        $.ajax({
            url: "{{ route('admin.orders.createXpressbeeShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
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

    function createDelhiveryShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        var transportMode = courierCompany === 'delhivery' ? 'Air' : 'Surface';

        $.ajax({
            url: "{{ route('admin.orders.createDelhiveryShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                transport_mode: transportMode,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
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

    function createAmazonShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        $.ajax({
            url: "{{ route('admin.orders.createAmazonShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
                }

                if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                    toastr.error(response.message || 'Failed to create shipments');
                }
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);

                var errorMsg = 'Failed to create Amazon shipments';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }

    function createShadowfaxShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        $.ajax({
            url: "{{ route('admin.orders.createShadowfaxShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
                }

                if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                    toastr.error(response.message || 'Failed to create shipments');
                }
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);

                var errorMsg = 'Failed to create Shadowfax shipments';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }

    // Create DTDC Shipment function
    function createDtdcShipment(orderIds, courierCompany, ewayNo = '', transportId = '') {
        $.ajax({
            url: "{{ route('admin.orders.createDtdcShipment') }}",
            type: 'POST',
            data: {
                order_ids: orderIds,
                courier_company: courierCompany,
                eway_no: ewayNo,
                transport_id: transportId,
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
                    setTimeout(function() { location.reload(); }, 1000);
                }

                if (response.success_count === 0 && (!response.failed_orders || response.failed_orders.length === 0)) {
                    toastr.error(response.message || 'Failed to create DTDC shipments');
                }
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $('#update-courier-company-btn').prop('disabled', false);

                var errorMsg = 'Failed to create DTDC shipments';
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
                observer.observe(observerTarget, {
                    attributes: true,
                    childList: true,
                    subtree: true
                });
            }
        }

        setTimeout(updateStickyScrollbar, 2000);
    });

    function openUpdateDelhiveryModal(data) {
        $('#update_order_id').val(data.id);

        if (data.spid && data.spid.trim() !== '') {
            $('#update_order_identifier_label').text('Shopify Id');
            $('#update_spid').val(data.spid);
        } else {
            $('#update_order_identifier_label').text('Order ID');
            $('#update_spid').val(data.order_id || data.vendor_order_no || '');
        }

        $('#update_waybill').val(data.awb);
        $('#update_name').val(data.name);
        $('#update_phone').val(data.phone);
        $('#update_pt').val(data.pt);
        $('#update_add').val(data.add);
        $('#update_products_desc').val(data.products_desc || '');
        $('#update_gm').val(data.weight);
        $('#update_height').val(data.height);
        $('#update_width').val(data.width);
        $('#update_length').val(data.length);

        $('#updateDelhiveryModal').modal('show');
    }

    $(document).on('submit', '#updateDelhiveryForm', function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        var $btn = $('#updateDelhiverySubmitBtn');
        var originalHtml = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

        $.ajax({
            url: "{{ route('admin.orders.updateDelhiveryShipment') }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.status) {
                    toastr.success(response.message);
                    $('#updateDelhiveryModal').modal('hide');
                    if (typeof dt_basic !== 'undefined') {
                        dt_basic.ajax.reload(null, false);
                    }
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                var msg = 'Failed to update shipment';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                toastr.error(msg);
            }
        });
    });

    // Update Status Form Submission
    $('#updateStatusForm').on('submit', function(e) {
        e.preventDefault();

        var awbNumber = $('#awb_number_input').val().trim();
        var courierStatus = $('#courier_status_select').val();
        var $btn = $('#updateStatusBtn');
        var originalHtml = $btn.html();

        if (!awbNumber || !courierStatus) {
            toastr.error('Please fill in all required fields');
            return;
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

        $.ajax({
            url: "{{ route('admin.orders.updateStatusByAwb') }}",
            type: 'POST',
            data: {
                awb_number: awbNumber,
                courier_status: courierStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $btn.prop('disabled', false).html(originalHtml);

                if (response.status) {
                    toastr.success(response.message);
                    $('#updateStatusModal').modal('hide');
                    $('#updateStatusForm')[0].reset();

                    // Reload the DataTable to show updated status
                    if (typeof dt_basic !== 'undefined') {
                        dt_basic.ajax.reload(null, false);
                    }
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);

                var errorMsg = 'Failed to update status';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }

                toastr.error(errorMsg);
            }
        });
    });

    // Reset form when modal is closed
    $('#updateStatusModal').on('hidden.bs.modal', function() {
        $('#updateStatusForm')[0].reset();
    });

    // Handle Manual Sync Orders from index page
    $(document).on('click', '.btn-sync-channel', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var syncUrl = $btn.data('url');
        var channel = $btn.data('channel') || 'Store';
        var originalText = $btn.html();

        $btn.addClass('disabled').css('pointer-events', 'none');
        if ($btn.is('button')) {
            $btn.prop('disabled', true);
        }
        $btn.html('<i class="bx bx-loader-alt bx-spin me-1"></i> {{ __("Syncing...") }}');

        $.ajax({
            url: syncUrl,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                $btn.removeClass('disabled').css('pointer-events', '');
                if ($btn.is('button')) {
                    $btn.prop('disabled', false);
                }
                $btn.html(originalText);

                toastr.success(response.message || 'Orders synced successfully!');

                if (typeof dt_basic !== 'undefined') {
                    dt_basic.ajax.reload(null, false);
                }
            },
            error: function(xhr) {
                $btn.removeClass('disabled').css('pointer-events', '');
                if ($btn.is('button')) {
                    $btn.prop('disabled', false);
                }
                $btn.html(originalText);

                var errorMsg = 'Failed to sync orders.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    });
</script>
@endsection