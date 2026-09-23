<?php

namespace App\Http\Controllers;

use Auth;
use Session;
use DataTables;
use App\Models\Courier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\VendorPaymentRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\TrackingHistory;
use App\Models\VendorDetail;
use App\Services\ClientCodeService;
use App\Models\DemoVideo;
use App\Models\Otp;
use Illuminate\Support\Facades\Validator;
use App\Helpers\NotificationHelper;
use App\Models\ShopifyIntegration;
use App\Services\ShopifyService;
use App\Services\SmsService;
use App\Models\RateCart;
use App\Models\VendorRateCartAssignment;
use App\Models\Warehouse;

class HomeController extends Controller
{

    protected ClientCodeService $clientCodeService;

    public function __construct(ClientCodeService $clientCodeService)
    {
        $this->clientCodeService = $clientCodeService;
    }

  public function index()
  {
      if (Auth::check() && (Auth::user()->hasRole('Admin') || Auth::user()->type == 1 || Auth::user()->type == 2)) {
      $startDate = isset($_GET['startDate'])?$_GET['startDate']:'';
      $endDate = isset($_GET['endDate'])?$_GET['endDate']:'';
      $category = isset($_GET['category']) ? $_GET['category'] : '';

      $str="";
      if($startDate !="" && $endDate !="")
      {
          $str = "AND couriers.created_at >= '$startDate 00:00:00' AND couriers.created_at <= '$endDate 23:59:59'";
      }

      $categoryStr = "";
      if($category != "") {
          $categoryStr = "AND couriers.courier_category = '$category'";
      }

      $userType = Auth::user()->type;
      $userId = Auth::id();
      $vendorData ="";
      if($userType == 1)
      {
         $vendorData = 'AND couriers.vendor_id ='.$userId;
      }
      $totalShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_type='forward' $str $categoryStr $vendorData");
      $totalPendingShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status=0 $str $categoryStr $vendorData");

      $totalReadytoPickupShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status IN (1,3,4) $str $categoryStr $vendorData");
      $inTransitShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status IN (5, 6) $str $categoryStr $vendorData");
      $outForDeliveryShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status = 7 $str $categoryStr $vendorData");
      $returnInTransitShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status IN (10, 11, 12) $str $categoryStr $vendorData");
      $cancelledShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status =2 $str $categoryStr $vendorData");
      $lostShipments     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status =15 $str $categoryStr $vendorData");

      $deliveredShipments = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND  courier_status=8 $str $categoryStr $vendorData");
      $totalRevenue       = DB::select("SELECT SUM(courier_products.amount) as total_revenue FROM couriers JOIN courier_products ON courier_products.courier_id = couriers.id  where is_deleted = 0 AND courier_status=8 $str $categoryStr $vendorData");
      $totalRTO           = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status IN (9, 10, 11, 12, 13) $str $categoryStr $vendorData");
      $RTOShipment        = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status=9 $str $categoryStr $vendorData");
      $NDRShipment        = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status=14 $str $categoryStr $vendorData");
      $RTO_delivered      = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status=13 $str $categoryStr $vendorData");
      $RTO_in_transit     = DB::select("SELECT count(id) as total_record FROM couriers where is_deleted = 0 AND courier_status IN (10, 11, 12) $str $categoryStr $vendorData");

      $todayRegisterVendorRequests = DB::select("SELECT COUNT(*) as total_record FROM users WHERE type = 1 AND is_verify = '0' AND DATE(created_at) = CURDATE()");
      $totalPendingVendorRequests = DB::select("SELECT COUNT(*) as total_record FROM users WHERE type = 1 AND is_verify = '0'");

      $deliveredCount = $deliveredShipments[0]->total_record;
      $totalCount = $totalShipments[0]->total_record;
      $totalRtoCount = $totalRTO[0]->total_record;

      $totalDelivered = $deliveredCount + $totalRtoCount;
      if($totalCount == 0 || $deliveredCount == 0)
      {
        $deliveryRatio = 0;
      }else{
        $deliveryRatio = round($deliveredCount/($deliveredCount + $totalRtoCount) * 100);
      }

      $vendorTotalDue = 0;
      if (Auth::user()->type == 1) {
          $RemittedPendingTill = DB::select("
              SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS RemittedPendingTill
              FROM couriers
              JOIN courier_products ON courier_products.courier_id = couriers.id
              JOIN remittances ON remittances.awb = couriers.awb_number
              WHERE couriers.payment_method = 'COD'
              AND couriers.is_deleted = 0
              AND (remittances.status IS NULL OR remittances.status = 'pending')
              AND vendor_id = " . Auth::user()->id . "
          ");
          $vendorTotalDue = $RemittedPendingTill[0]->RemittedPendingTill ?? 0;
      }
      $pendingCount = VendorPaymentRequest::where('status', 'pending')->count();

      // State-wise Performance Data
                $dateFilter = "";
                if($startDate !="" && $endDate !="")
                {
                    $dateFilter = "AND cbd.created_at >= '$startDate 00:00:00' AND cbd.created_at <= '$endDate 23:59:59'";
                }

                $categoryFilter = "";
                if($category != "") {
                    $categoryFilter = "AND c.courier_category = '$category'";
                }

                $vendorDataForStateQuery = "";
                if($userType == 1)
                {
                   $vendorDataForStateQuery = 'AND c.vendor_id ='.$userId;
                }
      $statePerformance = DB::select("
        SELECT
          cbd.state,
          COUNT(DISTINCT c.id) as manifested,
          SUM(CASE WHEN c.courier_status = 1 THEN 1 ELSE 0 END) as picked,
          SUM(CASE WHEN c.courier_status = 7 THEN 1 ELSE 0 END) as delivery_attempted,
          SUM(CASE WHEN c.courier_status = 8 THEN 1 ELSE 0 END) as delivered,
          SUM(CASE WHEN c.courier_status IN (9, 10, 11, 12, 13) THEN 1 ELSE 0 END) as rto,
          ROUND(SUM(CASE WHEN c.courier_status = 8 THEN 1 ELSE 0 END) / COUNT(DISTINCT c.id) * 100, 2) as tat_percentage
        FROM couriers c
        JOIN courier_billing_details cbd ON c.id = cbd.courier_id
                WHERE c.is_deleted = 0 $dateFilter $categoryFilter $vendorDataForStateQuery
        GROUP BY cbd.state
        ORDER BY manifested DESC
      ");

      // Product-wise statistics from courier_products
      $productDateFilter = "";
      if($startDate !="" && $endDate !="")
      {
        $productDateFilter = "AND c.created_at >= '$startDate 00:00:00' AND c.created_at <= '$endDate 23:59:59'";
      }

      $vendorDataForProductQuery = "";
      if($userType == 1)
      {
         $vendorDataForProductQuery = 'AND c.vendor_id ='.$userId;
      }

      $productStats = DB::select("SELECT cp.name as product,
          COUNT(cp.id) as manifested,
          SUM(CASE WHEN c.courier_status = 2 THEN 1 ELSE 0 END) as cancelled,
          SUM(CASE WHEN c.courier_status IN (1,3,4) THEN 1 ELSE 0 END) as pickup_pending,
          SUM(CASE WHEN c.courier_status IN (5,6) THEN 1 ELSE 0 END) as in_transit,
          SUM(CASE WHEN c.courier_status = 7 THEN 1 ELSE 0 END) as out_for_delivery,
          SUM(CASE WHEN c.courier_status = 14 THEN 1 ELSE 0 END) as ndr,
          SUM(CASE WHEN c.courier_status = 8 THEN 1 ELSE 0 END) as delivered,
          SUM(CASE WHEN c.courier_status IN (10,11,12) THEN 1 ELSE 0 END) as rto_in_transit
        FROM courier_products cp
        JOIN couriers c ON cp.courier_id = c.id
        WHERE c.is_deleted = 0 $productDateFilter $categoryFilter $vendorDataForProductQuery
        GROUP BY cp.name
        ORDER BY manifested DESC");

      // Price Distribution - by shipment amount
      $priceDateFilter = "";
      if($startDate !="" && $endDate !="")
      {
        $priceDateFilter = "AND c.created_at >= '$startDate 00:00:00' AND c.created_at <= '$endDate 23:59:59'";
      }

      $vendorDataForPriceQuery = "";
      if($userType == 1)
      {
         $vendorDataForPriceQuery = 'AND c.vendor_id ='.$userId;
      }

      $priceDistribution = DB::select("
        SELECT
          CASE
            WHEN cp.amount <= 500 THEN 'Upto ₹500'
            WHEN cp.amount > 500 AND cp.amount <= 1000 THEN '₹500 - ₹1000'
            WHEN cp.amount > 1000 AND cp.amount <= 1500 THEN '₹1000 - ₹1500'
            WHEN cp.amount > 1500 AND cp.amount <= 2000 THEN '₹1500 - ₹2000'
            WHEN cp.amount > 2000 AND cp.amount <= 5000 THEN '₹2000 - ₹5000'
            ELSE 'Above ₹5000'
          END as price_slab,
          COUNT(DISTINCT c.id) as total_shipments,
          SUM(CASE WHEN c.payment_method = 'COD' THEN 1 ELSE 0 END) as cod_shipments,
          SUM(CASE WHEN c.payment_method != 'COD' THEN 1 ELSE 0 END) as prepaid_shipments
        FROM couriers c
        JOIN courier_products cp ON cp.courier_id = c.id
        WHERE c.is_deleted = 0 $priceDateFilter $categoryFilter $vendorDataForPriceQuery
        GROUP BY price_slab
        ORDER BY CASE
          WHEN price_slab = 'Upto ₹500' THEN 1
          WHEN price_slab = '₹500 - ₹1000' THEN 2
          WHEN price_slab = '₹1000 - ₹1500' THEN 3
          WHEN price_slab = '₹1500 - ₹2000' THEN 4
          WHEN price_slab = '₹2000 - ₹5000' THEN 5
          ELSE 6
        END");

      // Weight Distribution - by shipment weight
      $weightDateFilter = "";
      if($startDate !="" && $endDate !="")
      {
        $weightDateFilter = "AND c.created_at >= '$startDate 00:00:00' AND c.created_at <= '$endDate 23:59:59'";
      }

      $vendorDataForWeightQuery = "";
      if($userType == 1)
      {
         $vendorDataForWeightQuery = 'AND c.vendor_id ='.$userId;
      }

      $weightDistribution = DB::select("
        SELECT
          CASE
            WHEN CAST(c.weight AS DECIMAL(10,2)) <= 500 THEN 'Upto 500gm'
            WHEN CAST(c.weight AS DECIMAL(10,2)) > 500 AND CAST(c.weight AS DECIMAL(10,2)) <= 1000 THEN '500gm - 1kg'
            WHEN CAST(c.weight AS DECIMAL(10,2)) > 1000 AND CAST(c.weight AS DECIMAL(10,2)) <= 1500 THEN '1kg - 1.5kg'
            WHEN CAST(c.weight AS DECIMAL(10,2)) > 1500 AND CAST(c.weight AS DECIMAL(10,2)) <= 2000 THEN '1.5kg - 2kg'
            WHEN CAST(c.weight AS DECIMAL(10,2)) > 2000 AND CAST(c.weight AS DECIMAL(10,2)) <= 5000 THEN '2kg - 5kg'
            ELSE 'Above 5kg'
          END as weight_slab,
          COUNT(DISTINCT c.id) as total_shipments
        FROM couriers c
        WHERE c.is_deleted = 0 $weightDateFilter $categoryFilter $vendorDataForWeightQuery
        GROUP BY weight_slab
        ORDER BY CASE
          WHEN weight_slab = 'Upto 500gm' THEN 1
          WHEN weight_slab = '500gm - 1kg' THEN 2
          WHEN weight_slab = '1kg - 1.5kg' THEN 3
          WHEN weight_slab = '1.5kg - 2kg' THEN 4
          WHEN weight_slab = '2kg - 5kg' THEN 5
          ELSE 6
        END");

      // Calculate total for weight percentage
      $totalWeightShipments = collect($weightDistribution)->sum('total_shipments');

      // Daily Trends Data for Chart based on date filter with dynamic granularity
      $dailyTrendsDateFilter = "";
      $groupByClause = "DATE(c.created_at)";
      $dateFormat = "M d";

      if($startDate !="" && $endDate !="")
      {
        $dailyTrendsDateFilter = "AND c.created_at >= '$startDate 00:00:00' AND c.created_at <= '$endDate 23:59:59'";

        // Calculate date range in days
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $daysDiff = $start->diff($end)->days;

        // Dynamic grouping based on date range
        if($daysDiff > 1460) { // More than 4 years - group by year
          $groupByClause = "YEAR(c.created_at)";
          $dateFormat = "Y";
        } elseif($daysDiff > 730) { // More than 2 years - group by quarter (3 months)
          $groupByClause = "CONCAT(YEAR(c.created_at), '-Q', QUARTER(c.created_at))";
          $dateFormat = "M Y";
        } elseif($daysDiff > 120) { // More than 4 months - group by month
          $groupByClause = "DATE_FORMAT(c.created_at, '%Y-%m')";
          $dateFormat = "M Y";
        } elseif($daysDiff > 30) { // More than 1 month - group by week
          $groupByClause = "YEARWEEK(c.created_at, 1)";
          $dateFormat = "M d";
        } else { // 1 month or less - group by 5-day intervals
          $groupByClause = "CONCAT(YEAR(c.created_at), '-', LPAD(MONTH(c.created_at), 2, '0'), '-', LPAD(FLOOR((DAY(c.created_at)-1)/5)*5+1, 2, '0'))";
          $dateFormat = "M d";
        }
      }else{
        // Default to last 11 days if no date range selected
        $dailyTrendsDateFilter = "AND DATE(c.created_at) >= DATE_SUB(CURDATE(), INTERVAL 10 DAY)";
      }

      $vendorDataForDailyTrends = "";
      if($userType == 1)
      {
         $vendorDataForDailyTrends = 'AND c.vendor_id ='.$userId;
      }

      $dailyTrends = DB::select("
        SELECT
          $groupByClause as date_group,
          MIN(DATE(c.created_at)) as min_date,
          COUNT(c.id) as manifested,
          SUM(CASE WHEN c.courier_status = 1 THEN 1 ELSE 0 END) as picked,
          SUM(CASE WHEN c.courier_status = 8 THEN 1 ELSE 0 END) as delivered,
          SUM(CASE WHEN c.courier_status = 9 THEN 1 ELSE 0 END) as returned
        FROM couriers c
        WHERE c.is_deleted = 0 AND c.courier_type = 'forward' $dailyTrendsDateFilter $categoryFilter $vendorDataForDailyTrends
        GROUP BY $groupByClause
        ORDER BY MIN(DATE(c.created_at)) ASC
      ");

      // Format data for chart
      $chartDates = [];
      $chartManifested = [];
      $chartPicked = [];
      $chartDelivered = [];
      $chartReturned = [];

      foreach($dailyTrends as $trend) {
        if($dateFormat == "Y") {
          // For yearly grouping
          $chartDates[] = date('Y', strtotime($trend->min_date));
        } elseif(strpos($trend->date_group, '-Q') !== false) {
          // For quarterly grouping - show first month of quarter
          $parts = explode('-Q', $trend->date_group);
          $year = $parts[0];
          $quarter = $parts[1];
          $quarterStartMonths = [1, 4, 7, 10]; // Jan, Apr, Jul, Oct
          $monthNum = $quarterStartMonths[$quarter-1];
          $chartDates[] = date('M Y', mktime(0, 0, 0, $monthNum, 1, $year));
        } elseif($dateFormat == "M Y") {
          // For monthly grouping
          $chartDates[] = date('M Y', strtotime($trend->min_date));
        } else {
          $chartDates[] = date($dateFormat, strtotime($trend->min_date));
        }
        $chartManifested[] = (int)$trend->manifested ?? 0;
        $chartPicked[] = (int)$trend->picked ?? 0;
        $chartDelivered[] = (int)$trend->delivered ?? 0;
        $chartReturned[] = (int)$trend->returned ?? 0;
      }

      $demoVideos = DemoVideo::where('status', '1')->get();

      return view('admin.dashboard',compact('demoVideos','chartDates','chartManifested','chartPicked','chartDelivered','chartReturned','priceDistribution','weightDistribution','totalWeightShipments','statePerformance','productStats','pendingCount','todayRegisterVendorRequests', 'totalPendingVendorRequests', 'lostShipments', 'NDRShipment', 'RTOShipment','totalShipments','deliveredShipments','totalRevenue','totalRTO','totalPendingShipments','totalReadytoPickupShipments','inTransitShipments','outForDeliveryShipments','returnInTransitShipments','cancelledShipments', 'deliveryRatio', 'vendorTotalDue', 'RTO_delivered'));
    }
    abort(403, 'You are not allowed to access this page.');
  }

  public function userDashboard()
  {
    return view('frontend.index');
  }

  public function privacyPolicy()
  {
    return view('frontend.privacy_policy');
  }

  public function termsConditions()
  {
    return view('frontend.terms_conditions');
  }

  public function cancellationRefund()
  {
    return view('frontend.cancellation_refund');
  }

  public function shippingDelivery()
  {
    return view('frontend.shipping_delivery');
  }

  public function aboutUs()
  {
    return view('frontend.about_us');
  }

  public function contactUs()
  {
    return view('frontend.contact_us');
  }

  public function userLogout()
  {
    Session::flush();
    return view('frontend.index');
  }

  public function adminLogout()
  {
    Session::flush();
    return redirect(config('app.url') . '/login');
  }

  public function userlogin(Request $request)
  {
      if(Session::get('phone_no'))
      {
        return view('frontend.index');
      }

      if($request->method() == 'POST')
      {
          $this->validate($request,[
            'phone' => 'required|regex:/[0-9]{10}/']
          );
          $mobileNo = $request->phone;
          $data = DB::select("SELECT * FROM `courier_billing_details` WHERE phone='$mobileNo'");

          if(!empty($data))
          {
            Session::flash('success', 'Data Found.');
            return view('frontend.otpValidatation',compact('mobileNo'));
          }
          else
          {
            Session::flash('error', 'Data Not Found.Please Enter Valid Mobile No.');
            return view('frontend.login');
          }
      }
      else
        return view('frontend.login');
  }


  public function otpverification(Request $request)
  {
    if(Session::get('phone_no'))
    {
      return view('frontend.index');
    }

    if($request->method() == 'GET')
    {
      return view('frontend.otpValidatation');
    }
    $mobileNo = $request->phone;
    $data = DB::select("SELECT * FROM `courier_billing_details` WHERE phone='$mobileNo'");

    if(!empty($data) && $request->otp =='1234')
    {
      Session::put('phone_no', $mobileNo);
      return view('frontend.index');
    }
    else
    {
      Session::flash('error', 'Data Not Found.Please check Mobile No. and otp');
      return view('frontend.otpValidatation',compact('mobileNo'));
    }
  }

  public function orderPage(Request $request)
  {
    if(Session::get('phone_no'))
    {
      return view('frontend.orderpage');
    }
    else
    {
      return view('frontend.index');
    }

    // if($request->method() == 'GET')
    // {
    //   return view('frontend.otpValidatation');
    // }
    // $mobileNo = $request->phone;
    // $data = DB::select("SELECT * FROM `courier_billing_details` WHERE phone='$mobileNo'");

    // if(!empty($data) && $request->otp =='1234')
    // {
    //   Session::put('phone_no', $mobileNo);
    //   return view('frontend.index');
    // }
    // else
    // {
    //   Session::flash('error', 'Data Not Found.Please check Mobile No. and otp');
    //   return view('frontend.otpValidatation',compact('mobileNo'));
    // }
  }

  public function orderDataFetch(Request $request)
  {
      if ($request->ajax()) {
          $OrderId = DB::select("SELECT courier_id FROM `courier_billing_details` WHERE phone='".Session::get('phone_no')."'");

          $ids="";
          for($i=0;$i<count($OrderId);$i++)
          {
            if($i==count($OrderId)-1)
              $ids .=$OrderId[$i]->courier_id;
            else
              $ids .=$OrderId[$i]->courier_id.',';
          }

          // $data = Courier::with(['billingDetail', 'firstProduct' ])->whereIn('id',[$ids])->latest()->get();
          $data = DB::select("SELECT * FROM couriers WHERE id IN (".$ids.")");
          for($i=0;$i<count($data);$i++)
          {
              $productName=""; $productPrice=0;
              $data[$i]->created_date = date('d-m-Y', strtotime($data[$i]->created_at));
              $courier_billing_detail_Data = DB::select("SELECT * FROM courier_billing_details WHERE courier_id =".$data[$i]->id);

              if(!empty($courier_billing_detail_Data))
              {
                $data[$i]->mobileNo = $courier_billing_detail_Data[0]->phone;
                $data[$i]->customerName = $courier_billing_detail_Data[0]->first_name;
              }
              else
              {
                $data[$i]->mobileNo = '';
                $data[$i]->customerName = '';
              }

              $product_Data = DB::select("SELECT * FROM courier_products WHERE courier_id =".$data[$i]->id);

              for($j=0;$j<count($product_Data);$j++)
              {
                  $productPrice += $product_Data[$j]->amount;
                  $productName .= $product_Data[$j]->name.'('.$product_Data[$j]->qty.'),';
              }
              $data[$i]->grand_total = $productPrice;
              $data[$i]->productName = $productName;
          }
          // echo "<pre>";print_r($data);die;
          return DataTables::of($data)
              ->addIndexColumn()
              ->addColumn('action', function($row){

                      $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

                      return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
      }
  }

  public function trackOrder(Request $request)
  {
    // return view('frontend.trackOrder');
    return view('frontend.trackOrder');
  }

  public function trackOrderWithAwb(Request $request, $awb_number = null)
  {
      return view('frontend.track-order-url', compact('awb_number'));
  }

//   public function xpressbee_track_order_ajaxOld()
//   {
//       $_GET['type']='token';
//       $token = '';
//       $token = $this->token_generate($_GET['type']);

//       $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

//       if($awb_number !="" && $token !="")
//       {
//           $orderSql="select * from couriers where awb_number=".$awb_number." or vendor_order_no=".$awb_number;
//           $oredrData = DB::select($orderSql);
//           if(empty($oredrData))
//           {
//               $reponse = array(
//                   'status' => false,
//                   'data' => array(),
//                   'message' => "Data Not Found.Please Check Awb Number."
//               );
//           }
//           else if($oredrData[0]->courier_company == 'xpressbee')
//           {
//             $_POST['awb_number'] = $oredrData[0]->awb_number;
//             $awb_number = $oredrData[0]->awb_number;
//             $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
//             $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

//             if(!empty($SettingData))
//             {
//                 // live Url enter here
//                 if($SettingData[0]->xpressbess_live_api_use == 1)
//                     $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
//             }

//             $curl = curl_init();

//             curl_setopt_array($curl, array(
//             CURLOPT_URL => $xpressbeesTrackOrderUrl,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS =>'{
//             "awb_number": "'.$awb_number.'"
//             }',
//             CURLOPT_HTTPHEADER => array(
//                 'Content-Type: application/json',
//                 'Authorization: Bearer '.$token,
//                 'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
//             ),
//             ));

//             $resule = json_decode(curl_exec($curl));
//             curl_close($curl);
//             $arrayKey="pending pickup";
//             //  print_r($resule->tracking_data->$h);die;
//             // echo "<pre>";print_r($resule);
//             // if($resule->response)
//             // {
//             //     $str ="<h3>Tracking History</h3>";
//             //     $str .= '<div class="timeline">';

//             //     $ii = count($resule->tracking_data->$arrayKey)-1;
//             //     // echo $ii;die;
//             //     while($ii>=0)
//             //     {
//             //       $str .='<div class="time-label">';
//             //       $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
//             //       $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//             //       $str .='<div class="timeline-item">';
//             //       $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
//             //       $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
//             //       $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
//             //       $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$arrayKey[$ii]->message.'</h3>';
//             //       $str .='</div></div>';
//             //       $ii--;
//             //     }
//             //     $intransit="in transit";
//             //     if(isset($resule->tracking_data->$intransit))
//             //     {
//             //         $jj=count($resule->tracking_data->$intransit)-1;
//             //         while($jj>=0)
//             //         {
//             //             $str .='<div class="time-label">';
//             //             $str .='<span class="bg-red" style="background-color: #ffb369 !important;">In-Transit '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
//             //             $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//             //             $str .='<div class="timeline-item">';
//             //             $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
//             //             $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
//             //             $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
//             //             $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$jj]->message.'</h3>';
//             //             $str .='</div></div>';
//             //             $jj--;
//             //         }
//             //     }
//             //     $outfordelivery="out for delivery";
//             //     if(isset($resule->tracking_data->$outfordelivery))
//             //     {
//             //         $cc=count($resule->tracking_data->$outfordelivery)-1;
//             //         while($cc>=0)
//             //         {
//             //           $str .='<div class="time-label">';
//             //           $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Out For Delivery '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
//             //           $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//             //           $str .='<div class="timeline-item">';
//             //           $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
//             //           $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$cc]->status.'</h3>';
//             //           $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
//             //           $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$cc]->message.'</h3>';
//             //           $str .='</div></div>';
//             //           $cc--;
//             //         }
//             //     }
//             //     if(isset($resule->tracking_data->delivered))
//             //     {
//             //         $dd=count($resule->tracking_data->delivered)-1;
//             //         while($dd>=0)
//             //         {
//             //           $str .='<div class="time-label">';
//             //           $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Delivered '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$dd]->event_time).'</span>';
//             //           $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//             //           $str .='<div class="timeline-item">';
//             //           $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
//             //           $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$dd]->status.'</h3>';
//             //           $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
//             //           $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$dd]->message.'</h3>';
//             //           $str .='</div></div>';
//             //           $dd--;
//             //         }
//             //     }

//             //     $str .='</tbody>
//             //     </table>';
//             //     $reponse = array(
//             //         'status' => true,
//             //         'data' => array(
//             //             "trackingDetail" => $str
//             //         ),
//             //         'message' => "Tracking Detail Find successfully"
//             //     );
//             // }
//             // else
//             // {
//             //     $reponse = array(
//             //         'status' => false,
//             //         'data' => array(),
//             //         'message' => isset($resule->message)?$resule->message:'Issue in API'
//             //     );
//             // }
//             if($resule->response)
//                 {
//                     $str ="<h3>Tracking History</h3>";
//                     $str .= '<div class="timeline">';
//                     $intransit="in transit";
//                     $outfordelivery="out for delivery";
//                     // $ii = count($resule->tracking_data->$arrayKey)-1;
//                     // echo $ii;die;
//                     if(isset($resule->tracking_data->delivered))
//                     {
//                         // $dd=count($resule->tracking_data->delivered)-1;
//                         $dd=0;
//                         while($dd<count($resule->tracking_data->delivered))
//                         {
//                         //   $str .='<div class="time-label">';
//                         //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Delivered '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$dd]->event_time).'</span>';
//                         //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                         //   $str .='<div class="timeline-item">';
//                         //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$dd]->status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$dd]->location.'</h3>';
//                         //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$dd]->message.'</h3>';
//                         //   $str .='</div></div>';
//                         //   $dd--;
//                             $str .='<div class="time-label">';
//                             $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->delivered[$dd]->event_time).'</span>';
//                             $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                             $str .='<div class="timeline-item">';
//                             $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->delivered[$dd]->status.'</h3>';
//                             $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->delivered[$dd]->location.'('.$resule->tracking_data->delivered[$dd]->message.')</h3>';
//                             $str .='</div></div>';
//                             $dd++;
//                         }

//                     }

//                     if(isset($resule->tracking_data->$outfordelivery))
//                     {
//                         // $cc=count($resule->tracking_data->$outfordelivery)-1;
//                         $cc=0;
//                         while($cc<count($resule->tracking_data->$outfordelivery))
//                         {
//                         //   $str .='<div class="time-label">';
//                         //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Out For Delivery '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
//                         //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                         //   $str .='<div class="timeline-item">';
//                         //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$cc]->status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$cc]->location.'</h3>';
//                         //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$cc]->message.'</h3>';
//                         //   $str .='</div></div>';
//                         //   $cc--;
//                             $str .='<div class="time-label">';
//                             $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
//                             $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                             $str .='<div class="timeline-item">';
//                             $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$outfordelivery[$cc]->status.'</h3>';
//                             $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$outfordelivery[$cc]->location.'('.$resule->tracking_data->$outfordelivery[$cc]->message.')</h3>';
//                             $str .='</div></div>';
//                             $cc++;
//                         }
//                     }

//                     if(isset($resule->tracking_data->$intransit))
//                     {
//                         // $jj=count($resule->tracking_data->$intransit)-1;
//                         $jj=0;
//                         while($jj<count($resule->tracking_data->$intransit))
//                         {
//                             // $str .='<div class="time-label">';
//                             // $str .='<span class="bg-red" style="background-color: #ffb369 !important;">In-Transit '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
//                             // $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                             // $str .='<div class="timeline-item">';
//                             // $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
//                             // $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
//                             // $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$jj]->location.'</h3>';
//                             // $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$jj]->message.'</h3>';
//                             // $str .='</div></div>';
//                             // $jj--;
//                             $str .='<div class="time-label">';
//                             $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
//                             $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                             $str .='<div class="timeline-item">';
//                             $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
//                             $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->location.'('.$resule->tracking_data->$intransit[$jj]->message.')</h3>';
//                             $str .='</div></div>';
//                             $jj++;
//                         }
//                     }
//                     $ii=0;
//                     while($ii<count($resule->tracking_data->$arrayKey))
//                     {
//                         //   $str .='<div class="time-label">';
//                         //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
//                         //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                         //   $str .='<div class="timeline-item">';
//                         //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
//                         //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$arrayKey[$ii]->location.'</h3>';
//                         //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$arrayKey[$ii]->message.'</h3>';
//                         //   $str .='</div></div>';
//                         //   $ii--;

//                         $str .='<div class="time-label">';
//                         $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
//                         $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
//                         $str .='<div class="timeline-item">';
//                         $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
//                         $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$arrayKey[$ii]->location.'('.$resule->tracking_data->$arrayKey[$ii]->message.')</h3>';
//                         $str .='</div></div>';
//                         $ii++;
//                     }




//                     $str .='</tbody>
//                     </table>';
//                     $reponse = array(
//                         'status' => true,
//                         'data' => array(
//                             "trackingDetail" => $str
//                         ),
//                         'message' => "Tracking Detail Find successfully"
//                     );
//                 }
//                 else
//                 {
//                     $reponse = array(
//                         'status' => false,
//                         'data' => array(),
//                         'message' => isset($resule->message)?$resule->message:'Issue in API'
//                     );
//                 }
//           }
//           else if($oredrData[0]->courier_company == 'delhivery')
//           {
//             $_POST['awb_number'] = $oredrData[0]->awb_number;
//             $reponse = $this->delivery_track_order_ajax($_POST);
//           }
//           else
//           {
//               $reponse = array(
//                   'status' => false,
//                   'data' => array(),
//                   'message' => "Data Not Found.Please Check Awb Number."
//               );
//           }
//       }
//       else
//       {
//           $reponse = array(
//               'status' => false,
//               'data' => array(),
//               'message' => "Please Add Awb No."
//           );
//       }
//       return $reponse;
//   }

    public function xpressbee_track_order_ajax()
    {
        $_GET['type']='token';
        $token = '';
        // $token = $this->token_generate($_GET['type']);

        $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

        if($awb_number !="")
        {
            // $orderSql="select * from couriers where awb_number=".$awb_number." or vendor_order_no=".$awb_number;
            $orderSql="select *,courier_billing_details.id as courier_billing_id from couriers left join courier_billing_details on couriers.id = courier_billing_details.courier_id
             where couriers.awb_number=".$awb_number." or couriers.vendor_order_no=".$awb_number;
            $oredrData = DB::select($orderSql);

            if(empty($oredrData))
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
            else if($oredrData[0]->courier_company == 'xpressbee')
            {
                $token = $this->token_generate($_GET['type']);

                if($token !="")
                {
                    $_POST['awb_number'] = $oredrData[0]->awb_number;
                    $awb_number = $oredrData[0]->awb_number;
                    $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $xpressbeesTrackOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);
                    $arrayKey="pending pickup";

                    if($resule->response)
                    {
                        $str = $this->generateTrackingTimeline($resule->tracking_data,$oredrData);
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "trackingDetail" => $str
                            ),
                            'message' => "Tracking Detail Find successfully"
                        );
                    }
                    else
                    {
                        // Try to get cached tracking data from TrackingHistory if available
                        $trackData = TrackingHistory::whereHas('courier', function ($query) use ($awb_number) {
                            $query->where('awb_number', $awb_number)->orWhere('vendor_order_no', $awb_number);
                        })->latest()->first();

                        if (!empty($trackData)) {
                            $cachedResult = is_array($trackData->tracking_data) ? json_decode(json_encode($trackData->tracking_data)) : json_decode($trackData->tracking_data ?? $trackData->tracking_response ?? '{}');
                            if (isset($cachedResult->tracking_data)) {
                                $str = $this->generateTrackingTimeline($cachedResult->tracking_data, $oredrData);
                                $reponse = array(
                                    'status' => true,
                                    'data' => array(
                                        "trackingDetail" => $str
                                    ),
                                    'message' => "Tracking Detail Find successfully (from database)"
                                );
                                return $reponse;
                            }
                        }

                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->message)?$resule->message:'Issue in API'
                        );
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => 'Issue in API'
                    );
                }

            }
            else if($oredrData[0]->courier_company == 'delhivery')
            {
                $_POST['awb_number'] = $oredrData[0]->awb_number;
                $reponse = $this->delivery_track_order_ajax_new($_POST,$oredrData);
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }

        return $reponse;
    }

//   public function xpressbee_track_order_ajax_new()
//   {
//       $_GET['type']='token';
//       $token = '';
//       // $token = $this->token_generate($_GET['type']);

//       $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

//       if($awb_number !="")
//       {
//           $orderSql="select * from couriers where awb_number=".$awb_number." or vendor_order_no=".$awb_number;
//           $oredrData = DB::select($orderSql);

//           if(empty($oredrData))
//           {
//               $reponse = array(
//                   'status' => false,
//                   'data' => array(),
//                   'message' => "Data Not Found.Please Check Awb Number."
//               );
//           }
//           else if($oredrData[0]->courier_company == 'xpressbee')
//           {
//               $token = $this->token_generate($_GET['type']);
//               if($token !="")
//               {
//                   $_POST['awb_number'] = $oredrData[0]->awb_number;
//                   $awb_number = $oredrData[0]->awb_number;
//                   $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
//                   $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

//                   if(!empty($SettingData))
//                   {
//                       // live Url enter here
//                       if($SettingData[0]->xpressbess_live_api_use == 1)
//                           $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
//                   }

//                   $curl = curl_init();

//                   curl_setopt_array($curl, array(
//                   CURLOPT_URL => $xpressbeesTrackOrderUrl,
//                   CURLOPT_RETURNTRANSFER => true,
//                   CURLOPT_ENCODING => '',
//                   CURLOPT_MAXREDIRS => 10,
//                   CURLOPT_TIMEOUT => 0,
//                   CURLOPT_FOLLOWLOCATION => true,
//                   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                   CURLOPT_CUSTOMREQUEST => 'POST',
//                   CURLOPT_POSTFIELDS =>'{
//                   "awb_number": "'.$awb_number.'"
//                   }',
//                   CURLOPT_HTTPHEADER => array(
//                       'Content-Type: application/json',
//                       'Authorization: Bearer '.$token,
//                       'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
//                   ),
//                   ));

//                   $resule = json_decode(curl_exec($curl));
//                   curl_close($curl);
//                   $arrayKey="pending pickup";
//                   //  print_r($resule->tracking_data->$h);die;
//                   // echo "<pre>";print_r($resule);die;
//                   if($resule->response)
//                   {
//                       $str = $this->generateTrackingTimeline($resule->tracking_data);
//                       $reponse = array(
//                           'status' => true,
//                           'data' => array(
//                               "trackingDetail" => $str
//                           ),
//                           'message' => "Tracking Detail Find successfully"
//                       );
//                   }
//                   else
//                   {
//                       $reponse = array(
//                           'status' => false,
//                           'data' => array(),
//                           'message' => isset($resule->message)?$resule->message:'Issue in API'
//                       );
//                   }
//               }
//               else
//               {
//                   $reponse = array(
//                       'status' => false,
//                       'data' => array(),
//                       'message' => 'Issue in API'
//                   );
//               }

//           }
//           else if($oredrData[0]->courier_company == 'delhivery')
//           {
//               $_POST['awb_number'] = $oredrData[0]->awb_number;
//               $reponse = $this->delivery_track_order_ajax($_POST);
//           }
//           else
//           {
//               $reponse = array(
//                   'status' => false,
//                   'data' => array(),
//                   'message' => "Data Not Found.Please Check Awb Number."
//               );
//           }
//       }
//       else
//       {
//           $reponse = array(
//               'status' => false,
//               'data' => array(),
//               'message' => "Please Add Awb No."
//           );
//       }

//       return $reponse;
//   }

  public function token_generate()
  {
          try
          {
                $data=DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                // live Url enter here
                if (!empty($SettingData) && $SettingData[0]->xpressbess_live_api_use == 1) {
                    $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlLive');
                }

              if(!empty($data))
              {
                    $payload = json_encode([
                        "email" => $data[0]->user_name ?? '',
                        "password" => $data[0]->password ?? ''
                    ]);

                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeTokenUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $payload,
                        CURLOPT_HTTPHEADER => array(
                            'content-type: application/json',
                            'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);

                  if($resule->status)
                  {
                      $type=isset($_GET['type'])?$_GET['type']:'';

                      if($type == 'web')
                      {
                          $newResult=array();
                          $rateFind =$this->rate_calculate($resule->data,$_GET['id']);
                          $rateFindNew = $this->rate_calculate_delhivery_api($_GET['id']);

                          $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=".$_GET['id'];
                          $product_categories = DB::select($sql);

                          $shipping_charges = 0;
                          if(!empty($product_categories))
                          {
                              $shipping_charges=$product_categories[0]->shipping_charges;
                          }

                          if($rateFind['status'] && $rateFindNew['status'])
                          {
                              $newResult['shipping_charges']=$shipping_charges;
                              $newResult['status']=1;
                              $newResult['status']=$rateFind['message'].' , '.$rateFindNew['message'];
                              $newResult['data']['name']=$rateFind['data']['name'].','.$rateFindNew['data']['name'];
                              $newResult['data']['price']=$rateFind['data']['price'].','.$rateFindNew['data']['price'];
                              $newResult['data']['html']=$rateFind['data']['html'].$rateFindNew['data']['html'];
                          }
                          else if($rateFind['status'])
                          {
                              $newResult['shipping_charges']=$shipping_charges;
                              $newResult['status']=1;
                              $newResult['status']=$rateFind['message'];
                              $newResult['data']['name']=$rateFind['data']['name'];
                              $newResult['data']['price']=$rateFind['data']['price'];
                              $newResult['data']['html']=$rateFind['data']['html'];
                          }
                          else if($rateFindNew['status'])
                          {
                              $newResult['shipping_charges']=$shipping_charges;
                              $newResult['status']=1;
                              $newResult['status']=$rateFindNew['message'];
                              $newResult['data']['name']=$rateFindNew['data']['name'];
                              $newResult['data']['price']=$rateFindNew['data']['price'];
                              $newResult['data']['html']=$rateFindNew['data']['html'];
                          }
                          else
                          {
                              $rateFind['shipping_charges']=$shipping_charges;
                              $newResult = $rateFind;
                          }

                          // echo "<pre>";print_r($rateFind);print_r($rateFindNew);die;
                          $reponse = $newResult;
                      }
                      elseif($type == 'token')
                      {
                          //  echo $resule->data;
                          return $resule->data;
                      }
                      else
                      {
                          $reponse = array(
                              'status' => true,
                              'data' => array(
                                  "toekn" => $resule->data
                              ),
                              'message' => "Token Generated"
                          );
                      }
                  }
                  else
                  {
                      $reponse = array(
                          'status' => false,
                          'data' => array(),
                          'message' => $resule->message
                      );
                  }
              }
              else
              {
                  $reponse = array(
                      'status' => false,
                      'data' => array(),
                      'message' => "API Data Not Found."
                  );
              }
              header('Content-Type: application/json; charset=utf-8');
              echo json_encode($reponse);

          }
          catch(Exception $e){
              return back()->with('error',"Setting Data Not Inserted!");
          }
  }

  // datatable data fetch using ajax
  public function getCourierWiseDataCount(Request $request)
  {
      $userType = Auth::user()->type;
      $userId = Auth::id();
      $vendorData ="";
      if($userType == 1)
      {
        $vendorData = 'AND couriers.vendor_id ='.$userId;
      }
      if ($request->ajax()) {
          $stratDate = isset($_GET['startDate'])?$_GET['startDate']:'';
          $endDate = isset($_GET['amp;endDate'])?$_GET['amp;endDate']:'';
          $str="";
          if($stratDate !="" && $endDate !="")
          {
            $str = "couriers.created_at >= '$stratDate 00:00:00' AND couriers.created_at <= '$endDate 23:59:59'";
          }
          else
          {
            $str = "couriers.id !=''";
          }

          $data = DB::select("SELECT courier_company,COUNT(id) as total,SUM(IF(courier_status=1 || courier_status=0,1,0)) AS pendingShipment,SUM(IF(courier_status=3,1,0)) AS pendingPickup,SUM(IF(courier_status=5,1,0)) AS inTransit,SUM(IF(courier_status=8,1,0)) AS delived,SUM(IF(courier_type='reverse' || courier_type='QCReverse',1,0)) AS totalRto FROM `couriers` WHERE $str $vendorData GROUP By courier_company");

          return DataTables::of($data)
              ->addIndexColumn()
              ->addColumn('action', function($row){

                      $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

                      return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
      }
  }

  public function getCourierProductWiseDataCount(Request $request)
  {
      $userType = Auth::user()->type;
      $userId = Auth::id();
      $vendorData ="";
      if($userType == 1)
      {
        $vendorData = 'AND couriers.vendor_id ='.$userId;
      }
      if ($request->ajax()) {
          $stratDate = isset($_GET['startDate'])?$_GET['startDate']:'';
          $endDate = isset($_GET['amp;endDate'])?$_GET['amp;endDate']:'';
          $str="";
          if($stratDate !="" && $endDate !="")
          {
            $str = " couriers.created_at >= '$stratDate 00:00:00' AND couriers.created_at <= '$endDate 23:59:59'";
          }
          else
          {
            $str = "couriers.id !=''";
          }
          $data = DB::select("SELECT courier_products.name,courier_products.sku,COUNT(couriers.id) as total,SUM(IF(courier_status=1 || courier_status=0,1,0)) AS pendingShipment,SUM(IF(courier_status=3,1,0)) AS pendingPickup,SUM(IF(courier_status=5,1,0)) AS inTransit,SUM(IF(courier_status=8,1,0)) AS delived,SUM(IF(courier_type='reverse' || courier_type='QCReverse',1,0)) AS totalRto FROM `couriers` JOIN courier_products ON couriers.id=courier_products.courier_id Where $str $vendorData GROUP BY courier_products.name");
          return DataTables::of($data)
              ->addIndexColumn()
              ->addColumn('action', function($row){

                      $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

                      return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
      }
  }

    public function delivery_track_order_ajax_old($POST)
    {

        $awb_number = isset($POST['awb_number'])?$POST['awb_number']:'';

        if($awb_number !="")
        {
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://staging-express.delhivery.com/api/v1/packages/json/?token=0388d2d078528af6c514bc729b53cc5027fd6c27&waybill=6409910000055',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS =>'{"waybill":"6409910000066","cancellation":"true"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";
            //  print_r($resule->tracking_data->$h);die;
            // echo "<pre>";print_r($resule);die;
            if(!isset($resule->Error))
            {
                $str ="<h3>Tracking History</h3>";
                $str .= '<div class="timeline">';

                $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                // echo $ii;die;
                while($ii>=0)
                {
                    $str .='<div class="time-label">';
                    $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.substr(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime),0,strpos(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime), ".")).'</span>';
                    $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                    $str .='<div class="timeline-item">';
                    $str .='<h3 class="timeline-header">MESSAGE : '.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.'</h3>';
                    $str .='<h3 class="timeline-header">MESSAGE CODE : '.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->StatusCode.'</h3>';
                    $str .='</div></div>';
                    $ii--;
                }

                $str .='</tbody>
                </table>';
                $reponse = array(
                    'status' => true,
                    'data' => array(
                        "trackingDetail" => $str
                    ),
                    'message' => "Tracking Detail Find successfully"
                );
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->Error)?$resule->Error:'Issue in API'
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
    }

    public function delivery_track_order_ajax($POST)
    {

        $awb_number = isset($POST['awb_number'])?$POST['awb_number']:'';

        if($awb_number !="")
        {
            $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1)
                    $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlLive');
            }

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiverytrackOrderUrl.$awb_number,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS =>'{"waybill":"'.$awb_number.'","cancellation":"true"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";
            //  print_r($resule->tracking_data->$h);die;
            // echo "<pre>";print_r($resule);die;
            if(!isset($resule->Error) && !empty($resule))
            {
                $str ="<h3>Tracking History</h3>str_1";
                $str .= '<div class="timeline">';

                $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                $delivery_date_new = str_replace('T',' ',$delivery_date);

                while($ii>=0)
                {
                  $str .='<div class="time-label">';
                  $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.substr(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime),0,strpos(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime), ".")).'</span>';
                  $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                  $str .='<div class="timeline-item">';
                  $shipmentStatus="In Transit";
                  if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                  {
                    $delivery_date_new = "";
                    $shipmentStatus="Delivered";
                  }
                  else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                  {
                    $shipmentStatus="Dispatched";
                  }
                  else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                  {
                    $shipmentStatus="Manifested";
                  }

                  $str .='<h3 class="timeline-header">STATUS : '.$shipmentStatus.'</h3>';
                  $str .='<h3 class="timeline-header">LOCATION : '.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'.'</h3>';
                  $str .='</div></div>';
                  $ii--;
                }

                $str1="";

                if($delivery_date_new !="")
                {
                    $str1 .='<h5>Estimated Delivery Date : '.$delivery_date_new.'</h5>';
                    $str = str_replace('str_1',$str1,$str);
                }
                else
                {
                    $str = str_replace('str_1','',$str);
                }

                // echo $str1;die;
                $str .='</tbody>
                </table>';
                $reponse = array(
                    'status' => true,
                    'data' => array(
                        "trackingDetail" => $str
                    ),
                    'message' => "Tracking Detail Find successfully"
                );
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->Error)?$resule->Error:'Issue in API Or Data not get in API.'
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
    }

    public function delivery_track_order_ajax_new($POST,$oredrData)
    {

        $awb_number = isset($POST['awb_number'])?$POST['awb_number']:'';

        if($awb_number !="")
        {
            $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1)
                    $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlLive');
            }

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiverytrackOrderUrl.$awb_number,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS =>'{"waybill":"'.$awb_number.'","cancellation":"true"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";

            if(!isset($resule->Error) && !empty($resule))
            {
                $str ="<h3>Tracking History</h3>str_1";
                $str .= '<div class="timeline">';

                $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                $delivery_date_new = str_replace('T',' ',$delivery_date);

                $order_no = $oredrData[0]->order_id;
                $tracking_no = $oredrData[0]->awb_number;
                $vendor_order_no = $oredrData[0]->vendor_order_no;
                $img = asset('img/logo-dark.svg');
                $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

                $expected_tat = $oredrData[0]->expected_tat ?? null;

                if (!empty($expected_tat)) {
                    $expected_tat = \Carbon\Carbon::parse($expected_tat)->format('d M Y');
                } else {
                    $expected_tat = 'N/A';
                }

                $html = '<div class="order-info-card">
                    <h3>Order Information</h3>
                    <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
                    <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Delhivery</b></div>
                    <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
                    '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
                    <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
                    <div class="info-row"><span><i class="fa fa-clock"></i> Expected Delivery Date:</span> <b>'.$expected_tat.'</b></div>
                    <div class="shipping-solution">
                        Shipping solution by
                        <img src="'.$img.'" alt="Global Ship Logo" width="25">
                        <span class="app-brand-text menu-text fw-bold ms-2">Global Ship</span>
                    </div>
                    </div>
                    <div class="tracking-history-card">
                        <h3>Tracking History</h3>
                        <div class="timeline">';

                while($ii>=0)
                {

                    $shipmentStatus="In Transit";
                    $ScanType = $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanType;

                    if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                    {
                        $delivery_date_new = "";
                        $shipmentStatus="Delivered";
                    }
                    else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                    {
                        $shipmentStatus="Dispatched";
                    }
                    else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                    {
                        $shipmentStatus="Manifested";
                    }

                    if($ScanType == 'RT'){
                        $shipmentStatus .= " (RTO)";
                    }else{
                        $shipmentStatus =$shipmentStatus;
                    }

                    $html .= '<div class="timeline-event">
                            <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                            <div class="timeline-content">
                                <div class="event-title">Activity : ' . $shipmentStatus . '</div>
                                <div class="event-location">' .$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'. '</div>
                                <div class="event-desc">' . $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions . '</div>
                            </div>
                            <div class="event-time">' . date('M d, Y H:i', strtotime($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->StatusDateTime)) . '</div>
                        </div>';
                    $ii--;
                }

                $html .= '</div></div>';
                $reponse = array(
                    'status' => true,
                    'data' => array(
                        "trackingDetail" => $html
                    ),
                    'message' => "Tracking Detail Find successfully"
                );
            }
            else
            {
                // Try to get cached tracking data from TrackingHistory if available
                $trackData = TrackingHistory::whereHas('courier', function ($query) use ($awb_number) {
                    $query->where('awb_number', $awb_number)->orWhere('vendor_order_no', $awb_number);
                })->latest()->first();

                if (!empty($trackData)) {
                    $str ="<h3>Tracking History</h3>str_1";
                    $str .= '<div class="timeline">';
                    $resule = is_array($trackData->tracking_data) ? json_decode(json_encode($trackData->tracking_data)) : json_decode($trackData->tracking_data ?? $trackData->tracking_response ?? '{}');

                    if (!empty($resule)) {
                        $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                        $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                        $delivery_date_new = str_replace('T',' ',$delivery_date);

                        $order_no = $oredrData[0]->order_id;
                        $tracking_no = $oredrData[0]->awb_number;
                        $vendor_order_no = $oredrData[0]->vendor_order_no;
                        $img = asset('img/logo-dark.svg');
                        $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

                        $html = '<div class="order-info-card">
                            <h3>Order Information</h3>
                            <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
                            <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Delhivery</b></div>
                            <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
                            '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
                            <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
                            <div class="shipping-solution">
                                Shipping solution by
                                <img src="'.$img.'" alt="Global Ship Logo" width="25">
                                <span class="app-brand-text menu-text fw-bold ms-2">Global Ship</span>
                            </div>
                            </div>
                            <div class="tracking-history-card">
                                <h3>Tracking History</h3>
                                <div class="timeline">';

                        while($ii>=0)
                        {

                            $shipmentStatus="In Transit";
                            $ScanType = $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanType;

                            if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                            {
                                $delivery_date_new = "";
                                $shipmentStatus="Delivered";
                            }
                            else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                            {
                                $shipmentStatus="Dispatched";
                            }
                            else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                            {
                                $shipmentStatus="Manifested";
                            }

                            if($ScanType == 'RT'){
                                $shipmentStatus .= " (RTO)";
                            }else{
                                $shipmentStatus =$shipmentStatus;
                            }

                            $html .= '<div class="timeline-event">
                                    <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                                    <div class="timeline-content">
                                        <div class="event-title">Activity : ' . $shipmentStatus . '</div>
                                        <div class="event-location">' .$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'. '</div>
                                        <div class="event-desc">' . $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions . '</div>
                                    </div>
                                    <div class="event-time">' . date('M d, Y H:i', strtotime($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->StatusDateTime)) . '</div>
                                </div>';
                            $ii--;
                        }

                        $html .= '</div></div>';
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "trackingDetail" => $html
                            ),
                            'message' => "Tracking Detail Find successfully (from database)"
                        );
                        return $reponse;
                    }
                }
                // Try to get cached tracking data from TrackingHistory if available

                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->Error)?$resule->Error:'Issue in API Or Data not get in API.'
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
    }

    // private function generateTrackingTimeline($trackingData) {
    //     $html = '<div class="tracking-history-card">
    //         <h3>Tracking History</h3>
    //         <div class="timeline">';

    //     // Combine all tracking events into a single array
    //     $allEvents = [];
    //     foreach ($trackingData as $status => $events) {
    //         foreach ($events as $event) {
    //             $allEvents[] = $event;
    //         }
    //     }

    //     // Sort events by timestamp in descending order
    //     usort($allEvents, function($a, $b) {
    //         return $b->event_time - $a->event_time;
    //     });

    //     // Generate timeline events
    //     foreach ($allEvents as $event) {
    //         $html .= '<div class="timeline-event">
    //             <div class="timeline-icon"><i class="fa fa-truck"></i></div>
    //             <div class="timeline-content">
    //                 <div class="event-title">Activity : ' . $event->status . '</div>
    //                 <div class="event-location">' . $event->location . '</div>
    //                 <div class="event-desc">' . $event->message . '</div>
    //             </div>
    //             <div class="event-time">' . date('M d, Y H:i', $event->event_time) . '</div>
    //         </div>';
    //     }

    //     $html .= '</div></div>';
    //     return $html;
    // }
    private function generateTrackingTimeline($trackingData,$oredrData) {
        $order_no = $oredrData[0]->order_id;
        $tracking_no = $oredrData[0]->awb_number;
        $vendor_order_no = $oredrData[0]->vendor_order_no;
        $img = asset('img/logo-dark.svg');
        $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

        $expected_tat = $oredrData[0]->expected_tat ?? null;

        if (!empty($expected_tat)) {
            $expected_tat = \Carbon\Carbon::parse($expected_tat)->format('d M Y');
        } else {
            $expected_tat = 'N/A';
        }

        // <div class="info-row"><span><i class="fa fa-calendar"></i> Promise Delivery Date:</span> <b>19-04-2025</b></div>
        $html = '<div class="order-info-card">
        <h3>Order Information</h3>
        <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
        <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Xpressbees</b></div>
        <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
        '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
        <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
        <div class="info-row"><span><i class="fa fa-clock"></i> Expected Delivery Date:</span> <b>'.$expected_tat.'</b></div>
        <div class="shipping-solution">
            Shipping solution by
            <img src="'.$img.'" alt="Global Ship Logo" width="25">
            <span class="app-brand-text menu-text fw-bold ms-2">Global Ship</span>
        </div>
        </div>
        <div class="tracking-history-card">
            <h3>Tracking History</h3>
            <div class="timeline">';

        // Combine all tracking events into a single array
        $allEvents = [];
        foreach ($trackingData as $status => $events) {
            foreach ($events as $event) {
                $allEvents[] = $event;
            }
        }

        // Sort events by timestamp in descending order
        usort($allEvents, function($a, $b) {
            return $b->event_time - $a->event_time;
        });

        // Generate timeline events
        foreach ($allEvents as $event) {
            $html .= '<div class="timeline-event">
                <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                <div class="timeline-content">
                    <div class="event-title">Activity : ' . $event->status . '</div>
                    <div class="event-location">' . $event->location . '</div>
                    <div class="event-desc">' . $event->message . '</div>
                </div>
                <div class="event-time">' . date('M d, Y H:i', $event->event_time) . '</div>
            </div>';
        }

        $html .= '</div></div>';
        return $html;
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mobile_no' => [
                'required',
                'string',
                'regex:/^([0-9]{10})$/',
                'unique:users,mobile_no'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'gender' => ['nullable', 'in:male,female,other'],
            'address' => ['nullable', 'string', 'max:500'],
            'zip_code' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'terms_condition' => ['accepted'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $generatedOTP = rand(100000, 999999);

        try {
            // Check if OTP verification is pending
            // Store OTP in database
            Otp::create([
                'mobile' => $request->mobile_no,
                'otp' => $generatedOTP,
                'is_verified' => false,
                'expires_at' => now()->addMinutes(5),
            ]);

            // Send OTP via SMS
            $smsService = new SmsService();
            $smsSent = $smsService->sendOtp($request->mobile_no, $generatedOTP);

            if (!$smsSent) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Failed to send OTP. Please try again.'
                ]);
            }

            return response()->json([
                'status' => 'otp_sent',
                'msg' => 'OTP has been sent to your mobile number',
                'mobile' => $request->mobile_no,
                'otp' => $generatedOTP // Remove/comment out in production
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Failed to send OTP. Please try again. ' . $e->getMessage()
            ]);
        }
    }

    public function verifyRegisterOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:6',
            'mobile_no' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $otp = $request->otp;
        $mobile = $request->mobile_no;

        // Find the latest OTP for this mobile number
        $otpRecord = Otp::where('mobile', $mobile)
            ->where('is_verified', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otpRecord) {
            return response()->json(['status' => 'error', 'msg' => 'No OTP found for this mobile number.']);
        }

        if ($otpRecord->isExpired()) {
            return response()->json(['status' => 'error', 'msg' => 'OTP has expired. Please request a new one.']);
        }

        if (!$otpRecord->isValid($otp)) {
            return response()->json(['status' => 'error', 'msg' => 'Invalid OTP. Please try again.']);
        }

        return DB::transaction(function () use ($request, $otpRecord) {
            // Mark OTP as verified
            $otpRecord->update(['is_verified' => true]);

            $clientCode = $this->clientCodeService->generate();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'xpass' => $request->password,
                'api_token' => bin2hex(random_bytes(16)),
                'password' => Hash::make($request->password),
                'type' => "1",
                'status' => "1",
                'is_verify' => "1",
                'client_code' => $clientCode,
                'gender' => $request->gender ?? null,
                'address' => $request->address ?? null,
                'zip_code' => $request->zip_code ?? null,
                'city' => $request->city ?? null,
                'state' => $request->state ?? null,
                'country' => $request->country ?? null,
                'company' => $request->company ?? null,
                'terms_condition' => $request->terms_condition ?? 0,
                'wallet_balance' => 500
            ]);

            VendorDetail::create([
                'user_id' => $user->id
            ]);

            // Assign static default rate cart (status = 0) to new vendor
            $defaultRateCart = RateCart::where('status', 0)->first();
            if ($defaultRateCart) {
                VendorRateCartAssignment::create([
                    'vendor_id' => $user->id,
                    'rate_cart_id' => $defaultRateCart->id,
                    'is_custom' => false
                ]);
            }

            // Create Default Warehouse for the new vendor (query default template with status = 0 first)
            $templateWarehouse = Warehouse::where('status', 0)->first();
            Warehouse::create([
                'CompanyName'    => $templateWarehouse->CompanyName,
                'contact_name'   => $user->id,
                'contact_number' => $user->mobile_no ?? ($templateWarehouse->contact_number ?? null),
                'warehouse_name' => $templateWarehouse->warehouse_name ?? 'Default Warehouse',
                'address'        => $templateWarehouse->address ?? 'Default Address',
                'zip_code'       => $templateWarehouse->zip_code ?? '110001',
                'country'        => $templateWarehouse->country ?? 'India',
                'state'          => $templateWarehouse->state ?? 'Delhi',
                'city'           => $templateWarehouse->city ?? 'New Delhi',
                'status'         => 1, // Active for this vendor
                'is_default'     => 1,
            ]);

            // Notify Admin about new vendor registration
            NotificationHelper::sendAdmin(
                "New Client Registered: " . $user->name,
                "A new client has registered through the website and is awaiting verification.",
                'system',
                route('admin.pendingClients')
            );

            // Log the user in automatically
            Auth::login($user);

            // If user came via Shopify App installation flow, link the store automatically
            if ($pendingShopify = Session::get('pending_shopify_integration')) {
                try {
                    // Remove old store(s) for this user to ensure only 1 store is connected per user
                    ShopifyIntegration::where('user_id', $user->id)
                        ->where('shop_url', '!=', $pendingShopify['shop_url'])
                        ->delete();

                    $integration = ShopifyIntegration::updateOrCreate(
                        ['user_id' => $user->id, 'shop_url' => $pendingShopify['shop_url']],
                        [
                            'api_key' => config('services.shopify.api_key'),
                            'api_secret' => config('services.shopify.api_secret'),
                            'access_token' => $pendingShopify['access_token'],
                            'refresh_token' => $pendingShopify['refresh_token'] ?? null,
                            'expires_at' => isset($pendingShopify['expires_in']) ? now()->addSeconds($pendingShopify['expires_in']) : null,
                            'is_active' => true
                        ]
                    );

                    $shopifyService = app(ShopifyService::class);
                    $shopifyService->registerWebhooks($integration);

                    Session::forget('pending_shopify_integration');
                } catch (\Exception $e) {
                    \Log::error("Failed to link pending Shopify store on registration: " . $e->getMessage());
                }
            }

            return response()->json([
                'status' => 'success',
                'msg' => 'The registration has been successfully completed.',
                'redirect' => route('dashboard')
            ]);
        });
    }

    public function resendRegisterOTP(Request $request)
    {
        $request->validate(['mobile_no' => 'required|string']);
        
        $generatedOTP = rand(100000, 999999);
        try {
            Otp::create([
                'mobile' => $request->mobile_no,
                'otp' => $generatedOTP,
                'is_verified' => false,
                'expires_at' => now()->addMinutes(5),
            ]);

            $smsService = new SmsService();
            $smsSent = $smsService->sendOtp($request->mobile_no, $generatedOTP);

            if (!$smsSent) {
                return response()->json(['status' => 'error', 'msg' => 'Failed to send OTP.']);
            }

            return response()->json([
                'status' => 'otp_sent',
                'msg' => 'OTP has been resent to your mobile number',
                'otp' => $generatedOTP // Remove in production
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => 'Failed to resend OTP.']);
        }
    }

    public function create()
    {
        return view('admin.orders.register');
    }

    private function generateUniqueClientCode(): string
    {
        $prefix = 'SX';

        $nextNumber = DB::transaction(function () use ($prefix) {

            // Locks only 1 row in sequence table — super fast
            $sequence = DB::table('client_code_sequences')
                ->where('prefix', $prefix)
                ->lockForUpdate()
                ->first();

            $nextNumber = $sequence->last_number + 1;

            DB::table('client_code_sequences')
                ->where('prefix', $prefix)
                ->update(['last_number' => $nextNumber]);

            return $nextNumber;
        });

        // Stored in users.client_code
        return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
