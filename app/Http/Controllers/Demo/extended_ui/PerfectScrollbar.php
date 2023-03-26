<?php

namespace App\Http\Controllers\Demo\extended_ui;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerfectScrollbar extends Controller
{
  public function index()
  {
    return view('content.extended-ui.extended-ui-perfect-scrollbar');
  }
}
