<?php

namespace App\Http\Controllers;

use App\Models\officer;
use Illuminate\Http\Request;

class OfficerController extends Controller
{
    public function index()
    {
        $officers = officer::latest()->get();
        return view('layout.officer-page' , compact('officers'));
    }
}
