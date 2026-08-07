<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modify users table: add photo, username, phone_number, address, and balance
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo')->nullable();
            $table->string('username')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();
            $table->bigInteger('balance')->default(100000000); // Give default balance for testing
        });

        // 2. Create projects table
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->text('description');
            $table->bigInteger('target_funding');
            $table->bigInteger('gathered_funding')->default(0);
            $table->double('roi');
            $table->integer('duration_months');
            $table->string('risk_level');
            $table->string('status')->default('Penggalangan'); // Penggalangan, Sedang Berjalan, Selesai
            $table->string('thumbnail')->nullable();
            $table->string('cover')->nullable();
            $table->string('logo')->nullable();
            $table->text('gallery')->nullable(); // JSON or comma-separated image paths
            $table->timestamps();
        });

        // Seed initial projects
        DB::table('projects')->insert([
            [
                'id' => 1,
                'name' => 'PT Perkebunan Kelapa Sawit Riau',
                'category' => 'Perkebunan',
                'description' => 'Pendanaan perluasan kebun kelapa sawit rakyat mandiri serta peningkatan mesin kelapa sawit mentah (CPO) berkapasitas tinggi di Riau.',
                'target_funding' => 1500000000,
                'gathered_funding' => 1125000000,
                'roi' => 18.0,
                'duration_months' => 12,
                'risk_level' => 'Sedang',
                'status' => 'Penggalangan',
                'thumbnail' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80',
                'cover' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'KS',
                'gallery' => json_encode([
                    'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1560493676-04071c5f467b?auto=format&fit=crop&w=400&q=80'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'PT Perikanan Tuna Modern Ambon',
                'category' => 'Kelautan',
                'description' => 'Ekspansi armada kapal penangkap tuna modern dan fasilitas cold storage terintegrasi di kepulauan Maluku untuk ekspor pasar Asia Timur.',
                'target_funding' => 2000000000,
                'gathered_funding' => 600000000,
                'roi' => 21.5,
                'duration_months' => 18,
                'risk_level' => 'Tinggi',
                'status' => 'Penggalangan',
                'thumbnail' => 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=400&q=80',
                'cover' => 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'TN',
                'gallery' => json_encode([
                    'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=400&q=80'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'PT Peternakan Sapi Potong Boyolali',
                'category' => 'Peternakan',
                'description' => 'Pengembangan fasilitas kandang modern berbasis IoT dan penyediaan pakan konsentrat berkualitas tinggi guna optimalisasi bobot sapi pedaging.',
                'target_funding' => 1000000000,
                'gathered_funding' => 850000000,
                'roi' => 15.2,
                'duration_months' => 8,
                'risk_level' => 'Rendah',
                'status' => 'Penggalangan',
                'thumbnail' => 'https://images.unsplash.com/photo-1570042225831-d98fa7577f1e?auto=format&fit=crop&w=400&q=80',
                'cover' => 'https://images.unsplash.com/photo-1570042225831-d98fa7577f1e?auto=format&fit=crop&w=1200&q=80',
                'logo' => 'SP',
                'gallery' => json_encode([
                    'https://images.unsplash.com/photo-1570042225831-d98fa7577f1e?auto=format&fit=crop&w=400&q=80'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 3. Create bank_accounts table
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_holder');
            $table->string('status')->default('Menunggu Verifikasi'); // Menunggu Verifikasi, Aktif, Ditolak
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        // 4. Create investments table
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('bank_account_id')->constrained()->onDelete('cascade');
            $table->bigInteger('amount');
            $table->string('proof_file')->nullable();
            $table->string('status')->default('Menunggu Verifikasi'); // Menunggu Verifikasi, Aktif, Ditolak
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        // 5. Create ledgers table
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade');
            $table->bigInteger('amount');
            $table->string('description');
            $table->string('type'); // Investasi Masuk, ROI, Pengembalian Modal, Deposit, Penarikan
            $table->timestamps();
        });

        // 6. Create notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Null means Admin notification
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // 7. Create settings table
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'Management Brain App (MBA)', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_logo', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_email', 'value' => 'support@mba.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_whatsapp', 'value' => '6281234567890', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_address', 'value' => 'Jakarta, Indonesia', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_footer', 'value' => '© 2026 Management Brain App. All rights reserved.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_socials', 'value' => json_encode(['facebook' => 'https://facebook.com', 'instagram' => 'https://instagram.com', 'twitter' => 'https://twitter.com']), 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'maintenance_mode', 'value' => '0', 'created_at' => now(), 'updated_at' => now()]
        ]);

        // 8. Create activity_logs table
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('activity');
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('ledgers');
        Schema::dropIfExists('investments');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('projects');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['photo', 'username', 'phone_number', 'address', 'balance']);
        });
    }
};
