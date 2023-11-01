<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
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

  .font-size10{    
    font-size: 10px !important;
  }
}
</style>
</head>
<body id="section-to-print">
  <div class="row p-3">
    <div class="col-md-6 col-6 mt-2">
      <table style="border: 1px solid;">
        <tr style="max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>{{ isset($courierShippingData[0]->first_name)?$courierShippingData[0]->first_name.' '.$courierShippingData[0]->last_name:''; }}</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> {{ isset($courierShippingData[0]->address_1)?$courierShippingData[0]->address_1.','.$courierShippingData[0]->address_2:''; }},</p>
              <p style="margin: 0 !important;font-size: 12px !important;">{{ isset($courierShippingData[0]->city)?$courierShippingData[0]->city:''; }},{{ isset($courierShippingData[0]->state)?$courierShippingData[0]->state:''; }} pin:{{ isset($courierShippingData[0]->pin_code)?$courierShippingData[0]->pin_code:''; }}</p>
              <p style="margin: 0 !important;font-size: 12px !important;">MOBILE NO: {{ isset($courierShippingData[0]->phone)?$courierShippingData[0]->phone:''; }}</p>
            </div>
          </td>
          <td style="width: 20%;"><img src="{{ asset('storage/img/logo.svg')}}" alt="No Data Found" style="height: 52px;width: 141px;"></td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> {{ isset($courierDetailsNew[0]->created_at)?date_format(date_create($courierDetailsNew[0]->created_at),"M d,Y"):date('M d,Y'); }}</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b> {{ isset($courierDetailsNew[0]->vendor_order_no) && $courierDetailsNew[0]->vendor_order_no > 0?$courierDetailsNew[0]->vendor_order_no:$courierDetailsNew[0]->order_id; }}</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Company Name. <b>{{ isset($courierDetailsNew[0]->courier_company)?strtoupper($courierDetailsNew[0]->courier_company):''; }}</b></p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center>
            <img src="data:image/png;base64,{{DNS1D::getBarcodePNG(isset($courierDetailsNew[0]->vendor_order_no) && $courierDetailsNew[0]->vendor_order_no > 0?$courierDetailsNew[0]->vendor_order_no:$courierDetailsNew[0]->order_id, 'C128',1,70,array(0,0,0),true)}}" alt="No Data Found" style="height: 47px;width: 139px;">
          </center>
          </td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;margin-left: 5% !important;"> <b> {{ isset($courierDetailsNew[0]->payment_method)?strtoupper($courierDetailsNew[0]->payment_method):''; }}</b></p>
              <p style="margin: 0 !important;margin-left: 5% !important;"><b> {{ isset($courierProductData[0]->amount)?$courierProductData[0]->amount:''; }}</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;margin-left: 5% !important;">WEIGHT: {{ isset($courierDetailsNew[0]->weight) && $courierDetailsNew[0]->weight > 0?($courierDetailsNew[0]->weight/1000):''; }} KG</p>
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            <img src="data:image/png;base64,{{DNS1D::getBarcodePNG(isset($courierDetailsNew[0]->awb_number)?$courierDetailsNew[0]->awb_number:'', 'C128',1,70,array(0,0,0),true)}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): {{ !empty($courierDetailsNew)?$courierDetailsNew[0]->length.'*'.$courierDetailsNew[0]->breadth.'*'.$courierDetailsNew[0]->height:''; }}</p>
          </td></center>
        </tr>        
        <tr>
          <td colspan="2">
          <table style="border: 1px solid;width: 100%;font-size: 12px;" class="p-1">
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
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
              <p style="margin: 0 !important;"> {{ !empty($settingData) && $settingData[0]->company_name !=""?$settingData[0]->company_name:'Globle Network'; }}</p>
              <p style="margin: 0 !important;"> {{ !empty($settingData) && $settingData[0]->company_address !=""?$settingData[0]->company_address:'Shop SURAT, GUJARAT, India - 395009'; }}</p>
              <p style="margin: 0 !important;"> Mobile No.: {{ !empty($settingData) && $settingData[0]->company_mobile_no !=""?$settingData[0]->company_mobile_no:'8690690690'; }}</p>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
              <p style="margin: 0 !important;"> {{ !empty($settingData) && $settingData[0]->company_name !=""?$settingData[0]->company_name:'Globle Network'; }}</p>
              <p style="margin: 0 !important;"> {{ !empty($settingData) && $settingData[0]->company_address !=""?$settingData[0]->company_address:'Shop SURAT, GUJARAT, India - 395009'; }}</p>
              <p style="margin: 0 !important;"> Mobile No.: {{ !empty($settingData) && $settingData[0]->company_mobile_no !=""?$settingData[0]->company_mobile_no:'8690690690'; }} GST No: {{ !empty($settingData) && $settingData[0]->company_gst_no !=""?$settingData[0]->company_gst_no:'24ARRPP0411G1ZZ'; }}</p>
            </div>
          </td>
        </tr>
      </table>
    </div>
  </div>

<div class="pull-right no-print" style="margin-top: 10px;">
  <button class="btn btn-primary shipnowbtn" style="margin-left: 109px;padding: 10px;width: 8%;" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</html>
