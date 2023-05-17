@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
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
                                    <input type="text" class="form-control" id="awb_number" name="awb_number" placeholder="Enter awb_number" value="" required>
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
</script>
@endsection