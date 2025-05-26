<?php

namespace App\Http\Controllers\Admin;

use DataTables;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\VendorRange;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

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
            
            // echo "<pre>";print_r($request->all());die;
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

                if(isset($data['xpressbessLiveAPI']))
                    $GeneralSetting->xpressbess_live_api_use = 1;
                else
                    $GeneralSetting->xpressbess_live_api_use = 0;

                if(isset($data['delhiveryLiveAPI']))
                    $GeneralSetting->delhivery_live_api_use = 1;
                else
                    $GeneralSetting->delhivery_live_api_use = 0;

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

    public function storeVendorRange(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $baseUrl = url('/').'/login';

            $request->validate([
                'startRange' => 'required|numeric',
                'endRange' => 'required|numeric',
            ]);
            
            $data = $request->input();
            // echo "<pre>";print_r($data);die;
            try{
                $vendorRanageData = DB::select("SELECT * FROM `vendor_ranges` WHERE (start_range <= ".$data['startRange']." AND end_range >=".$data['startRange'].") OR (start_range <= ".$data['endRange']." AND end_range >=".$data['endRange'].")");
                
                if(empty($vendorRanageData))
                {
                    $VendorRange = new VendorRange;
                
                    $VendorRange->user_id = $data['vendorId'];
                    $VendorRange->start_range = $data['startRange'];
                    $VendorRange->end_range = $data['endRange'];
                    if($VendorRange->save())
                        return view('admin.setting.vendor_index')->with('success',"Setting Data Insert Successfully");
                    else
                        return view('admin.setting.vendor_index')->with('success',"The following errors occurred")->withErrors($validator)->withInput();
                }
                else
                {
                    return back()->with('error',"Range Already Assign to Other Vendor.");
                }                
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }            
        }
        
        abort(403, 'You are not allowed to access this page.');
    }

    public function storeVendor(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $baseUrl = url('/').'/login';

            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|unique:users|email",
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            $data = $request->input();            
            try{
                $password = Str::random(10);
                $GeneralSetting = new User;
                
                $GeneralSetting->name = $request->vendorName;
                $GeneralSetting->email = $request->Email;
                $GeneralSetting->password = Hash::make('12345678');
                $GeneralSetting->type = 1;
                $GeneralSetting->mobile_no = $request->MobileNo;

                // Handle image upload
                if ($request->hasFile('profile_photo_path')) {
                    $image = $request->file('profile_photo_path');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/profile'), $imageName);
                    $GeneralSetting->profile_photo_path = 'vendor/profile/' . $imageName;
                }

                if($GeneralSetting->save())
                {
                    $sql="INSERT INTO `model_has_roles`(role_id,model_id) VALUES(1,$GeneralSetting->id)";
                    DB::insert($sql);
                    // $email_data = array(
                    //     'recipient' => $request->Email,
                    //     'subject' => 'Vendor Login Detail'
                    // );
        
                    // $view_data = array(
                    //     'name' => $request->vendorName,
                    //     'url' => $baseUrl,
                    //     'email' => $request->Email,
                    //     'password' => '11111111',
                    //     'email_signature' => 'Globle Network',
                    //     'company_name' => 'Globle Network',
                    // );
           
                    // Mail::send('admin.setting.login_mail', $view_data, function($message) use ($email_data) {
                    //     $message->to( $email_data['recipient'] )
                    //             ->subject( $email_data['subject'] );
                    // });

                    return view('admin.setting.vendor_index')->with('success',"Setting Data Insert Successfully");
                }
                else
                {
                    return view('admin.setting.vendor_index')->with('success',"The following errors occurred")->withErrors($validator)->withInput();
                }
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }            
        }
        
        abort(403, 'You are not allowed to access this page.');
    }


    public function vendorRange()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $vendorRanageData = DB::select("SELECT * FROM `vendor_ranges` WHERE user_id=".$_GET['vendorId']);

            return view('admin.setting.vendor_range_add',compact('vendorRanageData'));
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function vendorRangeShow(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $userId=Auth::id();

            if ($request->ajax()) {
                $data = DB::select("SELECT * FROM `vendor_ranges` JOIN users ON vendor_ranges.user_id = users.id ORDER BY vendor_ranges.id DESC");
                return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                        return $btn;
                })
                ->rawColumns(['action']) 
                ->make(true);
            }
            
            return view('admin.setting.vendor_range');
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function loginAsVendor($id)
    {
        if (Auth::check() && Auth::user()->type == 0) { // Check if current user is admin
            // Store current admin info in session
            session([
                'admin_user_id' => Auth::id(),
                'admin_name' => Auth::user()->name,
                'admin_email' => Auth::user()->email,
                'admin_type' => Auth::user()->type
            ]);
            
            // Get the vendor user
            $vendor = User::where('id', $id)->where('type', 1)->first();
            
            if (!$vendor) {
                return back()->with('error', 'Vendor not found');
            }
            
            // Logout current admin session
            Auth::logout();
            
            // Login as vendor
            Auth::login($vendor);
            
            // Store vendor session flag
            session(['vendor_session' => true]);
            
            return redirect()->route('dashboard');
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function switchBackToAdmin()
    {
        if (session()->has('admin_user_id')) {
            // Get admin info from session
            $adminId = session('admin_user_id');
            $admin = User::where('id', $adminId)->where('type', 0)->first();
            
            if (!$admin) {
                return back()->with('error', 'Admin not found');
            }
            
            // Logout current vendor session
            Auth::logout();
            
            // Login as admin
            Auth::login($admin);
            
            // Clear vendor session and admin backup
            session()->forget(['vendor_session', 'admin_user_id', 'admin_name', 'admin_email', 'admin_type']);
            
            return redirect()->route('dashboard');
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function vendorEdit($id)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $vendor = User::where('id', $id)->where('type', 1)->first();
            if (!$vendor) {
                return redirect()->route('admin.vendorIndex')->with('error', 'Vendor not found');
            }
            return view('admin.setting.vendor_edit', compact('vendor'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function updateVendor(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|email|unique:users,email,".$id,
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            try {
                $vendor = User::where('id', $id)->where('type', 1)->first();
                if (!$vendor) {
                    return redirect()->route('admin.vendorIndex')->with('error', 'Vendor not found');
                }

                $vendor->name = $request->vendorName;
                $vendor->email = $request->Email;
                $vendor->mobile_no = $request->MobileNo;

                // Handle image upload
                if ($request->hasFile('profile_photo_path')) {
                    // Delete old image if exists
                    if ($vendor->profile_photo_path && file_exists(public_path($vendor->profile_photo_path))) {
                        unlink(public_path($vendor->profile_photo_path));
                    }
                    
                    $image = $request->file('profile_photo_path');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/profile'), $imageName);
                    $vendor->profile_photo_path = 'vendor/profile/' . $imageName;
                }

                if($vendor->save()) {
                    return redirect()->route('admin.vendorIndex')->with('success', 'Vendor updated successfully');
                } else {
                    return back()->with('error', 'Failed to update vendor');
                }
            } catch(Exception $e) {
                return back()->with('error', 'Something went wrong while updating vendor');
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }
}
