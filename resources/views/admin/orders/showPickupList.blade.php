@extends('layouts/contentNavbarLayout')

@section('title', __('View Order'))

@section('page-style')
@endsection

@section('content')
<style>
@media print {
  .no-print {
    visibility: hidden;
    display:none;
  }
  .section-to-print {
    visibility: visible;
    margin-top: 12px !important;
    left: 0;
    top: 0;
  }
}
</style>
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="container-fluid section-to-print">
                <div class="row">
                    <div class="col-12">
                        <div class="callout callout-info" style="margin-bottom: -26px;">
                            <center><h5><strong>PICK LIST</strong></h5></center>
                            <div class="col-12">
                                <p class="mb-0">Selected Orders : {{ count($courier)}}</p><br>
                            </div>
                        </div>
                        
                        <div class="invoice mb-3">
                            <div class="row" style="margin-top: 11px;">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th><strong>SKU</th>
                                            <th><strong>Description</strong></th>
                                            <th><strong>Shelf</strong></th>
                                            <th><strong>Quantity</strong></th>
                                            <th><strong>Picked</strong></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @for ($j = 0; $j < count($courier); $j++)
                                            <tr>
                                                <td>{{ $courier[$j]->sku}}</td>
                                                <td>{{ $courier[$j]->name}}</td>
                                                <td></td>
                                                <td>{{ $courier[$j]->total_qty}}</td>
                                                <td></td>
                                            </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="col-12">
                                <p class="mb-0" style="float: right;margin-top: 7px;">Generated At: {{ date('d-m-Y H:i:s') }}</p><br>
                            </div>
                        </div>

                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')

<script>
$(document).ready(function() {
        window.print()
});
</script>
@endsection
