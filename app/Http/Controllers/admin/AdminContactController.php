<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\SmsService;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contact', compact('contacts'));
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();

        return redirect()
            ->route('admin.contact')
            ->with('success', 'Contact Message deleted successfully');
    }

    public function sms($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.sendMsg.send-msg', compact('contact'));
    }

    public function processSms(Request $request, SmsService $sms)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'mob'     => 'required|digits:10',
            'message' => 'required|string',
        ]);

        $contact = Contact::create([
            'name'    => $request->name,
            'mob'     => $request->mob,
            'message' => $request->message,
        ]);

        $smsText = "New Contact Enquiry\n"
                 . "Name: {$contact->name}\n"
                 . "Mob: {$contact->mob}\n"
                 . "Message: {$contact->message}";

        $sms->sendSms(
            '+91'.$request->mob,
            $smsText
        );

        // ✅ return added
        return redirect()
            ->route('admin.contact')
            ->with('success', 'Message sent successfully!');
    }
}
