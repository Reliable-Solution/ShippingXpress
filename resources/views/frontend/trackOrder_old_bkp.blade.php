<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="frontend/assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <link href="frontend/assets/css/theme.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/timeline.css') }}" />
    <style>
     /* body {
      background: #f5f8fd;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      padding: 0;
    } */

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
    </style>
  </head>
  <body>
    @php
      $logoName = config('variables.logo');;
    @endphp
    <main class="main" id="top">
      <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3 d-block" data-navbar-on-scroll="data-navbar-on-scroll">
        <div class="container"><a class="navbar-brand" href="/"><img src="img/{{$logoName}}" height="45" alt="logo" /></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"> </span></button>
          <div class="collapse navbar-collapse border-top border-lg-0 mt-4 mt-lg-0" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto pt-2 pt-lg-0 font-base">
              <li class="nav-item px-2"><a class="nav-link" aria-current="page" href="/#top">Home</a></li>
              <li class="nav-item px-2"><a class="nav-link" href="/#services">Our Services</a></li>
              <li class="nav-item px-2"><a class="nav-link" href="/#findUs">Find Us</a></li>
              <li class="nav-item px-2"><a class="nav-link" href="{{ route('trackOrder') }}">Track Order</a></li>
              @if(Session::get('phone_no'))
              <li class="nav-item px-2"><a class="nav-link" href="{{ route('userorder') }}">My Order</a></li>
              @endif
            </ul>
            <div class="dropdown d-none d-lg-block">
              <button class="btn bg-soft-warning ms-2" id="dropdownMenuButton1" type="submit" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-search text-warning"></i></button>
              <div class="dropdown-menu dropdown-menu-lg-end p-0 rounded" aria-labelledby="dropdownMenuButton1" style="top:55px">
                <form>
                  <input class="form-control border-200" type="search" placeholder="Search" aria-label="Search" style="background:#FDF1DF;" />
                </form>
              </div>
            </div>
            <a class="btn btn-primary order-1 order-lg-0 ms-lg-3" href="#contact">Contact Us</a>
            @if(Session::get('phone_no'))
            <a class="btn btn-primary order-1 order-lg-0 ms-lg-3" href="{{ route('userlogout') }}">Logout</a>
            @else
            <a class="btn btn-primary order-1 order-lg-0 ms-lg-3" href="{{ route('userlogin') }}">Login</a>
            @endif

            <form class="d-flex my-3 d-block d-lg-none">
              <input class="form-control me-2 border-200 bg-light" type="search" placeholder="Search" aria-label="Search" />
              <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
          </div>
        </div>
      </nav>
      <section class="py-xxl-10 pb-0" id="home">
        <div class="bg-holder bg-size" style="background-image:url(frontend/assets/img/gallery/hero-header-bg.png);background-position:top center;background-size:cover;">
        </div>
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <h3 class="mb-3">Track Your Order</h3>
                    <form id="idForm" action="" method="POST">
                    @csrf
                        <div class="row g-3"> 
                            <div class="col-md-6">
                                <label for="your-name" class="form-label">{{ __('Awb Number') }}</label>
                                <input type="text" class="form-control" id="awb_number" name="awb_number" placeholder="Enter awb_number" value="{{ isset($_GET['awbno'])?$_GET['awbno']:'' }}" required>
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
        <div class="main-container tracking-data-append">
        </div>
      </section>
      <section class="bg-1000">
        <div class="container">
          <div class="row">
            <div class="col-lg-6">
              <h2 class="fw-bold text-white">Get an update every week</h2>
              <p class="text-300">We ensure that your product is delivered in the safest possible<br />manner, at the correct location, at the right time.</p>
            </div>
            <div class="col-lg-6">
              <h5 class="text-primary mb-3">SUBSCRIBE TO NEWSLETTER </h5>
              <form class="row gx-2 gy-2 align-items-center">
                <div class="col">
                  <div class="input-group-icon">
                    <label class="visually-hidden" for="inputEmailCta">Address</label>
                    <input class="form-control input-box form-quriar-control text-light" id="inputEmailCta" type="email" placeholder="Enter your mail" />
                  </div>
                </div>
                <div class="d-grid gap-3 col-sm-auto">
                  <button class="btn btn-danger" type="submit">Subscribe</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
      <section class="bg-900 pb-0 pt-5">

        <div class="container">
          <div class="row justify-content-between">
            <div class="col-12 col-sm-12 col-lg-6 mb-4 order-0 order-sm-0"><a class="text-decoration-none" href="#"><img src="img/logo-white.svg" height="51" alt="" /></a>
              <p class="text-500 my-4">The most trusted Courier<br />company in your area.</p>
            </div>
            {{-- <div class="col-6 col-sm-4 col-lg-2 mb-3 order-2 order-sm-1">
              <h5 class="lh-lg fw-bold mb-4 text-light font-sans-serif">Other links </h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">Blogs</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Movers website</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Traffic Update</a></li>
              </ul>
            </div> --}}
            {{-- <div class="col-6 col-sm-4 col-lg-2 mb-3 order-3 order-sm-2">
              <h5 class="lh-lg fw-bold text-light mb-4 font-sans-serif">Services</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">Corporate goods</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Artworks</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Documents</a></li>
              </ul>
            </div> --}}
            <div class="col-6 col-sm-4 col-lg-2 mb-3 order-3 order-sm-2">
              <h5 class="lh-lg fw-bold text-light mb-4 font-sans-serif"> Customer Care</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">About Us</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Contact US</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Get Update</a></li>
              </ul>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <section class="py-0 bg-1000">
        <div class="container">
          <div class="row justify-content-md-between justify-content-evenly py-4">
            <div class="col-12 col-sm-8 col-md-6 col-lg-auto text-center text-md-start">
              <p class="fs--1 my-2 fw-bold text-200">All rights Reserved &copy; {{ config('app.name') }}, {{ date('Y') }}</p>
            </div>
          </div>
        </div>
      </section>
    </main>
    <script src="frontend/vendors/@popperjs/popper.min.js"></script>
    <script src="frontend/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="frontend/vendors/is/is.min.js"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
    <script src="frontend/vendors/fontawesome/all.min.js"></script>
    <script src="frontend/assets/js/theme.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
  </body>
  <script src="{{asset('assets/vendor/libs/jquery/jquery.js')}}"></script>
  <!-- <script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script> -->
  <script>
// order create
$("#idForm").submit(function(e) {

e.preventDefault();
$('.btn-disable').prop('disabled', true);
var form = $(this);

$.ajax({
    type: "POST",
    url: "{{ route('trackorderajax') }}",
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
    },
    error: function(result) 
    {
      $('.btn-disable').prop('disabled', false);
      if (typeof toastr !== 'undefined') {
        toastr.error(result.responseJSON?.message || result.message || 'Error occurred');
      }
    }
});

});

$(document).ready(function(){
    var awbNo = $('#awb_number').val();
    if(awbNo !="")
    {
        $('#idForm').submit();
        $.ajax({
            type: "POST",
            url: "{{ route('trackorderajax') }}",
            data: form.serialize(),
            success: function(result)
            {
            $('.btn-disable').prop('disabled', false);
            if (typeof toastr !== 'undefined') {
              toastr.success(result.message || 'Tracking loaded');
            }
            $('.tracking-data-append').empty();
            $('.tracking-data-append').append(result.data.trackingDetail);
            },
            error: function(result) 
            {
            $('.btn-disable').prop('disabled', false);
            if (typeof toastr !== 'undefined') {
              toastr.error(result.responseJSON?.message || result.message || 'Error occurred');
            }
            }
        });
    }
});
</script>
</html>