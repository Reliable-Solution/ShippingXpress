@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
@endsection

@section('content')

@if (\Session::has('success'))
<div class="alert alert-success">
  <ul>
    <li>{!! \Session::get('success') !!}</li>
  </ul>
</div>
@endif
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
        <div class="head-label text-center">
          <h5 class="card-title mb-0">{{ __('Shipments') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            {{-- <div class="btn-group disabled">
              <button class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0" aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog" aria-expanded="false">
                <span><i class="bx bx-show me-1"></i>{{ __('Export') }}</span>
                <span class="dt-down-arrow"></span>
              </button>
            </div> --}}
            {{-- Add Filters button --}}
            <button class="btn btn-label-primary me-2" id="toggleFiltersButton">
              <span><i class="bx bx-filter me-1"></i>{{ __('Filters') }}</span>
            </button>
          </div>
        </div>
      </div>
      {{-- Filter Section --}}
      <div class="card-body" id="filterSection" style="display: none;">
        <form id="filterForm">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Select the date range for filtering shipments.">{{ __('From Date:') }}</label>
              <input type="text" id="reportrange" autocomplete="off" data-start-date="" data-end-date="" class="form-control date-range-picker col-sm-12">
              <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="" placeholder="from">
              <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="" placeholder="to">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter one or more Order IDs, separated by commas.">{{ __('Order ID(s):') }}</label>
              <input type="text" id="filterOrderIds" class="form-control" placeholder="Order ids separated by comma">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Search by Product or Customer Details">{{ __('Search Query:') }}</label>
              <input type="text" id="filterSearchQuery" class="form-control" placeholder="Search Anything">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter one or more AWB numbers, separated by commas.">{{ __('AWB NO(s):') }}</label>
              <input type="text" id="filterAWBNOs" class="form-control" placeholder="AWB no(s) separated by comma">
            </div>
          </div>
          <div class="row g-3 mt-3">
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter the product name to filter shipments.">{{ __('Product Name:') }}</label>
              <input type="text" id="filterProductName" class="form-control" placeholder="Product name to search">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Select the payment type for the orders.">{{ __('Payment Type:') }}</label>
              <select id="filterPaymentType" class="form-select">
          <option value="">{{ __('All') }}</option>
          <option value="COD">{{ __('COD') }}</option>
          <option value="prepaid">{{ __('Prepaid') }}</option>
          <option value="reverse">{{ __('Reverse') }}</option>
              </select>
            </div>
          </div>
          <div class="row g-3 mt-3">
            <div class="col-md-12 text-end">
              <button type="button" class="btn btn-success me-2">{{ __('Apply') }}</button>
              <button type="button" class="btn btn-secondary">{{ __('Clear') }}</button>
            </div>
          </div>
        </form>
      </div>
      <div class="card-datatable table-responsive">
        <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2" style="width: 1200px;">
          <div class="head-label text-center">
            <div class="btn-group" role="group">
              <a href="javascript:void(0)" class="btn btn-outline-dark"><span id="count_row"></span>&nbsp;selected</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark label-print"><i class="fa fa-print" aria-hidden="true"></i>&nbsp; Print Label</a>
              {{-- <a href="javascript:void(0)" class="btn btn-outline-dark invoice-print"><i class="fa fa-id-card" aria-hidden="true"></i>&nbsp; Print Invoice</a> --}}
              <a href="javascript:void(0)" class="btn btn-outline-dark schedule-pickup"><i class="fa fa-truck" aria-hidden="true"></i>&nbsp; Schedule Pickup</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark cancel-order"><i class="fa fa-ban" aria-hidden="true"></i>&nbsp; Cancel</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark print-pick-list"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Print Pick List</a>
              <a href="javascript:void(0)" class="btn btn-outline-dark delete-shipment"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Delete Shipment</a>
                @if(isset($_GET['type']) && $_GET['type']=='book')
                  <a href="javascript:void(0)" class="btn btn-outline-dark bulk-ship-order"><i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Bulk Ship Order</a>
                @endif
            </div>
          </div>
        </div>
        <div class="card-header border-bottom order-type dataTables_custom_header tab-1" style="width: 1300px;">
          <div class="head-label text-center">
            <div class="btn-group" role="group">
              <a href="{{ route('admin.shipments') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">All</a>
              <a href="{{ route('admin.shipments',['type' => 'book']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='book'?'btn-dark':'btn-outline-dark'}}">Booked ({{$nonShipCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}">Pending Pickup ({{$pendingPickupCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">In Transit ({{$inTransitCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}">Out For Delivery ({{$outForDeliveryCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$deliveredCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Cancelled ({{$cancelCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rto']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}">RTO ({{$rtoCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rtoInTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoInTransit'?'btn-dark':'btn-outline-dark'}}">RTO In Transit ({{$rtoInTransitCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'rtoDelivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoDelivered'?'btn-dark':'btn-outline-dark'}}">RTO Delivered({{$rtoDeliveredCount}})</a>
              <a href="{{ route('admin.shipments',['type' => 'lost']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='lost'?'btn-dark':'btn-outline-dark'}}">Lost({{$lostCount}})</a>
            </div>
          </div>
        </div>
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);"></th>
              <!-- <th></th> -->
              <th>{{ __('Order') }}</th>
              <th>{{ __('AWB') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Shipping Charges') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }} <i class="fa fa-phone"></i></th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Status') }}</th>
              {{-- <th>{{ __('Action') }}</th> --}}
            </tr>
          </thead>
        </table>
        <!-- </div> -->
      </div>
    </div>
  </div>
</div>

<!-- model -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Package Now</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST">
        @csrf
        <div class="modal-body">
          <div class='row array-append'>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box !important;">
          <div class="form-group float-left" style="margin-right:300px">
            <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shpping Rate">
          </div>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- model end -->
{{-- <div class="modal fade remittancesModel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add Lost Detail</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class='row'>
            <div class="row">
              <input type="hidden" name="courier_id" id="courierId">
              <div class="form-check col-md-12">
                <div>
                  <label class="form-check-label" for="flexCheckDefault">
                    Lost Description
                  </label>
                  <textarea class="form-control form-input" id="lostDescription" name="lostDescription" required></textarea>
                </div>
              </div>
              <div class="form-check col-md-6" style="margin-top: 10px">
                <div>
                  <label class="form-check-label" for="flexCheckDefault">
                    Lost Image
                  </label>
                  <input class="form-control form-input" type="file" id="lostImage" name="lostImage">
                </div>
              </div>
              <div class="form-check col-md-6" style="margin-top: 10px">
                <div>
                  <label class="form-check-label" for="flexCheckDefault">
                    Lost Amount
                  </label>
                  <input class="form-control form-input" type="number" id="lostAmount" name="lostAmount">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box !important">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Add Lost</button>
        </div>
        <form>
    </div>
  </div>
</div> --}}

<div class="modal fade remittancesModel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add Lost Detail</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="{{ route('lost-couriers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row">
            <input type="hidden" name="courier_id" id="courierId" value="">
            <div class="col-md-12 mb-3">
              <label class="form-label" for="lostDescription">Lost Description</label>
              <textarea class="form-control form-input" id="lostDescription" name="lost_description" required></textarea>
              @error('lostDescription')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="lostImage">Lost Image</label>
              <input class="form-control form-input" type="file" id="lostImage" name="lost_image" accept="image/*">
              @error('lostImage')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="lostAmount">Lost Amount</label>
              <input class="form-control form-input" type="number" id="lostAmount" name="lost_amount" step="0.01">
              @error('lostAmount')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Add Lost</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- <div class="modal fade" id="viewLostCourierModal" tabindex="-1" role="dialog" aria-labelledby="viewLostCourierModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLostCourierModalTitle">Lost Courier Details</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label"><strong>Lost Description</strong></label>
                        <p id="viewLostDescription" class="form-control-static">N/A</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Lost Image</strong></label>
                        <img id="viewLostImage" class="img-fluid" style="max-height: 200px; display: none;" alt="Lost Courier Image">
                        <p id="noImage" class="form-control-static">No image available</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Lost Amount</strong></label>
                        <p id="viewLostAmount" class="form-control-static">N/A</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> --}}

<div class="modal fade" id="viewLostCourierModal" tabindex="-1" role="dialog" aria-labelledby="viewLostCourierModalTitle" aria-hidden="true" style="backdrop-filter: blur(5px);">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 800px;">
        <div class="modal-content" style="border: none; border-radius: 15px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); background: linear-gradient(145deg, #ffffff, #f8f9fa); overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-bottom: none; padding: 20px 30px; position: relative;">
                <h5 class="modal-title" id="viewLostCourierModalTitle" style="font-weight: 600; font-size: 1.4rem; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1); color: white;">
                    📦 Lost Courier Details
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; transition: all 0.3s ease; cursor: pointer; backdrop-filter: blur(10px);" onmouseover="this.style.background='rgba(255,255,255,0.3)'; this.style.transform='scale(1.1)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='scale(1)'">
                    <span aria-hidden="true" style="line-height: 1;">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 30px; background-color: #fafbfc;">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label class="form-label" style="font-weight: 600; color: #2c3e50; font-size: 0.95rem; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px;">
                            📝 Lost Description
                        </label>
                        <div style="background: white; border: 2px solid #e3f2fd; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: all 0.3s ease;">
                            <p id="viewLostDescription" style="margin: 0; color: #34495e; line-height: 1.6; font-size: 0.95rem;">N/A</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label" style="font-weight: 600; color: #2c3e50; font-size: 0.95rem; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px;">
                            🖼️ Lost Image
                        </label>
                        <div style="background: white; border: 2px solid #e8f5e8; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06); min-height: 120px; display: flex; align-items: center; justify-content: center;">
                            <img id="viewLostImage" class="img-fluid" style="max-height: 200px; display: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: transform 0.3s ease;" alt="Lost Courier Image" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <p id="noImage" style="margin: 0; color: #7f8c8d; font-style: italic; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                <span style="font-size: 2rem; opacity: 0.5;">📷</span>
                                No image available
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label" style="font-weight: 600; color: #2c3e50; font-size: 0.95rem; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px;">
                            💰 Lost Amount
                        </label>
                        <div style="background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%); border: 2px solid #feb2b2; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                            <p id="viewLostAmount" style="margin: 0; color: #c53030; font-weight: 600; font-size: 1.1rem; text-align: center;">N/A</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background: linear-gradient(145deg, #f8f9fa, #e9ecef); border-top: 1px solid #dee2e6; padding: 20px 30px; justify-content: center;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: linear-gradient(135deg, #6c757d, #5a6268); border: none; border-radius: 25px; padding: 12px 30px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.15);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- <script>
document.addEventListener('DOMContentLoaded', function () {
    // Listen for the modal show event
    var modal = document.querySelector('.remittancesModel');
    modal.addEventListener('show.bs.modal', function (event) {
        // Get the button that triggered the modal
        var button = event.relatedTarget;
        // Extract courier_id from the button's data attribute
        var courierId = button.getAttribute('data-courier-id');
        // Set the courier_id in the hidden input
        document.getElementById('courierId').value = courierId;
    });
});
</script> --}}

<!-- model -->
<div class="modal fade bulkordershipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Bulk Package Now</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm1" action="" method="POST">
        @csrf
        {{--  --}}
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-check mt-3 ms-3">
                <input class="form-check-input" type="radio" value="xpressbee" id="radioXpressbee" name="courier_option">
                <label class="form-check-label" for="radioXpressbee">
                  Xpressbee
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check mt-3 ms-3">
                <input class="form-check-input" type="radio" value="delhivery" id="radioDelhivery" name="courier_option">
                <label class="form-check-label" for="radioDelhivery">
                  Delhivery Express
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check mt-3 ms-3">
                <input class="form-check-input" type="radio" value="delhivery_Surface" id="radioDelhiverySurface" name="courier_option">
                <label class="form-check-label" for="radioDelhiverySurface">
                  Delhivery Surface
                </label>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <div class="row array-append">
          </div>
        </div>
        {{--  --}}
        <div class="modal-footer">
          <div class="form-group float-left" style="margin-right:300px">
            {{-- <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shpping Rate"> --}}
          </div>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- model end -->
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
var print_label_route = "{{ route('admin.labelPrintAll',['orderId']) }}";
var print_invoice_route = "{{ route('admin.invoicePrintAll',['orderId']) }}";
var print_pickup_list_route = "{{ route('admin.printPickList',['orderId']) }}";
var cancel_multiple_order_route = "{{ route('admin.cancelMultipleOrder',['orderId']) }}";
$(function() {
  // Function to get URL parameters
  function getUrlParams() {
    const params = new URLSearchParams(window.location.search);
    return {
      start_date: params.get('start_date') || '',
      end_date: params.get('end_date') || '',
      order_ids: params.get('order_ids') || '',
      search_query: params.get('search_query') || '',
      awb_nos: params.get('awb_nos') || '',
      product_name: params.get('product_name') || '',
      payment_type: params.get('payment_type') || ''
    };
  }

  // Function to update URL with filter parameters
  function updateUrlWithFilters() {
    const params = new URLSearchParams(window.location.search);
    const filters = {
      start_date: $('#date-min').val(),
      end_date: $('#date-max').val(),
      order_ids: $('#filterOrderIds').val(),
      search_query: $('#filterSearchQuery').val(),
      awb_nos: $('#filterAWBNOs').val(),
      product_name: $('#filterProductName').val(),
      payment_type: $('#filterPaymentType').val()
    };

    // Update URL parameters
    Object.entries(filters).forEach(([key, value]) => {
      if (value) {
        params.set(key, value);
      } else {
        params.delete(key);
      }
    });

    // Update URL without reloading page
    const newUrl = `${window.location.pathname}?${params.toString()}`;
    window.history.pushState({}, '', newUrl);
  }

  // Function to check if any filters are active
  function hasActiveFilters() {
    const params = getUrlParams();
    return Object.values(params).some(value => value !== '');
  }

  // Function to populate filter fields from URL parameters
  function populateFiltersFromUrl() {
    const params = getUrlParams();
    
    if (params.start_date && params.end_date) {
      $('#date-min').val(params.start_date);
      $('#date-max').val(params.end_date);
      $('#reportrange').val(`${params.start_date} - ${params.end_date}`);
    }
    
    $('#filterOrderIds').val(params.order_ids);
    $('#filterSearchQuery').val(params.search_query);
    $('#filterAWBNOs').val(params.awb_nos);
    $('#filterProductName').val(params.product_name);
    $('#filterPaymentType').val(params.payment_type);
  }

  // Initialize date range picker
  var start = moment().subtract(29, 'days');
  var end = moment();

  function cb(start, end) {
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    $('#date-min').val(start.format('YYYY-MM-DD'));
    $('#date-max').val(end.format('YYYY-MM-DD'));
  }

  $('#reportrange').daterangepicker({
    startDate: start,
    endDate: end,
    "showDropdowns": true,
    locale: {
      format: 'DD/MM/YYYY'
    },
    ranges: {
      'Today': [moment(), moment()],
      'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
      'Last 7 Days': [moment().subtract(6, 'days'), moment()],
      'Last 30 Days': [moment().subtract(29, 'days'), moment()],
      'This Month': [moment().startOf('month'), moment().endOf('month')],
      'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
  }, cb);

  // Initialize DataTable
  var dt_basic;
  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
          ajax: {
              url: "{{ route('admin.shipments', ['type' => $type]) }}",
              type: 'GET',
              data: function(d) {
                  d.type = "{{ $type }}";
                  d.awbno = "{{ isset($_GET['awbno']) ? $_GET['awbno'] : '' }}";
                  d.search = d.search || {};
                  const params = getUrlParams();
                  d.filter = params;
              }
          },
          serverSide: true,
          processing: true,
          deferRender: true,
          searchDelay: 500,
          columns: [
              {
                  data: "",
                  visible: true,
                  searchable: false,
                  sortable: false,
                  render: function(data, type, row, meta) {
                      return '<input type="checkbox" class="checkbox styled order-check-box" name="delete" id="' + row.id + '" order-no="' + row.normal_order_id + '">';
                  }
              },
              {
                  data: 'order_id',
                  name: 'order_id',
                  searchable: true,
                  sortable: true,
                  render: function(data, type, row, meta) {
                      var str_test = '';
                      @if(request()->get('type') == 'lost')
                        if (!row.lost_courier) {
                            str_test = `<a href="javascript:void(0);" onclick="showRemittancesModelAll(this)" class="edit-order" data-order-id="${row.id}" title="Edit Order">
                                <i class="fa fa-pencil-alt" style="cursor:pointer;margin-left:5px;color:#696cff;"></i>
                            </a>`;
                        }
                      @endif

                      return `${data}${str_test}`;
                  }
              },
              { 
                  data: 'awb_number', 
                  name: 'awb_number', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (!data || data <= 0) return '';
                      var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
                      var labelPrintUrl = "{{ route('labelPrintMobile', 'awbno=:id') }}".replace(':id', data);
                      return '<a href="' + url + '" target="_blank">' + data + '</a><br><span class="badge bg-danger">' + (row.courier_company || '') + '</span>' +
                            ' <a href="javascript:void(0);" class="" onclick="navigator.clipboard.writeText(\'' + labelPrintUrl + '\')" title="Copy Label Link">' +
                            '<i class="fa fa-copy" style="cursor:pointer;margin-left:5px;"></i></a>';
                  }
              },
              { 
                  data: 'vendor_order_no', 
                  name: 'vendor_order_no', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (!data || data <= 0) return '';
                      var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
                      var labelPrintUrl = "{{ route('labelPrintMobile', 'awbno=:id') }}".replace(':id', data);
                      var sellerName = row.seller_name ? row.seller_name : '';
                      var sellerNameView = `<br><span class="badge bg-info" style="font-size:12px; padding:4px 6px;" title="Seller Name">
                        ${sellerName || 'N/A'}</span>`;
                      return '<a href="' + url + '" target="_blank">' + data + '</a><br><span class="text-muted small">' + (row.vendor && row.vendor.name ? row.vendor.name : '') + '</span>' +
                            ' <a href="javascript:void(0);" class="" onclick="navigator.clipboard.writeText(\'' + labelPrintUrl + '\')" title="Copy Label Link">' +
                            '<i class="fa fa-copy" style="cursor:pointer;margin-left:5px;"></i></a>'+sellerNameView;
                  }
              },
              { 
                  data: 'created_date', 
                  name: 'created_at', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (!row.courier_status_date || row.courier_status_date === '') {
                          return formatDate(row.created_date);
                      } else {
                          return formatDate(row.courier_status_date) + ' <span class="badge bg-info">(d)</span>';
                      }
                  }
              },
              { 
                  data: 'grand_total', 
                  name: 'grand_total', 
                  searchable: true, 
                  sortable: true 
              },
              { 
                  data: 'shipping_charges', 
                  name: 'shipping_charges', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (type === 'display') {
                          return '<span class="shipping-charges-value" data-id="' + row.id + '" style="cursor:pointer;">' + data + '</span>' +
                                '<input type="number" class="form-control shipping-charges-input d-none" value="' + data + '" style="width:100px;display:inline-block;" min="0">';
                      }
                      return data;
                  }
              },
              { 
                  data: 'payment_method', 
                  name: 'payment_method', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      let html = data || '';
                      if (row.remittances_status == 'Completed') {
                          if (row.courier_status == 8) {
                              html += ' <span class="text-success" title="Remittance Paid">(P)</span>';
                          } else if ([9, 10, 11, 12, 13].includes(row.courier_status)) {
                              html += ' <span class="text-danger" title="Shipment RTO">(R)</span>';
                          }
                      }
                      if (row.transport_mode == 'SURFACE') {
                          return html + ' <br><i class="fa fa-truck" style="color: #696cff;" aria-hidden="true"></i>';
                      } else if (row.transport_mode == 'EXPRESS') {
                          return html + ' <br><i class="fa fa-plane" style="color: #696cff;" aria-hidden="true"></i>';
                      }
                      return html;
                  }
              },
              { 
                  data: 'billing_detail.first_name', 
                  name: 'billing_detail.first_name', 
                  searchable: true, 
                  sortable: true 
              },
              { 
                  data: 'billing_detail.phone', 
                  name: 'billing_detail.phone', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (!data) return '';
                      return '<a href="tel:' + data + '" style="color: #007bff; text-decoration: underline;">' + data + '</a>';
                  }
              },
              { 
                  data: 'weight', 
                  name: 'weight', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      if (type === 'display') {
                          return '<span class="weight-value" data-id="' + row.id + '" style="cursor:pointer;">' + data + '</span>' +
                                '<input type="number" class="form-control weight-input d-none" value="' + (typeof data === "string" ? data.replace(/[^\d.]/g, '') : data) + '" style="width:100px;display:inline-block;" min="0" step="0.1">';
                      }
                      return data;
                  }
              },
              { 
                  data: 'products', 
                  name: 'products', 
                  searchable: true, 
                  sortable: true 
              },
              { 
                  data: 'Status', 
                  name: 'courier_status', 
                  searchable: true, 
                  sortable: true,
                  render: function(data, type, row, meta) {
                      var statuses = {
                          0: '<button type="button" class="btn btn-outline-primary btn-sm">Shipment Create</button>',
                          1: '<button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>',
                          2: '<button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>',
                          3: '<button type="button" class="btn btn-outline-success btn-sm">Ready for Shipment</button>',
                          4: '<button type="button" class="btn btn-outline-secondary btn-sm">Pick Done</button>',
                          5: '<button type="button" class="btn btn-outline-warning btn-sm">In Transit</button>',
                          6: '<button type="button" class="btn btn-outline-dark btn-sm">Reached at Destination</button>',
                          7: '<button type="button" class="btn btn-outline-primary btn-sm">Out for Delivery</button>',
                          8: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">Delivered</button>'
                              : '<button type="button" class="btn btn-outline-success btn-sm">Delivered</button>',
                          9: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO</button>'
                              : '<button type="button" class="btn btn-outline-warning btn-sm">RTO</button>',
                          10: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                              : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                          11: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                              : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                          12: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO In Transit</button>'
                              : '<button type="button" class="btn btn-outline-warning btn-sm">RTO In Transit</button>',
                          13: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                              ? '<button type="button" class="btn btn-outline-danger btn-sm">RTO Delivered</button>'
                              : '<button type="button" class="btn btn-outline-warning btn-sm">RTO Delivered</button>',
                          15: (row.lost_courier) 
                              ? '<button type="button" class="btn btn-outline-success btn-sm">lost</button>' 
                              : '<button type="button" class="btn btn-outline-danger btn-sm">Lost</button>'
                      };
                      var statusButton = statuses[row.courier_status] || '<button type="button" class="btn btn-outline-secondary btn-sm">Unknown</button>';
                      var str_test = '';
                      if (row.lost_courier && row.courier_status == 15) {
                          str_test = `<a href="javascript:void(0);" onclick="showRemittancesModelShow(this)" class="edit-order" data-order-id="${row.id}" title="Edit Order">
                            <i class="fa fa-info-circle" style="cursor:pointer;margin-left:5px;color:#696cff;"></i>
                        </a>`;
                      }
                      return statusButton + str_test;
                  }
              },
              { 
                  data: 'action', 
                  name: 'action', 
                  visible: false, 
                  searchable: false, 
                  sortable: false,
                  render: function(data, type, row, meta) {
                      var url = "{{ route('admin.orders.show', ':id') }}".replace(':id', row.id);
                      switch (row.courier_status) {
                          case 0:
                              return '<button type="button" onclick="myAjax(' + row.id + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + row.id + '">Ship</button>';
                          case 1:
                              if (row.courier_company === 'xpressbee') {
                                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' + row.id + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + row.id + '">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment(' + row.id + ')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="' + row.id + '">Pickup Shipment</button>';
                              } else if (row.courier_company === 'delhivery') {
                                  return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' + row.id + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' + row.id + '">Cancel</button>';
                              }
                              break;
                          case 2:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
                          case 3:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                          case 4:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                          case 5:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                          case 6:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                          case 7:
                              return '<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                          case 8:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment(' + row.id + ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="' + row.id + '">RTO</button>&nbsp;&nbsp;<a href="' + url + '" target="_blank"><i class="fa fa-print" aria-hidden="true"></i></a>';
                          case 9:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order Created</button>';
                          case 10:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                          case 11:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                          case 12:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                          case 13:
                              return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                          default:
                              return '';
                      }
                  }
              }
          ],
          displayLength: 50,
          lengthMenu: [25, 50, 75, 100, 250],
          order: [[4, 'desc']], // Default sort by created_date
          language: {
              search: "",
              searchPlaceholder: "Search...",
              lengthMenu: "_MENU_",
              info: "Showing _START_ to _END_ of _TOTAL_ entries",
              infoEmpty: "Showing 0 to 0 of 0 entries",
              infoFiltered: "(filtered from _MAX_ total entries)"
          }
      });

      // Show/hide loader based on DataTable processing state
      dt_basic.on('processing.dt', function (e, settings, processing) {
          if (processing) {
              $('.loader-main').show();
          } else {
              $('.loader-main').hide();
          }
      });
  }

  function formatDate(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return `${day}-${month}-${year}`;
  }

  // Handle Apply button click
  $(document).on('click', '.btn-success', function() {
    updateUrlWithFilters();
    dt_basic.ajax.reload();
  });

  // Handle Clear button click
  $(document).on('click', '.btn-secondary', function() {
    // Clear filter input fields
    $('#reportrange').val('');
    $('#date-min').val('');
    $('#date-max').val('');
    $('#filterOrderIds').val('');
    $('#filterSearchQuery').val('');
    $('#filterAWBNOs').val('');
    $('#filterProductName').val('');
    $('#filterPaymentType').val('');

    // Clear URL parameters
    window.history.pushState({}, '', window.location.pathname);
    
    // Hide filter section
    $('#filterSection').hide();
    $('#toggleFiltersButton').find('span').text('{{ __("Filters") }}');
    $('#toggleFiltersButton').find('i').removeClass('bx-x').addClass('bx-filter');
    
    dt_basic.ajax.reload();
  });

  // Initialize filter visibility based on URL parameters
  function initializeFilterVisibility() {
    const hasFilters = hasActiveFilters();
    const filterSection = $('#filterSection');
    const toggleButton = $('#toggleFiltersButton');
    
    if (hasFilters) {
      filterSection.show();
      toggleButton.find('span').text('{{ __("Close") }}');
      toggleButton.find('i').removeClass('bx-filter').addClass('bx-x');
      populateFiltersFromUrl();
    } else {
      filterSection.hide();
      toggleButton.find('span').text('{{ __("Filters") }}');
      toggleButton.find('i').removeClass('bx-x').addClass('bx-filter');
    }
  }

  // Toggle filter section
  $('#toggleFiltersButton').on('click', function() {
    const filterSection = $('#filterSection');
    const isVisible = filterSection.is(':visible');
    
    filterSection.toggle();
    
    if (isVisible) {
      $(this).find('span').text('{{ __("Filters") }}');
      $(this).find('i').removeClass('bx-x').addClass('bx-filter');
    } else {
      $(this).find('span').text('{{ __("Close") }}');
      $(this).find('i').removeClass('bx-filter').addClass('bx-x');
    }
  });

  // Initialize on page load
  initializeFilterVisibility();

  // ajax call for courier api call

  // show pop up
  function myAjax($OrderId) {

    $('.btn-disable').prop('disabled', true);
    $.ajax({
      type: "GET",
      url: "{{ route('admin.token_generate') }}",
      data: {
        id: $OrderId,
        type: 'web'
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.btn-disable').prop('disabled', false);
        if (result.status) {
          $('.shipmentmodel').modal('toggle');
          $('.array-append').empty();
          $('.array-append').append(result.data.html);
          $('#shippingrate').val(result.shipping_charges);
        } else {
          alert(result.message);
        }

        $('.loader-main').hide();
      },
      error: function(result) {
        $('.btn-disable').prop('disabled', false);
        alert('error');
        $('.loader-main').hide();
      }
    });
  }

  // order create
  $("#idForm").submit(function(e) {

    e.preventDefault(); // avoid to execute the actual submit of the form.
    $('.btn-disable').prop('disabled', true);
    var form = $(this);

    $.ajax({
      type: "POST",
      url: "{{ route('admin.shipment_create') }}",
      data: form.serialize(),
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);
      }
    });

  });

  //order cancel
  function cancelOrder($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.cancel_order') }}",
      data: {
        id: $OrderId,
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  // pickupShipment
  function pickupShipment($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment') }}",
      data: {
        id: $OrderId,
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  // rto order
  function rtoShipment($OrderId) {
    $.ajax({
      type: "GET",
      url: "{{ route('admin.rto_shipment') }}",
      data: {
        id: $OrderId,
      },
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert(result.message);

        if (result.status)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  }

  $(document).on('click', '.schedule-pickup', function() {
    var newArray = [];
    $(".order-check-box:checked").each(function() {
      newArray.push($(this).attr('id'));
    });

    $.ajax({
      type: "GET",
      url: "{{ route('admin.pickup_shipment_selected',['orderId']) }}=" + newArray,
      // data: { 
      //     id: newArray,
      // },     
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);

        if (result.message != "")
          alert("Delivery Pickup API Message = " + result.message);
        if (result.message1 != "")
          alert("Xpressbee Pickup API Message = " + result.message1);

        if (result.status || result.status1)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  });

  $(document).on('click', '.cancel-order', function() {
    var newArray = [];
    $(".order-check-box:checked").each(function() {
      newArray.push($(this).attr('id'));
    });

    $.ajax({
      type: "GET",
      url: "{{ route('admin.cancelMultipleOrder',['orderId']) }}=" + newArray,
      dataType: "json",
      beforeSend: function() {
        $('.btn-disable').prop('disabled', true);
        $('.loader-main').show();
      },
      success: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        if (result.message != "")
          alert("Delivery Pickup API Message = " + result.message);
        if (result.message1 != "")
          alert("Xpressbee Pickup API Message = " + result.message1);

        if (result.status || result.status1)
          location.reload();
      },
      error: function(result) {
        $('.loader-main').hide();
        $('.btn-disable').prop('disabled', false);
        alert('error');
      }
    });
  });

  // delete courier
  // sjr add new function for delete courier 05-11-2023
  $(document).on('click', '.delete-shipment', function() {
    if (confirm("Are you sure?")) {
      var newArray = [];
      $(".order-check-box:checked").each(function() {
        newArray.push($(this).attr('id'));
      });

      $('.deleteOrder').prop('disabled', true);
      $.ajax({
        type: "GET",
        url: "{{ route('admin.deleteMultipleOrder') }}",
        data: {
          id: newArray,
        },
        dataType: "json",
        beforeSend: function() {
          $('.deleteOrder').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.deleteOrder').prop('disabled', false);
          if (result == 1) {
            alert("Data Delete Successfully.");
            location.reload();
          } else {
            alert("Data Not Deleted,Please Try Again.");
          }

          $('.loader-main').hide();
        },
        error: function(result) {
          $('.deleteOrder').prop('disabled', false);
          alert('error');
          $('.loader-main').hide();
        }
      });
    }
  });
  // sjr end

  $(document).on('click', '.shipping-charges-value', function() {
    var span = $(this);
    var input = span.siblings('.shipping-charges-input');
    span.hide();
    input.removeClass('d-none').show().focus();
  });

  $(document).on('blur', '.shipping-charges-input', function() {
    var input = $(this);
    var span = input.siblings('.shipping-charges-value');
    var newValue = input.val();
    var id = span.data('id');
    if (isNaN(newValue) || newValue === '' || Number(newValue) < 0) {
      toastr.info('Please enter a valid number for shipping charges.')
      input.val(span.text());
      input.addClass('d-none').hide();
      span.show();
      return;
    }
    if (newValue == span.text()) {
      input.addClass('d-none').hide();
      span.show();
      return;
    }
    // AJAX call to update shipping_charges
    $.ajax({
      url: "{{ route('admin.updateShippingCharges') }}",
      type: 'POST',
      data: {
        id: id,
        shipping_charges: newValue,
        _token: '{{ csrf_token() }}'
      },
      success: function(response) {
        if (response.status) {
          toastr.success(response.message);
          span.text(newValue);
        } else {
          toastr.error(response.message);
          input.val(span.text());
        }
        input.addClass('d-none').hide();
        span.show();
      },
      error: function() {
        toastr.error('Update failed.');
        input.val(span.text());
        input.addClass('d-none').hide();
        span.show();
      }
    });
  });

  $(document).on('keydown', '.shipping-charges-input', function(e) {
    if (e.key === 'Enter') {
      $(this).blur();
    } else if (e.key === 'Escape') {
      var input = $(this);
      var span = input.siblings('.shipping-charges-value');
      input.val(span.text());
      input.addClass('d-none').hide();
      span.show();
    }
  });

  $(document).on('click', '.weight-value', function() {
    var span = $(this);
    var input = span.siblings('.weight-input');
    span.hide();
    input.removeClass('d-none').show().focus();
  });

  $(document).on('blur', '.weight-input', function() {
    var input = $(this);
    var span = input.siblings('.weight-value');
    var newValue = input.val();
    var id = span.data('id');
    if (isNaN(newValue) || newValue === '' || Number(newValue) < 0) {
      toastr.info('Please enter a valid number for weight.');
      input.val(span.text());
      input.addClass('d-none').hide();
      span.show();
      return;
    }
    if (newValue == span.text()) {
      input.addClass('d-none').hide();
      span.show();
      return;
    }
    // AJAX call to update weight
    $.ajax({
      url: "{{ route('admin.updateWeight') }}",
      type: 'POST',
      data: {
        id: id,
        weight: newValue,
        _token: '{{ csrf_token() }}'
      },
      success: function(response) {
        if (response.status) {
          toastr.success(response.message);
          span.text(newValue);
        } else {
          toastr.error(response.message);
          input.val(span.text());
        }
        input.addClass('d-none').hide();
        span.show();
      },
      error: function() {
        toastr.error('Update failed.');
        input.val(span.text());
        input.addClass('d-none').hide();
        span.show();
      }
    });
  });

  $(document).on('keydown', '.weight-input', function(e) {
    if (e.key === 'Enter') {
      $(this).blur();
    } else if (e.key === 'Escape') {
      var input = $(this);
      var span = input.siblings('.weight-value');
      input.val(span.text());
      input.addClass('d-none').hide();
      span.show();
    }
  });

  // Bulk Ship Order Modal Logic
  $(document).on('click', '.bulk-ship-order', function() {
    // Collect selected order IDs
    var selectedOrderIds = [];
    $(".order-check-box:checked").each(function() {
      selectedOrderIds.push($(this).attr('order-no'));
    });

    // If none selected, alert
    if (selectedOrderIds.length === 0) {
      alert('Please select at least one order.');
      return;
    }

    // Populate modal with order boxes
    var $modal = $('.bulkordershipmentmodel');
    var $appendArea = $modal.find('.array-append');
    $appendArea.empty();
    selectedOrderIds.forEach(function(orderId) {
      $appendArea.append(
        '<div class="col-md-3 mb-2 order-status-box" data-order-id="' + orderId + '" style="padding:8px;border:1px solid #ccc;border-radius:5px;display:inline-block;margin-right:8px;">' +
          '<span class="order-id-label">Order ID: <b>' + orderId + '</b></span>' +
          '<span class="status-label ms-2"></span>' +
        '</div>'
      );
    });
    // Set hidden input with order IDs
    $modal.find('input[name="order_ids[]"]').remove();
    selectedOrderIds.forEach(function(orderId) {
      $modal.find('form').append('<input type="hidden" name="order_ids[]" value="' + orderId + '">');
    });
    // Show modal
    $modal.modal('show');
  });

  // Bulk order form submit
  $(document).on('submit', '#idForm1', function(e) {
    e.preventDefault();
    var $form = $(this);
    var orderIds = [];
    // Only include orders that are not already successful (i.e., not green background or not success status)
    $form.closest('.modal-content').find('.order-status-box').each(function() {
      var $box = $(this);
      // Check if this order is already successful (background is green or status-label has text-success)
      var isSuccess = $box.css('background-color') === 'rgb(212, 237, 218)' || $box.find('.status-label .text-success').length > 0;
      if (!isSuccess) {
        orderIds.push($box.data('order-id'));
      }
    });
    if (orderIds.length === 0) {
      alert('No pending or error orders to process.');
      $form.find('.btn-disable').prop('disabled', false);
      return;
    }
    var shippingRate = $form.find('input[name="shippingrate"]').val();
    var courierCompanyName = $form.find('input[name="courier_option"]:checked').val();
    var csrfToken = $form.find('input[name="_token"]').val();

    // Disable submit
    $form.find('.btn-disable').prop('disabled', true);

    // Sequentially process each order
    function processOrder(index) {
      if (index >= orderIds.length) {
        $form.find('.btn-disable').prop('disabled', false);
        // Check if all orders are successful
        var allSuccess = true;
        $form.closest('.modal-content').find('.order-status-box').each(function() {
          var $box = $(this);
          var isSuccess = $box.css('background-color') === 'rgb(212, 237, 218)' || $box.find('.status-label .text-success').length > 0;
          if (!isSuccess) {
            allSuccess = false;
            return false; // break loop
          }
        });
        if (allSuccess) {
          // Hide the modal
          $form.closest('.modal').modal('hide');
          // Refresh the page
          location.reload();
        }
        // If not all successful, do nothing (modal stays open)
        return;
      }
      var orderId = orderIds[index];
      var $box = $('.order-status-box[data-order-id="' + orderId + '"]');
      $box.css('background', '#f5f5f5');
      $box.find('.status-label').html('<span class="spinner-border spinner-border-sm text-secondary"></span>');
      $.ajax({
        url: "{{ route('admin.xpressbee_bulk_order_create') }}", // You must define this route in web.php
        type: 'POST',
        data: {
          order_id: orderId,
          shippingrate: shippingRate,
          _token: csrfToken,
          company: courierCompanyName,
        },
        success: function(response) {
          if (response.status) {
            $box.css('background', '#d4edda'); // green
            $box.find('.status-label').html('<span class="text-success">' + (response.message || 'Success') + '</span>');
          } else {
            $box.css('background', '#f8d7da'); // red
            $box.find('.status-label').html('<span class="text-danger">' + (response.message || 'Error') + '</span>');
          }
          processOrder(index + 1);
        },
        error: function(xhr) {
          $box.css('background', '#f8d7da'); // red
          $box.find('.status-label').html('<span class="text-danger">' + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error') + '</span>');
          processOrder(index + 1);
        }
      });
    }
    processOrder(0);
  });
});
function showRemittancesModelAll(element) {
    var order_id_value = $(element).attr('data-order-id'); // Get data-order-id from the clicked element
    $('#courierId').val(order_id_value); // Set the value of the courierId input
    $('.remittancesModel').modal('toggle'); // Toggle the modal
    $('#remittancesType').val('all'); // Set remittancesType to 'all'
}

function showRemittancesModelShow(element) {
    var order_id_value = $(element).attr('data-order-id'); // Get data-order-id from the clicked element
    $('#courierId').val(order_id_value);
    $.ajax({
        url: '/lost-couriers/' + order_id_value,
        method: 'GET',
        success: function(response) {
            if (response && response.lost_courier) {
              console.log(response.lost_courier);
              
                $('#viewLostDescription').text(response.lost_courier.lost_description || 'N/A');
                $('#viewLostAmount').text(response.lost_courier.lost_amount ? '₹' + response.lost_courier.lost_amount : 'N/A');
                if (response.lost_courier.lost_image) {
                    $('#viewLostImage').attr('src', '/storage/' + response.lost_courier.lost_image).show();
                    $('#noImage').hide();
                } else {
                    $('#viewLostImage').hide();
                    $('#noImage').show();
                }
                $('#viewLostCourierModal').modal('show');
            } else {
                $('#viewLostDescription').text('No details available');
                $('#viewLostAmount').text('N/A');
                $('#viewLostImage').hide();
                $('#noImage').show();
                $('#viewLostCourierModal').modal('show');
            }
        },
        error: function() {
            alert('Error fetching lost courier details.');
        }
    });
}
</script>
@endsection