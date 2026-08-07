<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BankAccount;
use App\Models\Notification;
use App\Models\Investment;
use App\Models\ActivityLog;

class PersetujuanRekeningController extends Controller
{
    public function index()
    {
        $pendingBanks = BankAccount::with('user')->get();
        $notifications = Notification::whereNull('user_id')->latest()->get();
        $pendingInvestments = Investment::where('status', 'Menunggu Verifikasi')->get();
        
        return view('admin.persetujuan-rekening', compact('pendingBanks', 'notifications', 'pendingInvestments'));
    }

    public function verifyBank(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:Setujui,Tolak',
            'reason' => 'nullable|string'
        ]);

        $account = BankAccount::findOrFail($id);

        if ($request->action === 'Setujui') {
            $account->status = 'Aktif';
            $account->rejection_reason = null;
        } else {
            $account->status = 'Ditolak';
            $account->rejection_reason = $request->reason;
        }
        $account->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Persetujuan Rekening',
            'description' => "Admin " . ($request->action === 'Setujui' ? "menyetujui" : "menolak") . " rekening {$account->bank_name} - {$account->account_number} milik investor {$account->user->name}." . ($request->action === 'Tolak' ? " Alasan: " . $request->reason : ""),
            'ip_address' => $request->ip()
        ]);

        // Notify Investor
        Notification::create([
            'user_id' => $account->user_id,
            'title' => $request->action === 'Setujui' ? 'Rekening Disetujui' : 'Rekening Ditolak',
            'message' => $request->action === 'Setujui' 
                ? "Rekening {$account->bank_name} - {$account->account_number} Anda telah disetujui oleh admin."
                : "Pengajuan rekening {$account->bank_name} Anda ditolak. Alasan: " . ($request->reason ?? '-')
        ]);

        return response()->json([
            'success' => true,
            'message' => "Rekening berhasil di-{$request->action}."
        ]);
    }
}
