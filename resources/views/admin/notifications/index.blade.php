@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Notifications"
@endphp

@section('title', 'Notifications')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">Notifications</h4>
        <button class="btn btn-primary" id="markAllReadPageBtn">Mark all as read</button>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($notifications->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($notifications as $n)
                        <div class="list-group-item list-group-item-action d-flex align-items-start py-3 {{ $n->is_read ? '' : 'bg-light' }}">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-{{ $n->type == 'wallet' ? 'primary' : ($n->type == 'order' ? 'success' : ($n->type == 'ticket' ? 'warning' : 'info')) }}">
                                    <i class="bx {{ $n->type == 'wallet' ? 'bx-wallet' : ($n->type == 'order' ? 'bx-package' : ($n->type == 'ticket' ? 'bx-support' : 'bx-bell')) }} fs-4"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-bold">{{ $n->title }}</h6>
                                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-2 text-muted">{{ $n->message }}</p>
                                @if($n->link)
                                    <a href="{{ $n->link }}" class="btn btn-sm btn-outline-primary py-0">View Details</a>
                                @endif
                            </div>
                            @if(!$n->is_read)
                                <button class="btn btn-icon btn-sm text-primary ms-2" onclick="markPageAsRead({{ $n->id }})" title="Mark as read">
                                    <i class="bx bx-check-circle"></i>
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="p-3">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-bell-off fs-1 mb-3 d-block text-muted"></i>
                    <h5 class="text-muted">No notifications found</h5>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function markPageAsRead(id) {
    fetch(`{{ url('admin/notifications') }}/${id}/mark-as-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(() => location.reload());
}

document.getElementById('markAllReadPageBtn')?.addEventListener('click', function() {
    fetch("{{ route('admin.notifications.markAllAsRead') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(() => location.reload());
});
</script>
@endsection
