@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Vendor Payment Requests";
@endphp


@section('title', 'Vendor Payment Requests')

@section('content')
<div class="mb-4">
    <h4 class="mb-3">Vendor Payment Requests</h4>
    <div class="d-flex align-items-center mb-3 gap-2">
        <span class="badge bg-warning">Pending: {{ $pendingCount }}</span>
        <span class="badge bg-success">Approved: {{ $doneCount }}</span>
        <span class="badge bg-danger">Rejected: {{ $rejectedCount }}</span>
        <a href="{{ route('admin.vendorPaymentRequests.list') }}" class="btn btn-sm btn-secondary">All</a>
        <a href="{{ route('admin.vendorPaymentRequests.list', ['status' => 'pending']) }}" class="btn btn-sm btn-warning">Pending</a>
        <a href="{{ route('admin.vendorPaymentRequests.list', ['status' => 'approved']) }}" class="btn btn-sm btn-success">Approved</a>
        <a href="{{ route('admin.vendorPaymentRequests.list', ['status' => 'rejected']) }}" class="btn btn-sm btn-danger">Rejected</a>
    </div>
</div>

<div class="row">
    @forelse($requests as $req)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold">
                        {{ $req->vendor->name ?? '-' }}<br>
                        <small class="text-muted">{{ $req->vendor->mobile_no ?? '-' }}</small>
                    </span>
                    <span class="badge
                        @if($req->status == 'pending') bg-warning
                        @elseif($req->status == 'approved') bg-success
                        @else bg-danger @endif">
                        {{ ucfirst($req->status) }}
                    </span>
                </div>
                <h5 class="mb-2 text-primary">₹{{ number_format($req->amount, 2) }}</h5>
                <div class="mb-2">
                    <strong>Remarks:</strong> {{ $req->remarks ?? '-' }}
                </div>
                <div class="mb-2">
                    <strong>Date:</strong> {{ $req->created_at->format('d M Y') }}
                </div>
                <div class="mb-2">
                    <strong>Proof:</strong>
                    @if($req->proof_image)
                        <a href="{{ asset('storage/' . $req->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-info">View</a>
                    @else
                        <span class="text-muted">Not uploaded</span>
                    @endif
                </div>
                @if($req->status == 'pending')
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}">
                    Approve/Reject
                </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal for Approve/Reject -->
    <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-labelledby="approveModalLabel{{ $req->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.vendorPaymentRequests.approve', $req->id) }}" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel{{ $req->id }}">Approve/Reject Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Action</label>
                    <select name="status" class="form-select" required>
                        <option value="approved">Approve</option>
                        <option value="rejected">Reject</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" placeholder="Amount" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Transaction No</label>
                    <input type="text" name="transaction_no" class="form-control" placeholder="Transaction No">
                </div>
                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <input type="text" name="remarks" class="form-control" placeholder="Remarks">
                </div>
                <div class="mb-3">
                    <label class="form-label">Upload Proof (optional)</label>
                    <input type="file" name="proof_image" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Submit</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
      </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">No payment requests found.</div>
    </div>
    @endforelse
</div>
@push('scripts')
<script>
$(function() {
    $(document).on('submit', '.modal-content', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $modal = $form.closest('.modal');
        var $submitBtn = $form.find('button[type="submit"]');

        $('.loader-main').show();
        $submitBtn.prop('disabled', true);

        var formData = new FormData(this);

        $.ajax({
            url: $form.attr('action'),
            type: $form.attr('method'), // safer
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                $('.loader-main').hide();
                $submitBtn.prop('disabled', false);

                // Close modal (Bootstrap 5 way)
                var modalInstance = bootstrap.Modal.getInstance($modal[0]);
                modalInstance.hide();

                // Reset form for next use
                $form[0].reset();

                // Reload or update UI
                location.reload();
            },
            error: function(xhr) {
                $('.loader-main').hide();
                $submitBtn.prop('disabled', false);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            toastr.error(value[0]);
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Validation error');
                    }
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Error! Please try again.');
                }
            }
        });
    });
});
</script>
@endpush
@endsection
