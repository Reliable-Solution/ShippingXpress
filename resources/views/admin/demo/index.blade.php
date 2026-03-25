@extends('layouts/contentNavbarLayout')

@section('title', 'Demo Videos Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Demo Videos</h5>
        <a href="{{ route('admin.demo-videos.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Add New Video
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success mx-3">
        {{ session('success') }}
    </div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>SR NO</th>
                    <th>Title</th>
                    <th>Video</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($videos as $index => $video)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $video->title }}</td>
                    <td>
                        <a href="{{ asset($video->video_url) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bx bx-play-circle me-1"></i> View Video
                        </a>
                    </td>
                    <td>
                        @if($video->status == '1')
                        <span class="badge bg-label-success">Active</span>
                        @else
                        <span class="badge bg-label-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('demo-videos.edit', $video->id) }}">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <form action="{{ route('demo-videos.destroy', $video->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this video?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No demo videos found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
