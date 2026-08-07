<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\Notification;

class AktivitasSistemController extends Controller
{
    public function index()
    {
        $systemLogs = ActivityLog::with('user')->latest()->get();
        $notifications = Notification::whereNull('user_id')->latest()->get();

        return view('admin.aktivitas-sistem', compact('systemLogs', 'notifications'));
    }
}
