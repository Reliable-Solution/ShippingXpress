@extends('layouts/contentNavbarLayout')

@php
$moduleName = "KYC Details";
@endphp

@section('title', 'My KYC Details')

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">My KYC Details</h5>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <form id="vendorKycForm" enctype="multipart/form-data">
      @csrf
      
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
              <input type="text" class="form-control" id="pancard_verify_display" readonly>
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
              <input type="text" class="form-control" id="Aadhar_verify_display" readonly>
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
              <input type="text" class="form-control" id="gst_verify_display" readonly>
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
              <input type="text" class="form-control" id="bank_verify_display" readonly>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Bank Passbook</label>
              <input type="file" class="form-control" name="id_proof[]" multiple accept="image/*">
              <div id="bank_passbook_preview" class="mt-2"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-primary">Update KYC Details</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Load KYC data on page load
  loadKycData();

  function loadKycData() {
    $.ajax({
      url: "{{ route('admin.vendor.kyc.details') }}",
      type: 'GET',
      success: function(response) {
        if(response.success) {
          var data = response.data;

          // Populate PAN Card
          $('#pancard_no').val(data.pancard_no);
          $('#pancard_verify_display').val(data.pancard_verify == '1' ? 'Verified' : 'Not Verified')
            .removeClass('text-success text-danger')
            .addClass(data.pancard_verify == '1' ? 'text-success' : 'text-danger');
          if(data.pancard_img) {
            $('#pancard_preview').html('<img src="{{ asset("") }}' + data.pancard_img + '" class="img-thumbnail" style="max-width: 200px;">');
          }

          // Populate Aadhaar
          $('#Aadhar_no').val(data.Aadhar_no);
          $('#Aadhar_verify_display').val(data.Aadhar_verify == '1' ? 'Verified' : 'Not Verified')
            .removeClass('text-success text-danger')
            .addClass(data.Aadhar_verify == '1' ? 'text-success' : 'text-danger');
          if(data.Aadhar_front_img) {
            $('#Aadhar_front_preview').html('<img src="{{ asset("") }}' + data.Aadhar_front_img + '" class="img-thumbnail" style="max-width: 150px;">');
          }
          if(data.Aadhar_back_img) {
            $('#Aadhar_back_preview').html('<img src="{{ asset("") }}' + data.Aadhar_back_img + '" class="img-thumbnail" style="max-width: 150px;">');
          }

          // Populate GST
          $('#gst_no').val(data.gst_no);
          $('#gst_verify_display').val(data.gst_verify == '1' ? 'Verified' : 'Not Verified')
            .removeClass('text-success text-danger')
            .addClass(data.gst_verify == '1' ? 'text-success' : 'text-danger');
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
          $('#bank_verify_display').val(data.bank_verify == '1' ? 'Verified' : 'Not Verified')
            .removeClass('text-success text-danger')
            .addClass(data.bank_verify == '1' ? 'text-success' : 'text-danger');

          if(data.id_proof_images && data.id_proof_images.length > 0) {
            var html = '';
            data.id_proof_images.forEach(function(img) {
              html += '<img src="{{ asset("") }}' + img + '" class="img-thumbnail me-2" style="max-width: 150px;">';
            });
            $('#bank_passbook_preview').html(html);
          }
        }
      }
    });
  }

  // Submit KYC Form
  $('#vendorKycForm').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
      url: "{{ route('admin.vendor.kyc.update') }}",
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        if(response.success) {
          toastr.success(response.message || 'KYC updated successfully');
          loadKycData();
        } else {
          toastr.error(response.message || 'Failed to update KYC');
        }
      },
      error: function(xhr) {
        toastr.error(xhr.responseJSON?.message || 'Error updating KYC');
      }
    });
  });
});
</script>
@endsection
