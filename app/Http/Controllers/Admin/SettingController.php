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
use App\Models\VendorDetail;

class SettingController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->type == 0) {
            $userId=Auth::id();
            $SettingData = GeneralSetting::where('user_id','=',$userId)->latest()->get();
            // echo "<pre>";print_r($data);die;
            return view('admin.setting.index',compact('SettingData'));
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function addSetting(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0) {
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
        if (Auth::check() && Auth::user()->type == 0) {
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
        if (Auth::check() && Auth::user()->type == 0) {
            return view('admin.setting.vendor_add');
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function storeVendorRange(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0) {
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
        if (Auth::check() && Auth::user()->type == 0) {
            $baseUrl = url('/').'/login';

            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|unique:users|email",
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'account_holder_name' => 'nullable|string',
                'account_number' => 'nullable|string',
                'ifsc_code' => 'nullable|string',
                'bank_name' => 'nullable|string',
                'branch_name' => 'nullable|string',
                'account_type' => 'nullable|in:Savings,Current',
                'id_proof' => 'nullable|array|max:2',
                'id_proof.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            try {
                DB::beginTransaction();
                
                // Create user
                $user = new User;
                $user->name = $request->vendorName;
                $user->email = $request->Email;
                $user->password = Hash::make('12345678');
                $user->type = 1;
                $user->mobile_no = $request->MobileNo;

                // Handle profile image upload
                if ($request->hasFile('profile_photo_path')) {
                    $image = $request->file('profile_photo_path');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/profile'), $imageName);
                    $user->profile_photo_path = 'vendor/profile/' . $imageName;
                }

                if($user->save()) {
                    // Assign vendor role
                    DB::insert("INSERT INTO `model_has_roles`(role_id,model_id) VALUES(1,{$user->id})");

                    // Create vendor details
                    $vendorDetail = new VendorDetail;
                    $vendorDetail->user_id = $user->id;
                    $vendorDetail->account_holder_name = $request->account_holder_name;
                    $vendorDetail->account_number = $request->account_number;
                    $vendorDetail->ifsc_code = $request->ifsc_code;
                    $vendorDetail->bank_name = $request->bank_name;
                    $vendorDetail->branch_name = $request->branch_name;
                    $vendorDetail->account_type = $request->account_type;

                    // Handle ID proof images
                    $idProofImages = [];
                    if ($request->hasFile('id_proof')) {
                        foreach ($request->file('id_proof') as $image) {
                            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                            $image->move(public_path('vendor/id_proof'), $imageName);
                            $idProofImages[] = 'vendor/id_proof/' . $imageName;
                        }
                    }
                    $vendorDetail->id_proof_images = $idProofImages;
                    $vendorDetail->save();

                    DB::commit();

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
                    return redirect()->route('admin.vendorIndex')->with('success', 'Vendor added successfully');
                }

                DB::rollBack();
                return back()->with('error', 'Failed to create vendor');
            } catch(Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Something went wrong while creating vendor');
            }
        }
        
        abort(403, 'You are not allowed to access this page.');
    }


    public function vendorRange()
    {
        if (Auth::check() && Auth::user()->type == 0) {
            $vendorRanageData = DB::select("SELECT * FROM `vendor_ranges` WHERE user_id=".$_GET['vendorId']);

            return view('admin.setting.vendor_range_add',compact('vendorRanageData'));
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function vendorRangeShow(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0) {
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
        if (Auth::check() && Auth::user()->type == 0) {
            $vendor = User::with('vendorDetails')->where('id', $id)->where('type', 1)->first();
            if (!$vendor) {
                return redirect()->route('admin.vendorIndex')->with('error', 'Vendor not found');
            }
            return view('admin.setting.vendor_edit', compact('vendor'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function updateVendor(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->type == 0) {
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|email|unique:users,email,".$id,
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'account_holder_name' => 'nullable|string',
                'account_number' => 'nullable|string',
                'ifsc_code' => 'nullable|string',
                'bank_name' => 'nullable|string',
                'branch_name' => 'nullable|string',
                'account_type' => 'nullable|in:Savings,Current',
                'id_proof' => 'nullable|array|max:2',
                'id_proof.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            try {
                DB::beginTransaction();
                
                $vendor = User::with('vendorDetails')->where('id', $id)->where('type', 1)->first();
                if (!$vendor) {
                    return redirect()->route('admin.vendorIndex')->with('error', 'Vendor not found');
                }

                // Update user details
                $vendor->name = $request->vendorName;
                $vendor->email = $request->Email;
                $vendor->mobile_no = $request->MobileNo;

                // Handle profile image upload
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
                    // Update or create vendor details
                    $vendorDetail = $vendor->vendorDetails ?? new VendorDetail();
                    $vendorDetail->user_id = $vendor->id;
                    $vendorDetail->account_holder_name = $request->account_holder_name;
                    $vendorDetail->account_number = $request->account_number;
                    $vendorDetail->ifsc_code = $request->ifsc_code;
                    $vendorDetail->bank_name = $request->bank_name;
                    $vendorDetail->branch_name = $request->branch_name;
                    $vendorDetail->account_type = $request->account_type;

                    // Handle ID proof images
                    if ($request->hasFile('id_proof')) {
                        // Delete old images if they exist
                        if ($vendorDetail->id_proof_images) {
                            foreach ($vendorDetail->id_proof_images as $oldImage) {
                                if (file_exists(public_path($oldImage))) {
                                    unlink(public_path($oldImage));
                                }
                            }
                        }

                        $idProofImages = [];
                        foreach ($request->file('id_proof') as $image) {
                            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                            $image->move(public_path('vendor/id_proof'), $imageName);
                            $idProofImages[] = 'vendor/id_proof/' . $imageName;
                        }
                        $vendorDetail->id_proof_images = $idProofImages;
                    }

                    $vendorDetail->save();
                    DB::commit();
                    return redirect()->route('admin.vendorIndex')->with('success', 'Vendor updated successfully');
                }

                DB::rollBack();
                return back()->with('error', 'Failed to update vendor');
            } catch(Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Something went wrong while updating vendor');
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }

    // profile update
    public function profileUpdate()
    {
        if (Auth::check()) {
            $vendor = User::where('id', Auth::id())->first();

            if (!$vendor) {
                return redirect()->route('dashboard')->with('error', 'Data not found');
            }
            return view('admin.setting.profile_update', compact('vendor'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function updateProfile(Request $request, $id)
    {
        // dd($request->all());
        if (Auth::check()) {
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|email|unique:users,email,".$id,
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'newPassword' => 'nullable|string|min:8',
            ], [], [
                'vendorName' => 'name'
            ]);
            
            try {
                DB::beginTransaction();
                
                $vendor = User::where('id', $id)->first();

                if (!$vendor) {
                    return redirect()->route('admin.profileUpdate')->with('error', 'Profile data not found');
                }

                // Update user details
                $vendor->name = $request->vendorName;
                $vendor->email = $request->Email;
                $vendor->mobile_no = $request->MobileNo;
                if (!empty($request->newPassword)) {
                    $vendor->password = Hash::make($request->newPassword);
                    if ($vendor->id === Auth::id()) {
                        // Re-authenticate the user to keep session alive
                        Auth::login($vendor);
                    }
                }

                // Handle profile image upload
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
                    DB::commit();
                    return redirect()->route('dashboard')->with('success', 'Profile updated successfully');
                }

                DB::rollBack();
                return back()->with('error', 'Failed to update vendor');
            } catch(Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Something went wrong while updating profile');
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }
    // profile update

    public function toggleVendorBooking(Request $request)
    {
        try {
            $vendor = User::findOrFail($request->vendor_id);
            $vendor->booking_enable = $request->booking_enable;
            $vendor->save();

            return response()->json([
                'success' => true,
                'message' => 'Booking status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update booking status'
            ], 500);
        }
    }
}
