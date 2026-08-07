<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BankAccount;
use App\Models\Investment;
use App\Models\Ledger;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Add additional seeders or seed directly here
        
        // 1. Create a pending bank account for investor (Hendry Lesmana - user_id = 2)
        BankAccount::updateOrCreate([
            'id' => 1
        ], [
            'user_id' => 2,
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1370012345678',
            'account_holder' => 'Hendry Lesmana',
            'status' => 'Menunggu Verifikasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Create an active bank account for investor
        BankAccount::updateOrCreate([
            'id' => 2
        ], [
            'user_id' => 2,
            'bank_name' => 'Bank Central Asia (BCA)',
            'account_number' => '8010456789',
            'account_holder' => 'Hendry Lesmana',
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create a pending investment
        Investment::updateOrCreate([
            'id' => 1
        ], [
            'user_id' => 2,
            'project_id' => 1,
            'bank_account_id' => 2,
            'amount' => 10000000,
            'proof_file' => 'proofs/seeding_proof_1.jpg',
            'status' => 'Menunggu Verifikasi',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        // 4. Create an active investment
        Investment::updateOrCreate([
            'id' => 2
        ], [
            'user_id' => 2,
            'project_id' => 2,
            'bank_account_id' => 2,
            'amount' => 25000000,
            'proof_file' => 'proofs/seeding_proof_2.jpg',
            'status' => 'Aktif',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(5),
        ]);

        // 5. Seed some initial ledgers
        Ledger::create([
            'user_id' => 2,
            'project_id' => 2,
            'amount' => -25000000,
            'description' => 'Penyertaan Modal Baru PT Perikanan Tuna Modern Ambon',
            'type' => 'Investasi Masuk',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(5),
        ]);

        Ledger::create([
            'user_id' => 2,
            'project_id' => 2,
            'amount' => 500000,
            'description' => 'Bagi Hasil (ROI) PT Perikanan Tuna Modern Ambon - Pembagian Periode Pertama',
            'type' => 'ROI',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        // 6. Create notifications
        Notification::create([
            'user_id' => null,
            'title' => 'Investor Baru Terdaftar',
            'message' => 'Investor baru dengan nama Hendry Lesmana (investor@mba.com) telah terdaftar di platform.',
            'is_read' => false,
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

        Notification::create([
            'user_id' => null,
            'title' => 'Pengajuan Rekening Baru',
            'message' => 'Investor Hendry Lesmana mengajukan verifikasi rekening Bank Mandiri - 1370012345678.',
            'is_read' => false,
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        Notification::create([
            'user_id' => null,
            'title' => 'Bukti Transfer Baru',
            'message' => 'Investor Hendry Lesmana mengunggah bukti transfer sebesar Rp10.000.000 untuk proyek PT Perkebunan Kelapa Sawit Riau.',
            'is_read' => false,
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);
    }
}
