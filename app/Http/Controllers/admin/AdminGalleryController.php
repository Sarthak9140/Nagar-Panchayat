<?php

namespace App\Http\Controllers\admin;

use App\Models\Gallery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminGalleryController extends Controller
{
    // LIST
   public function gallery()
    {
    $gallery = Gallery::orderBy('created_at','desc')->get();
    return view('admin.gallery.AdminGallery',compact('gallery'));
    }


    // CREATE PAGE
    public function galleryCreate()
    {
        return view('admin.gallery.admin-gallery-create');
    }

    // EDIT PAGE
    public function galleryEdit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('admin.gallery.admin-gallery-edit', compact('gallery'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gallery = new Gallery();
        $gallery->name = $request->name;
        $gallery->description = $request->description;

        if($request->hasFile('image')){
            $image = $request->file('image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/gallery'), $image_name);
            $gallery->image = $image_name;
        }

        $gallery->save();

        return redirect()->route('adminGallery')
            ->with('success','Gallery Added Successfully!');
    }

    // UPDATE
    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gallery = Gallery::findOrFail($id);
        $gallery->name = $request->name;
        $gallery->description = $request->description;

        if($request->hasFile('image')){

            // delete old image
            if($gallery->image && File::exists(public_path('upload/gallery/'.$gallery->image))){
                File::delete(public_path('upload/gallery/'.$gallery->image));
            }

            $image = $request->file('image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/gallery'), $image_name);

            $gallery->image = $image_name;
        }

        $gallery->save();

        return redirect()->route('adminGallery')
            ->with('success','Gallery Updated Successfully!');
    }

    // DELETE
    public function delete($id)
    {
        $gallery = Gallery::findOrFail($id);

        if($gallery->image && File::exists(public_path('upload/gallery/'.$gallery->image))){
            File::delete(public_path('upload/gallery/'.$gallery->image));
        }

        $gallery->delete();

        return redirect()->route('adminGallery')
            ->with('success','Gallery Deleted Successfully!');
    }
}
