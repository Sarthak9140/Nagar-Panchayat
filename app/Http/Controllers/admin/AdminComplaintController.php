<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;

class AdminComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::latest()->get();
        return view('admin.complaint-box', compact('complaints'));
    }

    public function markDone($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->status = 'done';
        $complaint->save();

        return back()->with('success', 'Complaint marked as done');
    }

    public function destroy($id)
    {
        Complaint::findOrFail($id)->delete();
        return back()->with('success', 'Complaint deleted');
    }
}
