@extends('layouts/contentNavbarLayout')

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
    .order-info-card, .tracking-history-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07);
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
    .timeline {
      margin-top: 10px;
      border-left: 3px solid #e0e6ed;
      padding-left: 32px;
      position: relative;
    }
    .timeline-event {
      display: flex;
      align-items: flex-start;
      margin-bottom: 38px;
      position: relative;
      min-height: 48px;
    }
    .timeline-icon {
      position: absolute;
      left: -49px;
      top: 0;
      background: #2196f3;
      color: #fff;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      box-shadow: 0 2px 6px rgba(33,150,243,0.12);
    }
    .timeline-content {
      flex: 1;
      min-width: 0;
    }
    .event-title {
      font-weight: 600;
      font-size: 16px;
      color: #222;
      margin-bottom: 2px;
    }
    .event-location {
      color: #2196f3;
      font-size: 14px;
      margin-bottom: 2px;
    }
    .event-desc {
      color: #666;
      font-size: 14px;
      margin-bottom: 2px;
    }
    .event-time {
      min-width: 140px;
      text-align: right;
      color: #888;
      font-size: 13px;
      margin-left: 16px;
      white-space: nowrap;
    }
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
                    <div class="col-lg-6">
                        <!-- <h1 class="mb-3">Contact Us</h1> -->                        
                        <form id="idForm" action="" method="POST">
                        @csrf
                            <div class="row g-3"> 
                                <div class="col-md-6">
                                    <label for="your-name" class="form-label">{{ __('Awb Number') }}</label>
                                    <input type="text" class="form-control" id="awb_number" name="awb_number" placeholder="Enter awb_number" value="{{ isset($_GET['awbno'])?$_GET['awbno']:''}}" required>
                                    @if($errors->has('awb_number'))
                                        <div class="error">{{ $errors->first('awb_number') }}</div>
                                    @endif
                                </div>                               
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-dark w-100 fw-bold btn-disable" >Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>                
            {{-- <div class="container my-5 tracking-data-append">
            </div> --}}
            <div class="main-container tracking-data-append">
                <!-- Order Information Card -->
                {{-- <div class="order-info-card">
                  <h3>Order Information</h3>
                  <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>19110008105</b></div>
                  <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Global Network FRANCHISE B2C</b></div>
                  <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>152101690101759</b></div>
                  <div class="info-row"><span><i class="fa fa-calendar"></i> Promise Delivery Date:</span> <b>19-04-2025</b></div>
                  <div class="shipping-solution">
                    Shipping solution by
                    <img src="https://www.xpressbees.com/images/logo.png" alt="XPRESSBEES">
                  </div>
                </div> --}}
                <!-- Tracking History Card -->
                {{-- <div class="tracking-history-card"> --}}
                  {{-- <h3>Tracking History</h3>
                  <div class="timeline">
                    <!-- Timeline Event 1 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : RTO Delivered</div>
                        <div class="event-location">RTO/UDN, Surat, GUJARAT</div>
                        <div class="event-desc">RTO Delivered</div>
                      </div>
                      <div class="event-time">Apr 26, 2025 14:03</div>
                    </div>
                    <!-- Timeline Event 2 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Return to Origin Out for Delivery</div>
                        <div class="event-location">RTO/UDN, Udhna GJ, GUJARAT</div>
                        <div class="event-desc">Out for Delivery</div>
                      </div>
                      <div class="event-time">Apr 26, 2025 10:57</div>
                    </div>
                    <!-- Timeline Event 3 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Reached at Origin</div>
                        <div class="event-location">RTO/UDN, Udhna GJ, GUJARAT</div>
                        <div class="event-desc">BagOut</div>
                      </div>
                      <div class="event-time">Apr 24, 2025 01:33</div>
                    </div>
                    <!-- Timeline Event 4 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Return to Origin InTransit</div>
                        <div class="event-location">RTO/UDN, Udhna GJ, GUJARAT</div>
                        <div class="event-desc">BagInScan</div>
                      </div>
                      <div class="event-time">Apr 24, 2025 00:33</div>
                    </div>
                    <!-- Timeline Event 5 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Return to Origin InTransit</div>
                        <div class="event-location">SURAT/LH1, Surat, GUJARAT</div>
                        <div class="event-desc">BagOutScan</div>
                      </div>
                      <div class="event-time">Apr 23, 2025 23:26</div>
                    </div>
                    <!-- Timeline Event 6 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Return to Origin InTransit</div>
                        <div class="event-location">SURAT/LH1, Surat, GUJARAT</div>
                        <div class="event-desc">BagInScan</div>
                      </div>
                      <div class="event-time">Apr 23, 2025 16:10</div>
                    </div>
                    <!-- Timeline Event 7 -->
                    <div class="timeline-event">
                      <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                      <div class="timeline-content">
                        <div class="event-title">Activity : Return to Origin InTransit</div>
                        <div class="event-location">DEL/PTD, Delhi NCR, DELHI</div>
                        <div class="event-desc">BagOutScan</div>
                      </div>
                      <div class="event-time">Apr 22, 2025 06:51</div>
                    </div>
                    <!-- Add more events as needed -->
                  </div> --}}
                {{-- </div> --}}
            </div>
            <!-- end form -->
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
// order create
$("#idForm").submit(function(e) {

e.preventDefault(); // avoid to execute the actual submit of the form.
$('.btn-disable').prop('disabled', true);
var form = $(this);

$.ajax({
    type: "POST",
    url: "{{ route('admin.track_order_ajax_new') }}",
    data: form.serialize(),
    success: function(result)
    {
        $('.btn-disable').prop('disabled', false);
        if (result.message) {
            var messageElement = $('<div class="alert alert-info mt-2">' + result.message + '</div>');
                $('#awb_number').after(messageElement);
                setTimeout(function() {
                messageElement.remove();
            }, 2000);
        }
        $('.tracking-data-append').empty();
        $('.tracking-data-append').append(result.data.trackingDetail);
    //   location.reload();
    },
    error: function(result) 
    {
      $('.btn-disable').prop('disabled', false);
      alert(result.message);
    }
});
});

$(document).ready(function(){
    var awbNo = $('#awb_number').val();

    if(awbNo !="")
    {
        $('#idForm').submit();
        var form = new FormData(form);
        $.ajax({
            type: "POST",
            url: "{{ route('admin.track_order_ajax_new') }}",
            data: form,
            success: function(result)
            {
            $('.btn-disable').prop('disabled', false);
            alert(result.message);
            $('.tracking-data-append').empty();
            $('.tracking-data-append').append(result.data.trackingDetail);
            //   location.reload();
            },
            error: function(result) 
            {
            $('.btn-disable').prop('disabled', false);
            alert(result.message);
            }
        });
    }
});
</script>
@endsection