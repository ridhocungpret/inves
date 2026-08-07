<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Prospektus Investasi - MBA (Management Braint App)</title>

        <!-- Google Fonts: Poppins, Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind Play CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                red: '#D32F2F',
                                gold: '#C5A880',
                                light: '#F8F9FB',
                                green: '#2E7D32',
                                dark: '#111111',
                            }
                        },
                        fontFamily: {
                            sans: ['Inter', 'Poppins', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <!-- Chart.js for premium financial analysis graphs -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <style>
            body {
                font-family: 'Inter', 'Poppins', sans-serif;
            }
            .premium-card {
                border-radius: 16px;
                box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03), 0 2px 8px -1px rgba(0,0,0,0.02);
                border: 1px solid #f3f4f6;
            }
            .nav-tab-active {
                color: #D32F2F;
                border-bottom: 3px solid #D32F2F;
                font-weight: 800;
            }
        </style>
    </head>
            
    <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="loadProjectDetail()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        @php
            $projectId = $id ?? 1;
            $backUrl = route('bursa-proyek');
            $backText = 'Kembali ke Bursa Proyek';
        @endphp

        <div class="min-h-screen flex">
            <!-- SIDEBAR -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">
                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-8 flex-1 max-w-7xl mx-auto w-full space-y-6">
                    <!-- Back Button -->
                    <div class="flex items-center">
                        <a href="{{ $backUrl }}" class="flex items-center text-xs font-bold text-gray-500 hover:text-brand-red transition-colors">
                            <span class="mr-2">←</span> {{ $backText }}
                        </a>
                    </div>

                    <div class="grid lg:grid-cols-12 gap-8 items-start">
                        
                        <!-- Kiri: Detail Prospektus Komprehensif (Col-span 8) -->
                        <div class="lg:col-span-8 space-y-6">
                            
                            <!-- Cover Project & Header -->
                            <div class="premium-card bg-white overflow-hidden">
                                <!-- Project Cover Image -->
                                <div class="w-full h-80 bg-gray-200 relative">
                                    <img id="projBanner" src="" alt="Cover Proyek" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <span id="projRiskBadge" class="absolute top-4 right-4 bg-white/95 px-3 py-1 border rounded-lg text-[9px] font-extrabold uppercase shadow-md text-brand-red border-brand-red/20"></span>
                                </div>

                                <!-- Logo and Primary Info -->
                                <div class="p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 -mt-12 relative z-10">
                                    <div class="flex items-end gap-4">
                                        <!-- Company Logo -->
                                        <div id="projLogo" class="w-20 h-20 rounded-2xl bg-white border border-gray-100 flex items-center justify-center font-extrabold text-brand-red text-2xl shadow-xl shrink-0"></div>
                                        <div class="space-y-1 pb-1">
                                            <span id="projCategory" class="px-2.5 py-0.5 bg-brand-red/10 text-brand-red rounded text-[9px] font-extrabold uppercase tracking-wider"></span>
                                            <h2 id="projName" class="text-lg md:text-xl font-extrabold text-black tracking-tight leading-tight"></h2>
                                            <div class="flex items-center space-x-1.5 text-xs text-gray-400 font-bold uppercase">
                                                <span>📍</span>
                                                <span id="projLoc"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabs Prospektus -->
                            <div class="premium-card bg-white overflow-hidden">
                                <div class="flex border-b border-gray-100 overflow-x-auto">
                                    <button onclick="switchProspectusTab('tab-tentang')" id="btn-tab-tentang" class="nav-tab-active flex-1 text-center py-4 px-5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent transition-all whitespace-nowrap">
                                        Profil & Media
                                    </button>
                                    <button onclick="switchProspectusTab('tab-legal')" id="btn-tab-legal" class="flex-1 text-center py-4 px-5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent text-gray-500 hover:text-brand-red transition-all whitespace-nowrap">
                                        Legalitas & Manajemen
                                    </button>
                                    <button onclick="switchProspectusTab('tab-keuangan')" id="btn-tab-keuangan" class="flex-1 text-center py-4 px-5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent text-gray-500 hover:text-brand-red transition-all whitespace-nowrap">
                                        Proyeksi & ROI
                                    </button>
                                    <button onclick="switchProspectusTab('tab-risiko')" id="btn-tab-risiko" class="flex-1 text-center py-4 px-5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent text-gray-500 hover:text-brand-red transition-all whitespace-nowrap">
                                        Risiko & FAQ
                                    </button>
                                </div>

                                <!-- Tab Contents -->
                                <div class="p-6">
                                    
                                    <!-- TAB 1: PROFIL & MEDIA -->
                                    <div id="prosp-tab-tentang" class="space-y-6">
                                        <div class="space-y-2">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Profil Perusahaan</h3>
                                            <p id="projCompanyProfile" class="text-xs text-gray-600 leading-relaxed font-semibold">
                                                PT Perusahaan Mitra Sukses merupakan unit usaha berlisensi nasional yang beroperasi sejak tahun 2018 di bidang komoditas rill.
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Tentang Perusahaan</h3>
                                            <p id="projDescription" class="text-xs text-gray-500 leading-relaxed">
                                                Mengembangkan potensi ekspansi berskala mikro-makro dengan basis teknologi modern dan komitmen profit berkelanjutan.
                                            </p>
                                        </div>

                                        <!-- Media: Video Profil -->
                                        <div class="space-y-3 pt-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Video Profil Perusahaan</h3>
                                            <div class="aspect-video w-full rounded-2xl bg-gray-900 border border-gray-100 overflow-hidden relative flex items-center justify-center">
                                                <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80')"></div>
                                                <div class="relative z-10 text-center space-y-2 px-6">
                                                    <div class="w-16 h-16 bg-brand-red hover:bg-red-700 text-white rounded-full flex items-center justify-center mx-auto shadow-lg shadow-brand-red/30 cursor-pointer transition-all hover:scale-110">
                                                        <span class="text-xl pl-1">▶</span>
                                                    </div>
                                                    <p class="text-[10px] text-white font-bold uppercase tracking-wider">Putar Video Profil PT MBA</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Foto Perusahaan & Produksi -->
                                        <div class="space-y-3 pt-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Galeri Operasional & Produksi</h3>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="h-32 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80" alt="Produksi 1" class="w-full h-full object-cover hover:scale-105 transition-transform">
                                                </div>
                                                <div class="h-32 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                                    <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?auto=format&fit=crop&w=400&q=80" alt="Produksi 2" class="w-full h-full object-cover hover:scale-105 transition-transform">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TAB 2: LEGALITAS & MANAJEMEN -->
                                    <div id="prosp-tab-legal" class="hidden space-y-6">
                                        <!-- Legalitas & Nomor Izin -->
                                        <div class="space-y-4">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Dokumen Legalitas & Perizinan</h3>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div class="p-4 bg-brand-light rounded-xl border border-gray-200 flex items-center justify-between">
                                                    <div class="space-y-0.5">
                                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase">Akta Pendirian Pendanaan</span>
                                                        <strong class="text-xs text-black font-extrabold">AHU-00981.AH.01.01.2023</strong>
                                                    </div>
                                                    <span class="text-brand-green font-bold text-xs">✓ TERVERIFIKASI</span>
                                                </div>
                                                <div class="p-4 bg-brand-light rounded-xl border border-gray-200 flex items-center justify-between">
                                                    <div class="space-y-0.5">
                                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase">Nomor Induk Berusaha (NIB)</span>
                                                        <strong class="text-xs text-black font-extrabold">NIB: 91201089901</strong>
                                                    </div>
                                                    <span class="text-brand-green font-bold text-xs">✓ AKTIF</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Struktur Manajemen -->
                                        <div class="space-y-4">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Struktur Manajemen Perusahaan</h3>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div class="p-4 border border-gray-150 rounded-xl flex items-center space-x-3">
                                                    <div class="w-10 h-10 rounded-full bg-brand-gold text-white font-extrabold text-xs flex items-center justify-center uppercase">DM</div>
                                                    <div>
                                                        <h4 class="text-xs font-extrabold text-black">Daniel Mubarok</h4>
                                                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Direktur Utama</p>
                                                    </div>
                                                </div>
                                                <div class="p-4 border border-gray-150 rounded-xl flex items-center space-x-3">
                                                    <div class="w-10 h-10 rounded-full bg-brand-red text-white font-extrabold text-xs flex items-center justify-center uppercase">AN</div>
                                                    <div>
                                                        <h4 class="text-xs font-extrabold text-black">Annisa Nabila</h4>
                                                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Komisaris Keuangan</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Alamat & Kontak -->
                                        <div class="space-y-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Alamat & Kontak Resmi</h3>
                                            <div class="text-xs text-gray-600 space-y-1.5 leading-relaxed">
                                                <p>🏢 <strong>Alamat Kantor:</strong> Plaza Indonesia Lt. 24, Jl. M.H. Thamrin No.28-30, Jakarta Pusat, DKI Jakarta 10350</p>
                                                <p>✉ <strong>Email:</strong> ir.support@mba.co.id</p>
                                                <p>📞 <strong>Kontak Operasional:</strong> (021) 5080-9900</p>
                                            </div>
                                        </div>

                                        <!-- Dokumen Legal PDF -->
                                        <div class="space-y-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Unduh Dokumen Hukum Resmi</h3>
                                            <a href="#" onclick="event.preventDefault(); window.showToast('Mengunduh Prospektus Lengkap (PDF)...', 'success');" class="inline-flex items-center space-x-2 text-xs font-bold text-brand-red hover:underline">
                                                <span>📄</span> <span>Prospektus_Lengkap_Investasi_MBA.pdf</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- TAB 3: PROYEKSI & ROI -->
                                    <div id="prosp-tab-keuangan" class="hidden space-y-6">
                                        <!-- Grafik Estimasi ROI -->
                                        <div class="space-y-4">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Grafik Estimasi ROI & Proyeksi Finansial</h3>
                                            <div class="h-64 bg-brand-light rounded-2xl p-4 border border-gray-100">
                                                <canvas id="businessGrowthChart"></canvas>
                                            </div>
                                        </div>

                                        <!-- Penggunaan Dana -->
                                        <div class="space-y-4">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Alokasi Rencana Penggunaan Dana</h3>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-xs">
                                                    <span class="text-gray-500 font-bold">Pembelian Mesin Operasional & IoT</span>
                                                    <strong class="text-black font-extrabold">50%</strong>
                                                </div>
                                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                                    <div class="bg-brand-red h-full rounded-full" style="width: 50%"></div>
                                                </div>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-xs">
                                                    <span class="text-gray-500 font-bold">Modal Kerja Bahan Baku Produksi</span>
                                                    <strong class="text-black font-extrabold">30%</strong>
                                                </div>
                                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                                    <div class="bg-yellow-500 h-full rounded-full" style="width: 30%"></div>
                                                </div>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-xs">
                                                    <span class="text-gray-500 font-bold">Pemasaran & Logistik Rantai Distribusi</span>
                                                    <strong class="text-black font-extrabold">20%</strong>
                                                </div>
                                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                                    <div class="bg-brand-green h-full rounded-full" style="width: 20%"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Jadwal Pembagian Hasil & Timeline -->
                                        <div class="space-y-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Jadwal Distribusi ROI & Timeline Proyek</h3>
                                            <div class="relative pl-6 border-l-2 border-brand-gold space-y-4 text-xs">
                                                <div class="relative">
                                                    <span class="absolute -left-[29px] top-0.5 w-3 h-3 rounded-full bg-brand-red border-2 border-white shadow"></span>
                                                    <h4 class="font-extrabold text-black">Bulan ke-1 s/d Bulan ke-3</h4>
                                                    <p class="text-gray-400">Pemasangan infrastruktur pabrik rill dan integrasi sensor IoT.</p>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute -left-[29px] top-0.5 w-3 h-3 rounded-full bg-yellow-500 border-2 border-white shadow"></span>
                                                    <h4 class="font-extrabold text-black">Bulan ke-4</h4>
                                                    <p class="text-gray-400">Pembayaran dividen bagi hasil / ROI Tahap Pertama ke Wallet Investor.</p>
                                                </div>
                                                <div class="relative">
                                                    <span class="absolute -left-[29px] top-0.5 w-3 h-3 rounded-full bg-brand-green border-2 border-white shadow"></span>
                                                    <h4 class="font-extrabold text-black">Bulan ke-8 & ke-12</h4>
                                                    <p class="text-gray-400">Bagi hasil berkelanjutan dan pengembalian dana modal penuh (Refund Capital).</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TAB 4: RISIKO & FAQ -->
                                    <div id="prosp-tab-risiko" class="hidden space-y-6">
                                        <!-- Risiko Investasi -->
                                        <div class="space-y-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Mitigasi Risiko Investasi</h3>
                                            <div class="p-4 bg-red-50/50 border border-brand-red/10 rounded-xl text-xs space-y-2 text-gray-700">
                                                <p><strong>⚠️ Risiko Operasional & Cuaca:</strong> Gangguan produksi akibat fluktuasi pasokan bahan baku atau kondisi iklim ekstrim.</p>
                                                <p><strong>🛡️ Mitigasi:</strong> Kami menjalin kemitraan dengan penyedia pasokan alternatif serta mencakup asuransi aset industri guna meminimalisasi kerugian investor.</p>
                                            </div>
                                        </div>

                                        <!-- FAQ -->
                                        <div class="space-y-3">
                                            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Pertanyaan Sering Diajukan (FAQ)</h3>
                                            <div class="space-y-3 text-xs">
                                                <div class="p-3 border border-gray-100 rounded-xl space-y-1">
                                                    <h4 class="font-extrabold text-black">Apakah modal pokok investasi saya dijamin kembali?</h4>
                                                    <p class="text-gray-500">Sesuai perjanjian kerja sama rill, modal pokok akan dialokasikan penuh untuk aset fisik pabrik/kebun, dan dikembalikan di akhir masa tenor setelah verifikasi proyek sukses.</p>
                                                </div>
                                                <div class="p-3 border border-gray-100 rounded-xl space-y-1">
                                                    <h4 class="font-extrabold text-black">Bagaimana sistem pembagian keuntungan dikoordinasi?</h4>
                                                    <p class="text-gray-500">ROI akan ditransfer secara langsung oleh sistem ke Saldo Tabungan Akun Investor Anda setiap periode jatuh tempo pembayaran bagi hasil.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Kanan: Ringkasan & Aksi Investasi (Col-span 4) -->
                        <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">
                            <div class="premium-card bg-white p-6 space-y-6">
                                <div class="border-b border-gray-50 pb-3">
                                    <span class="text-[9px] text-gray-400 font-extrabold uppercase tracking-widest">Informasi Penawaran</span>
                                    <h2 class="text-sm font-extrabold text-black uppercase mt-1">Ringkasan Investasi</h2>
                                </div>

                                <div class="space-y-4 text-xs">
                                    <!-- Minimum Investment -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">Minimal Investasi</span>
                                        <strong class="text-black font-extrabold text-sm">Rp10.000.000</strong>
                                    </div>
                                    <!-- Target Modal -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">Target Penawaran</span>
                                        <strong id="detTarget" class="text-black font-extrabold">Rp1.500.000.000</strong>
                                    </div>
                                    <!-- Dana Terkumpul -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">Dana Terdistribusi</span>
                                        <strong id="detGathered" class="text-brand-green font-extrabold">Rp1.125.000.000</strong>
                                    </div>
                                    <!-- Tenor -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">Tenor Kontrak</span>
                                        <strong id="detDuration" class="text-black font-extrabold">12 Bulan</strong>
                                    </div>
                                    <!-- ROI -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">ROI Proyeksi</span>
                                        <strong id="detRoi" class="text-brand-green font-extrabold">18.0% p.a.</strong>
                                    </div>
                                    <!-- Status Penawaran -->
                                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                        <span class="text-gray-500 font-bold">Status Pendanaan</span>
                                        <span id="detStatusBadge" class="px-2.5 py-0.5 rounded-lg bg-emerald-50 text-[9px] font-extrabold text-brand-green border border-emerald-100 uppercase">OPEN INVESTMENT</span>
                                    </div>
                                </div>

                                <!-- Kalkulator ROI Prospektus -->
                                <div class="bg-brand-light p-4 rounded-2xl space-y-3.5 border border-gray-250">
                                    <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">Kalkulator Simulasi ROI</label>
                                    
                                    <div class="space-y-2">
                                        <span class="block text-[10px] text-gray-500 font-bold">Nominal Investasi Anda</span>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-extrabold text-gray-500">Rp</span>
                                            <input type="text" id="calcNominal" value="10.000.000" readonly disabled class="w-full bg-gray-100 border border-gray-250 rounded-xl pl-9 pr-3 py-2.5 text-xs font-extrabold text-gray-500 select-none cursor-not-allowed">
                                        </div>
                                    </div>

                                    <div class="text-xs text-gray-700 flex justify-between items-center pt-2 border-t border-gray-200">
                                        <span class="font-bold">Estimasi Pengembalian ROI:</span>
                                        <span class="font-extrabold text-brand-green text-sm" id="calcReturn">Rp11.800.000</span>
                                    </div>
                                </div>

                                <div class="pt-2">
                                    <button onclick="goToTanamModal()" class="w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 text-white font-extrabold py-3.5 rounded-xl text-xs shadow-lg shadow-brand-red/10 transition-all text-center uppercase tracking-wider">
                                        TANAM MODAL INVESTASI
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>
            </div>
        </div>

        <!-- Toast helper -->
        <script src="/js/toast.js"></script>
        <script>
            let currentProj = {};
            const projectId = parseInt("{{ $projectId }}") || 1;

            const dbProject = @json($project);

            function loadProjectDetail() {
                currentProj = {
                    name: dbProject.name,
                    logo: dbProject.logo || 'MBA',
                    category: dbProject.category,
                    location: dbProject.id === 1 ? 'Riau, Indonesia' : (dbProject.id === 2 ? 'Ambon, Maluku' : 'Boyolali, Jawa Tengah'),
                    banner: dbProject.cover || dbProject.thumbnail,
                    roi: dbProject.roi,
                    duration: dbProject.duration_months,
                    risk: dbProject.risk_level,
                    target: dbProject.target_funding,
                    gathered: dbProject.gathered_funding,
                    description: dbProject.description,
                    status: dbProject.status
                };

                currentProj.nominal = 10000000;

                // Render dynamic text
                document.getElementById('projBanner').src = currentProj.banner || 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80';
                document.getElementById('projLogo').textContent = currentProj.logo || 'MBA';
                document.getElementById('projName').textContent = currentProj.name;
                document.getElementById('projCategory').textContent = currentProj.category;
                document.getElementById('projLoc').textContent = currentProj.location;
                document.getElementById('projDescription').textContent = currentProj.description;
                document.getElementById('projRiskBadge').textContent = currentProj.risk + ' RISK';
                
                document.getElementById('detRoi').textContent = currentProj.roi.toFixed(1) + "% p.a.";
                document.getElementById('detDuration').textContent = currentProj.duration + " Bulan";
                
                // Redesigned summary fields
                document.getElementById('detTarget').textContent = "Rp" + currentProj.target.toLocaleString('id-ID');
                document.getElementById('detGathered').textContent = "Rp" + currentProj.gathered.toLocaleString('id-ID');
                
                let fundingStatus = 'OPEN INVESTMENT';
                if (currentProj.gathered >= currentProj.target) {
                    fundingStatus = 'FULLY FUNDED';
                    document.getElementById('detStatusBadge').className = 'px-2.5 py-0.5 rounded-lg bg-emerald-50 text-[9px] font-extrabold text-brand-green border border-emerald-100 uppercase';
                }
                if (currentProj.status === 'Selesai' || currentProj.status === 'Closed') {
                    fundingStatus = 'CLOSED';
                    document.getElementById('detStatusBadge').className = 'px-2.5 py-0.5 rounded-lg bg-gray-50 text-[9px] font-extrabold text-gray-500 border border-gray-200 uppercase';
                }
                document.getElementById('detStatusBadge').textContent = fundingStatus;

                updateEstimasi();
                initChart();
            }

            function updateEstimasi() {
                const nominal = 10000000;
                const roiRate = (currentProj.roi || 18) / 100;
                const returnAmount = nominal + (nominal * roiRate * (currentProj.duration / 12));
                document.getElementById('calcReturn').textContent = 'Rp' + Math.round(returnAmount).toLocaleString('id-ID');
            }

            function goToTanamModal() {
                window.location.href = "{{ route('tanam-modal', ['id' => $projectId]) }}?nominal=10000000";
            }

            function switchProspectusTab(tabId) {
                // Hide all tabs
                document.getElementById('prosp-tab-tentang').classList.add('hidden');
                document.getElementById('prosp-tab-legal').classList.add('hidden');
                document.getElementById('prosp-tab-keuangan').classList.add('hidden');
                document.getElementById('prosp-tab-risiko').classList.add('hidden');
                
                // Remove active classes
                document.getElementById('btn-tab-tentang').className = document.getElementById('btn-tab-tentang').className.replace('nav-tab-active', 'text-gray-500 hover:text-brand-red');
                document.getElementById('btn-tab-legal').className = document.getElementById('btn-tab-legal').className.replace('nav-tab-active', 'text-gray-500 hover:text-brand-red');
                document.getElementById('btn-tab-keuangan').className = document.getElementById('btn-tab-keuangan').className.replace('nav-tab-active', 'text-gray-500 hover:text-brand-red');
                document.getElementById('btn-tab-risiko').className = document.getElementById('btn-tab-risiko').className.replace('nav-tab-active', 'text-gray-500 hover:text-brand-red');
                
                // Show selected tab & set active class
                document.getElementById('prosp-' + tabId.replace('btn-tab-', '')).classList.remove('hidden');
                document.getElementById('btn-' + tabId).className = document.getElementById('btn-' + tabId).className.replace('text-gray-500 hover:text-brand-red', 'nav-tab-active');
            }

            // Chart setup
            let businessChart;
            function initChart() {
                const ctx = document.getElementById('businessGrowthChart').getContext('2d');
                businessChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Bulan 1', 'Bulan 3', 'Bulan 6', 'Bulan 9', 'Bulan 12'],
                        datasets: [{
                            label: 'Proyeksi Pertumbuhan ROI (%)',
                            data: [0, currentProj.roi * 0.25, currentProj.roi * 0.5, currentProj.roi * 0.75, currentProj.roi],
                            borderColor: '#D32F2F',
                            backgroundColor: 'rgba(211, 47, 47, 0.05)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        </script>
    </body>
</html>
