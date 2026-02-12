<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\officer;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class AdminOfficerController extends Controller
{
    public function index()
    {
        $officers = officer::orderBy("created_at",direction: "desc")->get();
        return view('admin.officer.admin-officer' , [
            'officer'=> $officers
        ]);
    }
    public function create()
    {
        return view('admin.officer.admin-officer-create');
    }
     public function edit($id)
    {
        $officers = officer::findOrFail($id);
        return view('admin.officer.admin-officer-edit' , [
            'officer'=> $officers,
        ]);
    }
   public function store(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'title'  => 'required|string|max:255',
        'mobile' => 'nullable|digits_between:10,12',
        'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $officers = new officer();
    $officers->name   = $request->name;
    $officers->title  = $request->title;
    $officers->mobile = $request->mobile;

    // image upload
    if($request->hasFile('image')){
        $image = $request->file('image');
        $image_name = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('upload/officers'), $image_name);
        $officers->image = $image_name;
    }

    $officers->save();

    return redirect()
        ->route('admin.officer')
        ->with('success','Officer created successfully');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'title'  => 'required|string|max:255',
        'mobile' => 'nullable|digits_between:10,12',
        'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $officers = officer::findOrFail($id);

    $officers->name   = $request->name;
    $officers->title  = $request->title;
    $officers->mobile = $request->mobile;

    if($request->hasFile('image')){
        $image = $request->file('image');
        $image_name = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('upload/officers'), $image_name);
        $officers->image = $image_name;
    }

    $officers->save();

    return redirect()
        ->route('admin.officer')
        ->with('success','Officer updated successfully');
}
    
    public function delete($id)
{
    $officers = officer::findOrFail($id);

    if($officers->image){
        File::delete(public_path('upload/officers/'.$officers->image));
    }

    $officers->delete();

    return redirect()
        ->route('admin.officer')
        ->with('success','Deleted successfully');
}

}

