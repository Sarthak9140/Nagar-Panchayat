<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Tender;
use App\Models\Service;
use App\Models\SliderImage;
use App\Models\complaint;
use App\Models\Contact;
use App\Models\officer;

class AdminDashboardController extends Controller
{
    public function adminDashboard()
    {
        $officerCount = officer::count();
        $contactCount = Contact::count();
        $galleryCount = Gallery::count();
        $tenderCount = Tender::count();
        $serviceCount = Service::count();
         $sliderCount  = SliderImage::count();
        $complaintCount = complaint::count();
        return view('admin.AdminDashboard', compact('galleryCount' , 'tenderCount' , 'serviceCount' , 'sliderCount' , 'complaintCount' , 'contactCount' , 'officerCount'));
    }
}
