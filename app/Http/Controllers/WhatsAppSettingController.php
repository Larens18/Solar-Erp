<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppSetting;
use Illuminate\Http\Request;

class WhatsAppSettingController extends Controller
{
    public function index()
    {
        $data = WhatsAppSetting::first();

        return view('whatsapp_setting.index', compact('data'));
    }

    public function update(Request $request)
    {
        // Check if a record with the provided email exists
        $contact = WhatsAppSetting::firstOrNew();
        $contact->api_key = $request->api_key;
        $contact->from_time = $request->from_time;
        $contact->to_time = $request->to_time;
        $contact->enable_api = $request->boolean('enable_api');
        $contact->updated_at = now(); // Update updated_at
        $contact->save();

        // Redirect back to the index page with a success message
        return redirect()->back()->with('update', 'WhatsApp Setting Updated Successfully.');
    }
}
