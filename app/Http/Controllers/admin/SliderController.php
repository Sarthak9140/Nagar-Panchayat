<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SliderImage;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    /**
     * Show slider images list (table)
     */
    public function index()
    {
        $sliders = SliderImage::latest()->get();

        return view('admin.slider.img-slider', compact('sliders'));
    }

    /**
     * Show upload form
     */
    public function create()
    {
        return view('admin.slider.img-slider-create');
    }

    /**
     * Store uploaded image
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/slider'), $imageName);

        SliderImage::create([
            'image' => 'uploads/slider/' . $imageName,
        ]);

        return redirect()
            ->route('admin.slider.index')
            ->with('success', 'Image uploaded successfully');
    }

    /**
     * Delete slider image
     */
    public function destroy($id)
    {
        $slider = SliderImage::findOrFail($id);

        if (File::exists(public_path($slider->image))) {
            File::delete(public_path($slider->image));
        }

        $slider->delete();

        return back()->with('success', 'Image deleted successfully');
    }
}
