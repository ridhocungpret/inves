@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 7: LAPORAN KEUANGAN -->
<!-- ============================================== -->
<div id="tab-content-keuangan" class="tab-pane space-y-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Laporan Keuangan Platform MBA</h2>
            <p class="text-[10px] text-gray-500">Unduh laporan rekonsiliasi kas, dana kelolaan investor, dan perolehan komisi platform.</p>
        </div>
        <div class="flex items-center space-x-3 w-full sm:w-auto">
            <div class="flex items-center space-x-2">
                <span class="text-[9px] text-gray-500 font-extrabold uppercase shrink-0">Filter:</span>
                <select onchange="initCharts(this.value)" class="bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-red text-black font-extrabold cursor-pointer">
                    <option value="Monthly">Bulanan</option>
                    <option value="Daily">Harian</option>
                    <option value="Weekly">Mingguan</option>
                    <option value="Yearly">Tahunan</option>
                </select>
            </div>
            <button onclick="window.showToast('✔ Mengekspor Laporan Excel...', 'success')" class="bg-white border border-gray-200 text-black hover:bg-gray-50 font-bold text-xs px-4 py-2.5 rounded-xl transition-all">Export Excel</button>
            <button onclick="window.showToast('✔ Mengekspor Laporan PDF...', 'success')" class="bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow-md">Export PDF</button>
        </div>
    </div>

    <!-- Financial Statistics Card -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="premium-card bg-white p-5 space-y-2">
            <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Investasi (Dana Masuk)</span>
            <h3 id="finDanaMasuk" class="text-lg font-extrabold text-black">Rp0</h3>
        </div>
        <div class="premium-card bg-white p-5 space-y-2">
            <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total Dana Keluar (Bagi Hasil & Refund)</span>
            <h3 id="finDanaKeluar" class="text-lg font-extrabold text-brand-red">Rp0</h3>
        </div>
        <div class="premium-card bg-white p-5 space-y-2">
            <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Total ROI Dibayarkan</span>
            <h3 id="finTotalRoiPaid" class="text-lg font-extrabold text-brand-green">Rp0</h3>
        </div>
        <div class="premium-card bg-white p-5 space-y-2">
            <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Fee Pendapatan Platform (2%)</span>
            <h3 id="finPlatformFee" class="text-lg font-extrabold text-black">Rp0</h3>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="premium-card bg-white p-6 space-y-4">
            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Grafik Nilai Investasi</h3>
            <div class="h-64 relative">
                <canvas id="investChartCanvas"></canvas>
            </div>
        </div>
        <div class="premium-card bg-white p-6 space-y-4">
            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Grafik ROI Dibagikan</h3>
            <div class="h-64 relative">
                <canvas id="roiChartCanvas"></canvas>
            </div>
        </div>
        <div class="premium-card bg-white p-6 space-y-4">
            <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Grafik Frekuensi Transaksi</h3>
            <div class="h-64 relative">
                <canvas id="txChartCanvas"></canvas>
            </div>
        </div>
    </div>

    <!-- Ledger logs -->
    <div class="premium-card bg-white p-6 space-y-4">
        <h3 class="text-xs font-extrabold text-black uppercase tracking-wider">Mutasi Kas Ritel Terpusat</h3>
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Keterangan Jurnal</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3 text-right">Debit (Masuk)</th>
                        <th class="p-3 text-right">Kredit (Keluar)</th>
                    </tr>
                </thead>
                <tbody id="ledgerTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                    <!-- Dynamic ledger records -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let roiChart = null;
    let investChart = null;
    let txChart = null;

    function initPage() {
        renderFinancialReport();
        initCharts('Monthly');
    }

    function renderFinancialReport() {
        const totalInvested = dbPendingInvestments.filter(i => i.status === 'Aktif').reduce((sum, item) => sum + item.amount, 0);
        const totalReturned = dbActivities.filter(a => a.type === 'ROI' || a.type === 'Pengembalian Modal').reduce((sum, item) => sum + Math.abs(item.amount), 0);
        const totalRoiPaid = dbActivities.filter(a => a.type === 'ROI').reduce((sum, item) => sum + Math.abs(item.amount), 0);
        const platformFee = totalInvested * 0.02;

        document.getElementById('finDanaMasuk').textContent = formatRupiah(totalInvested);
        document.getElementById('finDanaKeluar').textContent = formatRupiah(totalReturned);
        document.getElementById('finTotalRoiPaid').textContent = formatRupiah(totalRoiPaid);
        document.getElementById('finPlatformFee').textContent = formatRupiah(platformFee);

        const ledger = document.getElementById('ledgerTableBody');
        if (!ledger) return;
        ledger.innerHTML = '';

        if (dbActivities.length === 0) {
            ledger.innerHTML = `
                <tr>
                    <td colspan="5" class="p-3 text-center text-gray-500 font-bold">Belum ada transaksi mutasi kas.</td>
                </tr>
            `;
            return;
        }

        dbActivities.forEach(t => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50";
            const isPositive = t.amount > 0;
            const dateStr = new Date(t.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            
            row.innerHTML = `
                <td class="p-3 text-gray-700 font-mono">${dateStr}</td>
                <td class="p-3 text-black font-extrabold">${t.description}</td>
                <td class="p-3 uppercase text-gray-500">${t.type}</td>
                <td class="p-3 text-right text-brand-green font-bold">${isPositive ? '+' + formatRupiah(t.amount) : '-'}</td>
                <td class="p-3 text-right text-brand-red font-bold">${!isPositive ? formatRupiah(Math.abs(t.amount)) : '-'}</td>
            `;
            ledger.appendChild(row);
        });
    }

    function initCharts(filterType = 'Monthly') {
        const ctxRoi = document.getElementById('roiChartCanvas');
        const ctxInvest = document.getElementById('investChartCanvas');
        const ctxTx = document.getElementById('txChartCanvas');

        if (!ctxRoi || !ctxInvest || !ctxTx) return;

        if (roiChart) roiChart.destroy();
        if (investChart) investChart.destroy();
        if (txChart) txChart.destroy();

        let labels = [];
        let roiData = [];
        let investData = [];
        let txData = [];

        if (filterType === 'Daily') {
            labels = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            roiData = [200000, 150000, 300000, 450000, 100000, 250000, 400000];
            investData = [5000000, 10000000, 0, 15000000, 5000000, 0, 20000000];
            txData = [2, 4, 1, 5, 2, 0, 6];
        } else if (filterType === 'Weekly') {
            labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
            roiData = [1200000, 800000, 1500000, 2100000];
            investData = [40000000, 15000000, 30000000, 60000000];
            txData = [12, 8, 15, 22];
        } else if (filterType === 'Yearly') {
            labels = ['2023', '2024', '2025', '2026'];
            roiData = [25000000, 45000000, 78000000, 120000000];
            investData = [150000000, 320000000, 540000000, 890000000];
            txData = [80, 150, 210, 340];
        } else { // Monthly
            labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            roiData = [5000000, 4500000, 6000000, 7500000, 8000000, 9500000, 11000000, 12500000, 10000000, 13000000, 14000000, 15000000];
            investData = [50000000, 40000000, 65000000, 80000000, 120000000, 95000000, 110000000, 150000000, 130000000, 170000000, 190000000, 210000000];
            txData = [12, 10, 15, 18, 25, 20, 22, 30, 28, 34, 38, 42];
        }

        investChart = new Chart(ctxInvest, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Nilai Investasi (Rp)',
                    data: investData,
                    borderColor: '#D32F2F',
                    backgroundColor: 'rgba(211,47,47,0.05)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        roiChart = new Chart(ctxRoi, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total ROI Dibagikan (Rp)',
                    data: roiData,
                    backgroundColor: '#2E7D32'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        txChart = new Chart(ctxTx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Frekuensi Transaksi',
                    data: txData,
                    borderColor: '#C5A880',
                    backgroundColor: 'rgba(197,168,128,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
</script>
@endsection
