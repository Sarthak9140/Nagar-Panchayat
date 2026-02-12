<?php

namespace App\Http\Controllers;

use App\Models\complaint;
use Illuminate\Http\Request;


class ComplaintController extends Controller
{
    public function index()
    {
        return view('layout.complaint-page');
    }
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'mobile' => 'required|digits:10',
        'email' => 'nullable|email',
        'description' => 'required'
    ]);

    $complaint = new Complaint();

    $complaint->name = $request->name;
    $complaint->email = $request->email;
    $complaint->mobile = $request->mobile;
    $complaint->description = $request->description;

    $complaint->save();

    return redirect()->route('acc.complaint') ->with('success','Complaint Submitted Successfully');
}

}
