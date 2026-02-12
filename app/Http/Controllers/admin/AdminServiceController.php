<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class AdminServiceController extends Controller
{
    public function service()
    {
        $service = Service::latest()->get();
        return view('admin.service.AdminService', compact('service'));
    }

    public function index()
    {
        return view('admin.service.admin-service-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url'  => 'required|url'
        ]);

        Service::create([
            'name' => $request->name,
            'url'  => $request->url
        ]);

        return redirect()->route('adminService')
            ->with('success','Service created successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.service.admin-service-edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url'  => 'required|url'
        ]);

        $service = Service::findOrFail($id);
        $service->update([
            'name' => $request->name,
            'url'  => $request->url
        ]);

        return redirect()->route('adminService')
            ->with('success','Service updated successfully');
    }

    public function delete($id)
    {
        Service::findOrFail($id)->delete();

        return redirect()->route('adminService')
            ->with('success','Deleted successfully');
    }
}
