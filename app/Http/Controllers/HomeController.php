<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
  public function index()
  {
    if (Auth::check() && Auth::user()->hasRole('Admin')) {
      return view('admin.dashboard');
    }
    abort(403, 'You are not allowed to access this page.'); 
  }
}
