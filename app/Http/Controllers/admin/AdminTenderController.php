<?php

namespace App\Http\Controllers\admin;

use App\Models\Tender;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminTenderController extends Controller
{
    public function tender()
    {
        $tender = Tender::latest()->get();
        return view('admin.tender.AdminTender', compact('tender'));
    }

    public function index()
    {
        return view("admin.tender.admin-tender-create");
    }

    public function edit($id)
    {
        $tender = Tender::findOrFail($id);
        return view('admin.tender.admin-tender-edit', compact('tender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'ref_no' => 'required',
            'description' => 'required',
            'tender_file' => 'required|mimes:pdf|max:5120', 
        ]);

        $tender = new Tender();
        $tender->name = $request->name;
        $tender->ref_no = $request->ref_no;  
        $tender->description = $request->description;

        if ($request->hasFile('tender_file')) {
            $file = $request->file('tender_file');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/tender'), $fileName);
            $tender->tender_file = $fileName;
        }

        $tender->save();

        return redirect()->route('adminTender')
            ->with('success', 'Tender PDF uploaded successfully!');
    }

    // UPDATE PDF
    public function update($id, Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'ref_no'=> 'required',
            'description' => 'required',
            'tender_file' => 'nullable|mimes:pdf|max:5120',
        ]);

        $tender = Tender::findOrFail($id);
        $tender->name = $request->name;
        $tender->ref_no = $request->ref_no;
        $tender->description = $request->description;

        if ($request->hasFile('tender_file')) {

            // old pdf delete
            if ($tender->tender_file && File::exists(public_path('upload/tender/'.$tender->tender_file))) {
                File::delete(public_path('upload/tender/'.$tender->tender_file));
            }

            $file = $request->file('tender_file');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/tender'), $fileName);
            $tender->tender_file = $fileName;
        }

        $tender->save();

        return redirect()->route('adminTender')
            ->with('success', 'Tender Updated Successfully!');
    }
    public function delete($id)
    {
        $tender = Tender::findOrFail($id);

        if ($tender->tender_file && File::exists(public_path('upload/tender/'.$tender->tender_file))) {
            File::delete(public_path('upload/tender/'.$tender->tender_file));
        }

        $tender->delete();

        return redirect()->route('adminTender')
            ->with('success', 'Tender Deleted Successfully!');
    }
}
