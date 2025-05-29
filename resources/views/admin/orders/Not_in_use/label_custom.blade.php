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
@php
  $logoName = config('variables.logo');;
@endphp
<body id="section-to-print">
  <div class="row p-3">
    <div class="col-md-6 col-6 mt-2">
      <table style="border: 1px solid;">
        <tr style="max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>samundar</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> AAE JIVADNI APARTMENT ROOM NO 204 AAI JIVADNI APARTMENT GURUDA RSHSN NAGAR MUMBADEVI COLONY DIVA MAHARASHTRA,</p>
              <p style="margin: 0 !important;font-size: 12px !important;">surat,gujarat pin:395010</p>
              <p style="margin: 0 !important;font-size: 12px !important;">MOBILE NO: 1111111111</p>
            </div>
          </td>
          <td style="width: 20%;"><img src="{{ asset('storage/img/'.$logoName)}}" alt="No Data Found" style="height: 52px;width: 141px;"></td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> Jul 27,2023</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b>1234678888</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Company Name.<b>Xpressbee</b></p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center>
            <!-- <img src="data:image/png;base64,{{DNS1D::getBarcodePNG('8989', 'C39+',true)}}" alt="No Data Found" style="height: 47px;width: 139px;"> -->
            <img src="data:image/png;base64,{{DNS1D::getBarcodePNG('1234567', 'C128',1,70,array(0,0,0),true)}}" alt="No Data Found" style="height: 47px;width: 139px;">
          </center>
          </td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"> <b> PAID</b></p>
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"><b>1200</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;margin-left: 20% !important;">WEIGHT: 0.5 KG</p>
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            <img src="data:image/png;base64,{{DNS1D::getBarcodePNG('1234567', 'C128',1,70,array(0,0,0),true)}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <!-- <img src="{{ asset('storage/img/barcode111.png')}}" alt="No Data Found" style="height: 47px;width: 139px;"> -->
            <p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): 42 X 34 X 16</p>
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
              <tr>
                <td>cloth</td>
                <td>12</td>
                <td>12000</td>          
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td>Extra Charge</td>
                <td></td>
                <td>1200</td>
              </tr>
              <tr>
                <td>Order Total</td>
                <td></td>
                <td>1500</td>
              </tr>
            </tfoot>
          </table>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK</p>
              <p style="margin: 0 !important;"> Shop SURAT, GUJARAT, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690</p>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK Shop SURAT, gujarat, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690 GST No: 24ARRPP0411G1ZZ</p>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <div class="col-md-6 col-6 mt-2">
      <table style="border: 1px solid;">
        <tr style="max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>samundar</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> AAE JIVADNI APARTMENT ROOM NO 204 AAI JIVADNI APARTMENT GURUDA RSHSN NAGAR MUMBADEVI COLONY DIVA MAHARASHTRA, ,</p>
              <p style="margin: 0 !important;font-size: 12px !important;"> surat,gujarat pin:395010</p>
            </div>
          </td>
          <td style="width: 20%;"><img src="{{ asset('storage/img/'.$logoName)}}" alt="No Data Found" style="height: 52px;width: 141px;"></td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> Jul 27,2023</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b>1234678888</b></p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center><img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;"></td></center>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"> <b> PAID</b></p>
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"><b>1200</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;margin-left: 20% !important;">WEIGHT: 0.5 KG</p>
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            <img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): 42 X 34 X 16</p>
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
              <tr>
                <td>cloth</td>
                <td>12</td>
                <td>12000</td>          
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td>Extra Charge</td>
                <td></td>
                <td>1200</td>
              </tr>
              <tr>
                <td>Order Total</td>
                <td></td>
                <td>1500</td>
              </tr>
            </tfoot>
          </table>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK</p>
              <p style="margin: 0 !important;"> Shop SURAT, GUJARAT, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690</p>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK Shop SURAT, gujarat, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690 GST No: 24ARRPP0411G1ZZ</p>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <div class="col-md-6 col-6 mt-2">
      <table style="border: 1px solid;">
        <tr style="max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>samundar</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> AAE JIVADNI APARTMENT ROOM NO 204 AAI JIVADNI APARTMENT GURUDA RSHSN NAGAR MUMBADEVI COLONY DIVA MAHARASHTRA, ,</p>
              <p style="margin: 0 !important;font-size: 12px !important;"> surat,gujarat pin:395010</p>
            </div>
          </td>
          <td style="width: 20%;"><img src="{{ asset('storage/img/'.$logoName)}}" alt="No Data Found" style="height: 52px;width: 141px;"></td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> Jul 27,2023</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b>1234678888</b></p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center><img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;"></td></center>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"> <b> PAID</b></p>
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"><b>1200</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;margin-left: 20% !important;">WEIGHT: 0.5 KG</p>
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            <img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): 42 X 34 X 16</p>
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
              <tr>
                <td>cloth</td>
                <td>12</td>
                <td>12000</td>          
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td>Extra Charge</td>
                <td></td>
                <td>1200</td>
              </tr>
              <tr>
                <td>Order Total</td>
                <td></td>
                <td>1500</td>
              </tr>
            </tfoot>
          </table>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK</p>
              <p style="margin: 0 !important;"> Shop SURAT, GUJARAT, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690</p>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK Shop SURAT, gujarat, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690 GST No: 24ARRPP0411G1ZZ</p>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <div class="col-md-6 col-6 mt-2">
      <table style="border: 1px solid;">
        <tr style="max-height: 125px !important;">
          <td style="width: 80%;">
            <div class="row p-1">
              <p style="margin: 0 !important;font-size: 12px"> <b> To:</b></p>
              <p style="margin: 0 !important;font-size: 12px"><b>samundar</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;"> AAE JIVADNI APARTMENT ROOM NO 204 AAI JIVADNI APARTMENT GURUDA RSHSN NAGAR MUMBADEVI COLONY DIVA MAHARASHTRA, ,</p>
              <p style="margin: 0 !important;font-size: 12px !important;"> surat,gujarat pin:395010</p>
            </div>
          </td>
          <td style="width: 20%;"><img src="{{ asset('storage/img/'.$logoName)}}" alt="No Data Found" style="height: 52px;width: 141px;"></td>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50% !important;">
            <div class="row" style="margin-left: 2px;">
              <p style="margin: 0 !important;font-size: 12px;"> Order Date<b> Jul 27,2023</b></p>
              <p style="margin: 0 !important;font-size: 12px;">Invoice No.<b>1234678888</b></p>
            </div>
          </td>
          <td style="width: 50% !important;padding: 5px;">
          <center><img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;"></td></center>
        </tr>
        <tr style="max-height: 125px !important;border-color: black !important" class="border-top">
          <td style="width: 50%;">
            <div class="row">
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"> <b> PAID</b></p>
              <p style="margin: 0 !important;font-size: 12px;margin-left: 29% !important;"><b>1200</b></p>
              <p style="margin: 0 !important;font-size: 12px !important;margin-left: 20% !important;">WEIGHT: 0.5 KG</p>
            </div>
          </td>
          <td style="width: 50%;padding: 5px;">
          <center>
            <img src="{{ asset('storage/img/barcode.png')}}" alt="No Data Found" style="height: 47px;width: 139px;">
            <p style="margin: 0 !important;font-size: 12px !important;margin-left: -27% !important;">Dimensions (cm): 42 X 34 X 16</p>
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
              <tr>
                <td>cloth</td>
                <td>12</td>
                <td>12000</td>          
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td>Extra Charge</td>
                <td></td>
                <td>1200</td>
              </tr>
              <tr>
                <td>Order Total</td>
                <td></td>
                <td>1500</td>
              </tr>
            </tfoot>
          </table>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Consignor Information:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK</p>
              <p style="margin: 0 !important;"> Shop SURAT, GUJARAT, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690</p>
            </div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div class="row p-1" style="font-size: 10px !important;">
              <p style="margin: 0 !important;"> <b>Pickup and Return Address:</b></p>
              <p style="margin: 0 !important;"> GLOBAL NETWORK Shop SURAT, gujarat, India - 395009</p>
              <p style="margin: 0 !important;"> Mobile No.: 8690690690 GST No: 24ARRPP0411G1ZZ</p>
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
