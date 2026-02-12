<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tender;
use App\Models\Gallery;
use App\Models\officer;
use App\Models\SliderImage;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $officers = officer::latest()->get();
         $sliders = SliderImage::latest()->get();
        $galleries = Gallery::latest()->take(9)->get();
        $tenders = Tender::latest()->take(9)->get();
        $services = Service::latest()->take(9)->get();
        return view('dashboard' , compact('tenders' , 'galleries' , 'services'  , 'sliders' , 'officers'));
    }
}
