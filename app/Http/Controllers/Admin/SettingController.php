<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Auth;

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
}
