@extends('layouts.front_end')

@section('title', config('app.name'))

@push('styles')
<style>
    /* Shiprocket-style Track Form Card */
    .track-form-card {
      background: #fff;
      border-radius: 28px;
      box-shadow: 0 8px 32px rgba(80, 80, 160, 0.10);
      padding: 36px 32px 28px 32px;
      margin-top: 24px;
      margin-bottom: 24px;
      max-width: 440px;
      margin-left: auto;
      margin-right: auto;
      border: none;
    }
    .track-form-card .trackby-label {
      font-weight: 700;
      font-size: 1.15rem;
      color: #222;
      margin-bottom: 12px;
      display: block;
    }
    .track-form-card .trackby-options {
      display: flex;
      gap: 18px;
      align-items: center;
      margin-bottom: 18px;
    }
    .track-form-card .form-check-label {
      font-weight: 500;
      color: #444;
      margin-left: 4px;
      font-size: 1rem;
    }
    .track-form-card .form-check-input:checked {
      background-color: #7c4dff;
      border-color: #7c4dff;
    }
    .track-form-card .form-control {
      border-radius: 8px;
      font-size: 1.08rem;
      padding: 0.7rem 1rem;
      border: 1.5px solid #e0e0e0;
      background: #fafbfc;
      margin-bottom: 0.5rem;
    }
    .track-form-card .form-control:focus {
      border-color: #7c4dff;
      box-shadow: 0 0 0 0.15rem rgba(124,77,255,.10);
      background: #fff;
    }
    .track-form-card .error {
      color: #d32f2f;
      font-size: 0.98rem;
      margin-bottom: 0.5rem;
      margin-top: -0.2rem;
    }
    .track-form-card .btn-track {
      background: #7c4dff;
      border: none;
      color: #fff;
      font-weight: 600;
      font-size: 1.15rem;
      border-radius: 8px;
      padding: 0.7rem 0;
      width: 100%;
      margin-top: 0.2rem;
      margin-bottom: 1.2rem;
      transition: background 0.2s;
    }
    .track-form-card .btn-track:hover {
      background: #5f36d6;
      color: #fff;
    }
    .track-form-card .divider {
      border: none;
      border-top: 1.5px solid #ececec;
      margin: 1.5rem 0 1.2rem 0;
    }
    .track-form-card .bottomContentWrapper h3 {
      font-size: 1.13rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 0.3rem;
    }
    .track-form-card .bottomContentWrapper p {
      color: #666;
      font-size: 1rem;
      margin-bottom: 0;
    }
    @media (max-width: 600px) {
      .track-form-card {
        padding: 18px 6vw 18px 6vw;
        max-width: 98vw;
      }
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
      z-index: 99;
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

    @media (max-width: 768px) {
      .timeline-event {
        display: block;
      }

      .event-time {
        text-align: start !important;
        margin-left: 0 !important;
      }
    }

    @media(max-width:360px) {
      .order-info-card {
        padding: 10px;
      }

      .info-row {
        font-size: 14px;
      }

      .info-row b {
        font-size: 13px;
      }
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
      box-shadow: 0 2px 6px rgba(33, 150, 243, 0.12);
    }

    .timeline-content {
      flex: 1;
      min-width: 0;
    }

    .timeline::before {
        background-color: white !important;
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

    .custom-message {
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .custom-message.success {
        background-color: #e6f9ec;
        color: #2e7d32;
        border-left: 5px solid #2e7d32;
    }

    .custom-message .icon {
        margin-right: 10px;
        font-size: 18px;
    }

    .custom-message.error {
        background-color: #fdecea;
        color: #d32f2f;
        border-left: 5px solid #d32f2f;
    }

    @media (max-width: 768px) {
        .contactFormSection {
            padding-top: 50px !important;
            margin-top: 10px !important;
        }
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<section class="headerOne Section gradientBanner contactFormSection" style="padding-top: 120px; margin-top: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-7 mt-xl">
                <div class="contentWrapper">
                    <h1 class="headingText">
                        Track your <br>
                        <span class="blueOrangeGradient"> orders easily </span>
                    </h1>
                    <p class="content">Just enter your AWB tracking number &amp; it’s done.</p>
                    <img fetchpriority="high" width="1049" height="341" decoding="async" src="{{ asset('frontend/img/tracking.png') }}" style="max-width: 526px; width: 100%; height: auto;" class="mt-xl img-fluid" alt="Track">
                </div>
            </div>
            <div class="col-12 col-md-5 mtm-15">
                <div class="track-form-card">
                  <form id="idForm" action="{{ route('trackOrderWithAwb', ['awb_number' => '__AWB__']) }}" method="GET" autocomplete="off">
                    <label class="trackby-label">Track By:</label>
                    <div class="trackby-options mb-2">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="track_by" id="track_by_awb" value="awb" checked autocomplete="off">
                        <label class="form-check-label" for="track_by_awb">AWB</label>
                      </div>
                    </div>
                    <input type="text" class="form-control" id="awb_number" name="awb_number" placeholder="Enter AWB number" value="{{ $awb_number ?? '' }}" required>
                    @if($errors->has('awb_number'))
                      <div class="error">{{ $errors->first('awb_number') }}</div>
                    @endif
                    <button type="submit" class="btn btn-track btn-disable">Track now</button>
                    <hr class="divider">
                    <!-- <div class="bottomContentWrapper">
                        <h3>Can’t Find Your Order Details?</h3>
                        <p>We sent your AWB tracking number to you via Email &amp; SMS upon order confirmation.</p>
                    </div> -->
                  </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-xxl-10 pb-0" id="home">
    <div class="bg-holder bg-size" style="background-image:url(frontend/assets/img/gallery/hero-header-bg.png);background-position:top center;background-size:cover;">
    </div>
    <div class="main-container tracking-data-append">
    </div>
</section>
@endsection

{{-- @push('jscripts')
<script>
  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);
    var awbNumber = $('#awb_number').val();
    $.ajax({
        type: "POST",
        url: "{{ route('trackorderajax') }}",
        data: form.serialize(),
        success: function(result) {
          $('.btn-disable').prop('disabled', false);
          if (result.message) {
              if(result.status){
                var successElement = $('<div class="custom-message success"><span class="icon">✔</span> Tracking Detail Found Successfully</div>');
                $('#awb_number').after(successElement);

                setTimeout(function() {
                  successElement.remove();
                  $('.tracking-data-append').attr('tabindex', -1).focus();
                  window.history.pushState({}, '', '{{ route('trackOrderWithAwb', ['awb_number' => '']) }}'.replace('__AWB__', awbNumber));
                }, 2500);
              } else {
                var successElement = $('<div class="custom-message error"><span class="icon">✖</span> Tracking Number Not Found or Invalid</div>');
                $('#awb_number').after(successElement);

                setTimeout(function() {
                  successElement.remove();
                }, 2500);
              }
            }
          $('.tracking-data-append').empty();
          $('.tracking-data-append').append(result.data.trackingDetail);
        },
        error: function(result) {
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || result.message || 'Tracking details not found');
        }
    });
  });

  $(document).ready(function(){
      var awbNo = $('#awb_number').val();
      if(awbNo !="") {
        $('.btn-track').click();
      }
  });
</script>
@endpush --}}
{{-- @push('jscripts')
<script>
  $(document).ready(function(){
      // Get CSRF token from meta tag
      var csrfToken = $('meta[name="csrf-token"]').attr('content');

      // Function to handle tracking request
      function trackOrder(awbNumber, isAutoTrigger = false) {
          $('.btn-disable').prop('disabled', true);
          
          $.ajax({
              type: "POST",
              url: "{{ route('trackorderajax') }}",
              data: {
                  awb_number: awbNumber,
                  _token: csrfToken
              },
              headers: {
                  'X-CSRF-TOKEN': csrfToken
              },
              success: function(result) {
                  $('.btn-disable').prop('disabled', false);
                  $('.custom-message').remove(); // Remove any existing messages

                  if (result.message) {
                      if (result.status) {
                          // Show success message
                          var successElement = $('<div class="custom-message success"><span class="icon">✔</span> Tracking Detail Found Successfully</div>');
                          $('#awb_number').after(successElement);

                          // Append tracking data
                          $('.tracking-data-append').empty().append(result.data.trackingDetail);

                          // Update URL without reloading
                          var newUrl = '{{ route('trackOrderWithAwb', ['awb_number' => '__AWB__']) }}'.replace('__AWB__', awbNumber);
                          window.history.pushState({}, '', newUrl);

                          // Focus on tracking data
                          $('.tracking-data-append').attr('tabindex', -1).focus();

                          // Remove success message after 2.5 seconds
                          setTimeout(function() {
                              successElement.remove();
                          }, 2500);
                      } else {
                          // Show error message for invalid tracking number
                          var errorElement = $('<div class="custom-message error"><span class="icon">✖</span> Tracking Number Not Found or Invalid</div>');
                          $('#awb_number').after(errorElement);

                          // Clear previous tracking data
                          $('.tracking-data-append').empty();

                          // Remove error message after 2.5 seconds
                          setTimeout(function() {
                              errorElement.remove();
                          }, 2500);
                      }
                  }
              },
              error: function(xhr) {
                  $('.btn-disable').prop('disabled', false);
                  $('.custom-message').remove(); // Remove any existing messages

                  // Show error message
                  var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred';
                  var errorElement = $('<div class="custom-message error"><span class="icon">✖</span> ' + errorMessage + '</div>');
                  $('#awb_number').after(errorElement);

                  // Remove error message after 2.5 seconds
                  setTimeout(function() {
                      errorElement.remove();
                  }, 2500);

                  // Clear previous tracking data
                  $('.tracking-data-append').empty();
              }
          });
      }

      // Handle form submission
      $("#idForm").submit(function(e) {
          e.preventDefault(); // Prevent default form submission
          var awbNumber = $('#awb_number').val().trim();
          if (awbNumber) {
              trackOrder(awbNumber);
          }
      });

      // Auto-trigger tracking if awb_number is present
      var awbNo = $('#awb_number').val().trim();
      if (awbNo) {
          trackOrder(awbNo, true);
      }
  });
</script>
@endpush --}}
@push('jscripts')
<script>
  $(document).ready(function(){
      // Get CSRF token from meta tag
      var csrfToken = $('meta[name="csrf-token"]').attr('content');

      // Function to handle tracking request
      function trackOrder(awbNumber, isAutoTrigger = false) {
          $('.btn-disable').prop('disabled', true);
          console.log("trackOrder request initiated for AWB:", awbNumber, "isAutoTrigger:", isAutoTrigger);
          
          $.ajax({
              type: "POST",
              url: "{{ route('trackorderajax') }}",
              data: {
                  awb_number: awbNumber,
                  _token: csrfToken // Include CSRF token in data
              },
              headers: {
                  'X-CSRF-TOKEN': csrfToken // Include CSRF token in headers
              },
              success: function(result) {
                  console.log("trackOrder AJAX Success Result:", result);
                  $('.btn-disable').prop('disabled', false);
                  $('.custom-message').remove(); // Remove any existing messages

                   if (result.status) {
                       // Show success message
                       var successElement = $('<div class="custom-message success"><span class="icon">✔</span> Tracking Detail Found Successfully</div>');
                       $('#awb_number').after(successElement);

                       // Append tracking data
                       $('.tracking-data-append').empty().append(result.data.trackingDetail);

                       // Update URL without reloading
                       var newUrl = '{{ route('trackOrderWithAwb', ['awb_number' => '__AWB__']) }}'.replace('__AWB__', awbNumber);
                       window.history.pushState({}, '', newUrl);

                       // Smooth scroll to tracking data
                       $('html, body').animate({
                           scrollTop: $('.tracking-data-append').offset().top - 50
                       }, 800);

                       // Focus on tracking data
                       $('.tracking-data-append').attr('tabindex', -1).focus();

                       // Remove success message after 2.5 seconds
                       setTimeout(function() {
                           successElement.remove();
                       }, 2500);
                   } else {
                       // Show error message for invalid tracking number
                       var errMsg = result.message || 'Tracking Number Not Found or Invalid';
                       var errorElement = $('<div class="custom-message error"><span class="icon">✖</span> ' + errMsg + '</div>');
                       $('#awb_number').after(errorElement);

                       // Clear previous tracking data
                       $('.tracking-data-append').empty();

                       // Remove error message after 2.5 seconds
                       setTimeout(function() {
                           errorElement.remove();
                       }, 2500);
                   }
              },
              error: function(xhr) {
                  console.error("trackOrder AJAX Error:", xhr);
                  $('.btn-disable').prop('disabled', false);
                  $('.custom-message').remove(); // Remove any existing messages

                  // Show error message
                  var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred';
                  var errorElement = $('<div class="custom-message error"><span class="icon">✖</span> ' + errorMessage + '</div>');
                  $('#awb_number').after(errorElement);

                  // Remove error message after 2.5 seconds
                  setTimeout(function() {
                      errorElement.remove();
                  }, 2500);

                  // Clear previous tracking data
                  $('.tracking-data-append').empty();
              }
          });
      }

      // Handle form submission
      $("#idForm").submit(function(e) {
          e.preventDefault(); // Prevent default form submission
          var awbNumber = $('#awb_number').val().trim();
          console.log("idForm submitted. Input value:", awbNumber);
          if (awbNumber) {
              trackOrder(awbNumber);
          }
      });

      // Auto-trigger tracking if awb_number is present
      var awbNo = $('#awb_number').val().trim();
      console.log("Initial AWB checking on page load:", awbNo);
      if (awbNo) {
          trackOrder(awbNo, true);
      }
  });
</script>
@endpush