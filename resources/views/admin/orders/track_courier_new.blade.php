@extends('layouts/contentNavbarLayout')

@php
$moduleName= "Track Courier";
@endphp

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<!-- <link rel="stylesheet" href="{{ asset('assets/vendor/css/timeline.css') }}" /> -->
<style>
  body {
    background: #f5f8fd;
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    padding: 0;
  }

  .main-container {
    display: flex;
    gap: 32px;
    padding: 40px 24px;
    max-width: 1400px;
    margin: auto;
  }

  .order-info-card,
  .tracking-history-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
    padding: 28px 24px;
  }

  .order-info-card {
    width: 370px;
    min-width: 300px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    height: fit-content;
  }

  .order-info-card h3 {
    margin-top: 0;
    margin-bottom: 18px;
    font-size: 20px;
    color: #222;
    font-weight: 600;
  }

  .info-row {
    font-size: 16px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .info-row span {
    color: #444;
    min-width: 140px;
    display: inline-block;
  }

  .info-row b {
    color: #222;
    background: #ffe6c1;
    padding: 2px 6px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 15px;
  }

  .shipping-solution {
    margin-top: 32px;
    padding: 12px 0 0 0;
    border-top: 1px solid #f0f0f0;
    text-align: left;
  }

  .shipping-solution img {
    height: 28px;
    vertical-align: middle;
  }

  .tracking-history-card {
    flex: 1;
    min-width: 350px;
    padding-bottom: 40px;
  }

  .tracking-history-card h3 {
    margin-top: 0;
    font-size: 20px;
    color: #222;
    font-weight: 600;
    margin-bottom: 18px;
  }

  /* Removed redundant timeline styles to avoid conflicts with component styles */

  @media (max-width: 900px) {
    .main-container {
      flex-direction: column;
      gap: 24px;
      padding: 16px;
    }

    .order-info-card {
      width: 100%;
      min-width: 0;
    }

    .tracking-history-card {
      min-width: 0;
    }
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
        <div class="head-label text-center">
          <h5 class="card-title mb-0">{{ __('Track Courier') }}</h5>
        </div>
      </div>

      <div class="card-datatable table-responsive">
        <!-- add form -->
        @if (Session::has('success'))
        <div class="alert alert-success">
          <ul>
            <li>{{ Session::get('success') }}</li>
          </ul>
        </div>
        @endif
        @if (Session::has('error'))
        <div class="alert alert-danger">
          <ul>
            <li>{{ Session::get('error') }}</li>
          </ul>
        </div>
        @endif
        <div class="container my-5">
          <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
              <form id="idForm" action="" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-12">
                    <label for="awb_number" class="form-label fw-bold text-uppercase small text-muted mb-2">{{ __('AWB Number') }}</label>
                    <input type="text" class="form-control text-center py-2 fs-5 border-2 shadow-sm" id="awb_number" name="awb_number" placeholder="Enter AWB Number" value="{{ isset($_GET['awbno'])?$_GET['awbno']:''}}" required>
                    @if($errors->has('awb_number'))
                    <div class="error text-danger small mt-1">{{ $errors->first('awb_number') }}</div>
                    @endif
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-dark w-100 py-2 fw-bold btn-disable fs-6 shadow">Submit</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="main-container tracking-data-append">
        </div>
        <!-- end form -->
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  // order tracking
  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);

    $.ajax({
      type: "POST",
      url: "{{ route('admin.track_order_ajax') }}",
      data: form.serialize(),
      success: function(result) {
        $('.btn-disable').prop('disabled', false);
        if (result.status === false && result.message) {
          var messageElement = $('<div class="alert alert-danger mt-2">' + result.message + '</div>');
          $('#awb_number').after(messageElement);
          setTimeout(function() {
            messageElement.remove();
          }, 3000);
        }
        $('.tracking-data-append').empty();
        if(result.status){
            $('.tracking-data-append').append(result.data.trackingDetail);
        }
      },
      error: function(xhr) {
        $('.btn-disable').prop('disabled', false);
        toastr.error(xhr.responseJSON?.message || 'An error occurred while tracking the order.');
      }
    });
  });

  $(document).ready(function() {
    var awbNo = $('#awb_number').val();
    if (awbNo != "") {
      $('#idForm').submit();
    }
  });
</script>
@endsection
