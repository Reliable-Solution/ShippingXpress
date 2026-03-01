@extends('layouts/contentNavbarLayout')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@php
$moduleName = "Vendor Payment Requests";
@endphp

@section('title', 'Vendor Payment Requests')

@section('content')
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="text-white mb-0">My Total Due Amount: ₹{{ number_format($totalDue, 2) }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.vendorPaymentRequests.store') }}">
            @csrf
            <div class="mb-3 mt-3">
                <label for="amount" class="form-label">Request Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" max="{{ $totalDue }}" min="1" required>
            </div>
            <button type="submit" class="btn btn-success">Submit Payment Request</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">My Requests</div>
    <div class="card-body">
        <table id="requestsTable" class="admin-table table table-bordered table-striped">
            <thead class="table-header">
                <tr>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Pay Amount</th>
                    <th>Transaction No</th>
                    <th>Remarks</th>
                    <th>Date</th>
                    <th>Proof</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function() {
    $('#requestsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.vendorPaymentRequests.vendorAjax") }}',
        columns: [
            { data: 'amount', name: 'amount' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'pay_amount', name: 'pay_amount' },
            { data: 'transaction_no', name: 'transaction_no' },
            { data: 'remarks', name: 'remarks' },
            { data: 'created_at', name: 'created_at' },
            { data: 'proof', name: 'proof', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
