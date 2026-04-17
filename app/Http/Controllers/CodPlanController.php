<?php

namespace App\Http\Controllers;

use App\Models\CodPlan;
use Illuminate\Support\Facades\Auth;

class CodPlanController extends Controller
{
    public function index()
    {
        $codPlans = CodPlan::all();

        $user = Auth::user();
        return view('admin.codplan.index', compact('codPlans', 'user'));
    }

    public function activate($planId)
    {
        $user = \App\Models\User::find(Auth::id());
        $plan = CodPlan::find($planId);
        
        if (!$plan) {
            return response()->json(['success' => false, 'message' => 'Plan not found'], 404);
        }
        
        $user->plan_id = $planId;
        $user->save();
        $plan->update(['terms_condition' => 1]);
        
        return response()->json(['success' => true, 'message' => 'Plan activated successfully']);
    }

    public function cod_settings()
    {
        $codPlans = CodPlan::all();
        $user = Auth::user();
        return view('admin.cod_settings.index', compact('codPlans', 'user'));
    }
}
