<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function services(){
         $services = Service::latest()->get();

        return view('layout.service-page', compact('services'));
    }
}
