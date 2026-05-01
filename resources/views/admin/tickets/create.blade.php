@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Ticket';
@endphp

@section('title', 'Create Ticket')

@section('content')
<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Create New Ticket</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.tickets.store') }}" method="POST">
          @csrf

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="awb_number" class="form-label">AWB Number *</label>
                <input type="text" name="awb_number" id="awb_number" class="form-control form-control-lg"
                       value="{{ old('awb_number') }}" placeholder="Enter AWB Number" required>
                @error('awb_number')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            @if(auth()->user()->type == 0 || auth()->user()->type == 2)
            <div class="col-md-6">
              <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-control form-control-lg" required>
                  <option value="">Select Status</option>
                  <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>Open</option>
                  <option value="resolved" {{ old('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                  <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            @endif
          </div>

          <div class="row mb-4">
            @if(auth()->user()->type == 1)
            <div class="col-md-6">
              <div class="mb-3">
                <label for="user_name" class="form-label">Client Name</label>
                <input type="text" id="user_name" class="form-control form-control-lg"
                       value="{{ auth()->user()->name }}" readonly>
              </div>
            </div>
            {{-- <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Contact Name *</label>
                <input type="text" name="contact_name" id="contact_name" class="form-control form-control-lg"
                       value="{{ old('contact_name', auth()->user()->mobile_no) }}" placeholder="Enter contact name" required>
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div> --}}
            @else
            {{-- <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Contact Name *</label>
                <input type="text" name="contact_name" id="contact_name" class="form-control form-control-lg"
                       value="{{ old('contact_name') }}" placeholder="Enter contact name" required>
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div> --}}
            @endif
            <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_phone" class="form-label">Contact Phone *</label>
                <input type="text" name="contact_phone" id="contact_phone" class="form-control form-control-lg"
                       value="{{ old('contact_phone', auth()->user()->type == 1 ? auth()->user()->mobile_no : '') }}" placeholder="Enter contact phone" required>
                @error('contact_phone')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-12">
              <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4"
                          placeholder="Enter ticket description">{{ old('description') }}</textarea>
                @error('description')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
          
          <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bx bx-plus me-1"></i> Create Ticket
            </button>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary btn-lg">
              <i class="bx bx-arrow-back me-1"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
