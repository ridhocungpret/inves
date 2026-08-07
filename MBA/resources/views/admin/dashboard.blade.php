@extends('layouts.admin')

@section('content')
<!-- SKELETON LOADER OVERLAY -->
<div id="skeletonOverlay" class="hidden absolute inset-0 bg-white/95 backdrop-blur-sm z-50 flex items-center justify-center">
    <div class="w-full max-w-4xl p-8 space-y-6">
        <div class="h-8 bg-gray-200 rounded-lg animate-pulse w-1/4"></div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
        </div>
        <div class="h-64 bg-gray-200 rounded-2xl animate-pulse"></div>
    </div>
</div>

<!-- ============================================== -->
<!-- TAB 1: DASHBOARD -->
<!-- ============================================== -->
<div id="tab-content-dashboard" class="tab-pane space-y-8">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-brand-dark via-amber-950 to-brand-red border border-yellow-500/20 text-white p-6 rounded-[14px] relative overflow-hidden shadow-xl">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="relative z-10 space-y-1">
            <span class="bg-yellow-500/20 text-yellow-400 text-[9px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Enterprise Console</span>
            <h2 class="text-lg sm:text-xl font-extrabold uppercase">MBA Realtime Analytics</h2>
            <p class="text-[10px] text-white/80 max-w-xl">Kontrol penuh atas perputaran dana investasi ritel, persetujuan penanaman modal investor, verifikasi KYC, dan bagi hasil proyek bisnis secara terintegrasi.</p>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="space-y-4">
        <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Ringkasan Statistik Realtime</h3>
        
        <!-- Row 1: Investors -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Investor Terdaftar</span>
                <h2 id="dbTotalInvestors" class="text-base font-extrabold text-black">0 Investor</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Investor Baru Hari Ini</span>
                <h2 class="text-base font-extrabold text-brand-green">1 Investor</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Investor Aktif</span>
                <h2 id="dbActiveInvestors" class="text-base font-extrabold text-black">0 Investor</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Investor Belum Diverifikasi</span>
                <h2 class="text-base font-extrabold text-amber-500">2 Investor</h2>
            </div>
        </div>

        <!-- Row 2: Projects -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Proyek Bisnis</span>
                <h2 id="dbTotalProjects" class="text-base font-extrabold text-black">0 Proyek</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Proyek Pendanaan Aktif</span>
                <h2 class="text-base font-extrabold text-brand-green">0 Proyek</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Menunggu Persetujuan</span>
                <h2 class="text-base font-extrabold text-amber-500">0 Proyek</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Proyek Sukses / Selesai</span>
                <h2 class="text-base font-extrabold text-brand-red">0 Proyek</h2>
            </div>
        </div>

        <!-- Row 3: Money Flows -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Dana Masuk</span>
                <h2 id="dbTotalFundsIn" class="text-base font-extrabold text-black">Rp0</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Dana Sedang Berjalan</span>
                <h2 id="dbActiveFunds" class="text-base font-extrabold text-brand-green">Rp0</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Pengembalian Modal</span>
                <h2 id="dbTotalReturned" class="text-base font-extrabold text-brand-red">Rp0</h2>
            </div>
            <div class="premium-card bg-white p-5 space-y-3 flex flex-col justify-between">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Keuntungan / Fee Platform</span>
                <h2 id="dbPlatformProfit" class="text-base font-extrabold text-black">Rp0</h2>
            </div>
        </div>

        <!-- Row 4: Tasks awaiting reviews -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="premium-card bg-white p-5 flex items-center justify-between border-l-4 border-l-brand-red">
                <div>
                    <p class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Pembayaran Menunggu Verifikasi</p>
                    <h2 id="dbPendingPayments" class="text-sm font-extrabold text-black mt-1">0 Transaksi</h2>
                </div>
                <button onclick="switchTab('verifikasi')" class="text-[9px] font-extrabold text-brand-red hover:underline">LIHAT</button>
            </div>
            <div class="premium-card bg-white p-5 flex items-center justify-between border-l-4 border-l-brand-gold">
                <div>
                    <p class="text-[9px] text-gray-500 font-bold tracking-wider uppercase">Rekening Menunggu Approval</p>
                    <h2 id="dbPendingAccounts" class="text-sm font-extrabold text-black mt-1">0 Akun</h2>
                </div>
                <a href="{{ route('admin.persetujuan-rekening') }}" class="text-[9px] font-extrabold text-brand-red hover:underline">LIHAT</a>
            </div>
            <div class="premium-card bg-white p-5 flex items-center justify-between border-l-4 border-l-brand-green">
                <div>
                    <p class="text-[9px] text-gray-500 font-bold tracking-wider uppercase">Dokumen Menunggu Review</p>
                    <h2 class="text-sm font-extrabold text-black mt-1">0 Dokumen</h2>
                </div>
                <button onclick="window.showToast('Seluruh dokumen KYC sudah up-to-date.', 'success')" class="text-[9px] font-extrabold text-brand-red hover:underline">CEK</button>
            </div>
        </div>
    </div>

    <!-- Charts & Updates -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Interactive Graph Container -->
        <div class="lg:col-span-2 premium-card bg-white p-6 space-y-6">
            <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Grafik Analisis Platform</h3>
                <select id="chartSelector" onchange="updateDashboardChart()" class="bg-brand-light border border-gray-200 rounded-xl px-3 py-1.5 text-[10px] focus:outline-none focus:border-brand-red font-bold text-black cursor-pointer">
                    <option value="investasiHarian">Grafik Investasi Harian</option>
                    <option value="investasiBulanan">Grafik Investasi Bulanan</option>
                    <option value="pengembalianModal">Grafik Pengembalian Modal</option>
                    <option value="pertumbuhanInvestor">Grafik Pertumbuhan Investor</option>
                    <option value="pendapatanPlatform">Grafik Pendapatan Platform</option>
                </select>
            </div>
            <div class="relative w-full h-72">
                <canvas id="dbChartCanvas"></canvas>
            </div>
        </div>

        <!-- Right: Activity Feed -->
        <div class="premium-card bg-white p-6 space-y-6">
            <div class="border-b border-gray-50 pb-3 flex justify-between items-center">
                <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Aktivitas Sistem Terbaru</h3>
                <span class="w-2 h-2 bg-brand-green rounded-full animate-ping"></span>
            </div>
            <div class="space-y-4 max-h-72 overflow-y-auto pr-1 text-xs" id="activityLogsContainer">
                <!-- Dynamic Feed -->
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- TAB 2: MANAJEMEN INVESTOR -->
<!-- ============================================== -->
<div id="tab-content-investor" class="tab-pane hidden space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Manajemen Akun Investor</h2>
        <p class="text-[10px] text-gray-500">Monitor seluruh investor yang terdaftar di database, total penyaluran dana mereka, serta kelola status pemblokiran akun.</p>
    </div>

    <!-- Search & Filter Options -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-xl border border-gray-100">
        <div class="flex items-center space-x-2 w-full sm:w-auto">
            <input type="text" id="searchInvestorInput" oninput="filterInvestorTable()" placeholder="Cari nama / email..." class="bg-brand-light border border-gray-200 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-brand-red font-semibold text-black w-full sm:w-60">
        </div>
        <div class="flex space-x-2">
            <button onclick="setInvestorFilter('all')" id="btn-filt-all" class="bg-brand-red text-white font-bold text-[9px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider">Semua</button>
            <button onclick="setInvestorFilter('Aktif')" id="btn-filt-active" class="bg-gray-100 text-gray-700 font-bold text-[9px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider">Aktif</button>
            <button onclick="setInvestorFilter('Menunggu Verifikasi')" id="btn-filt-unverified" class="bg-gray-100 text-gray-700 font-bold text-[9px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider">Belum Diverifikasi</button>
        </div>
    </div>

    <!-- Investors Table -->
    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Nomor HP</th>
                    <th class="p-4">Total Investasi</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="investorsTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Dynamic rows -->
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================== -->
<!-- TAB 3: MANAJEMEN PROYEK -->
<!-- ============================================== -->
<div id="tab-content-proyek" class="tab-pane hidden space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Manajemen Proyek Bisnis</h2>
            <p class="text-[10px] text-gray-500">Kelola bursa proyek investasi rill yang tampil di dashboard investor secara langsung.</p>
        </div>
        <button onclick="openAddProjectModal()" class="bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red text-white font-bold text-xs px-5 py-3 rounded-xl transition-all shadow-lg shadow-brand-red/10 uppercase tracking-wider">
            + Tambah Proyek Baru
        </button>
    </div>

    <!-- Projects Grid Table -->
    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Logo</th>
                    <th class="p-4">Nama Proyek</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Target Dana</th>
                    <th class="p-4">Terkumpul</th>
                    <th class="p-4">Progress</th>
                    <th class="p-4">ROI</th>
                    <th class="p-4">Tenor</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="projectListTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Populated dynamically -->
            </tbody>
        </table>
    </div>

    <!-- POPUP MODAL: ADD / EDIT PROJECT -->
    <div id="projectFormModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 w-full max-w-lg space-y-4 border border-gray-100 shadow-2xl">
            <h3 id="modalProjectTitle" class="text-xs font-bold text-black uppercase tracking-wider">Tambah Proyek Bisnis Baru</h3>
            <form id="projectForm" onsubmit="saveProject(event)" class="space-y-3 text-xs text-gray-700">
                <input type="hidden" id="formProjectId">
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Nama Proyek</label>
                        <input type="text" id="formProjName" required placeholder="PT Kelapa Sawit Riau" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Kategori</label>
                        <input type="text" id="formProjCategory" required placeholder="Perkebunan" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Target Dana (IDR)</label>
                        <input type="number" id="formProjTarget" required placeholder="1500000000" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Durasi Kontrak (Bulan)</label>
                        <input type="number" id="formProjDuration" required placeholder="12" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">ROI Proyek (% p.a.)</label>
                        <input type="number" step="0.1" id="formProjRoi" required placeholder="18" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Nominal Paket (IDR)</label>
                        <input type="number" id="formProjNominal" required placeholder="10000000" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Tingkat Risiko</label>
                        <select id="formProjRisk" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Thumbnail Proyek</label>
                        <input type="file" id="formProjThumbnail" accept="image/*" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-black uppercase text-[9px]">Cover Proyek</label>
                        <input type="file" id="formProjCover" accept="image/*" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs text-black font-semibold focus:outline-none focus:border-brand-red">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="font-bold text-black uppercase text-[9px]">Deskripsi Singkat</label>
                    <textarea id="formProjDesc" rows="2" placeholder="Tuliskan prospektus singkat proyek..." class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs text-black font-semibold focus:outline-none focus:border-brand-red"></textarea>
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeProjectModal()" class="bg-gray-100 text-gray-700 font-bold px-4 py-2 rounded-xl transition-colors hover:bg-gray-200">Batal</button>
                    <button type="submit" class="bg-brand-red text-white font-bold px-5 py-2 rounded-xl transition-colors hover:bg-red-700 shadow-md">Simpan Proyek</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- TAB 4: VERIFIKASI PEMBAYARAN -->
<!-- ============================================== -->
<div id="tab-content-verifikasi" class="tab-pane hidden space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Verifikasi Bukti Pembayaran Investor</h2>
        <p class="text-[10px] text-gray-500">Periksa bukti transfer dana modal yang diupload investor secara teliti sebelum disetujui masuk portofolio aktif.</p>
    </div>

    <!-- Verification List -->
    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Investor</th>
                    <th class="p-4">Proyek</th>
                    <th class="p-4">Nominal</th>
                    <th class="p-4 text-center">Bukti Transfer</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="verifikasiTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Dynamic rows -->
            </tbody>
        </table>
    </div>

    <!-- MODAL: IMAGE POPUP -->
    <div id="imagePopupModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="relative max-w-2xl w-full bg-white p-6 rounded-3xl shadow-2xl space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="text-xs font-bold text-black uppercase tracking-wider">Detail Bukti Transfer</h3>
                <button onclick="closeImagePopup()" class="text-gray-400 hover:text-red-500 font-bold text-xs">✕ Tutup</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-3 text-xs text-gray-600">
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Investor</span>
                        <strong id="popupInvestorName" class="text-black">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Proyek</span>
                        <strong id="popupProjectName" class="text-black">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Nominal Investasi</span>
                        <strong id="popupInvestAmount" class="text-brand-red">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Tanggal Upload</span>
                        <strong id="popupUploadDate" class="text-black">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama File</span>
                        <strong id="popupFileName" class="text-black font-mono">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Ukuran File</span>
                        <strong id="popupFileSize" class="text-black font-mono">-</strong>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-500 uppercase text-[9px]">Status Verifikasi</span>
                        <span id="popupVerifyStatus" class="px-2 py-0.5 bg-yellow-50 text-amber-600 border border-yellow-100 rounded text-[9px] font-bold uppercase tracking-wider">Menunggu Verifikasi</span>
                    </div>
                    <div class="pt-3 flex space-x-2">
                        <a id="popupDownloadBtn" href="" download class="bg-brand-red hover:bg-red-700 text-white font-bold text-[10px] px-4 py-2 rounded-xl transition-all uppercase tracking-wider" target="_blank">Unduh</a>
                        <a id="popupOpenBtn" href="" class="bg-gray-100 hover:bg-gray-200 text-black font-bold text-[10px] px-4 py-2 rounded-xl transition-all uppercase tracking-wider" target="_blank">Buka Gambar</a>
                    </div>
                </div>
                <div class="flex items-center justify-center border border-gray-100 rounded-2xl p-2 bg-gray-50 overflow-hidden h-64 md:h-auto">
                    <img id="popupImgSrc" src="" alt="Bukti Transfer" class="max-w-full max-h-full rounded-xl object-contain hover:scale-110 transition-transform duration-200 cursor-zoom-in">
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: REJECT PAYMENT -->
    <div id="paymentRejectModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="relative max-w-md w-full bg-white p-6 rounded-3xl shadow-2xl space-y-4 text-left">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="text-xs font-bold text-black uppercase tracking-wider">Tolak Pembayaran</h3>
                <button onclick="closePaymentRejectModal()" class="text-gray-400 hover:text-red-500 font-bold text-xs">✕ Tutup</button>
            </div>
            
            <div class="space-y-3 text-xs text-gray-600">
                <div>
                    <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Investor</span>
                    <strong id="rejectPaymentInvestorName" class="text-black">-</strong>
                </div>
                <div>
                    <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Proyek</span>
                    <strong id="rejectPaymentProjectName" class="text-black">-</strong>
                </div>
                <div>
                    <span class="block font-bold text-gray-500 uppercase text-[9px]">Nominal Investasi</span>
                    <strong id="rejectPaymentAmount" class="text-brand-red">-</strong>
                </div>
                
                <form id="paymentRejectForm" onsubmit="submitPaymentRejection(event)" class="space-y-3 pt-2">
                    <input type="hidden" id="rejectPaymentId">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Alasan Penolakan</label>
                        <textarea id="rejectPaymentReason" required placeholder="Tulis alasan penolakan pembayaran..." class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red h-24"></textarea>
                        <span id="rejectPaymentError" class="text-brand-red text-[10px] hidden font-bold mt-1 block"></span>
                    </div>
                    
                    <div class="flex space-x-2 pt-2 justify-end">
                        <button type="button" onclick="closePaymentRejectModal()" class="bg-gray-100 hover:bg-gray-200 text-black font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Batal</button>
                        <button type="submit" class="bg-brand-red hover:bg-red-700 text-white font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Kirim Penolakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let dashboardChart = null;

    function initPage() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab') || 'dashboard';
        switchTab(activeTab);
    }

    function switchTab(tabId) {
        const skeleton = document.getElementById('skeletonOverlay');
        if (skeleton) skeleton.classList.remove('hidden');

        setTimeout(() => {
            if (skeleton) skeleton.classList.add('hidden');

            try {
                // Switch tab view
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
                const targetPane = document.getElementById('tab-content-' + tabId);
                if (targetPane) targetPane.classList.remove('hidden');

                // Adjust sidebar active link styling in layout
                document.querySelectorAll('aside nav a').forEach(a => {
                    const isBadge = a.id === 'btn-verifikasi' || a.id === 'btn-rekening';
                    a.className = "sidebar-link-hover text-gray-700 flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left" + (isBadge ? " justify-between" : "");
                });

                const activeBtn = document.getElementById('btn-' + tabId);
                if (activeBtn) {
                    const isBadge = tabId === 'verifikasi' || tabId === 'rekening';
                    activeBtn.className = "sidebar-link-active flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left" + (isBadge ? " justify-between" : "");
                }
            } catch (e) { console.error(e); }

            // Reload specific tab data
            try {
                if (tabId === 'dashboard') {
                    renderDashboardData();
                    initDashboardChart();
                } else if (tabId === 'investor') {
                    renderInvestorsList();
                } else if (tabId === 'proyek') {
                    renderProjectsList();
                } else if (tabId === 'verifikasi') {
                    renderVerificationList();
                }
            } catch (e) { console.error(e); }
        }, 300);
    }

    function renderDashboardData() {
        let totalFundIn = dbPendingInvestments.filter(i => i.status === 'Aktif').reduce((sum, item) => sum + item.amount, 0);
        let activeFunds = totalFundIn;
        let totalReturned = dbActivities.filter(a => a.type === 'ROI').reduce((sum, item) => sum + item.amount, 0);

        const pendingPayments = dbPendingInvestments.filter(i => i.status === 'Menunggu Verifikasi').length;
        const pendingAccounts = dbPendingBanks.filter(a => a.status === 'Menunggu Verifikasi').length;

        document.getElementById('dbTotalInvestors').textContent = dbUsers.length + " Investor";
        document.getElementById('dbActiveInvestors').textContent = dbUsers.filter(i => i.balance > 100000).length + " Investor";
        document.getElementById('dbTotalProjects').textContent = dbProjects.length + " Proyek";
        document.getElementById('dbTotalFundsIn').textContent = formatRupiah(totalFundIn);
        document.getElementById('dbActiveFunds').textContent = formatRupiah(activeFunds);
        document.getElementById('dbTotalReturned').textContent = formatRupiah(totalReturned);
        
        document.getElementById('dbPendingPayments').textContent = pendingPayments + " Transaksi";
        document.getElementById('dbPendingAccounts').textContent = pendingAccounts + " Akun";

        const bVer = document.getElementById('badgeVerifikasi');
        if (bVer) {
            if (pendingPayments > 0) {
                bVer.textContent = pendingPayments;
                bVer.classList.remove('hidden');
            } else {
                bVer.classList.add('hidden');
            }
        }

        const bRek = document.getElementById('badgeRekening');
        if (bRek) {
            if (pendingAccounts > 0) {
                bRek.textContent = pendingAccounts;
                bRek.classList.remove('hidden');
            } else {
                bRek.classList.add('hidden');
            }
        }

        // Render logs feed
        const logsContainer = document.getElementById('activityLogsContainer');
        if (logsContainer) {
            logsContainer.innerHTML = '';
            if (dbSystemLogs.length === 0) {
                logsContainer.innerHTML = '<p class="text-gray-400 font-bold text-center py-6">Belum ada aktivitas.</p>';
            } else {
                dbSystemLogs.slice(0, 5).forEach(log => {
                    const el = document.createElement('div');
                    el.className = "flex space-x-3 border-b border-gray-50 pb-3 last:border-0";
                    const timeAgo = new Date(log.created_at).toLocaleDateString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    el.innerHTML = `
                        <div class="w-6 h-6 rounded-full bg-brand-gold/10 text-brand-gold flex items-center justify-center shrink-0 font-bold">⚙</div>
                        <div class="space-y-0.5 flex-1">
                            <p class="font-extrabold text-black uppercase text-[10px]">${log.activity}</p>
                            <p class="text-[9px] text-gray-500 font-medium leading-relaxed">${log.description}</p>
                            <span class="block text-[8px] font-semibold text-gray-400 font-mono">${timeAgo}</span>
                        </div>
                    `;
                    logsContainer.appendChild(el);
                });
            }
        }
    }

    function initDashboardChart() {
        const canvas = document.getElementById('dbChartCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (dashboardChart) dashboardChart.destroy();
        const config = getChartConfig('investasiHarian');
        dashboardChart = new Chart(ctx, config);
    }

    function updateDashboardChart() {
        const type = document.getElementById('chartSelector').value;
        const config = getChartConfig(type);
        if (dashboardChart) {
            dashboardChart.destroy();
            const ctx = document.getElementById('dbChartCanvas').getContext('2d');
            dashboardChart = new Chart(ctx, config);
        }
    }

    function getChartConfig(type) {
        let labels = [];
        let data = [];
        let labelText = '';
        let borderColor = '#D32F2F';
        let bgColor = 'rgba(211, 47, 47, 0.05)';

        if (type === 'investasiHarian') {
            labels = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            data = [12, 19, 3, 5, 2, 3, 10];
            labelText = 'Investasi Harian (Juta IDR)';
        } else if (type === 'investasiBulanan') {
            labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
            data = [120, 150, 180, 220, 300, 450, 520];
            labelText = 'Investasi Bulanan (Juta IDR)';
        } else if (type === 'pengembalianModal') {
            labels = ['PT Sawit', 'PT Eco Pack', 'PT Tuna', 'PT Sapi'];
            data = [25, 30, 0.4, 10.8];
            labelText = 'Pengembalian Modal (Juta IDR)';
            borderColor = '#2E7D32';
            bgColor = 'rgba(46, 125, 50, 0.05)';
        } else if (type === 'pertumbuhanInvestor') {
            labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
            data = [3, 5, 6, 8, 10, 11, 12];
            labelText = 'Jumlah Investor Terdaftar';
            borderColor = '#C5A880';
            bgColor = 'rgba(197, 168, 128, 0.05)';
        } else {
            labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
            data = [2.4, 3.1, 4.0, 5.2, 7.8, 10.2, 12.4];
            labelText = 'Pendapatan Platform (Juta IDR)';
        }

        return {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: labelText,
                    data: data,
                    borderColor: borderColor,
                    backgroundColor: bgColor,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            font: { family: 'Poppins', size: 10, weight: 'bold' }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: { font: { family: 'Poppins', size: 9 } }
                    },
                    x: {
                        ticks: { font: { family: 'Poppins', size: 9 } }
                    }
                }
            }
        };
    }

    // MANAJEMEN INVESTOR
    let investorFilter = 'all';

    function renderInvestorsList() {
        const body = document.getElementById('investorsTableBody');
        body.innerHTML = '';

        let list = dbUsers;
        if (investorFilter !== 'all') {
            list = list.filter(u => u.status === investorFilter);
        }

        if (list.length === 0) {
            body.innerHTML = `
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500 font-bold uppercase tracking-wider">
                        Tidak ada investor terdaftar.
                    </td>
                </tr>
            `;
            return;
        }

        list.forEach(u => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            
            // Calculate total investment amount
            const totalInvested = dbPendingInvestments
                .filter(i => i.user_id === u.id && i.status === 'Aktif')
                .reduce((sum, item) => sum + item.amount, 0);

            const avatar = u.photo || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&q=80';
            
            row.innerHTML = `
                <td class="p-4">
                    <img src="${avatar}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-gray-100 shadow-sm">
                </td>
                <td class="p-4 text-black font-extrabold">${u.name}</td>
                <td class="p-4">${u.email}</td>
                <td class="p-4">${u.phone_number || '-'}</td>
                <td class="p-4 text-brand-red font-bold">${formatRupiah(totalInvested)}</td>
                <td class="p-4">
                    <span class="px-2.5 py-0.5 bg-emerald-50 text-brand-green border border-emerald-100 rounded text-[9px] font-bold uppercase">
                        ${u.role === 'investor' ? 'Mitra' : 'User'}
                    </span>
                </td>
                <td class="p-4 flex items-center justify-center space-x-2 pt-5">
                    <button onclick="window.showToast('Fitur edit akun: ${u.name}', 'warning')" class="bg-white border border-gray-200 text-black hover:bg-gray-50 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Edit</button>
                    <button onclick="window.showToast('Akun ${u.name} dinonaktifkan.', 'error')" class="bg-brand-red text-white hover:bg-red-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Nonaktifkan</button>
                </td>
            `;
            body.appendChild(row);
        });
    }

    function filterInvestorTable() {
        const query = document.getElementById('searchInvestorInput').value.toLowerCase();
        const rows = document.querySelectorAll('#investorsTableBody tr');
        rows.forEach(r => {
            const name = r.children[1]?.textContent.toLowerCase() || '';
            const email = r.children[2]?.textContent.toLowerCase() || '';
            if (name.includes(query) || email.includes(query)) {
                r.classList.remove('hidden');
            } else {
                r.classList.add('hidden');
            }
        });
    }

    function setInvestorFilter(filter) {
        investorFilter = filter;
        ['all', 'active', 'unverified'].forEach(f => {
            const el = document.getElementById('btn-filt-' + f);
            if (el) {
                el.className = "bg-gray-100 text-gray-700 font-bold text-[9px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider";
            }
        });
        const activeBtn = document.getElementById('btn-filt-' + (filter === 'all' ? 'all' : filter === 'Aktif' ? 'active' : 'unverified'));
        if (activeBtn) {
            activeBtn.className = "bg-brand-red text-white font-bold text-[9px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider";
        }
        renderInvestorsList();
    }

    // MANAJEMEN PROYEK
    function renderProjectsList() {
        const body = document.getElementById('projectListTableBody');
        body.innerHTML = '';

        if (dbProjects.length === 0) {
            body.innerHTML = `
                <tr>
                    <td colspan="10" class="p-8 text-center text-gray-500 font-bold uppercase tracking-wider">
                        Belum ada proyek ditambahkan.
                    </td>
                </tr>
            `;
            return;
        }

        dbProjects.forEach(p => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            
            const progressPercent = Math.min(100, Math.round((p.gathered_funding / p.target_funding) * 100));
            const progressColor = progressPercent >= 100 ? 'bg-brand-green' : 'bg-brand-red';

            row.innerHTML = `
                <td class="p-4">
                    <div class="w-8 h-8 rounded-full bg-brand-light flex items-center justify-center font-extrabold text-[10px] border border-gray-100 text-brand-dark uppercase">${p.logo || 'KS'}</div>
                </td>
                <td class="p-4 text-black font-extrabold">
                    <div>${p.name}</div>
                    <div class="text-[8px] text-gray-400 font-semibold font-mono">${p.risk_level} Risk</div>
                </td>
                <td class="p-4 text-gray-500 uppercase font-mono">${p.category}</td>
                <td class="p-4 text-black font-extrabold">${formatRupiah(p.target_funding)}</td>
                <td class="p-4 text-brand-green font-extrabold">${formatRupiah(p.gathered_funding)}</td>
                <td class="p-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-16 bg-gray-100 rounded-full h-1.5 overflow-hidden">
                            <div class="${progressColor} h-1.5" style="width: ${progressPercent}%"></div>
                        </div>
                        <span class="font-mono text-[9px] font-extrabold text-black">${progressPercent}%</span>
                    </div>
                </td>
                <td class="p-4 text-brand-green font-extrabold">${p.roi}%</td>
                <td class="p-4 font-mono font-bold">${p.duration_months} Bln</td>
                <td class="p-4">
                    <span class="px-2 py-0.5 bg-brand-light text-brand-dark border border-gray-150 rounded text-[9px] font-bold uppercase">
                        ${p.status}
                    </span>
                </td>
                <td class="p-4 flex items-center justify-center space-x-2 pt-6">
                    <button onclick="window.showToast('Fitur edit proyek ${p.name}', 'warning')" class="bg-white border border-gray-200 text-black hover:bg-gray-50 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Edit</button>
                    <button onclick="window.showToast('Proyek berhasil dinonaktifkan.', 'error')" class="bg-brand-red text-white hover:bg-red-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Hapus</button>
                </td>
            `;
            body.appendChild(row);
        });
    }

    function openAddProjectModal() {
        document.getElementById('projectFormModal').classList.remove('hidden');
    }

    function closeProjectModal() {
        document.getElementById('projectFormModal').classList.add('hidden');
    }

    function saveProject(e) {
        e.preventDefault();
        const form = document.getElementById('projectForm');
        const formData = new FormData();
        
        formData.append('name', document.getElementById('formProjName').value);
        formData.append('category', document.getElementById('formProjCategory').value);
        formData.append('target_funding', document.getElementById('formProjTarget').value);
        formData.append('duration_months', document.getElementById('formProjDuration').value);
        formData.append('roi', document.getElementById('formProjRoi').value);
        formData.append('description', document.getElementById('formProjDesc').value);
        formData.append('risk_level', document.getElementById('formProjRisk').value);
        
        const thumb = document.getElementById('formProjThumbnail').files[0];
        const cover = document.getElementById('formProjCover').files[0];
        if (thumb) formData.append('thumbnail', thumb);
        if (cover) formData.append('cover', cover);

        fetch("{{ route('admin.project.add') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                dbProjects.push(data.project);
                renderProjectsList();
                closeProjectModal();
                form.reset();
            } else {
                window.showToast('⚠ Gagal menambahkan proyek.', 'error');
            }
        })
        .catch(err => {
            window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
        });
    }

    // VERIFIKASI PEMBAYARAN
    function renderVerificationList() {
        const body = document.getElementById('verifikasiTableBody');
        body.innerHTML = '';

        const list = dbPendingInvestments;
        if (list.length === 0) {
            body.innerHTML = `
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500 font-bold uppercase tracking-wider">
                        Tidak ada pengajuan verifikasi pembayaran baru.
                    </td>
                </tr>
            `;
            return;
        }

        list.forEach(inv => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            
            const dateStr = new Date(inv.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            const user = inv.user ? inv.user.name : 'Unknown';
            const proj = inv.project ? inv.project.name : 'Unknown';
            const hasProof = inv.proof_file ? true : false;
            
            row.innerHTML = `
                <td class="p-4 font-mono">${dateStr}</td>
                <td class="p-4 text-black font-extrabold">${user}</td>
                <td class="p-4 font-bold text-gray-700">${proj}</td>
                <td class="p-4 text-brand-red font-extrabold">${formatRupiah(inv.amount)}</td>
                <td class="p-4 text-center">
                    ${hasProof ? `<button onclick="openImagePopup(${inv.id})" class="text-[9px] font-extrabold text-brand-gold hover:underline uppercase tracking-wider">Buka Bukti</button>` : `<span class="text-gray-400">-</span>`}
                </td>
                <td class="p-4">
                    <span class="px-2 py-0.5 ${inv.status === 'Aktif' ? 'bg-emerald-50 text-brand-green border border-emerald-100' : inv.status === 'Ditolak' ? 'bg-red-50 text-brand-red border border-red-100' : 'bg-yellow-50 text-amber-600 border border-yellow-100'} rounded text-[9px] font-bold uppercase">
                        ${inv.status}
                    </span>
                </td>
                <td class="p-4 flex items-center justify-center space-x-2 pt-6">
                    ${inv.status === 'Menunggu Verifikasi' ? `
                        <button onclick="verifyPayment(event, ${inv.id}, 'Setujui')" class="bg-brand-green text-white hover:bg-green-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Setujui</button>
                        <button onclick="openPaymentRejectModal(${inv.id})" class="bg-brand-red text-white hover:bg-red-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Tolak</button>
                    ` : `<span class="text-gray-400 text-[10px] font-bold">SELESAI</span>`}
                </td>
            `;
            body.appendChild(row);
        });
    }

    function verifyPayment(event, id, action) {
        event.stopPropagation();
        
        fetch(`/admin/payment/verify/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action: action })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                const inv = dbPendingInvestments.find(i => i.id === id);
                if (inv) inv.status = action === 'Setujui' ? 'Aktif' : 'Ditolak';
                renderVerificationList();
                renderDashboardData();
            } else {
                window.showToast('⚠ Gagal memverifikasi.', 'error');
            }
        });
    }

    function openImagePopup(id) {
        const inv = dbPendingInvestments.find(i => i.id === id);
        if (!inv) return;
        
        document.getElementById('popupInvestorName').textContent = inv.user ? inv.user.name : '-';
        document.getElementById('popupProjectName').textContent = inv.project ? inv.project.name : '-';
        document.getElementById('popupInvestAmount').textContent = formatRupiah(inv.amount);
        document.getElementById('popupUploadDate').textContent = new Date(inv.created_at).toLocaleString('id-ID');
        document.getElementById('popupFileName').textContent = inv.proof_file.split('/').pop();
        document.getElementById('popupFileSize').textContent = "Unknown";
        document.getElementById('popupVerifyStatus').textContent = inv.status;
        
        const fileUrl = inv.proof_file_url || inv.proof_file;
        document.getElementById('popupImgSrc').src = fileUrl;
        document.getElementById('popupDownloadBtn').href = fileUrl;
        document.getElementById('popupOpenBtn').href = fileUrl;
        
        document.getElementById('imagePopupModal').classList.remove('hidden');
    }

    function closeImagePopup() {
        document.getElementById('imagePopupModal').classList.add('hidden');
    }

    function openPaymentRejectModal(id) {
        const inv = dbPendingInvestments.find(i => i.id === id);
        if (!inv) return;

        document.getElementById('rejectPaymentId').value = id;
        document.getElementById('rejectPaymentInvestorName').textContent = inv.user ? inv.user.name : '-';
        document.getElementById('rejectPaymentProjectName').textContent = inv.project ? inv.project.name : '-';
        document.getElementById('rejectPaymentAmount').textContent = formatRupiah(inv.amount);
        document.getElementById('rejectPaymentReason').value = '';
        
        document.getElementById('paymentRejectModal').classList.remove('hidden');
    }

    function closePaymentRejectModal() {
        document.getElementById('paymentRejectModal').classList.add('hidden');
    }

    function submitPaymentRejection(e) {
        e.preventDefault();
        const id = document.getElementById('rejectPaymentId').value;
        const reason = document.getElementById('rejectPaymentReason').value;

        fetch(`/admin/payment/verify/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action: 'Tolak', reason: reason })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                const inv = dbPendingInvestments.find(i => i.id === parseInt(id));
                if (inv) inv.status = 'Ditolak';
                renderVerificationList();
                renderDashboardData();
                closePaymentRejectModal();
            } else {
                window.showToast('⚠ Gagal memproses penolakan.', 'error');
            }
        });
    }
</script>
@endsection
