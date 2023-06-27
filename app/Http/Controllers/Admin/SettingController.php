<?php

namespace App\Http\Controllers\Admin;

use DataTables;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $userId=Auth::id();
            $SettingData = GeneralSetting::where('user_id','=',$userId)->latest()->get();
            // echo "<pre>";print_r($data);die;
            return view('admin.setting.index',compact('SettingData'));
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function addSetting(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $request->validate([
                'companyLogo' => 'image|mimes:png,jpg,jpeg',
                'companyName' => 'required|string|min:3|max:255',
                'companyMobileNo' => 'numeric|digits:10',
            ]);                                       
            
            $data = $request->input();            
            try{

                $GeneralSetting = new GeneralSetting;
                $SettingData = GeneralSetting::where('user_id','=',Auth::id())->latest()->get();
                
                if(count($SettingData)>0)
                {
                    $GeneralSetting = GeneralSetting::find($SettingData[0]['id']);
                }
                $GeneralSetting->company_name = $data['companyName'];
                $GeneralSetting->user_id = Auth::id();
                $GeneralSetting->company_mobile_no = $data['companyMobileNo'];
                $GeneralSetting->company_email = $data['companyEmail'];
                $GeneralSetting->company_gst_no = $data['companyGstNo'];
                if ($request->hasFile('companyLogo')) {
                    $image=$request->companyLogo;
                    $logo=$image->getClientOriginalName();
                    $image->storeAs('public/img', $logo);
                    $GeneralSetting->company_logo = $logo;
                }                
                
                $GeneralSetting->company_address = $data['companyAddress'];
                $GeneralSetting->save();
                return back()->with('success',"Setting Data Insert Successfully");
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }            
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function vendorIndex(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $userId=Auth::id();

            if ($request->ajax()) {
                $data = DB::select("SELECT * FROM `users` WHERE type=1 ORDER BY id DESC");            
                return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                        return $btn;
                })
                ->rawColumns(['action']) 
                ->make(true);
            }
            
            return view('admin.setting.vendor_index');
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function vendorAdd()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            return view('admin.setting.vendor_add');
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function storeVendor(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            // echo "<pre>";print_r($request->all());die('if');
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|unique:users|email"
            ]);
            
            $data = $request->input();            
            try{
                $password = Str::random(10);
                $GeneralSetting = new User;
                
                $GeneralSetting->name = $request->vendorName;
                $GeneralSetting->email = $request->Email;
                $GeneralSetting->password = Hash::make($password);
                $GeneralSetting->type = 1;
                $GeneralSetting->mobile_no = $request->MobileNo;

                $GeneralSetting->save();
                
                return view('admin.setting.vendor_index')->with('success',"Setting Data Insert Successfully");
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }            
        }
        
        abort(403, 'You are not allowed to access this page.');
    }
}
