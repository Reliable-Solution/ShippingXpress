<?php

namespace App\Http\Controllers\Demo\form_elements;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BasicInput extends Controller
{
  public function index()
  {
    return view('content.form-elements.forms-basic-inputs');
  }
}
