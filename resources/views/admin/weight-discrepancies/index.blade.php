@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Weight Discrepancies"
@endphp

@section('title', $moduleName)

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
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

    /* Fix for dropdown clipping in responsive table */
    .card-datatable {
        overflow: visible !important;
        padding-bottom: 20px !important;
        /* Minimal padding for comfort */
    }

    .table-responsive {
        overflow: visible !important;
    }

    .dataTables_wrapper .table-responsive {
        overflow: visible !important;
    }

    /* Ensure the table itself doesn't have restrictive overflow */
    .admin-table.table-bordered {
        overflow: visible !important;
    }

    /* Extra safety for nested containers */
    .container-xxl {
        overflow: visible !important;
    }

    .admin-table thead th {
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        font-weight: 600 !important;
        letter-spacing: 1px !important;
        padding: 15px 10px !important;
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #e9ecef !important;
    }

    .admin-table tbody td {
        font-size: 0.85rem !important;
        padding: 15px 10px !important;
        vertical-align: middle !important;
    }

    .admin-table tbody tr {
        border-bottom: 1px solid #f0f2f4 !important;
    }

    .badge.bg-label-success {
        background-color: #e8fadf !important;
        color: #71dd37 !important;
        padding: 5px 12px !important;
        border-radius: 20px !important;
        font-weight: 500 !important;
    }

    /* Fix horizontal overflow */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .card-datatable {
        width: 100% !important;
    }

    /* Rate card table spacing */
    #rate-card-body td {
        padding: 12px 8px !important;
    }

    #rate-card-body tr:hover {
        background-color: #f8f9fa;
    }

    /* Fix table width and container overflow */
    #weight-discrepancies-table {
        width: 100% !important;
        table-layout: auto;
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
    }
</style>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header border-bottom">
        <h5 class="card-title mb-0">Filters</h5>
    </div>
    <div class="card-body">
        <form id="filter-form" class="row g-3 mt-2">
            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" id="from_date" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" id="to_date" class="form-control">
            </div>
            @if(Auth::user()->type == 0 || Auth::user()->type == 2)
            <div class="col-md-2">
                <label class="form-label">Vendor</label>
                <select name="vendor_id" id="vendor_id" class="form-select select2">
                    <option value="all">All Vendors</option>
                    @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="all">All Status</option>
                    <option value="0">Pending</option>
                    <option value="1">Accepted</option>
                    <option value="2">Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">AWB Number</label>
                <input type="text" name="awb_number" id="awb_number" class="form-control" placeholder="Search AWB...">
            </div>
            <div class="col-12 mt-3">
                <button type="button" id="apply-filter" class="btn btn-primary">Apply Filters</button>
                <button type="button" id="reset-filter" class="btn btn-label-secondary me-2">Reset</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="card-title mb-0">{{ $moduleName }}</h5>
    </div>

    <div class="card-datatable table-container">
        <table id="weight-discrepancies-table" class="admin-table table table-bordered border-top" style="width: 100% !important;">
            <thead class="table-header">
                <tr>
                    <th>SR NO</th>
                    <th>
                        Status Updated On
                        <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-column="1" data-title="Updated Date"></i>
                    </th>
                    <th>
                        User Name
                        <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="User Name"></i>
                    </th>
                    <th>
                        Shipping Details
                        <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="AWB/Details"></i>
                    </th>
                    <th>Applied Weight</th>
                    <th>Charged Weight <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Charged Weight"></i></th>
                    <th>Excess Weight & Charges</th>
                    <th>Courier Images</th>
                    <th>
                        Status
                        <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="8" data-title="Status"></i>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- View Discrepancy Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Weight Discrepancy Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-content">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Raise Ticket Modal (Action Excess Weight) -->
<div class="modal fade" id="raiseTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Action Excess Weight</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="raise-ticket-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" id="modal_user_id">
                <input type="hidden" name="awb_number" id="modal_awb_number">
                <input type="hidden" name="courier_id" id="modal_courier_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Chargeable Weight</label>
                            <input type="number" step="0.01" name="chargeable_weight" id="modal_chargeable_weight" class="form-control" placeholder="Chargeable Weight">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Excess Weight</label>
                            <input type="number" step="0.01" name="excess_weight" id="modal_excess_weight" class="form-control" placeholder="Excess Weight">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Excess Charge</label>
                            <input type="number" step="0.01" name="excess_charge" id="modal_excess_charge" class="form-control" placeholder="Excess Charge">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product Images</label>
                            <input type="file" name="product_images[]" id="modal_product_images" class="form-control" multiple>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Rate Card Group</h6>
                        <div class="mb-3">
                            <select id="modal_weight_group" class="form-select w-auto">
                                <option value="0.5">0.5 Kg</option>
                            </select>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Shipping Company</th>
                                        <th>Weight</th>
                                        <th>Within City</th>
                                        <th>Within State</th>
                                        <th>Regional</th>
                                        <th>Metro to Metro</th>
                                        <th>ROI</th>
                                        <th>NE/JK</th>
                                        <th>COD Charges</th>
                                    </tr>
                                </thead>
                                <tbody id="rate-card-body">
                                    <!-- Dynamic content -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top justify-content-center">
                    <button type="submit" class="btn btn-dark px-5">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="remarkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Dispute/Remark</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="remark-form" enctype="multipart/form-data">
                <input type="hidden" id="remark_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Remark/Dispute Details</label>
                        <textarea name="remark" id="remark_text" class="form-control" rows="3" required placeholder="Enter your reason for dispute..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remark Images</label>
                        <input type="file" name="remark_images[]" id="modal_remark_images" class="form-control" multiple>
                    </div>
                </div>
                <div class="modal-footer border-top justify-content-center">
                    <button type="submit" class="btn btn-primary px-5">Submit Dispute</button>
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
$(document).ready(function() {
    $('.select2').select2({
        width: '100%'
    });
});
    $(function() {
        'use strict';
        var table = $('#weight-discrepancies-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.weight-discrepancies.index') }}",
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.vendor_id = $('#vendor_id').val();
                    d.status = $('#status').val();
                    d.awb_number = $('#awb_number').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    class: 'text-center'
                },
                {
                    data: 'status_updated_on',
                    name: 'created_at'
                },
                {
                    data: 'user_name',
                    name: 'user.name'
                },
                {
                    data: 'shipping_details',
                    name: 'courier.awb_number'
                },
                {
                    data: 'applied_weight',
                    name: 'courier.weight'
                },
                {
                    data: 'charged_weight_display',
                    name: 'chargeable_weight'
                },
                {
                    data: 'excess_weight_charges_display',
                    name: 'excess_weight'
                },
                {
                    data: 'product_images',
                    name: 'product_images',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status_badge',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    class: 'text-center'
                }
            ],
            responsive: false,
            scrollX: false,
            displayLength: 10,
            lengthMenu: [10, 25, 50, 100],
            pagingType: 'simple_numbers',
            dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-container"t><"row p-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            language: {
                search: "Search:",
                searchPlaceholder: "Search...",
                paginate: {
                    previous: 'previous',
                    next: 'next'
                }
            }
        });

        initColumnFilters(table);

        $('#apply-filter').on('click', function() {
            table.ajax.reload();
        });

        $('#reset-filter').on('click', function() {
            $('#filter-form')[0].reset();
            $('#vendor_id').val('all').trigger('change');
            table.ajax.reload();
        });

        // Global functions for actions
        window.viewDiscrepancy = function(id) {
            $('#modal-content').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
            $('#viewModal').modal('show');

            $.get("{{ route('admin.weight-discrepancies.index') }}/" + id, function(data) {
                let html = `
                    <div class="row g-3">
                        <div class="col-md-6"><strong>User:</strong> ${data.user ? data.user.name : 'N/A'}</div>
                        <div class="col-md-6"><strong>AWB Number:</strong> ${data.awb_number ? data.awb_number : 'N/A'}</div>
                        <div class="col-md-4"><strong>Chargeable Weight:</strong> ${data.chargeable_weight} kg</div>
                        <div class="col-md-4"><strong>Excess Weight:</strong> ${data.excess_weight} kg</div>
                        <div class="col-md-4"><strong>Excess Charge:</strong> ₹${data.excess_charge}</div>
                        <div class="col-md-12">
                            <strong>Product Images:</strong><br>
                            <div class="d-flex gap-2 mt-2 flex-wrap">
                                ${(data.product_images || []).map(img => `<a href="{{ asset('') }}${img}" target="_blank"><img src="{{ asset('') }}${img}" width="100" class="img-thumbnail"></a>`).join('') || 'No images'}
                            </div>
                        </div>
                        <div class="col-md-12"><strong>Remark:</strong> ${data.remark || 'N/A'}</div>
                        <div class="col-md-12">
                            <strong>Remark Images:</strong><br>
                            <div class="d-flex gap-2 mt-2 flex-wrap">
                                ${(data.remark_images || []).map(img => `<a href="{{ asset('') }}${img}" target="_blank"><img src="{{ asset('') }}${img}" width="100" class="img-thumbnail"></a>`).join('') || 'No images'}
                            </div>
                        </div>
                    </div>
                `;
                $('#modal-content').html(html);
            });
        };

        window.updateStatus = function(id, status) {
            let statusText = status == 1 ? 'Accept' : (status == 2 ? 'Reject' : 'Update');
            Swal.fire({
                title: 'Weight Discrepancy',
                text: `Are you sure you want to ${statusText} this discrepancy?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${statusText}!`
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('admin.weight-discrepancies.index') }}/" + id + "/status", {
                        _token: "{{ csrf_token() }}",
                        status: status
                    }, function(res) {
                        if (res.success) {
                            table.ajax.reload();
                            toastr.success(res.message || 'Status updated successfully');
                        } else {
                            toastr.error(res.message || 'Failed to update status');
                        }
                    }).fail(function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Error updating status');
                    });
                }
            });
        };

        window.openRemarkModal = function(id) {
            $('#remark_id').val(id);
            $('#remark-form')[0].reset();
            $('#remarkModal').modal('show');
        };

        $('#remark-form').on('submit', function(e) {
            e.preventDefault();
            let id = $('#remark_id').val();
            let formData = new FormData(this);
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('status', 2);

            $.ajax({
                url: "{{ route('admin.weight-discrepancies.index') }}/" + id + "/status",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $('#remarkModal').modal('hide');
                        table.ajax.reload();
                        toastr.success(res.message || 'Updated successfully');
                    } else {
                        toastr.error(res.message || 'Update failed');
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || "Something went wrong.");
                }
            });
        });

        // Raise Ticket Modal logic
        $(document).on('click', '.raise-ticket-btn', function() {
            let courierId = $(this).data('courier-id');
            let awb = $(this).data('awb');
            let userId = $(this).data('user_id');

            $('#modal_user_id').val(userId);
            $('#modal_awb_number').val(awb);
            $('#modal_courier_id').val(courierId);
            $('#raise-ticket-form')[0].reset();

            fetchRateCard(userId, '0.5');
            $('#raiseTicketModal').modal('show');
        });

        $('#modal_weight_group').on('change', function() {
            let userId = $('#modal_user_id').val();
            let weight = $(this).val();
            fetchRateCard(userId, weight);
        });

        function fetchRateCard(userId, weight) {
            $('#rate-card-body').html('<tr><td colspan="10" class="text-center"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>');

            $.get("{{ route('admin.weight-discrepancies.getRateCard') }}", {
                vendor_id: userId,
                weight: weight
            }, function(res) {
                if (res.success) {
                    // Update weight dropdown if it's the first load for this vendor
                    if (res.weights && res.weights.length > 0) {
                        let weightOptions = '';
                        res.weights.forEach(w => {
                            weightOptions += `<option value="${w}" ${w == weight ? 'selected' : ''}>${w} Kg</option>`;
                        });
                        $('#modal_weight_group').html(weightOptions);
                    }

                    // Populate table
                    let html = '';
                    if (res.comparisonData && res.comparisonData.length > 0) {
                        res.comparisonData.forEach((item, index) => {
                            html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${item.company_name}</td>
                                    <td>${item.weight} Kg</td>
                                    <td>${item.rates.within_city || 'N/A'}</td>
                                    <td>${item.rates.within_state || 'N/A'}</td>
                                    <td>${item.rates.regional || 'N/A'}</td>
                                    <td>${item.rates.metro || 'N/A'}</td>
                                    <td>${item.rates.roi || 'N/A'}</td>
                                    <td>${item.rates.ne_jk || 'N/A'}</td>
                                    <td>${item.rates.cod_charges || 'N/A'}</td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="10" class="text-center">No rates found for this weight.</td></tr>';
                    }
                    $('#rate-card-body').html(html);
                } else {
                    $('#rate-card-body').html(`<tr><td colspan="10" class="text-center text-danger">${res.message}</td></tr>`);
                }
            });
        }

        $('#raise-ticket-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('admin.weight-discrepancies.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $('#raiseTicketModal').modal('hide');

                        // ✅ Clear AWB input → switches back to weight_discrepancies view
                        $('#awb_number').val('');

                        // ✅ Reload datatable — now shows weight_discrepancies records
                        table.ajax.reload();

                        toastr.success(res.message || 'Ticket raised successfully');
                    } else {
                        toastr.error(res.message || 'Failed to raise ticket');
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        for (let key in errors) {
                            toastr.error(errors[key][0]);
                        }
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                    }
                }
            });
        });
    });
</script>
@endsection