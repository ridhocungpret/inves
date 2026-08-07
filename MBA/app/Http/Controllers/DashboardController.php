<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Project;
use App\Models\BankAccount;
use App\Models\Investment;
use App\Models\Ledger;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index(Request $request)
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

            // Deduct from investor wallet balance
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

        ActivityLog::create([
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
}
