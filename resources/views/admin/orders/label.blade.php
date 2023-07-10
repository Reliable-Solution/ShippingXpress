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
}
</style>
</head>
<body id="section-to-print">
<div>
  <img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" />
</div>
<table style="border: 1px solid;">
  <tr>
    <td><img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" /></td>
    <td><img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" /></td>
  </tr>
  <tr>
    <td><img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" /></td>
  </tr>
</table>
<!-- <div class="pull-right no-print">
    <a class="btn btn-primary" href="{{route('admin.labelDownload',['orderId'=>$courierDetailsNew[0]->id])}}">Download PDF</a>
</div> -->
<div class="pull-right no-print">
  <button class="btn btn-primary shipnowbtn" onclick="window.print();"><i class="fas fa-package-variant-closed"></i> {{ __('Print') }}</button>
</div>
</body>
</html>
