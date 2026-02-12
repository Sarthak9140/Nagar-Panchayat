<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tender;

class TendorController extends Controller
{
    public function tender(){
        $tenders = Tender::latest()->get();

        return view('layout.tender-page', compact('tenders'));
    }
}
