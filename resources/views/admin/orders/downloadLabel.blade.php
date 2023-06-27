<!DOCTYPE html>
<html>
<body>
<div>
  @php
    $file = "data:image/png;base64,".base64_encode(file_get_contents($courierDetailsNew[0]->label));
  @endphp
  <h1>{{$file}}</h1>
  <img src="{{ $file}}" alt="No Data Found" />
  <img src="{{ $courierDetailsNew[0]->label}}" alt="No Data Found" />
</div>
<div class="pull-right">
    <a class="btn btn-primary" href="{{route('admin.labelDownload',['orderId'=>$courierDetailsNew[0]->id])}}">Download PDF</a>
</div>

</body>
</html>
