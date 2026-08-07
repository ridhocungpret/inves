<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Project;
use App\Models\BankAccount;
use App\Models\Investment;
use App\Models\Ledger;
use App\Models\Notification;
use App\Models\User;

class InvestorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $balance = $user->balance;
        $activeInvestments = $user->investments()->where('status', 'Aktif')->count();
        $totalInvested = $user->investments()->where('status', 'Aktif')->sum('amount');
        $totalROI = $user->ledgers()->where('type', 'ROI')->sum('amount');
        
        $activeProjects = Project::latest()->take(3)->get();
        $recentActivities = $user->ledgers()->latest()->take(6)->get();
        $notifications = $user->notifications()->latest()->take(5)->get();

        return view('dashboard', compact(
            'user', 'balance', 'activeInvestments', 'totalInvested', 'totalROI', 
            'activeProjects', 'recentActivities', 'notifications'
        ));
    }

    public function bursaProyek()
    {
        $projects = Project::all();
        return view('bursa-proyek', compact('projects'));
    }

    public function projectDetail($id)
    {
        $project = Project::findOrFail($id);
        return view('project-detail', compact('project', 'id'));
    }

    public function tanamModal($id)
    {
        $project = Project::findOrFail($id);
        $nominal = request()->query('nominal', 10000000);
        return view('tanam-modal', compact('project', 'id', 'nominal'));
    }

    public function pembayaran($id)
    {
        $project = Project::findOrFail($id);
        $nominal = request()->query('nominal', 10000000);
        $bankAccounts = Auth::user()->bankAccounts()->where('status', 'Aktif')->get();
        return view('pembayaran', compact('project', 'id', 'nominal', 'bankAccounts'));
    }

    public function uploadReceipt(Request $request, $id)
    {
        $request->validate([
            'proof_file' => 'required|file|mimes:jpg,png,pdf|max:5120',
            'nominal' => 'required|numeric',
            'bank_account_id' => 'required|numeric'
        ]);

        $project = Project::findOrFail($id);
        $user = Auth::user();

        // Save proof file
        $fileName = time() . '_' . $request->file('proof_file')->getClientOriginalName();
        $filePath = $request->file('proof_file')->storeAs('proofs', $fileName, 'public');

        // Save investment record
        $investment = Investment::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'bank_account_id' => $request->bank_account_id,
            'amount' => $request->nominal,
            'proof_file' => '/storage/' . $filePath,
            'status' => 'Menunggu Verifikasi'
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Investasi Baru',
            'description' => "Investor {$user->name} membuat penyertaan modal sebesar Rp" . number_format($request->nominal, 0, ',', '.') . " untuk proyek {$project->name}.",
            'ip_address' => $request->ip()
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Upload Bukti',
            'description' => "Investor {$user->name} mengunggah bukti transfer untuk investasi proyek {$project->name}.",
            'ip_address' => $request->ip()
        ]);

        // Notify Admin (user_id = null)
        Notification::create([
            'user_id' => null,
            'title' => 'Bukti Transfer Baru',
            'message' => "Investor {$user->name} mengunggah bukti transfer sebesar Rp10.000.000 untuk proyek {$project->name}."
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bukti transfer berhasil dikirim. Menunggu verifikasi admin.',
            'investment' => $investment
        ]);
    }

    public function portofolio()
    {
        $investments = Auth::user()->investments()->where('status', 'Aktif')->with('project')->get();
        return view('portofolio', compact('investments'));
    }

    public function pengembalianModal()
    {
        $user = Auth::user();
        $investments = $user->investments()->with('project')->get();
        
        $payouts = [];
        foreach ($investments as $inv) {
            $project = $inv->project;
            if (!$project) continue;
            
            // Calculate profits (ROI) received from ledger
            $profit = $user->ledgers()
                ->where('project_id', $project->id)
                ->where('type', 'ROI')
                ->sum('amount');
                
            // Calculate returned capital received from ledger
            $returnedCapital = $user->ledgers()
                ->where('project_id', $project->id)
                ->where('type', 'Pengembalian Modal')
                ->sum('amount');
                
            // Total returned so far (profit + returned capital)
            $totalReturned = $profit + $returnedCapital;
            
            // Remaining capital to be returned
            $remainingCapital = max(0, $inv->amount - $returnedCapital);
            
            // Progress percentage (based on returned capital vs initial investment)
            $progressPct = $inv->amount > 0 ? min(100, round(($returnedCapital / $inv->amount) * 100)) : 0;
            
            // Calculate due date (updated_at of investment + duration_months)
            $dueDate = $inv->updated_at ? $inv->updated_at->addMonths($project->duration_months)->format('d F Y') : '-';
            
            $payouts[] = [
                'id' => $inv->id,
                'logo' => $project->logo ?? 'MBA',
                'title' => $project->name,
                'company' => $project->name,
                'initial' => $inv->amount,
                'roi' => $project->roi,
                'profit' => $profit,
                'tenor' => $project->duration_months . ' Bulan',
                'returned' => $totalReturned,
                'returned_capital' => $returnedCapital,
                'sisa' => $remainingCapital,
                'progress' => $progressPct . '%',
                'status' => $inv->status,
                'due_date' => $dueDate,
            ];
        }
        
        return view('pengembalian-modal', compact('payouts'));
    }

    public function bukuTabungan()
    {
        $ledgers = Auth::user()->ledgers()->latest()->get();
        $balance = Auth::user()->balance;
        return view('buku-tabungan', compact('ledgers', 'balance'));
    }

    public function riwayatInvestasi()
    {
        $investments = Auth::user()->investments()->with('project')->latest()->get();
        return view('riwayat-investasi', compact('investments'));
    }

    public function rekeningSaya()
    {
        $bankAccounts = Auth::user()->bankAccounts()->latest()->get();
        return view('rekening-saya', compact('bankAccounts'));
    }

    public function addBankAccount(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_holder' => 'required|string'
        ]);

        $user = Auth::user();

        $account = BankAccount::create([
            'user_id' => $user->id,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
            'status' => 'Menunggu Verifikasi'
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Pengajuan Rekening Baru',
            'description' => "Investor {$user->name} mengajukan verifikasi rekening {$request->bank_name} - {$request->account_number}.",
            'ip_address' => $request->ip()
        ]);

        // Notify Admin
        Notification::create([
            'user_id' => null,
            'title' => 'Pengajuan Rekening Baru',
            'message' => "Investor {$user->name} mengajukan verifikasi rekening {$request->bank_name} - {$request->account_number}."
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekening berhasil diajukan. Status: MENUNGGU VERIFIKASI ADMIN.'
        ]);
    }

    public function profil()
    {
        $user = Auth::user();
        return view('profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|max:2048'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('photo')) {
            $fileName = 'profile_' . $user->id . '_' . time() . '.' . $request->file('photo')->getClientOriginalExtension();
            $path = $request->file('photo')->storeAs('profiles', $fileName, 'public');
            $user->photo = '/storage/' . $path;
        }

        $user->save();

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Edit Profil',
            'description' => "Investor {$user->name} memperbarui data profilnya.",
            'ip_address' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil Anda berhasil diperbarui.',
            'user' => $user
        ]);
    }

    public function getNotifications()
    {
        $notifications = Auth::user()->notifications()->where('is_read', false)->latest()->get();
        return response()->json($notifications);
    }

    public function readNotifications()
    {
        Auth::user()->notifications()->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
