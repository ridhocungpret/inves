<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\Notification;
use App\Models\ActivityLog;

class PengaturanWebsiteController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        $notifications = Notification::whereNull('user_id')->latest()->get();

        return view('admin.pengaturan-website', compact('settings', 'notifications'));
    }

    public function updateSettings(Request $request)
    {
        $settingsData = $request->only([
            'site_name', 'site_email', 'site_whatsapp', 'site_address', 'site_footer', 'maintenance_mode'
        ]);

        foreach ($settingsData as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        if ($request->hasFile('site_logo')) {
            $logoPath = $request->file('site_logo')->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => '/storage/' . $logoPath]);
        }

        $socials = [
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
        ];
        Setting::updateOrCreate(['key' => 'site_socials'], ['value' => json_encode($socials)]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Pengaturan Website',
            'description' => 'Admin memperbarui konfigurasi pengaturan website.',
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan website berhasil disimpan.'
        ]);
    }
}
