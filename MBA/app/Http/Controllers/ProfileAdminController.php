<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Notification;
use App\Models\ActivityLog;

class ProfileAdminController extends Controller
{
    public function index()
    {
        $notifications = Notification::whereNull('user_id')->latest()->get();

        return view('admin.profile-admin', compact('notifications'));
    }

    public function updateProfil(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
            'username' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|max:2048'
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->username = $request->username;
        $admin->phone_number = $request->phone_number;
        $admin->address = $request->address;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profiles', 'public');
            $admin->photo = '/storage/' . $path;
        }

        $admin->save();

        ActivityLog::create([
            'user_id' => $admin->id,
            'activity' => 'Edit Profil',
            'description' => 'Admin memperbarui informasi profilnya.',
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil admin berhasil diperbarui.',
            'user' => $admin
        ]);
    }
}
