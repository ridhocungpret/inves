<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ledger;
use App\Models\Investment;
use App\Models\Notification;

class LaporanKeuanganController extends Controller
{
    public function index()
    {
        $activities = Ledger::with(['user', 'project'])->latest()->get();
        $pendingInvestments = Investment::with(['user', 'project', 'bankAccount'])->get();
        $notifications = Notification::whereNull('user_id')->latest()->get();

        return view('admin.laporan-keuangan', compact('activities', 'pendingInvestments', 'notifications'));
    }
}
