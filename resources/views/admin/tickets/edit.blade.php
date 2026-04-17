@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Ticket';
@endphp

@section('title', 'Edit Ticket')

@section('content')
<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Edit Ticket</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="awb_number" class="form-label">AWB Number *</label>
                <input type="text" name="awb_number" id="awb_number" class="form-control form-control-lg"
                       value="{{ old('awb_number', $ticket->awb_number) }}" required>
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
                  <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Open</option>
                  <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                  {{-- <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option> --}}
                </select>
                @error('status')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            @endif
          </div>

          <div class="row mb-4">
            {{-- @if(auth()->user()->type == 1) --}}
            <div class="col-md-6">
              <div class="mb-3">
                <label for="user_name" class="form-label">User</label>
                <input type="text" id="user_name" class="form-control form-control-lg"
                       value="{{ $ticket->user ? $ticket->user->name : 'N/A' }}" readonly>
              </div>
            </div>
            {{-- <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Contact Name *</label>
                <input type="text" name="contact_name" id="contact_name" class="form-control form-control-lg"
                       value="{{ old('contact_name', $ticket->contact_name) }}" required>
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div> --}}
            {{-- @else --}}
            {{-- <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_name" class="form-label">Contact Name *</label>
                <input type="text" name="contact_name" id="contact_name" class="form-control form-control-lg"
                       value="{{ old('contact_name', $ticket->contact_name) }}" required>
                @error('contact_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div> --}}
            {{-- @endif --}}
            <div class="col-md-6">
              <div class="mb-3">
                <label for="contact_phone" class="form-label">Contact Phone *</label>
                <input type="text" name="contact_phone" id="contact_phone" class="form-control form-control-lg"
                       value="{{ old('contact_phone', $ticket->contact_phone) }}" required>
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
                          placeholder="Enter ticket description">{{ old('description', $ticket->description) }}</textarea>
                @error('description')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-12">
              <div class="mb-3">
                <label for="description1" class="form-label">Admin Response</label>
                <textarea name="description1" id="description1" class="form-control" rows="4"
                          placeholder="Enter admin response" {{ auth()->user()->type == 1 ? 'readonly' : '' }}>{{ old('description1', $ticket->description1) }}</textarea>
                @error('description1')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="bx bx-save"></i> Update Ticket
            </button>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary btn-lg">
              <i class="bx bx-arrow-back"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
