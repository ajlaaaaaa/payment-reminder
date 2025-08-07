<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Show the settings page
    public function index()
    {
        // Get the setting for user_id 1 (you can replace with Auth::id() if login is used)
        $setting = Setting::firstOrCreate(['user_id' => 1]);

        return view('settings', compact('setting'));
    }

    // Update the reminder_on setting
    public function update(Request $request)
    {
        $setting = Setting::firstOrCreate(['user_id' => 1]);

        $setting->update([
            'reminder_on' => $request->has('reminder_on') ? 1 : 0
        ]);

        return redirect()->back()->with('success', 'Reminder setting updated.');
    }
}
