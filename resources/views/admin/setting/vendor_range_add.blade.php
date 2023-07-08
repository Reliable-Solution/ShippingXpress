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
            <h5 class="card-title mb-0">{{ __('Vendor Range Add') }}</h5>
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
                    <div class="col-lg-9">
                        <form action="{{ route('admin.storeVendorRange') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="row g-3"> 
                                <div id="field_wrapper" class="row">
                                    <div id="customerfield0" class="row">
                                        <!-- @if(!empty($vendorRanageData))
                                        <div class="col-md-12">
                                            <h4>Already Added Range</h4>
                                        </div>
                                        @endif
                                        @for ($i = 0; $i < count($vendorRanageData); $i++)
                                        <div class="col-md-4">
                                            <label for="startRange" class="form-label">{{ __('Start Range') }}</label>
                                            <input type="text" class="form-control"  value="{{ $vendorRanageData[$i]->start_range }}" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="endRange" class="form-label">{{ __('End Range') }}</label>
                                            <input type="text" class="form-control" value="{{ $vendorRanageData[$i]->end_range }}" disabled>
                                        </div>
                                        <div class="col-md-4">
                                        </div>
                                        @endfor -->

                                        <div class="col-md-12 mt-5">
                                            <h4>New Range Add</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="startRange" class="form-label">{{ __('Start Range') }}</label>
                                            <input type="hidden" name="vendorId" value="{{ $_GET['vendorId']}}">
                                            <input type="number" class="form-control" id="startRange" name="startRange" placeholder="Enter Start Range" value="{{ old('startRange') }}" min="1" required>
                                            @if($errors->has('startRange'))
                                                <div class="error">{{ $errors->first('startRange') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-4">
                                            <label for="endRange" class="form-label">{{ __('End Range') }}</label>
                                            <input type="number" class="form-control" id="endRange" name="endRange" placeholder="Enter End Range" value="{{ old('endRange') }}" min="1" required>
                                            @if($errors->has('endRange'))
                                                <div class="error">{{ $errors->first('endRange') }}</div>
                                            @endif
                                        </div>
                                        <!-- <div class="col-md-4">
                                            <label for="your-name" class="form-label">{{ __('Add More') }}</label>
                                            <a class="btn btn-primary btn-sm btn-square" id="addmorefields" href="javascript:void(0);" title="Product" style="display: table-cell;"><i class="fas fa-plus"></i><i class="fas fa-1"></i></a>
                                        </div> -->
                                    </div>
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
            <!-- end form -->
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function() {
    var addButton = $('#addmorefields');
    var wrapper = $('#field_wrapper');
    var x = 1;
    $(addButton).click(function() {

        var fieldHTML1 = '<div id="customerfield' + x + '" class="row"><div class="col-md-4 mt-3">\
        <input type="number" class="form-control" id="startRange' + x + '" name="startRange' + x + '" placeholder="Enter Start Range" value="" min="1" required>\
        @if($errors->has("startRange' + x + '"))\
        <div class="error">{{ $errors->first("startRange' + x + '") }}</div>\
        @endif\
        </div>\
        <div class="col-md-4  mt-3">\
        <input type="number" class="form-control" id="endRange' + x + '" name="endRange' + x + '" placeholder="Enter End Range" value="" min="1" required>\
        @if($errors->has("endRange' + x + '"))\
        <div class="error">{{ $errors->first("endRange' + x + '") }}</div>\
        @endif\
        </div>\
        <div class="col-md-4  mt-3"><a href="javascript:void(0);" class="btn btn-danger btn-sm btn-square" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="fas fa-minus"></i></a></td>\
        </div></div>';

        x++;
        $(wrapper).append(fieldHTML1);
    });
});

function removediv(id) {
    var element = document.getElementById("customerfield" + id);
    element.parentNode.removeChild(element);
}
</script>
@endsection