@extends('layouts/contentNavbarLayout')

@php
$moduleName = " Edit Roles"
@endphp

@section('title', 'Edit Role')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Edit Role</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required>
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <h6 class="mb-3">Module Permissions</h6>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="table-light">
                  <tr>
                    <th style="width: 30%;">Module</th>
                    <th class="text-center" style="width: 14%;"><input type="checkbox" id="check_all_all"> All</th>
                    <th class="text-center" style="width: 14%;"><input type="checkbox" id="check_all_view"> View</th>
                    <th class="text-center" style="width: 14%;"><input type="checkbox" id="check_all_create"> Create</th>
                    <th class="text-center" style="width: 14%;"><input type="checkbox" id="check_all_edit"> Edit</th>
                    <th class="text-center" style="width: 14%;"><input type="checkbox" id="check_all_delete"> Delete</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($modules as $key => $module)
                  @php
                  $permissions = $role->permissions[$key] ?? [];
                  $hasAll = isset($permissions['all']) && $permissions['all'];
                  $hasView = isset($permissions['view']) && $permissions['view'];
                  $hasCreate = isset($permissions['create']) && $permissions['create'];
                  $hasEdit = isset($permissions['edit']) && $permissions['edit'];
                  $hasDelete = isset($permissions['delete']) && $permissions['delete'];
                  @endphp
                  <tr>
                    <td>{{ $module }}</td>
                    <td class="text-center">
                      <input type="checkbox" class="form-check-input module-all" data-module="{{ $key }}" name="permissions[{{ $key }}][all]" value="1" {{ $hasAll ? 'checked' : '' }}>
                    </td>
                    <td class="text-center">
                      <input type="checkbox" class="form-check-input permission-checkbox permission-view" data-module="{{ $key }}" name="permissions[{{ $key }}][view]" value="1" {{ $hasView ? 'checked' : '' }}>
                    </td>
                    <td class="text-center">
                      <input type="checkbox" class="form-check-input permission-checkbox permission-create" data-module="{{ $key }}" name="permissions[{{ $key }}][create]" value="1" {{ $hasCreate ? 'checked' : '' }}>
                    </td>
                    <td class="text-center">
                      <input type="checkbox" class="form-check-input permission-checkbox permission-edit" data-module="{{ $key }}" name="permissions[{{ $key }}][edit]" value="1" {{ $hasEdit ? 'checked' : '' }}>
                    </td>
                    <td class="text-center">
                      <input type="checkbox" class="form-check-input permission-checkbox permission-delete" data-module="{{ $key }}" name="permissions[{{ $key }}][delete]" value="1" {{ $hasDelete ? 'checked' : '' }}>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update Role</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    // Check all for specific permission type
    $('#check_all_all').on('change', function() {
      $('.module-all').prop('checked', $(this).prop('checked'));
      if ($(this).prop('checked')) {
        $('.permission-checkbox').prop('checked', true);
      }
    });

    $('#check_all_view').on('change', function() {
      $('.permission-view').prop('checked', $(this).prop('checked'));
    });

    $('#check_all_create').on('change', function() {
      $('.permission-create').prop('checked', $(this).prop('checked'));
    });

    $('#check_all_edit').on('change', function() {
      $('.permission-edit').prop('checked', $(this).prop('checked'));
    });

    $('#check_all_delete').on('change', function() {
      $('.permission-delete').prop('checked', $(this).prop('checked'));
    });

    // When "All" checkbox is checked for a module, check all permissions for that module
    $('.module-all').on('change', function() {
      var module = $(this).data('module');
      var isChecked = $(this).prop('checked');
      $('input[data-module="' + module + '"].permission-checkbox').prop('checked', isChecked);
    });

    // When any individual permission is unchecked, uncheck the "All" checkbox for that module
    $('.permission-checkbox').on('change', function() {
      var module = $(this).data('module');
      var allChecked = $('input[data-module="' + module + '"].permission-checkbox:checked').length === 4;
      $('input[data-module="' + module + '"].module-all').prop('checked', allChecked);
    });
  });
</script>
@endsection