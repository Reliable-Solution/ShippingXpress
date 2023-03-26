<?php

namespace App\Http\Controllers\Demo\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MiscUnderMaintenance extends Controller
{
  public function index()
  {
    return view('content.pages.pages-misc-under-maintenance');
  }
}
