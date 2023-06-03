<?php

namespace App\Http\Controllers;

use Auth;
use Session;
use DataTables;
use App\Models\Courier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
  public function index()
  {
    if (Auth::check() && Auth::user()->hasRole('Admin')) {
      return view('admin.dashboard');
    }
    abort(403, 'You are not allowed to access this page.'); 
  }

  public function userDashboard()
  {
    return view('frontend.index');
  }

  public function userLogout()
  {
    Session::flush();
    return view('frontend.index');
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
          
          $data = Courier::with(['billingDetail', 'firstProduct' ])->whereIn('id',[$ids])->latest()->get();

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
}
