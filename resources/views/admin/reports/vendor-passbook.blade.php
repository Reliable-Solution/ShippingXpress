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
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="datatables-basic admin-table table table-bordered border-top" style="width: 100%;">
                        <thead class="table-header">
                            <tr>
                                <th>{{__('Sr No')}}</th>
                                <th>{{__('Date')}}</th>
                                <th>{{__('Billing Details')}}</th>
                                <th>{{__('Description')}}</th>
                                <th>{{__('Credit')}}</th>
                                <th>{{__('Debit')}}</th>
                                <th>{{__('Balance')}}</th>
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
    
    var table = $('.datatables-basic').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.reports.passbook.vendor', $vendor->id) }}",
            type: 'GET',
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
                searchable: false            
            },
            { 
                data: 'billing_details',    
                name: 'billing_details',    
                orderable: false,           
                searchable: false           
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
                searchable: false           
            },
            { 
                data: 'debit_formatted',    
                name: 'debit_formatted',    
                orderable: false,           
                searchable: false           
            },
            { 
                data: 'balance_formatted',  
                name: 'balance_formatted',  
                orderable: false,           
                searchable: false           
            }
        ],
        order: [[1, 'desc']],
        displayLength: 25,
        lengthMenu: [25, 50, 100, 500, 1000],
        dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        deferRender: true,
        scrollX: true,
        responsive: false,
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><span class="sr-only">Loading...</span>'
        }
    });
});
</script>
@endsection