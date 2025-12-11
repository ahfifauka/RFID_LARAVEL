<?php

namespace App\Http\Controllers;

use App\Models\SmartHome;
use Illuminate\Http\Request;

class SmartHomeController extends Controller
{
    public function index()
    {
        $data = SmartHome::all();
        return view('smart-home', compact('data'));
    }
}
