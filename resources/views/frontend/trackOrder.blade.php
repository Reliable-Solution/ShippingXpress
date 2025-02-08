<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>{{ config('app.name') }}</title>

    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="frontend/assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">


    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="frontend/assets/css/theme.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/timeline.css') }}" />
    <style>
      /* .row{
        background-color: #ffc48d !important;
      } */   
         
    </style>
  </head>
  <body>
    @php
      $logoName = config('variables.logo');;
    @endphp
    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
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
        <!--/.bg-holder-->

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
                                            <button type="submit" class="btn btn-dark w-100 fw-bold" >Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="container my-5 tracking-data-append">                
            </div>
      </section>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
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
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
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
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-0 bg-1000">

        <div class="container">
          <div class="row justify-content-md-between justify-content-evenly py-4">
            <div class="col-12 col-sm-8 col-md-6 col-lg-auto text-center text-md-start">
              <p class="fs--1 my-2 fw-bold text-200">All rights Reserved &copy; {{ config('app.name') }}, {{ date('Y') }}</p>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->


    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->




    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="frontend/vendors/@popperjs/popper.min.js"></script>
    <script src="frontend/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="frontend/vendors/is/is.min.js"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
    <script src="frontend/vendors/fontawesome/all.min.js"></script>
    <script src="frontend/assets/js/theme.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
  </body>
  {{-- <script src="http://127.0.0.1:8000/assets/vendor/libs/jquery/jquery.js"></script> --}}
  <script src="{{asset('assets/vendor/libs/jquery/jquery.js')}}"></script>
  <!-- <script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script> -->
  <script>
// order create
$("#idForm").submit(function(e) {

e.preventDefault(); // avoid to execute the actual submit of the form.
$('.btn-disable').prop('disabled', true);
var form = $(this);

$.ajax({
    type: "POST",
    url: "{{ route('trackorderajax') }}",
    data: form.serialize(),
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
</html>