<!DOCTYPE html>
<html>
<head>
<style>
    @media print {
  .no-print {
    visibility: hidden;
  }
  #section-to-print {
    visibility: visible;
    /* position: absolute; */
    left: 0;
    top: 0;
  }
  p{
    margin:0 !important
  }
}
</style>
</head>
<body id="section-to-print">
<!-- <div>
  <img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" />
</div> -->
<table style="border: 1px solid;">
  <tr>
    <td style="width: 50%;">
      <div class="row">
        <p style="margin: 0 !important;"> To:</p>
        <p style="margin: 0 !important;"> {{ isset($packageSlipData->packages[0]->name)?$packageSlipData->packages[0]->name:''; }}</p>
        <p style="margin: 0 !important;"> {{ isset($packageSlipData->packages[0]->address)?$packageSlipData->packages[0]->address:''; }}</p>
        <p style="margin: 0 !important;"> {{ isset($packageSlipData->packages[0]->destination_city)?$packageSlipData->packages[0]->destination_city:''; }},{{ isset($packageSlipData->packages[0]->customer_state)?$packageSlipData->packages[0]->customer_state:''; }}</p>
        <p style="margin: 0 !important;"> pin:{{ isset($packageSlipData->packages[0]->pin)?$packageSlipData->packages[0]->pin:''; }}</p>
      </div>
    </td>
    <td style="width: 50%;background-color: black;"><img src="{{ asset('storage/img/delievry_logo.png')}}" alt="No Data Found"/></td>
  </tr>
  <tr>
    <td colspan="2" style="border: 1px solid; font-size: 19px;"><b>{{ isset($packageSlipData->packages[0]->pt)?$packageSlipData->packages[0]->pt:''; }} : {{ isset($packageSlipData->packages[0]->cod)?$packageSlipData->packages[0]->cod:0; }}</b></td>
  </tr>
  <tr style="border: 1px solid;">
    <td style="border: 1px solid;">
    Order No : {{ isset($packageSlipData->packages[0]->oid)?$packageSlipData->packages[0]->oid:''; }}
    </td>
    <td style="border: 1px solid;" colspan="2"><img src="{{ isset($packageSlipData->packages[0]->oid_barcode)?$packageSlipData->packages[0]->oid_barcode:''; }}" alt="No Data Found" /></td>
  </tr>
  <tr style="border: 1px solid;">    
    <td style="border: 1px solid;" colspan="2">
      <center><img src="{{ isset($packageSlipData->packages[0]->barcode)?$packageSlipData->packages[0]->barcode:''; }}" alt="No Data Found" /></center>
    </td>
  </tr>
  <tr style="border: 1px solid;">
    <td colspan="2">product detail</td>
  </tr>
  <tr>
    <td colspan="2">
    <table style="border: 1px solid;width: 100%;">
      <tbody>
        <tr style="text-align: left;">
          <th>Item Name</th>
          <th>Qty.</th>
          <th>Amount</th>
        </tr>
        @php
          $orderTotalAmount = 0;
        @endphp
        @for ($i = 0; $i < count($courierProductData); $i++)
        <tr>
          <td>{{ $courierProductData[$i]->name}}</td>
          <td>{{ $courierProductData[$i]->qty}}</td>
          <td>{{ ($courierProductData[$i]->amount * $courierProductData[$i]->qty)}}</td>
          @php
            $orderTotalAmount =$orderTotalAmount + ($courierProductData[$i]->amount * $courierProductData[$i]->qty)
          @endphp
        </tr>
        @endfor
      </tbody>
      <tfoot>
        <tr>
          <td>Extra Charge</td>
          <td></td>
          <td>{{isset($packageSlipData->packages[0]->cod) && $packageSlipData->packages[0]->pt == 'COD'?$packageSlipData->packages[0]->cod - $orderTotalAmount:0}}</td>
        </tr>
        <tr>
          <td>Order Total</td>
          <td></td>
          <td>{{(isset($packageSlipData->packages[0]->cod) && $packageSlipData->packages[0]->pt == 'COD'?$packageSlipData->packages[0]->cod - $orderTotalAmount:0) + $orderTotalAmount}}</td>
        </tr>
      </tfoot>
    </table>
    </td>
  </tr>
  <tr>
    <td colspan="2">
      <div class="row">
        <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
        <p style="margin: 0 !important;"> GLOBAL NETWORK</p>
        <p style="margin: 0 !important;"> Shop SURAT, GUJARAT, India - 395009</p>
        <p style="margin: 0 !important;"> Mobile No.: 8690690690</p>
      </div>
    </td>
  </tr>
  <tr>
    <td colspan="2">
      <div class="row">
        <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
        <p style="margin: 0 !important;"> GLOBAL NETWORK Shop SURAT, gujarat, India - 395009</p>
        <p style="margin: 0 !important;"> Mobile No.: 8690690690 GST No: 24ARRPP0411G1ZZ</p>
      </div>
    </td>
  </tr>
</table>
<!-- <div class="pull-right no-print">
    <a class="btn btn-primary" href="{{route('admin.labelDownload',['orderId'=>$courierDetailsNew[0]->id])}}">Download PDF</a>
</div> -->
<div class="pull-right no-print" style="margin-top: 10px;">
  <button class="btn btn-primary shipnowbtn" style="margin-left: 109px;padding: 10px;width: 8%;" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
</div>
</body>
</html>
