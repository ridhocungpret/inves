<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Project;
use App\Models\Investment;
use App\Models\Ledger;
use App\Models\Notification;
use App\Models\BankAccount;
use App\Models\ActivityLog;

class PengembalianModalController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->get();
        $pendingBanks = BankAccount::with('user')->get();
        $pendingInvestments = Investment::with(['user', 'project', 'bankAccount'])->get();
        
        $projects = Project::all()->map(function($p) {
            $p->returned_capital = Ledger::where('project_id', $p->id)->where('type', 'Pengembalian Modal')->sum('amount');
            return $p;
        });

        $notifications = Notification::whereNull('user_id')->latest()->get();

        return view('admin.pengembalian-modal', compact(
            'users', 'pendingBanks', 'pendingInvestments', 'projects', 'notifications'
        ));
    }

    public function distributeROI(Request $request)
    {
        $request->validate([
            'project_id' => 'required|numeric',
            'profit_amount' => 'required|numeric'
        ]);

        $project = Project::findOrFail($request->project_id);
        $activeInvestments = Investment::where('project_id', $project->id)->where('status', 'Aktif')->get();

        if ($activeInvestments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada investasi aktif untuk proyek ini.'
            ]);
        }

        foreach ($activeInvestments as $inv) {
            $shareRatio = $inv->amount / $project->target_funding;
            $payout = round($shareRatio * $request->profit_amount);

            $user = $inv->user;
            $user->balance += $payout;
            $user->save();

            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $payout,
                'description' => "Bagi Hasil (ROI) {$project->name}",
                'type' => 'ROI'
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Bagi Hasil Diterima',
                'message' => "Anda menerima bagi hasil keuntungan sebesar Rp" . number_format($payout, 0, ',', '.') . " dari proyek {$project->name}."
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Keuntungan ROI berhasil dibagikan secara proporsional kepada semua investor.'
        ]);
    }

    public function refundCapital(Request $request)
    {
        $request->validate([
            'project_id' => 'required|numeric',
            'refund_amount' => 'required|numeric'
        ]);

        $project = Project::findOrFail($request->project_id);
        $activeInvestments = Investment::where('project_id', $project->id)->where('status', 'Aktif')->get();

        if ($activeInvestments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada investasi aktif untuk proyek ini.'
            ]);
        }

        foreach ($activeInvestments as $inv) {
            $shareRatio = $inv->amount / $project->target_funding;
            $refundPayout = round($shareRatio * $request->refund_amount);

            $user = $inv->user;
            $user->balance += $refundPayout;
            $user->save();

            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $refundPayout,
                'description' => "Pengembalian Modal {$project->name}",
                'type' => 'Pengembalian Modal'
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pengembalian Modal Diterima',
                'message' => "Pengembalian modal investasi sebesar Rp" . number_format($refundPayout, 0, ',', '.') . " telah masuk ke rekening saldo Anda dari proyek {$project->name}."
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian modal proyek berhasil disalurkan secara proporsional kepada semua investor.'
        ]);
    }

    public function processPayout(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'profit_amount' => 'required|numeric|min:0',
            'refund_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $project = Project::findOrFail($request->project_id);
        $user = User::findOrFail($request->user_id);
        
        $profit = floatval($request->profit_amount);
        $refund = floatval($request->refund_amount);
        $notes = $request->notes ?? "Bagi Hasil / Pengembalian Modal Proyek {$project->name}";

        if ($profit <= 0 && $refund <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Nominal bagi hasil atau pengembalian modal harus lebih dari 0.'
            ]);
        }

        $investment = Investment::where('project_id', $project->id)
            ->where('user_id', $user->id)
            ->where('status', 'Aktif')
            ->first();

        if (!$investment) {
            return response()->json([
                'success' => false,
                'message' => 'Investor tidak memiliki investasi aktif di proyek ini.'
            ]);
        }

        $totalAdd = $profit + $refund;
        $user->balance += $totalAdd;
        $user->save();

        if ($profit > 0) {
            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $profit,
                'description' => "Bagi Hasil (ROI) {$project->name}: " . $notes,
                'type' => 'ROI'
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Bagi Hasil Diterima',
                'message' => "Anda menerima bagi hasil keuntungan sebesar Rp" . number_format($profit, 0, ',', '.') . " dari proyek {$project->name}."
            ]);
        }

        if ($refund > 0) {
            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $refund,
                'description' => "Pengembalian Modal {$project->name}: " . $notes,
                'type' => 'Pengembalian Modal'
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pengembalian Modal Diterima',
                'message' => "Pengembalian modal investasi sebesar Rp" . number_format($refund, 0, ',', '.') . " telah masuk ke rekening saldo Anda dari proyek {$project->name}."
            ]);
        }

        $totalReturnedCapital = Ledger::where('project_id', $project->id)
            ->where('type', 'Pengembalian Modal')
            ->sum('amount');

        if ($totalReturnedCapital >= $project->target_funding) {
            $project->status = 'Selesai';
            $project->save();
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Pengembalian Modal',
            'description' => "Admin memproses bagi hasil (Rp" . number_format($profit, 0, ',', '.') . ") and pengembalian modal (Rp" . number_format($refund, 0, ',', '.') . ") untuk investor {$user->name} pada proyek {$project->name}.",
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembagian keuntungan dan pengembalian modal berhasil diproses.'
        ]);
    }
}
