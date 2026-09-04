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
    .timeline {
    margin: 0 0 45px;
    padding: 0;
    position: relative;
}
.timeline>div {
    margin-bottom: 15px;
    margin-right: 10px;
    position: relative;
}
.timeline>.time-label>span {
    border-radius: 4px;
    background-color: #fff;
    display: inline-block;
    font-weight: 600;
    padding: 5px;
}
.bg-red, .bg-red>a {
    color: #fff!important;
}
.timeline>div::after, .timeline>div::before {
    content: "";
    display: table;
}
.timeline>div>.svg-inline--fa {
    padding: 7px;
}
.timeline>div>.fa, .timeline>div>.fab, .timeline>div>.fad, .timeline>div>.fal, .timeline>div>.far, .timeline>div>.fas, .timeline>div>.ion, .timeline>div>.svg-inline--fa {
    background-color: #adb5bd;
    border-radius: 50%;
    font-size: 16px;
    height: 30px;
    left: 18px;
    line-height: 30px;
    position: absolute;
    text-align: center;
    top: 0;
    width: 30px;
}
svg:not(:root).svg-inline--fa {
    overflow: visible;
}
.svg-inline--fa.fa-w-20 {
    width: 1.25em;
}
.bg-blue, .bg-blue>a {
    color: #fff!important;
}
.bg-blue {
    background-color: #007bff!important;
}
.svg-inline--fa {
    display: inline-block;
    font-size: inherit;
    height: 1em;
    overflow: visible;
    vertical-align: -0.125em;
}
.timeline>div>.timeline-item {
    box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
    border-radius: 0.25rem;
    background-color: #fff;
    color: #495057;
    margin-left: 60px;
    margin-right: 15px;
    margin-top: 0;
    padding: 0;
    position: relative;
}
*, ::after, ::before {
    box-sizing: border-box;
}
.timeline>div>.timeline-item>.timeline-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
    color: #495057;
    font-size: 16px;
    line-height: 1.1;
    margin: 0;
    padding: 10px;
}
.timeline::before {
    border-radius: 0.25rem;
    background-color: #dee2e6;
    bottom: 0;
    content: "";
    left: 31px;
    margin: 0;
    position: absolute;
    top: 0;
    width: 4px;
}
    .timeline::before {
        z-index: 0;
    }
    html
    {
        overflow-x: hidden !important;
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
            <div class="container my-5 tracking-data-append">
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
    url: "{{ route('admin.track_order_ajax') }}",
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
      toastr.error(result.responseJSON?.message || result.message || 'Tracking error occurred');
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
            url: "{{ route('admin.track_order_ajax') }}",
            data: form,
            success: function(result)
            {
            $('.btn-disable').prop('disabled', false);
            if (result.status) {
                toastr.success(result.message || 'Tracking loaded successfully');
            } else {
                toastr.error(result.message || 'Failed to load tracking');
            }
            $('.tracking-data-append').empty();
            $('.tracking-data-append').append(result.data.trackingDetail);
            //   location.reload();
            },
            error: function(result) 
            {
            $('.btn-disable').prop('disabled', false);
            toastr.error(result.responseJSON?.message || result.message || 'Tracking error occurred');
            }
        });
    }
});
</script>
@endsection