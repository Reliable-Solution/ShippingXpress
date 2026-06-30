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
use App\Models\RateCart;
use App\Models\VendorRateCart;
use App\Models\VendorRateCartAssignment;
use App\Models\RateCartItem;
use App\Helpers\VendorRateHelper;
use App\Services\ClientCodeService;
use App\Models\Passbook;
use App\Helpers\NotificationHelper;

class SettingController extends Controller
{
    protected ClientCodeService $clientCodeService;

    public function __construct(ClientCodeService $clientCodeService)
    {
        $this->clientCodeService = $clientCodeService;
    }

    public function integrations()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $shopifyIntegration = \App\Models\ShopifyIntegration::where('user_id', $user->id)->first();
            $wordpressIntegration = \App\Models\WordPressIntegration::where('user_id', $user->id)->first();
            return view('admin.setting.integrations', compact('shopifyIntegration', 'wordpressIntegration'));
        }
        abort(403);
    }

    public function index()
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
            $userId=Auth::id();
            $SettingData = GeneralSetting::where('user_id','=',$userId)->latest()->get();
            // echo "<pre>";print_r($data);die;
            return view('admin.setting.index',compact('SettingData'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function addSetting(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            $request->validate([
                'companyName' => 'required|string|min:3|max:255',
                'companyLogo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
                'faviconLogo' => 'nullable|image|mimes:png,jpg,jpeg,ico|max:1024',
            ]);

            try {
                $GeneralSetting = GeneralSetting::where('user_id', Auth::id())->first() ?? new GeneralSetting;

                $GeneralSetting->company_name = $request->companyName;
                $GeneralSetting->user_id = Auth::id();

                if ($request->hasFile('companyLogo')) {
                    $image = $request->file('companyLogo');
                    $logo = time() . '_logo_' . $image->getClientOriginalName();
                    $image->move(public_path('img'), $logo);
                    $GeneralSetting->company_logo = $logo;
                }
                
                if ($request->hasFile('faviconLogo')) {
                    $image = $request->file('faviconLogo');
                    $favicon = time() . '_favicon_' . $image->getClientOriginalName();
                    $image->move(public_path('img'), $favicon);
                    $GeneralSetting->favicon_logo = $favicon;
                }

                $GeneralSetting->save();
                return back()->with('success', "Setting Data Updated Successfully");
            } catch (\Exception $e) {
                \Log::error('Update Setting failed: ' . $e->getMessage());
                return back()->with('error', "Setting Data Not Updated!");
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function deleteVendor(Request $request)
    {
        try {
            $response = DB::transaction(function () use ($request) {
                $user = User::with('vendorDetails')->find($request->id);

                if (!$user) {
                    return false;
                }

                // Delete associated physical files
                // 1. Profile photo
                if ($user->profile_photo_path && file_exists(public_path($user->profile_photo_path))) {
                    @unlink(public_path($user->profile_photo_path));
                }

                // 2. KYC Images from VendorDetails
                if ($user->vendorDetails) {
                    $details = $user->vendorDetails;
                    $kycFields = ['pancard_img', 'Aadhar_front_img', 'Aadhar_back_img', 'gst_img'];
                    foreach ($kycFields as $field) {
                        if ($details->$field && file_exists(public_path($details->$field))) {
                            @unlink(public_path($details->$field));
                        }
                    }

                    // ID Proof Images (Array)
                    if ($details->id_proof_images && is_array($details->id_proof_images)) {
                        foreach ($details->id_proof_images as $img) {
                            if (file_exists(public_path($img))) {
                                @unlink(public_path($img));
                            }
                        }
                    }

                    // Permanent delete VendorDetails
                    $details->delete(); // VendorDetail doesn't have soft delete but it's good practice
                }

                // Permanent delete the user
                $user->forceDelete();
                
                return true;
            });

            return $response ? 1 : 0;

        } catch (\Throwable $e) {
            \Log::error('deleteVendor permanent failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return 0;
        }
    }

    public function vendorIndex(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            $userId=Auth::id();

            if ($request->ajax()) {
                $query = User::where('type', 1)
                    ->where('is_verify', '1')
                    ->latest()
                    ->whereNull('deleted_at');

                // Filter by date range
                $dateField = $request->get('date_field', 'created_at');
                if ($request->has('from_date') && !empty($request->from_date)) {
                    $query->whereDate($dateField, '>=', $request->from_date);
                }
                if ($request->has('to_date') && !empty($request->to_date)) {
                    $query->whereDate($dateField, '<=', $request->to_date);
                }

                // Filter by specific user if provided from old dropdown
                if ($request->has('user_id') && !empty($request->user_id)) {
                    $query->where('id', $request->user_id);
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where('users.name', 'like', "%{$search}%")
                            ->orWhere('users.company', 'like', "%{$search}%")
                            ->orWhere('users.mobile_no', 'like', "%{$search}%")
                            ->orWhere('users.email', 'like', "%{$search}%");
                        }

                        $columns = $request->input('columns');
                        if (is_array($columns)) {
                            foreach ($columns as $column) {
                                $searchValue = $column['search']['value'] ?? null;
                                if ($searchValue && $searchValue !== '') {
                                    $colName = $column['name'] ?? null;
                                    switch ($colName) {
                                        case 'company':
                                            $query->where('company', 'like', "%{$searchValue}%");
                                            break;
                                        case 'name':
                                            $query->where('name', 'like', "%{$searchValue}%");
                                            break;
                                        case 'mobile_no':
                                            $query->where('mobile_no', 'like', "%{$searchValue}%");
                                            break;
                                        case 'email':
                                            $query->where('email', 'like', "%{$searchValue}%");
                                            break;
                                        case 'wallet_balance':
                                            $query->where('wallet_balance', 'like', "%{$searchValue}%");
                                            break;
                                        case 'created_at':
                                            $query->whereDate('created_at', $searchValue);
                                            break;
                                    }
                                }
                            }
                        }
                    })
                    ->addColumn('action', function($row){
                        $loginUrl = route('admin.loginAsVendor', $row->id);
                        $editUrl = route('admin.vendorEdit', ['id' => $row->id, 'redirect_to' => 'vendorIndex']);
                        return '<div class="action-buttons">' .
                            '<a href="' . $editUrl . '" class="btn-action btn-edit" title="Edit"><i class="bx bx-edit-alt"></i></a>' .
                            '<a href="javascript:void(0)" onclick="deleteOrder(' . $row->id . ')" class="btn-action btn-delete" title="Delete"><i class="bx bx-trash-alt"></i></a>' .
                            '<a href="' . $loginUrl . '" class="btn-action btn-info" title="Login as Client"><i class="bi bi-person-check"></i></a>' .
                            '</div>';
                    })
                    ->editColumn('wallet_balance', function ($row) {
                        return '₹' . number_format($row->wallet_balance ?? 0, 2);
                    })
                    ->editColumn('created_at', function ($row) {
                        return $row->created_at->format('Y-m-d');
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $vendors = User::where('type', 1)->where('is_verify', '1')->whereNull('deleted_at')->get();
            return view('admin.setting.vendor_index', compact('vendors'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function restoreVendor(Request $request)
    {
        try {
            $vendor = User::onlyTrashed()->find($request->id);

            if ($vendor) {
                $vendor->restore(); // ✅ Laravel soft delete restore
                return 1;
            }

            return 0;
        } catch (\Throwable $e) {
            \Log::error('restoreVendor failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return 0;
        }
    }


    public function deleteVendorListing(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {

            if ($request->ajax()) {
                $query = User::onlyTrashed()->where('type', 1);

                if ($request->has('filter') && !empty($request->filter)) {
                    if ($request->filter === 'today') {
                        $query->whereDate('deleted_at', now()->toDateString());
                    } elseif ($request->filter === 'pending') {
                        $query->where('is_verify', '0');
                    }
                }

                // Sort latest first
                $query->orderBy('id', 'DESC');

                $data = $query->get();

                // DataTables response
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            return view('admin.setting.deleted_vendor_index');
        }

        abort(403, 'You are not allowed to access this page.');
    }


    public function vendorAdd()
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2 ) {
            $rateCarts = RateCart::all();
            return view('admin.setting.vendor_add', compact('rateCarts'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function storeVendorRange(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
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
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
            $baseUrl = url('/').'/login';

            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|unique:users|email",
                'password' => 'required|string|min:6',
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'company' => 'nullable|string',
                'gender' => 'nullable|in:male,female,other',
                'address' => 'nullable|string',
                'zip_code' => 'nullable|string',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'country' => 'nullable|string'
            ]);

            try {
                $clientCode = $this->clientCodeService->generate();
                DB::beginTransaction();

                // Create user
                $user = new User;
                $user->client_code = $clientCode;
                $user->name = $request->vendorName;
                $user->email = $request->Email;
                $user->password = Hash::make($request->password);
                $user->type = 1;
                $user->is_verify = '0';
                $user->mobile_no = $request->MobileNo;
                $user->cod_amount = $request->cod_amount ?? 0;
                $user->company = $request->company;
                $user->gender = $request->gender;
                $user->address = $request->address;
                $user->zip_code = $request->zip_code;
                $user->city = $request->city;
                $user->state = $request->state;
                $user->country = $request->country;
                $user->status = $request->status;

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

                    // add log for tracking
                    \Log::info('New vendor created', [
                        'created_by'     => Auth::id(), // which admin/user created it
                        'creator_email'  => Auth::user()->email ?? 'N/A',
                        'vendor_id'      => $user->id,
                        'vendor_name'    => $user->name,
                        'vendor_email'   => $user->email,
                        'vendor_mobile'  => $user->mobile_no,
                        'rate_cart_id'   => $request->input('rate_cart_id'),
                        'ip_address'     => $request->ip(),
                        'user_agent'     => $request->header('User-Agent'),
                        'timestamp'      => now()->toDateTimeString(),
                        'request_data'   => $request->except(['password', 'profile_photo_path', 'id_proof']),
                    ]);
                    DB::commit();

                    // Notify Admin about new vendor
                    NotificationHelper::sendAdmin(
                        "New Vendor: " . $user->name,
                        "A new vendor has been created and is awaiting verification.",
                        'system',
                        route('admin.pendingClients')
                    );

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
                    $vendor = User::find($user->id); // Get the user object after saving
                    $rateCartId = $request->input('rate_cart_id');
                    $rateCart = RateCart::find($rateCartId);
                    $isCustom = $rateCart && $rateCart->type === 'custom';

                    if ($isCustom) {
                        // Save custom rate items directly to vendor_rate_carts table
                        $weights = $request->input('weights', []);
                        $surface_rates = $request->input('surface_rates', []);
                        $air_rates = $request->input('air_rates', []);
                        $cod_charges = $request->input('cod_charges', []);
                        $cod_percents = $request->input('cod_percents', []);
                        $rto_amounts = $request->input('rto_amounts', []);

                        foreach ($weights as $i => $weight) {
                            if (!empty($weight) && !empty($surface_rates[$i])) {
                                VendorRateCart::create([
                                    'vendor_id' => $vendor->id,
                                    'weight' => $weight,
                                    'surface_rate' => $surface_rates[$i],
                                    'air_rate' => $air_rates[$i] ?? 0,
                                    'cod_charge' => $cod_charges[$i] ?? 0,
                                    'cod_percent' => $cod_percents[$i] ?? 0,
                                    'rto_amount' => $rto_amounts[$i] ?? 0,
                                ]);
                            }
                        }

                        // Create assignment record for custom rate cart
                        VendorRateCartAssignment::create([
                            'vendor_id' => $vendor->id,
                            'rate_cart_id' => $rateCartId,
                            'is_custom' => true
                        ]);

                        return redirect()->route('admin.vendorIndex')->with('success', 'Vendor added successfully with custom rate cart');
                    } else {
                        // Create assignment record for non-custom rate cart
                        VendorRateCartAssignment::create([
                            'vendor_id' => $vendor->id,
                            'rate_cart_id' => $rateCartId,
                            'is_custom' => false
                        ]);

                        return redirect()->route('admin.vendorIndex')->with('success', 'Vendor added successfully with rate cart: ' . $rateCart->name);
                    }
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
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
            $vendorRanageData = DB::select("SELECT * FROM `vendor_ranges` WHERE user_id=".$_GET['vendorId']);

            return view('admin.setting.vendor_range_add',compact('vendorRanageData'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function vendorRangeShow(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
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

    public function vendorEdit(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
            $vendor = User::findOrFail($id);
            $rateCarts = RateCart::all();
            $vendorRateCarts = VendorRateCart::where('vendor_id', $vendor->id)->get();
            $vendorRateCartAssignment = VendorRateCartAssignment::where('vendor_id', $vendor->id)->first();
            $redirectTo = $request->query('redirect_to', 'vendorIndex');
            return view('admin.setting.vendor_edit', compact('vendor', 'rateCarts', 'vendorRateCarts', 'vendorRateCartAssignment', 'redirectTo'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function updateVendor(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->type == 0 || Auth::user()->type == 2) {
            // Debug: Log all request data
            \Log::info('Vendor Update Request Data:', $request->all());
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|email|unique:users,email,".$id,
                'password' => 'nullable|string|min:6',
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'company' => 'nullable|string',
                'gender' => 'nullable|in:male,female,other',
                'address' => 'nullable|string',
                'zip_code' => 'nullable|string',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'country' => 'nullable|string',
                'rate_cart_id' => 'required|exists:rate_cart,id',
                'weights' => 'nullable|array',
                'surface_rates' => 'nullable|array',
                'air_rates' => 'nullable|array',
                'cod_charges' => 'nullable|array',
                'cod_percents' => 'nullable|array',
                'rto_amounts' => 'nullable|array'
            ]);

            try {
                DB::beginTransaction();

                $redirectRoute = $request->input('redirect_to', 'vendorIndex') === 'pendingClients' ? 'admin.pendingClients' : 'admin.vendorIndex';

                $vendor = User::with('vendorDetails')->where('id', $id)->where('type', 1)->first();
                if (!$vendor) {
                    return redirect()->route($redirectRoute)->with('error', 'Vendor not found');
                }

                // Update user details
                $vendor->name = $request->vendorName;
                $vendor->email = $request->Email;
                $vendor->mobile_no = $request->MobileNo;
                $vendor->cod_amount = $request->cod_amount ?? 0;
                $vendor->company = $request->company;
                $vendor->gender = $request->gender;
                $vendor->address = $request->address;
                $vendor->zip_code = $request->zip_code;
                $vendor->city = $request->city;
                $vendor->state = $request->state;
                $vendor->country = $request->country;
                $vendor->status = $request->status;

                // Update password if provided
                if ($request->filled('password')) {
                    $vendor->password = Hash::make($request->password);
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
                    // Manual Wallet Adjustment
                    $credit = floatval($request->input('credit', 0));
                    $debit = floatval($request->input('debit', 0));
                    $walletDescription = $request->input('wallet_description');

                    if ($credit > 0 || $debit > 0) {
                        $currentBalance = floatval($vendor->wallet_balance ?? 0);
                        $newBalance = $currentBalance + $credit - $debit;

                        // Update vendor balance
                        $vendor->wallet_balance = $newBalance;
                        $vendor->save();

                        // Create Passbook Entry
                        Passbook::create([
                            'user_id' => $vendor->id,
                            'description' => $walletDescription ?: ($credit > 0 ? 'Manual Credit' : 'Manual Debit'),
                            'credit' => $credit,
                            'debit' => $debit,
                            'balance' => $newBalance,
                        ]);

                        \Log::info('Vendor Wallet Adjusted manually:', [
                            'vendor_id' => $vendor->id,
                            'credit' => $credit,
                            'debit' => $debit,
                            'new_balance' => $newBalance,
                            'description' => $walletDescription
                        ]);
                    }

                    $rateCartId = $request->input('rate_cart_id');
                    $rateCart = RateCart::find($rateCartId);
                    $isCustom = $rateCart && $rateCart->type === 'custom';

                    // Debug: Log the received data
                    \Log::info('Vendor Update - Rate Cart Data:', [
                        'rate_cart_id' => $rateCartId,
                        'rate_cart_type' => $request->input('rate_cart_type'),
                        'is_custom' => $isCustom,
                        'weights' => $request->input('weights'),
                        'surface_rates' => $request->input('surface_rates'),
                        'air_rates' => $request->input('air_rates'),
                        'cod_charges' => $request->input('cod_charges'),
                        'cod_percents' => $request->input('cod_percents'),
                        'rto_amounts' => $request->input('rto_amounts')
                    ]);

                    if ($isCustom) {
                        // Delete existing vendor rate cart entries and assignments
                        VendorRateCart::where('vendor_id', $vendor->id)->delete();
                        VendorRateCartAssignment::where('vendor_id', $vendor->id)->delete();

                        // Get rate data from form
                        $weights = $request->input('weights', []);
                        $surface_rates = $request->input('surface_rates', []);
                        $air_rates = $request->input('air_rates', []);
                        $cod_charges = $request->input('cod_charges', []);
                        $cod_percents = $request->input('cod_percents', []);
                        $rto_amounts = $request->input('rto_amounts', []);

                        // Create new vendor rate cart entries
                        foreach ($weights as $i => $weight) {
                            if (!empty($weight) && !empty($surface_rates[$i])) {
                                VendorRateCart::create([
                                    'vendor_id' => $vendor->id,
                                    'weight' => $weight,
                                    'surface_rate' => $surface_rates[$i],
                                    'air_rate' => $air_rates[$i] ?? 0,
                                    'cod_charge' => $cod_charges[$i] ?? 0,
                                    'cod_percent' => $cod_percents[$i] ?? 0,
                                    'rto_amount' => $rto_amounts[$i] ?? 0,
                                ]);
                                \Log::info('Vendor rate cart item created:', ['vendor_id' => $vendor->id, 'weight' => $weight, 'surface_rate' => $surface_rates[$i]]);
                            }
                        }

                        // Create assignment record for custom rate cart
                        VendorRateCartAssignment::updateOrCreate(
                            ['vendor_id' => $vendor->id],
                            [
                                'rate_cart_id' => $rateCartId,
                                'is_custom' => true
                            ]
                        );

                        DB::commit();
                        return redirect()->route($redirectRoute)->with('success', 'Vendor updated successfully with custom rate cart');
                    } else {
                        // For non-custom rate carts, delete existing custom entries and create assignment
                        VendorRateCart::where('vendor_id', $vendor->id)->delete();

                        // Create or update assignment record
                        VendorRateCartAssignment::updateOrCreate(
                            ['vendor_id' => $vendor->id],
                            [
                                'rate_cart_id' => $rateCartId,
                                'is_custom' => false
                            ]
                        );

                        \Log::info('Vendor rate cart assignment created:', ['vendor_id' => $vendor->id, 'rate_cart_id' => $rateCartId]);

                        DB::commit();
                        return redirect()->route($redirectRoute)->with('success', 'Vendor updated successfully with rate cart: ' . $rateCart->name);
                    }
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
            // dd($vendor);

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
        // dd($id);
        if (Auth::check()) {
            $request->validate([
                'vendorName' => 'required|string|min:3|max:255',
                'MobileNo' => 'numeric|digits:10',
                'Email' => "required|email|unique:users,email,".$id,
                'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'id_proof' => 'nullable|array|max:2',
                'id_proof.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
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
                $vendorDetail = $vendor->vendorDetails ?? new VendorDetail();
                $vendorDetail->user_id = $vendor->id;
                
                if ($request->hasFile('id_proof')) {
                    $idProofImages = [];
                    foreach ($request->file('id_proof') as $image) {
                        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $image->move(public_path('vendor/id_proof'), $imageName);
                        $idProofImages[] = 'vendor/id_proof/' . $imageName;
                    }
                    $vendorDetail->id_proof_images = $idProofImages;
                }
                $vendorDetail->save();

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



    public function toggleVendorVerification(Request $request)
    {
        try {
            $vendor = User::findOrFail($request->vendor_id);
            $vendor->is_verify = $request->is_verify;
            $vendor->save();

            // Notify Vendor about verification
            if ($request->is_verify == '1') {
                NotificationHelper::send(
                    $vendor->id,
                    "Account Verified",
                    "Your account has been successfully verified. You can now start shipping.",
                    'system',
                    route('dashboard')
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Verification status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update Verification status'
            ], 500);
        }
    }

    public function toggleVendorSendMessage(Request $request)
    {
        try {
            $vendor = User::findOrFail($request->vendor_id);
            $vendor->send_whatsapp_message_enable = $request->send_message;
            $vendor->save();

            return response()->json([
                'success' => true,
                'message' => 'Send message status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update Send message status'
            ], 500);
        }
    }

    public function pendingClients(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            if ($request->ajax()) {
                $query = User::where('type', 1)
                    ->where('is_verify', '0')
                    ->latest()
                    ->whereNull('deleted_at');

                // Filter by date range
                $dateField = $request->get('date_field', 'created_at');
                if ($request->has('from_date') && !empty($request->from_date)) {
                    $query->whereDate($dateField, '>=', $request->from_date);
                }
                if ($request->has('to_date') && !empty($request->to_date)) {
                    $query->whereDate($dateField, '<=', $request->to_date);
                }

                // Filter by user if provided
                if ($request->has('user_id') && !empty($request->user_id)) {
                    $query->where('id', $request->user_id);
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where('users.name', 'like', "%{$search}%")
                            ->orWhere('users.company', 'like', "%{$search}%")
                            ->orWhere('users.mobile_no', 'like', "%{$search}%")
                            ->orWhere('users.email', 'like', "%{$search}%");
                        }

                        $columns = $request->input('columns');
                        if (is_array($columns)) {
                            foreach ($columns as $column) {
                                $searchValue = $column['search']['value'] ?? null;
                                if ($searchValue && $searchValue !== '') {
                                    $colName = $column['name'] ?? null;
                                    switch ($colName) {
                                        case 'company':
                                            $query->where('company', 'like', "%{$searchValue}%");
                                            break;
                                        case 'name':
                                            $query->where('name', 'like', "%{$searchValue}%");
                                            break;
                                        case 'mobile_no':
                                            $query->where('mobile_no', 'like', "%{$searchValue}%");
                                            break;
                                        case 'email':
                                            $query->where('email', 'like', "%{$searchValue}%");
                                            break;
                                        case 'created_at':
                                            $query->whereDate('created_at', $searchValue);
                                            break;
                                    }
                                }
                            }
                        }
                    })
                    ->addColumn('action', function($row){
                        $editBtn = '<a href="'.route('admin.vendorEdit', ['id' => $row->id, 'redirect_to' => 'pendingClients']).'" class="btn-action btn-edit" title="Edit"><i class="bx bx-edit"></i></a>';
                        $deleteBtn = '<a href="javascript:void(0)" class="btn-action btn-delete delete-vendor" data-id="'.$row->id.'" title="Delete"><i class="bx bx-trash"></i></a>';
                        return '<div class="action-buttons">' . $editBtn . $deleteBtn . '</div>';
                    })
                    ->editColumn('created_at', function ($row) {
                        return $row->created_at->format('Y-m-d');
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $vendors = User::where('type', 1)->where('is_verify', '0')->whereNull('deleted_at')->get();
            return view('admin.setting.pending_clients', compact('vendors'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function kyc(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            if ($request->ajax()) {
                $query = User::where('users.type', 1)
                    ->latest()
                    ->leftJoin('vendor_details', 'users.id', '=', 'vendor_details.user_id')
                    ->select([
                        'users.*',
                        'vendor_details.pancard_verify',
                        'vendor_details.Aadhar_verify',
                        'vendor_details.gst_verify',
                        'vendor_details.bank_verify'
                    ])
                    ->whereNull('users.deleted_at');

                // Client filter from top dropdown
                if ($request->has('client_id') && !empty($request->client_id)) {
                    $query->where('users.id', $request->client_id);
                }

                // KYC Status filter from top dropdown
                if ($request->has('kyc_status') && !empty($request->kyc_status)) {
                    if ($request->kyc_status == 'pending') {
                        $query->where(function ($q) {
                            $q->where('vendor_details.pancard_verify', '0')
                                ->orWhere('vendor_details.Aadhar_verify', '0')
                                ->orWhere('vendor_details.gst_verify', '0')
                                ->orWhere('vendor_details.bank_verify', '0')
                                ->orWhereNull('vendor_details.pancard_verify')
                                ->orWhereNull('vendor_details.Aadhar_verify')
                                ->orWhereNull('vendor_details.gst_verify')
                                ->orWhereNull('vendor_details.bank_verify');
                        });
                    } elseif ($request->kyc_status == 'approved') {
                        $query->where('vendor_details.pancard_verify', '1')
                            ->where('vendor_details.Aadhar_verify', '1')
                            ->where('vendor_details.gst_verify', '1')
                            ->where('vendor_details.bank_verify', '1');
                    }
                }

                // Date range filter
                $dateField = $request->get('date_field', 'created_at');
                if ($request->has('from_date') && !empty($request->from_date)) {
                    $query->whereDate('users.'.$dateField, '>=', $request->from_date);
                }
                if ($request->has('to_date') && !empty($request->to_date)) {
                    $query->whereDate('users.'.$dateField, '<=', $request->to_date);
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where('users.name', 'like', "%{$search}%")
                            ->orWhere('users.mobile_no', 'like', "%{$search}%")
                            ->orWhere('users.email', 'like', "%{$search}%");
                        }
                            
                        $columns = $request->input('columns');
                        if (is_array($columns)) {
                            foreach ($columns as $column) {
                                $searchValue = $column['search']['value'] ?? null;
                                if ($searchValue && $searchValue !== '') {
                                    $colName = $column['name'] ?? null;
                                    switch ($colName) {
                                        case 'name':
                                            $query->where('users.name', 'like', "%{$searchValue}%");
                                            break;
                                        case 'email':
                                            $query->where('users.email', 'like', "%{$searchValue}%");
                                            break;
                                        case 'mobile_no':
                                            $query->where('users.mobile_no', 'like', "%{$searchValue}%");
                                            break;
                                    }
                                }
                            }
                        }
                    })
                    ->editColumn('created_at', function ($row) {
                        return $row->created_at ? $row->created_at->format('d-m-Y') : 'N/A';
                    })
                    ->addColumn('action', function($row){
                        return '<div class="action-buttons">
                            <a href="javascript:void(0)" class="btn-action btn-edit edit-kyc" data-id="'.$row->id.'" title="Edit KYC"><i class="bx bx-edit"></i></a>
                        </div>';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $vendors = User::where('type', 1)->whereNull('deleted_at')->get();
            return view('admin.setting.kyc', compact('vendors'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function getKycDetails($id)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            $vendor = User::with('vendorDetails')->where('id', $id)->where('type', 1)->first();

            if (!$vendor) {
                return response()->json(['success' => false, 'message' => 'Vendor not found']);
            }

            $details = $vendor->vendorDetails;

            return response()->json([
                'success' => true,
                'data' => [
                    'pancard_no' => $details->pancard_no ?? '',
                    'pancard_img' => $details->pancard_img ?? '',
                    'Aadhar_no' => $details->Aadhar_no ?? '',
                    'Aadhar_front_img' => $details->Aadhar_front_img ?? '',
                    'Aadhar_back_img' => $details->Aadhar_back_img ?? '',
                    'gst_no' => $details->gst_no ?? '',
                    'gst_img' => $details->gst_img ?? '',
                    'account_holder_name' => $details->account_holder_name ?? '',
                    'account_number' => $details->account_number ?? '',
                    'ifsc_code' => $details->ifsc_code ?? '',
                    'bank_name' => $details->bank_name ?? '',
                    'branch_name' => $details->branch_name ?? '',
                    'account_type' => $details->account_type ?? '',
                    'bank_verify' => $details->bank_verify ?? '0',
                    'pancard_verify' => $details->pancard_verify ?? '0',
                    'Aadhar_verify' => $details->Aadhar_verify ?? '0',
                    'gst_verify' => $details->gst_verify ?? '0',
                    'id_proof_images' => $details->id_proof_images ?? []
                ]
            ]);
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function updateKyc(Request $request, $id)
    {
        if (Auth::check() && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
            $request->validate([
                'account_holder_name' => 'nullable|string',
                'account_number' => 'nullable|string',
                'ifsc_code' => 'nullable|string',
                'bank_name' => 'nullable|string',
                'branch_name' => 'nullable|string',
                'account_type' => 'nullable|in:Savings,Current',
                'id_proof' => 'nullable|array|max:2',
                'id_proof.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
                'pancard_no' => 'nullable|string',
                'pancard_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'Aadhar_no' => 'nullable|string',
                'Aadhar_front_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'Aadhar_back_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'gst_no' => 'nullable|string',
                'gst_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            try {
                DB::beginTransaction();

                $vendor = User::where('id', $id)->where('type', 1)->first();
                if (!$vendor) {
                    return response()->json(['success' => false, 'message' => 'Vendor not found']);
                }

                $vendorDetail = $vendor->vendorDetails ?? new VendorDetail();
                $vendorDetail->user_id = $vendor->id;

                // Bank Details
                $vendorDetail->account_holder_name = $request->account_holder_name;
                $vendorDetail->account_number = $request->account_number;
                $vendorDetail->ifsc_code = $request->ifsc_code;
                $vendorDetail->bank_name = $request->bank_name;
                $vendorDetail->branch_name = $request->branch_name;
                $vendorDetail->account_type = $request->account_type;
                $vendorDetail->bank_verify = $request->bank_verify ?? '0';

                // Bank Passbook Images
                if ($request->hasFile('id_proof')) {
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

                // PAN Card
                $vendorDetail->pancard_no = $request->pancard_no;
                $vendorDetail->pancard_verify = $request->pancard_verify ?? '0';
                if ($request->hasFile('pancard_img')) {
                    if ($vendorDetail->pancard_img && file_exists(public_path($vendorDetail->pancard_img))) {
                        unlink(public_path($vendorDetail->pancard_img));
                    }
                    $image = $request->file('pancard_img');
                    $imageName = time() . '_pancard.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/id_proof'), $imageName);
                    $vendorDetail->pancard_img = 'vendor/id_proof/' . $imageName;
                }

                // Aadhaar Card
                $vendorDetail->Aadhar_no = $request->Aadhar_no;
                $vendorDetail->Aadhar_verify = $request->Aadhar_verify ?? '0';
                if ($request->hasFile('Aadhar_front_img')) {
                    if ($vendorDetail->Aadhar_front_img && file_exists(public_path($vendorDetail->Aadhar_front_img))) {
                        unlink(public_path($vendorDetail->Aadhar_front_img));
                    }
                    $image = $request->file('Aadhar_front_img');
                    $imageName = time() . '_adhar_front.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/id_proof'), $imageName);
                    $vendorDetail->Aadhar_front_img = 'vendor/id_proof/' . $imageName;
                }
                if ($request->hasFile('Aadhar_back_img')) {
                    if ($vendorDetail->Aadhar_back_img && file_exists(public_path($vendorDetail->Aadhar_back_img))) {
                        unlink(public_path($vendorDetail->Aadhar_back_img));
                    }
                    $image = $request->file('Aadhar_back_img');
                    $imageName = time() . '_adhar_back.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/id_proof'), $imageName);
                    $vendorDetail->Aadhar_back_img = 'vendor/id_proof/' . $imageName;
                }

                // GST
                $vendorDetail->gst_no = $request->gst_no;
                $vendorDetail->gst_verify = $request->gst_verify ?? '0';
                if ($request->hasFile('gst_img')) {
                    if ($vendorDetail->gst_img && file_exists(public_path($vendorDetail->gst_img))) {
                        unlink(public_path($vendorDetail->gst_img));
                    }
                    $image = $request->file('gst_img');
                    $imageName = time() . '_gst.' . $image->getClientOriginalExtension();
                    $image->move(public_path('vendor/id_proof'), $imageName);
                    $vendorDetail->gst_img = 'vendor/id_proof/' . $imageName;
                }

                $vendorDetail->save();
                DB::commit();

                return response()->json(['success' => true, 'message' => 'KYC updated successfully']);
            } catch(Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Failed to update KYC']);
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }



    // Vendor KYC Functions
    public function vendorKyc()
    {
        if (Auth::check() && Auth::user()->type == 1) {
            return view('admin.setting.vendor_kyc');
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function vendorKycDetails()
    {
        $userId = Auth::id();
        $vendorDetail = VendorDetail::where('user_id', $userId)->first();

        if ($vendorDetail) {
            return response()->json([
                'success' => true,
                'data' => [
                    'pancard_no' => $vendorDetail->pancard_no,
                    'pancard_img' => $vendorDetail->pancard_img,
                    'pancard_verify' => $vendorDetail->pancard_verify,
                    'Aadhar_no' => $vendorDetail->Aadhar_no,
                    'Aadhar_front_img' => $vendorDetail->Aadhar_front_img,
                    'Aadhar_back_img' => $vendorDetail->Aadhar_back_img,
                    'Aadhar_verify' => $vendorDetail->Aadhar_verify,
                    'gst_no' => $vendorDetail->gst_no,
                    'gst_img' => $vendorDetail->gst_img,
                    'gst_verify' => $vendorDetail->gst_verify,
                    'account_holder_name' => $vendorDetail->account_holder_name,
                    'account_number' => $vendorDetail->account_number,
                    'ifsc_code' => $vendorDetail->ifsc_code,
                    'bank_name' => $vendorDetail->bank_name,
                    'branch_name' => $vendorDetail->branch_name,
                    'account_type' => $vendorDetail->account_type,
                    'bank_verify' => $vendorDetail->bank_verify,
                    'id_proof_images' => $vendorDetail->id_proof_images ?? []
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No KYC data found']);
    }

    public function vendorKycUpdate(Request $request)
    {
        $userId = Auth::id();
        $vendorDetail = VendorDetail::where('user_id', $userId)->first();

        if (!$vendorDetail) {
            $vendorDetail = new VendorDetail();
            $vendorDetail->user_id = $userId;
        }

        // Update fields
        $vendorDetail->pancard_no = $request->pancard_no;
        $vendorDetail->Aadhar_no = $request->Aadhar_no;
        $vendorDetail->gst_no = $request->gst_no;
        $vendorDetail->account_holder_name = $request->account_holder_name;
        $vendorDetail->account_number = $request->account_number;
        $vendorDetail->ifsc_code = $request->ifsc_code;
        $vendorDetail->bank_name = $request->bank_name;
        $vendorDetail->branch_name = $request->branch_name;
        $vendorDetail->account_type = $request->account_type;

        // Handle file uploads
        if ($request->hasFile('pancard_img')) {
            $image = $request->file('pancard_img');
            $imageName = 'pancard_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('vendor/id_proof'), $imageName);
            $vendorDetail->pancard_img = 'vendor/id_proof/' . $imageName;
        }

        if ($request->hasFile('Aadhar_front_img')) {
            $image = $request->file('Aadhar_front_img');
            $imageName = 'aadhar_front_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('vendor/id_proof'), $imageName);
            $vendorDetail->Aadhar_front_img = 'vendor/id_proof/' . $imageName;
        }

        if ($request->hasFile('Aadhar_back_img')) {
            $image = $request->file('Aadhar_back_img');
            $imageName = 'aadhar_back_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('vendor/id_proof'), $imageName);
            $vendorDetail->Aadhar_back_img = 'vendor/id_proof/' . $imageName;
        }

        if ($request->hasFile('gst_img')) {
            $image = $request->file('gst_img');
            $imageName = 'gst_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('vendor/id_proof'), $imageName);
            $vendorDetail->gst_img = 'vendor/id_proof/' . $imageName;
        }

        if ($request->hasFile('id_proof')) {
            $idProofImages = [];
            foreach ($request->file('id_proof') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('vendor/id_proof'), $imageName);
                $idProofImages[] = 'vendor/id_proof/' . $imageName;
            }
            $vendorDetail->id_proof_images = $idProofImages;
        }

        $vendorDetail->save();

        return response()->json(['success' => true, 'message' => 'KYC details updated successfully']);
    }

    public function developerPortal()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->api_token) {
                $user->api_token = bin2hex(random_bytes(16));
                $user->save();
            }
            return view('admin.setting.developer_portal', compact('user'));
        }
        abort(403);
    }
}
