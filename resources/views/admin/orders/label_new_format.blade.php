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
            left: 0;
            top: 0;
        }
        p {
            margin: 0 !important;
        }
        .font-size10 {
            font-size: 10px !important;
        }
        .label-container {
            width: 400px !important;
            height: 600px !important;
            margin: 0 auto !important;
            page-break-after: always;
            float: none !important;
            box-sizing: border-box;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .row {
            margin: 0 !important;
            padding: 0 !important;
        }
        .label-row {
            margin-bottom: 0 !important;
        }
        @page {
            size: A4;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            background: #fff;
        }
    }
    /* For screen preview, center the label as well */
    .label-container {
        width: 400px;
        height: 600px;
        margin: 30px auto;
        float: none;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
</head>
<body id="section-to-print">
    @php
      $logoName = config('variables.logo');;
    @endphp
  <div class="row label-row">
  @for ($i = 0; $i < count($courierDetailsNew); $i++)
    @php
    $topspace="";
    @endphp

    @if($i>0 && $i%4 == 0)
      @php
      //$topspace = "margin-top: 155px !important;";
      @endphp
    @endif
    @if($topspace !="")
    <div class="col-md-12 col-12" style="{{$topspace}}"></div>
    @endif
    <div class="col-md-6 col-6 label-container">
      <table style="border: 1px solid; height: 100%; width: 100%;">
        <tr style="max-height: 125px !important;max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>{{ isset($courierShippingData[$i]->first_name)?$courierShippingData[$i]->first_name.' '.$courierShippingData[$i]->last_name:''; }}</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> {{ isset($courierShippingData[$i]->address_1)?$courierShippingData[$i]->address_1.','.$courierShippingData[$i]->address_2:''; }},</p>
              <p style="margin: 0 !important;font-size: 12px !important;">{{ isset($courierShippingData[$i]->city)?$courierShippingData[$i]->city:''; }},{{ isset($courierShippingData[$i]->state)?$courierShippingData[$i]->state:''; }} pin:{{ isset($courierShippingData[$i]->pin_code)?$courierShippingData[$i]->pin_code:''; }}</p>
              <p style="margin: 0 !important;font-size: 12px !important;">MOBILE NO: {{ isset($courierShippingData[$i]->phone)?$courierShippingData[$i]->phone:''; }}</p>
            </div>
          </td>
          <td style="width: 20%;">
            {{-- @php
              $profilePhoto = '';
              if (isset($courierDetailsNew[$i]->profile_photo_path) && !empty($courierDetailsNew[$i]->profile_photo_path)) {
                  $photoPath = public_path($courierDetailsNew[$i]->profile_photo_path);
                  if (file_exists($photoPath)) {
                      $profilePhoto = asset($courierDetailsNew[$i]->profile_photo_path);
                  }
              }
            @endphp --}}
            {{-- @if(!empty($profilePhoto))
              <img src="{{ $profilePhoto }}" alt="No Data Found" style="height: 52px;width: 141px;">
            @else
              <img src="{{ asset('/img/'.$logoName) }}" alt="No Data Found" style="height: 52px;width: 141px;">
            @endif --}}
            @php
              // Get initials from vendor name (handles single and multiple words)
              $fullName = isset($courierDetailsNew[$i]->vendor_name) ? trim($courierDetailsNew[$i]->vendor_name) : '';
              $initials = '';
              if ($fullName !== '') {
              $words = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY);
              if (count($words) > 1) {
                // Take first letter of first and last word
                $initials = mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1);
              } else {
                // Take first two letters of the single word
                $initials = mb_substr($words[0], 0, 2);
              }
              $initials = strtoupper($initials);
              }
            @endphp
            {{-- <div style="display: flex; align-items: center; justify-content: center; height: 52px; width: 141px; background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); border-radius: 12px; box-shadow: 0 2px 8px rgba(80,80,120,0.10); font-size: 32px; font-weight: bold; color: #fff; letter-spacing: 2px; border: 2px solid #fff;">
              <span style="text-shadow: 1px 2px 6px rgba(0,0,0,0.15);">{{ $initials }}</span>
            </div> --}}
            {{-- background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); --}}
            <div style="
                display: flex;
                align-items: center;
                justify-content: center;
                height: 115px;
                width: 143px;
                padding: 6px 10px;
                border-radius: 32px;
                box-shadow: 0 2px 8px rgba(80,80,120,0.10);
                font-size: 13px;
                font-weight: bold;
                color: #000;
                letter-spacing: 1px;
                border: 2px solid #000;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                text-align: center;
                text-shadow: 1px 2px 6px rgba(0,0,0,0.15);
                overflow: hidden;
                word-break: break-word;
                text-transform: uppercase;
              ">
              {{-- background: linear-gradient(135deg, #f99b56 0%, #e59e56 100%); --}}
              <span style="display: block; width: 100%;">
              @if(isset($courierDetailsNew[$i]->courier_logo) && !empty($courierDetailsNew[$i]->courier_logo))
                  @switch($courierDetailsNew[$i]->courier_company)
                      @case('delhivery')
                          @php $style = 'height: 120px; width: auto; max-width: 135px;' @endphp
                          @break
                      @case('ekart')
                          @php $style = 'height: 120px; width: auto; max-width: 135px;' @endphp
                          @break
                      @case('xpressbees')
                          @php $style = 'height: 36px; width: auto; max-width: 125px;' @endphp
                          @break
                      @case('dtdc')
                          @php $style = 'height: 60px; width: auto; max-width: 130px;' @endphp
                          @break
                      @default
                          @php $style = 'height: 80px; width: auto; max-width: 125px;' @endphp
                  @endswitch

                  <img 
                      src="{{ asset('img/' . $courierDetailsNew[$i]->courier_logo) }}" 
                      alt="{{ $courierDetailsNew[$i]->courier_company ?? 'Courier' }}" 
                      style="{{ $style }}"
                  >
              @endif              
            </span>
            </div>
          </td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              @if(isset($courierDetailsNew[$i]->seller_name) && !is_null($courierDetailsNew[$i]->seller_name) && $courierDetailsNew[$i]->seller_name !== '')
                <p style="margin: 0 !important;font-size: 12px;"> Seller Name<b> {{ $courierDetailsNew[$i]->seller_name }}</b></p>
              @endif
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> {{ isset($courierDetailsNew[$i]->created_at)?date_format(date_create($courierDetailsNew[$i]->created_at),"M d,Y"):date('M d,Y'); }}</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b> {{ isset($courierDetailsNew[$i]->vendor_order_no) && $courierDetailsNew[$i]->vendor_order_no > 0?$courierDetailsNew[$i]->vendor_order_no:$courierDetailsNew[$i]->order_id; }}</b></p>
              <p style="margin: 0 !important;font-size: 12px;display: flex;align-items: center;">
                Company Name. <b>{{ isset($courierDetailsNew[$i]->courier_company)?strtoupper($courierDetailsNew[$i]->courier_company):''; }}</b></br>
              </p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center>
            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG(isset($courierDetailsNew[$i]->vendor_order_no) && $courierDetailsNew[$i]->vendor_order_no > 0 ? $courierDetailsNew[$i]->vendor_order_no : $courierDetailsNew[$i]->order_id, 'C128', 1, 70, [0,0,0], false) }}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin:0;font-size:13px;font-weight:bold;letter-spacing:2px;line-height:1.2;">
              {{ isset($courierDetailsNew[$i]->vendor_order_no) && $courierDetailsNew[$i]->vendor_order_no > 0 ? $courierDetailsNew[$i]->vendor_order_no : $courierDetailsNew[$i]->order_id }}
            </p>
          </center>
          </td>
        </tr>
        @php
          $orderTotalAmount = 0;
          $codOrderTotalAmount = 0;
          $courierProductSql="SELECT * FROM `courier_products` WHERE courier_id='".$courierDetailsNew[$i]->id."'";
          $courierProductData = DB::select($courierProductSql);
        @endphp
        @for ($k = 0; $k < count($courierProductData); $k++)
          @php
              $codOrderTotalAmount = $codOrderTotalAmount + ($courierProductData[$k]->amount * $courierProductData[$k]->qty)
          @endphp
        @endfor
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;margin-left: 5% !important;"> <b> {{ isset($courierDetailsNew[$i]->payment_method)?strtoupper($courierDetailsNew[$i]->payment_method):''; }}</b> - <b> {{ $codOrderTotalAmount; }}</b> </p>
              {{-- <p style="margin: 0 !important;margin-left: 5% !important;"><b> {{ $codOrderTotalAmount; }}</b></p> --}}
              {{--<p style="margin: 0 !important;font-size: 12px !important;margin-left: 5% !important;">WEIGHT: {{ isset($courierDetailsNew[$i]->weight) && $courierDetailsNew[$i]->weight > 0?($courierDetailsNew[$i]->weight/1000):''; }} KG</p>--}}
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            @if(isset($courierDetailsNew[$i]->awb_number))
            <img src="data:image/png;base64,{{DNS1D::getBarcodePNG(isset($courierDetailsNew[$i]->awb_number)?$courierDetailsNew[$i]->awb_number:'', 'C128',1,70,array(0,0,0),false)}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin:0;font-size:13px;font-weight:bold;letter-spacing:2px;line-height:1.2">
              {{ isset($courierDetailsNew[$i]->awb_number)?$courierDetailsNew[$i]->awb_number:''; }}
            </p>
            @endif
            {{--<p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): {{ !empty($courierDetailsNew)?$courierDetailsNew[$i]->length.'*'.$courierDetailsNew[$i]->breadth.'*'.$courierDetailsNew[$i]->height:''; }}</p>--}}
          </td></center>
        </tr>
        <tr>
          <td colspan="2">
          <table style="border-color: black !important; width: 100%;font-size: 12px;" class="border-top">
            <tbody>
              <tr>
                <th>Item Name</th>
                <th>Qty.</th>
                <th>Amount</th>
              </tr>
              @for ($j = 0; $j < count($courierProductData); $j++)
              <tr>
                <td>{{ $courierProductData[$j]->name}}</td>
                <td>{{ $courierProductData[$j]->qty}}</td>
                <td>{{ ($courierProductData[$j]->amount * $courierProductData[$j]->qty)}}</td>
                @php
                  $orderTotalAmount =$orderTotalAmount + ($courierProductData[$j]->amount * $courierProductData[$j]->qty)
                @endphp
                </tr>
              @endfor
            </tbody>
            <tfoot>
              <tr>
                <td>Extra Charge</td>
                <td></td>
                <td>{{isset($packageSlipData->packages[$i]->cod) && $packageSlipData->packages[$i]->pt == 'COD'?$packageSlipData->packages[$i]->cod - $orderTotalAmount:0}}</td>
              </tr>
              <tr>
                <td>Order Total</td>
                <td></td>
                <td>{{(isset($packageSlipData->packages[$i]->cod) && $packageSlipData->packages[$i]->pt == 'COD'?$packageSlipData->packages[$i]->cod - $orderTotalAmount:0) + $orderTotalAmount}}</td>
              </tr>
            </tfoot>
          </table>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <table style="width: 100%; border-color: black !important;" class="border-top">
              <tr>
                <td style="width: 50%; border-right: 1px solid #000; padding: 5px;">
                  <div style="font-size: 10px !important;">
                    <p style="margin: 0 !important; font-weight: bold;">Seller Information:</p>
                    <p style="margin: 0 !important;">{{ !empty($courierDetailsNew) && $courierDetailsNew[$i]->vendor_name !=""?$courierDetailsNew[$i]->vendor_name:'Globle Network'; }}</p>
                    <p style="margin: 0 !important;">{{ !empty($courierDetailsNew) && $courierDetailsNew[$i]->vendor_email !=""?$courierDetailsNew[$i]->vendor_email:'8690690690'; }}</p>
                    <p style="margin: 0 !important;">Mobile No.: {{ !empty($courierDetailsNew) && $courierDetailsNew[$i]->vendor_mobile_no !=""?$courierDetailsNew[$i]->vendor_mobile_no:'8690690690'; }}</p>
                  </div>
                </td>
                <td style="width: 50%; padding: 5px;">
                  <div style="font-size: 10px !important;">
                    <p style="margin: 0 !important; font-weight: bold;">Pickup and Return Address:</p>
                    <p style="margin: 0 !important;">{{ !empty($courierDetailsNew) && isset($courierDetailsNew[$i]->warehouse_name) && $courierDetailsNew[$i]->warehouse_name !=""?$courierDetailsNew[$i]->warehouse_name:'Shipping Xpress'; }}</p>
                    <p style="margin: 0 !important;">{{ !empty($courierDetailsNew) && isset($courierDetailsNew[$i]->warehouse_address) && $courierDetailsNew[$i]->warehouse_address !=""?$courierDetailsNew[$i]->warehouse_address.', '.$courierDetailsNew[$i]->warehouse_city.', '.$courierDetailsNew[$i]->warehouse_state.' - '.$courierDetailsNew[$i]->warehouse_pin_code:'Shop SURAT, GUJARAT, India - 395009'; }}</p>
                    <p style="margin: 0 !important;">Mobile No.: {{ !empty($courierDetailsNew) && isset($courierDetailsNew[$i]->warehouse_phone) && $courierDetailsNew[$i]->warehouse_phone !=""?$courierDetailsNew[$i]->warehouse_phone:'8690690690'; }}</p>
                    <!-- <p style="margin: 0 !important;">GST No: {{ !empty($courierDetailsNew) && isset($courierDetailsNew[$i]->warehouse_gst_no) && $courierDetailsNew[$i]->warehouse_gst_no !=""?$courierDetailsNew[$i]->warehouse_gst_no:'24ARRPP0411G1ZZ'; }}</p> -->
                  </div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        {{--  --}}
        <tr>
          <td colspan="2">
            <table style="width: 100%; border-collapse: collapse;">
              <tr>
                <td colspan="2" style="border-top: 1px solid #000; padding: 5px;">
                  <div style="text-align: center; margin-top: 3px;font-size: 13px !important;">
                    <p style="margin: 0 !important;font-weight: 700;font-size: 13px;line-height: 1;">Powered By  Shipping Xpress</p>
                  </div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
        {{--  --}}
      </table>
    </div>
  @endfor
  </div>

<div class="pull-right no-print" style="margin-top: 10px;">
  <button class="btn btn-primary shipnowbtn" style="margin-left: 109px;padding: 10px;width: 8%;" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script>
  $(document).ready(function() {
        window.print()
  });
</script>

</html>
