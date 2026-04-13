@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Client Passbook';
@endphp

@section('title', 'Vendor Passbook')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $vendor->name }} - Passbook</h5>
                <a href="{{ route('admin.reports.passbook') }}" class="btn btn-secondary btn-sm">
                    <i class="bx bx-arrow-back"></i> Back to Vendors
                </a>
            </div>
            
            <div class="card-datatable">
                    <!-- Hidden inputs for date filter -->
                    <input type="hidden" id="from_date">
                    <input type="hidden" id="to_date">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th>{{__('Sr No')}}</th>
                                <th>
                                    {{__('Date')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="date" data-date-field="created_at" data-column="1" data-title="Transaction Date"></i>
                                </th>
                                <th>
                                    {{__('Billing Details')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="2" data-title="Billing Info"></i>
                                </th>
                                <th>
                                    {{__('Description')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="3" data-title="Description"></i>
                                </th>
                                <th>
                                    {{__('Credit')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="4" data-title="Credit"></i>
                                </th>
                                <th>
                                    {{__('Debit')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="5" data-title="Debit"></i>
                                </th>
                                <th>
                                    {{__('Balance')}}
                                    <i class="bx bx-filter-alt filter-icon ms-1" data-filter="text" data-column="6" data-title="Balance"></i>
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
<script>
$(function() {
    'use strict';
    
    var table = $('.datatables-basic').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.reports.passbook.vendor', $vendor->id) }}",
            type: 'GET',
            data: function(d) {
                d.from_date = $('#from_date').val();
                d.to_date = $('#to_date').val();
            },
            error: function (xhr, error, code) {
                console.log('Response:', xhr.responseText);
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
                data: 'created_at',         
                name: 'created_at',         
                orderable: true,            
                searchable: true            
            },
            { 
                data: 'billing_details',    
                name: 'billing_details',    
                orderable: false,           
                searchable: true           
            },
            { 
                data: 'description',        
                name: 'description',        
                orderable: false,            
                searchable: true            
            },
            { 
                data: 'credit_formatted',   
                name: 'credit_formatted',   
                orderable: false,           
                searchable: true           
            },
            { 
                data: 'debit_formatted',    
                name: 'debit_formatted',    
                orderable: false,           
                searchable: true           
            },
            { 
                data: 'balance_formatted',  
                name: 'balance_formatted',  
                orderable: false,           
                searchable: true           
            }
        ],
        order: [],
        ordering: false,
        displayLength: 25,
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
});
</script>
@endsection