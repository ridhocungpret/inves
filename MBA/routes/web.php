<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersetujuanRekeningController;
use App\Http\Controllers\PengembalianModalController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\AktivitasSistemController;
use App\Http\Controllers\PengaturanWebsiteController;
use App\Http\Controllers\ProfileAdminController;

Route::get('/', function () {
    $projects = \App\Models\Project::all();
    return view('welcome', compact('projects'));
})->name('welcome');

// Guest Only Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth'); // Fallback for simple link

// Investor Role Routes
Route::middleware(['auth', 'role:investor'])->group(function () {
    Route::get('/dashboard', [InvestorController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengembalian-modal', [InvestorController::class, 'pengembalianModal'])->name('payouts'); // Route name standard is payouts but page lists ledgers/payouts

    Route::get('/bursa-proyek', [InvestorController::class, 'bursaProyek'])->name('bursa-proyek');
    Route::get('/bursa-proyek/{id}', [InvestorController::class, 'projectDetail'])->name('project-detail');
    Route::get('/bursa-proyek/{id}/tanam-modal', [InvestorController::class, 'tanamModal'])->name('tanam-modal');
    Route::get('/bursa-proyek/{id}/pembayaran', [InvestorController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/bursa-proyek/{id}/upload-receipt', [InvestorController::class, 'uploadReceipt'])->name('upload-receipt');

    Route::get('/portofolio', [InvestorController::class, 'portofolio'])->name('portofolio');
    Route::get('/buku-tabungan', [InvestorController::class, 'bukuTabungan'])->name('buku-tabungan');
    Route::get('/riwayat-investasi', [InvestorController::class, 'riwayatInvestasi'])->name('riwayat-investasi');
    
    Route::get('/rekening-saya', [InvestorController::class, 'rekeningSaya'])->name('rekening-saya');
    Route::post('/rekening-saya/add', [InvestorController::class, 'addBankAccount'])->name('bank-account.add');
    
    Route::get('/profil', [InvestorController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [InvestorController::class, 'updateProfil'])->name('profil.update');

    Route::get('/api/notifications', [InvestorController::class, 'getNotifications']);
    Route::post('/api/notifications/read', [InvestorController::class, 'readNotifications']);
});

// Admin Role Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard, Investor, Proyek, Verifikasi Pembayaran
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/project/add', [DashboardController::class, 'addProject'])->name('admin.project.add');
    Route::post('/admin/payment/verify/{id}', [DashboardController::class, 'verifyPayment'])->name('admin.payment.verify');
    Route::post('/admin/api/notifications/read/{id}', [DashboardController::class, 'readNotification']);
    Route::post('/admin/api/notifications/read-all', [DashboardController::class, 'readAllNotifications']);

    // Persetujuan Rekening
    Route::get('/admin/persetujuan-rekening', [PersetujuanRekeningController::class, 'index'])->name('admin.persetujuan-rekening');
    Route::post('/admin/bank/verify/{id}', [PersetujuanRekeningController::class, 'verifyBank'])->name('admin.bank.verify');

    // Pengembalian Modal
    Route::get('/admin/pengembalian-modal', [PengembalianModalController::class, 'index'])->name('admin.pengembalian-modal');
    Route::post('/admin/roi/distribute', [PengembalianModalController::class, 'distributeROI'])->name('admin.roi.distribute');
    Route::post('/admin/modal/refund', [PengembalianModalController::class, 'refundCapital'])->name('admin.modal.refund');
    Route::post('/admin/payout/process', [PengembalianModalController::class, 'processPayout'])->name('admin.payout.process');

    // Laporan Keuangan
    Route::get('/admin/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('admin.laporan-keuangan');

    // Aktivitas Sistem
    Route::get('/admin/aktivitas-sistem', [AktivitasSistemController::class, 'index'])->name('admin.aktivitas-sistem');

    // Pengaturan Website
    Route::get('/admin/pengaturan-website', [PengaturanWebsiteController::class, 'index'])->name('admin.pengaturan-website');
    Route::post('/admin/settings/update', [PengaturanWebsiteController::class, 'updateSettings'])->name('admin.settings.update');

    // Profil Admin
    Route::get('/admin/profile-admin', [ProfileAdminController::class, 'index'])->name('admin.profile-admin');
    Route::post('/admin/profil/update', [ProfileAdminController::class, 'updateProfil'])->name('admin.profil.update');
});
