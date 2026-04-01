@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Client Management';
@endphp


@section('title', 'KYC Management')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .select2-container .select2-selection--single {
    height: 38px !important;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 38px !important;
  }
</style>
@endsection

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">KYC Management</h5>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <!-- Filters -->
    <div class="row mb-3">
      <div class="col-md-3">
        <label class="form-label">Client</label>
        <select class="form-control select2" id="clientFilter">
          <option value="">All Clients</option>
          @foreach($vendors as $vendor)
            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">KYC Status</label>
        <select class="form-control" id="kycStatusFilter">
          <option value="">All Status</option>i
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Date Range</label>
        <input type="text" class="form-control" id="dateRange" />
      </div>
      <div class="col-md-2">
        <label class="form-label">&nbsp;</label>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary w-100" id="applyFilters">Apply</button>
            <button type="button" class="btn btn-outline-secondary w-100" id="clearFilters">Clear</button>
        </div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="datatables-kyc table table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>PAN Verify</th>
            <th>Aadhaar Verify</th>
            <th>GST Verify</th>
            <th>Bank Verify</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- KYC Edit Modal -->
<div class="modal fade" id="kycModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit KYC Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="kycForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="vendor_id" name="vendor_id">
        <div class="modal-body">

          <!-- PAN Card Section -->
          <div class="mb-4">
            <h6 class="mb-3 pb-2 border-bottom"><i class="bx bx-id-card me-2"></i>PAN Card Details</h6>
            <div>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">PAN Card Number</label>
                  <input type="text" class="form-control" name="pancard_no" id="pancard_no" placeholder="Enter PAN Number">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">PAN Card Image</label>
                  <input type="file" class="form-control" name="pancard_img" accept="image/*">
                  <div id="pancard_preview" class="mt-2"></div>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Verification Status</label>
                  <select class="form-control" name="pancard_verify" id="pancard_verify">
                    <option value="0">Not Verified</option>
                    <option value="1">Verified</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Aadhaar Card Section -->
          <div class="mb-4">
            <h6 class="mb-3 pb-2 border-bottom"><i class="bx bx-id-card me-2"></i>Aadhaar Card Details</h6>
            <div>
              <div class="row">
                <div class="col-md-3 mb-3">
                  <label class="form-label">Aadhaar Number</label>
                  <input type="number" class="form-control" name="Aadhar_no" id="Aadhar_no" placeholder="Enter Aadhaar Number">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">Aadhaar Front Image</label>
                  <input type="file" class="form-control" name="Aadhar_front_img" accept="image/*">
                  <div id="Aadhar_front_preview" class="mt-2"></div>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">Aadhaar Back Image</label>
                  <input type="file" class="form-control" name="Aadhar_back_img" accept="image/*">
                  <div id="Aadhar_back_preview" class="mt-2"></div>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">Verification Status</label>
                  <select class="form-control" name="Aadhar_verify" id="Aadhar_verify">
                    <option value="0">Not Verified</option>
                    <option value="1">Verified</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- GST Section -->
          <div class="mb-4">
            <h6 class="mb-3 pb-2 border-bottom"><i class="bx bx-file me-2"></i>GST Details</h6>
            <div>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">GST Number</label>
                  <input type="text" class="form-control" name="gst_no" id="gst_no" placeholder="Enter GST Number">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">GST Certificate Image</label>
                  <input type="file" class="form-control" name="gst_img" accept="image/*">
                  <div id="gst_preview" class="mt-2"></div>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Verification Status</label>
                  <select class="form-control" name="gst_verify" id="gst_verify">
                    <option value="0">Not Verified</option>
                    <option value="1">Verified</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Bank Details Section -->
          <div class="mb-4">
            <h6 class="mb-3 pb-2 border-bottom"><i class="bx bx-file me-2"></i>Bank Details</h6>
            <div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Account Holder Name</label>
                  <input type="text" class="form-control" name="account_holder_name" id="account_holder_name">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Account Number</label>
                  <input type="text" class="form-control" name="account_number" id="account_number">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">IFSC Code</label>
                  <input type="text" class="form-control" name="ifsc_code" id="ifsc_code">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Bank Name</label>
                  <input type="text" class="form-control" name="bank_name" id="bank_name">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Branch Name</label>
                  <input type="text" class="form-control" name="branch_name" id="branch_name">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Account Type</label>
                  <select class="form-control" name="account_type" id="account_type">
                    <option value="">Select Type</option>
                    <option value="Savings">Savings</option>
                    <option value="Current">Current</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Verification Status</label>
                  <select class="form-control" name="bank_verify" id="bank_verify">
                    <option value="0">Not Verified</option>
                    <option value="1">Verified</option>
                  </select>
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label">Bank Passbook/Cancelled Cheque (Max 2 images)</label>
                  <input type="file" class="form-control" name="id_proof[]" multiple accept="image/*">
                  <small class="text-muted">Upload up to 2 images</small>
                  <div id="bank_passbook_preview" class="mt-2"></div>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
$(document).ready(function() {
  // Initialize Select2
  $('.select2').select2({
    width: '100%'
  });

  // Initialize date range picker
  $('#dateRange').daterangepicker({
    autoUpdateInput: false,
    locale: {
      cancelLabel: 'Clear',
      format: 'YYYY-MM-DD'
    }
  });

  $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
  });

  $('#dateRange').on('cancel.daterangepicker', function(ev, picker) {
    $(this).val('');
  });

  var table = $('.datatables-kyc').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('admin.kyc') }}",
      type: 'GET',
      data: function(d) {
        var clientId = $('#clientFilter').val();
        var kycStatus = $('#kycStatusFilter').val();
        var dateRange = $('#dateRange').val();

        if (clientId && clientId !== '') {
          d.client_id = clientId;
        }
        if (kycStatus && kycStatus !== '') {
          d.kyc_status = kycStatus;
        }
        if (dateRange && dateRange !== '') {
          d.date_range = dateRange;
        }
      }
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
      { data: 'name', name: 'name', width: '10%' },
      { data: 'email', name: 'email', width: '10%' },
      { data: 'mobile_no', name: 'mobile_no', width: '10%' },
      {
        data: 'pancard_verify',
        name: 'pancard_verify',
        width: '10%',
        render: function(data) {
          return data == '1' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge1 bg-warning">NOT VERIFIED</span>';
        }
      },
      {
        data: 'Aadhar_verify',
        name: 'Aadhar_verify',
        width: '10%',
        render: function(data) {
          return data == '1' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge1 bg-warning">NOT VERIFIED</span>';
        }
      },
      {
        data: 'gst_verify',
        name: 'gst_verify',
        width: '10%',
        render: function(data) {
          return data == '1' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge1 bg-warning">NOT VERIFIED</span>';
        }
      },
      {
        data: 'bank_verify',
        name: 'bank_verify',
        width: '10%',
        render: function(data) {
          return data == '1' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge1 bg-warning">NOT VERIFIED</span>';
        }
      },
      { data: 'action', name: 'action', orderable: false, searchable: false, width: '15%' }
    ],
    responsive: false,
    scrollX: true,
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000]
  });

  // Apply filters
  $('#applyFilters').on('click', function() {
    table.ajax.reload();
  });

  // Clear filters
  $('#clearFilters').on('click', function() {
    $('#clientFilter').val('').trigger('change');
    $('#kycStatusFilter').val('');
    $('#dateRange').val('');
    table.ajax.reload();
  });

  // Edit KYC
  $(document).on('click', '.edit-kyc', function() {
    var id = $(this).data('id');
    $('#vendor_id').val(id);

    $.ajax({
      url: "{{ route('admin.kyc.details', ':id') }}".replace(':id', id),
      type: 'GET',
      success: function(response) {
        if(response.success) {
          var data = response.data;

          // Populate PAN Card
          $('#pancard_no').val(data.pancard_no);
          $('#pancard_verify').val(data.pancard_verify || '0');
          if(data.pancard_img) {
            $('#pancard_preview').html('<img src="{{ asset("") }}' + data.pancard_img + '" class="img-thumbnail" style="max-width: 200px;">');
          }

          // Populate Aadhaar
          $('#Aadhar_no').val(data.Aadhar_no);
          $('#Aadhar_verify').val(data.Aadhar_verify || '0');
          if(data.Aadhar_front_img) {
            $('#Aadhar_front_preview').html('<img src="{{ asset("") }}' + data.Aadhar_front_img + '" class="img-thumbnail" style="max-width: 150px;">');
          }
          if(data.Aadhar_back_img) {
            $('#Aadhar_back_preview').html('<img src="{{ asset("") }}' + data.Aadhar_back_img + '" class="img-thumbnail" style="max-width: 150px;">');
          }

          // Populate GST
          $('#gst_no').val(data.gst_no);
          $('#gst_verify').val(data.gst_verify || '0');
          if(data.gst_img) {
            $('#gst_preview').html('<img src="{{ asset("") }}' + data.gst_img + '" class="img-thumbnail" style="max-width: 200px;">');
          }

          // Populate Bank Details
          $('#account_holder_name').val(data.account_holder_name);
          $('#account_number').val(data.account_number);
          $('#ifsc_code').val(data.ifsc_code);
          $('#bank_name').val(data.bank_name);
          $('#branch_name').val(data.branch_name);
          $('#account_type').val(data.account_type);
          $('#bank_verify').val(data.bank_verify || '0');

          if(data.id_proof_images && data.id_proof_images.length > 0) {
            var html = '';
            data.id_proof_images.forEach(function(img) {
              html += '<img src="{{ asset("") }}' + img + '" class="img-thumbnail me-2" style="max-width: 150px;">';
            });
            $('#bank_passbook_preview').html(html);
          }
        }
        $('#kycModal').modal('show');
      },
      error: function() {
        alert('Error loading KYC details');
      }
    });
  });

  // Submit KYC Form
  $('#kycForm').on('submit', function(e) {
    e.preventDefault();
    var id = $('#vendor_id').val();
    var formData = new FormData(this);

    $.ajax({
      url: "{{ route('admin.kyc.update', ':id') }}".replace(':id', id),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        if(response.success) {
          $('#kycModal').modal('hide');
          table.ajax.reload();
          alert(response.message);
        }
      },
      error: function(xhr) {
        alert('Error updating KYC');
      }
    });
  });
});
</script>
@endsection
