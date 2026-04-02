@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Edit Staff";
@endphp

@section('title', 'Edit Staff')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Edit Staff</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row">

            <div class="col-md-3 mb-3">
              <label for="company" class="form-label">Company</label>
              <input type="text" class="form-control @error('company') is-invalid @enderror" id="company" name="company" value="{{ old('company', $staff->company) }}">
              @error('company')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $staff->name) }}" required>
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="mobile_no" class="form-label">Mobile No</label>
              <input type="text" class="form-control @error('mobile_no') is-invalid @enderror" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $staff->mobile_no) }}">
              @error('mobile_no')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $staff->email) }}" required>
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label for="password" class="form-label">Password <small class="text-muted">(Leave blank to keep current)</small></label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
              @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="role_id" class="form-label">Role <span class="text-danger">*</span></label>
              <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                <option value="">Select Role</option>
                @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $staff->role_id) == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
              </select>
              @error('role_id')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>


            <div class="col-md-3 mb-3">
              <label for="gender" class="form-label">Gender</label>
              <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                <option value="">Select Gender</option>
                <option value="male" {{ old('gender', $staff->gender) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $staff->gender) == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $staff->gender) == 'other' ? 'selected' : '' }}>Other</option>
              </select>
              @error('gender')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="status_active" value="1" {{ old('status', $staff->status) == '1' ? 'checked' : '' }}>
                  <label class="form-check-label" for="status_active">Active</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0" {{ old('status', $staff->status) == '0' ? 'checked' : '' }}>
                  <label class="form-check-label" for="status_inactive">Inactive</label>
                </div>
              </div>
              @error('status')
              <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $staff->address) }}">
              @error('address')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="city" class="form-label">City</label>
              <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $staff->city) }}">
              @error('city')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="state" class="form-label">State</label>
              <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $staff->state) }}">
              @error('state')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="country" class="form-label">Country</label>
              <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country', $staff->country) }}">
              @error('country')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label for="zip_code" class="form-label">Zip Code</label>
              <input type="text" class="form-control @error('zip_code') is-invalid @enderror" id="zip_code" name="zip_code" value="{{ old('zip_code', $staff->zip_code) }}">
              @error('zip_code')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update Staff</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection