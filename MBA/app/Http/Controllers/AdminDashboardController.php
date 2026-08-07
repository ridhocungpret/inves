<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Project;
use App\Models\BankAccount;
use App\Models\Investment;
use App\Models\Ledger;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Models\Notification;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->get();
        $pendingBanks = BankAccount::with('user')->get();
        
        $pendingInvestments = Investment::with(['user', 'project', 'bankAccount'])->get()->map(function($inv) {
            if ($inv->proof_file) {
                $relativePath = ltrim(str_replace('/storage/', '', $inv->proof_file), '/');
                if (Storage::disk('public')->exists($relativePath)) {
                    $inv->proof_file_url = Storage::url($relativePath);
                } else {
                    $inv->proof_file_url = null;
                }
            } else {
                $inv->proof_file_url = null;
            }
            return $inv;
        });

        $projects = Project::all()->map(function($p) {
            $p->returned_capital = Ledger::where('project_id', $p->id)->where('type', 'Pengembalian Modal')->sum('amount');
            return $p;
        });

        $activities = Ledger::with(['user', 'project'])->latest()->take(20)->get();
        $notifications = Notification::whereNull('user_id')->latest()->get();
        $settings = Setting::pluck('value', 'key')->all();
        $systemLogs = ActivityLog::with('user')->latest()->get();

        // Calculate Stats
        $totalInvestors = User::where('role', 'investor')->count();
        $activeInvestors = User::where('role', 'investor')->whereHas('investments', function($q) {
            $q->where('status', 'Aktif');
        })->count();
        $activeProjectsCount = Project::where('status', 'Sedang Berjalan')->count();
        $totalFundsIn = Investment::where('status', 'Aktif')->sum('amount');
        $platformProfit = Ledger::where('type', 'ROI')->sum('amount') * 0.1; // Example 10% platform share

        return view('admin.dashboard', compact(
            'users', 'pendingBanks', 'pendingInvestments', 'projects', 'activities', 
            'notifications', 'totalInvestors', 'activeInvestors', 'activeProjectsCount', 
            'totalFundsIn', 'platformProfit', 'settings', 'systemLogs'
        ));
    }

    public function addProject(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'target_funding' => 'required|numeric',
            'roi' => 'required|numeric',
            'duration_months' => 'required|numeric',
            'risk_level' => 'required|string',
            'thumbnail' => 'required|image|max:2048',
            'cover' => 'required|image|max:3072',
            'logo' => 'nullable|string',
            'gallery.*' => 'image|max:2048'
        ]);

        // Upload Thumbnail
        $thumbPath = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        
        // Upload Cover
        $coverPath = $request->file('cover')->store('projects/covers', 'public');

        // Handle Gallery
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $galleryPaths[] = '/storage/' . $image->store('projects/gallery', 'public');
            }
        }

        $project = Project::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'target_funding' => $request->target_funding,
            'gathered_funding' => 0,
            'roi' => $request->roi,
            'duration_months' => $request->duration_months,
            'risk_level' => $request->risk_level,
            'status' => 'Penggalangan',
            'thumbnail' => '/storage/' . $thumbPath,
            'cover' => '/storage/' . $coverPath,
            'logo' => $request->logo ?? 'KS',
            'gallery' => $galleryPaths
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proyek baru berhasil dipublikasikan.',
            'project' => $project
        ]);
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

        \App\Models\ActivityLog::create([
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

    public function verifyPayment(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:Setujui,Tolak',
            'reason' => 'required_if:action,Tolak|nullable|string|min:10'
        ], [
            'reason.required_if' => 'Alasan penolakan wajib diisi.',
            'reason.min' => 'Alasan penolakan minimal 10 karakter.'
        ]);

        $investment = Investment::with(['user', 'project'])->findOrFail($id);

        if ($request->action === 'Setujui') {
            $investment->status = 'Aktif';
            
            // Increment project gathered funding
            $project = $investment->project;
            $project->gathered_funding += $investment->amount;
            
            // Check if project funding goal reached
            if ($project->gathered_funding >= $project->target_funding) {
                $project->status = 'Sedang Berjalan';
            }
            $project->save();

            // Deduct from investor wallet balance (since we seeded investor balance, they pay it)
            $user = $investment->user;
            $user->balance -= $investment->amount;
            $user->save();

            // Record Ledger entry for Investor (negative for modal allocation)
            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => -$investment->amount,
                'description' => "Penyertaan Modal Baru {$project->name}",
                'type' => 'Investasi Masuk'
            ]);

            // Notify Investor
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Investasi Aktif',
                'message' => "Pembayaran Anda sebesar Rp" . number_format($investment->amount, 0, ',', '.') . " untuk proyek {$project->name} telah disetujui. Investasi Anda kini aktif."
            ]);
        } else {
            $investment->status = 'Ditolak';
            $investment->rejection_reason = $request->reason;

            // Notify Investor
            Notification::create([
                'user_id' => $investment->user_id,
                'title' => 'Pembayaran Ditolak',
                'message' => "Bukti transfer Anda untuk proyek {$investment->project->name} ditolak. Alasan: " . $request->reason
            ]);
        }
        $investment->save();

        \App\Models\ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => $request->action === 'Setujui' ? 'Persetujuan Pembayaran' : 'Penolakan Pembayaran',
            'description' => "Admin " . ($request->action === 'Setujui' ? "menyetujui" : "menolak") . " pembayaran sebesar Rp" . number_format($investment->amount, 0, ',', '.') . " dari investor {$investment->user->name} untuk proyek {$investment->project->name}." . ($request->action === 'Tolak' ? " Alasan: " . $request->reason : ""),
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Aksi pembayaran {$request->action} berhasil diproses."
        ]);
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
            // Share ratio based on target funding
            $shareRatio = $inv->amount / $project->target_funding;
            $payout = round($shareRatio * $request->profit_amount);

            // Update user balance
            $user = $inv->user;
            $user->balance += $payout;
            $user->save();

            // Add Ledger
            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $payout,
                'description' => "Bagi Hasil (ROI) {$project->name}",
                'type' => 'ROI'
            ]);

            // Notify Investor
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

            // Update user balance
            $user = $inv->user;
            $user->balance += $refundPayout;
            $user->save();

            // Add Ledger
            Ledger::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $refundPayout,
                'description' => "Pengembalian Modal {$project->name}",
                'type' => 'Pengembalian Modal'
            ]);

            // Notify Investor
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

        // Find active investment for this user on this project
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

        // Add to user balance
        $totalAdd = $profit + $refund;
        $user->balance += $totalAdd;
        $user->save();

        // Save to ledgers & Send notification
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

        // Check if project is completed (if all capital returned matches or exceeds target funding)
        $totalReturnedCapital = Ledger::where('project_id', $project->id)
            ->where('type', 'Pengembalian Modal')
            ->sum('amount');

        if ($totalReturnedCapital >= $project->target_funding) {
            $project->status = 'Selesai';
            $project->save();
        }

        // Log Activity
        \App\Models\ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Pengembalian Modal',
            'description' => "Admin memproses bagi hasil (Rp" . number_format($profit, 0, ',', '.') . ") dan pengembalian modal (Rp" . number_format($refund, 0, ',', '.') . ") untuk investor {$user->name} pada proyek {$project->name}.",
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembagian keuntungan dan pengembalian modal berhasil diproses.'
        ]);
    }

    public function readNotification($id)
    {
        $notif = Notification::whereNull('user_id')->findOrFail($id);
        $notif->is_read = true;
        $notif->save();

        return response()->json(['success' => true]);
    }

    public function readAllNotifications()
    {
        Notification::whereNull('user_id')->update(['is_read' => true]);
        return response()->json(['success' => true]);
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

        // Log Activity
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

        // Log Activity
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
