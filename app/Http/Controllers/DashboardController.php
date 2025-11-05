<?php

namespace App\http\Controllers;

use illuminate\http\request;

class DashboardController extends Controller
{



public function index()
{
    return view('dashboard.index');
}




}