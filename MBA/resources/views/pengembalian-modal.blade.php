<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pengembalian Modal - MBA (Management Braint App)</title>

        <!-- Google Fonts: Poppins -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                            sans: ['Poppins', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
            .sidebar-link-active {
                background: linear-gradient(90deg, rgba(251,191,36,0.06) 0%, rgba(197,168,128,0.06) 50%, rgba(211,47,47,0.06) 100%);
                color: #D32F2F;
                border-left: 4px solid #C5A880;
                font-weight: 700 !important;
            }
            .premium-card {
                border-radius: 14px;
                box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03), 0 2px 8px -1px rgba(0,0,0,0.02);
                border: 1px solid #f3f4f6;
            }
        </style>
    </head>
            
        <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="initPayouts()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            <!-- SIDEBAR -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- BODY -->
                <main class="p-6 md:p-8 space-y-8 flex-1">
                    
                    <div>
                        <h2 class="text-xl font-bold text-black">Progress Pengembalian Modal</h2>
                        <p class="text-xs text-gray-700 mt-1">Pantau rincian pengembalian dana modal investasi beserta realisasi bagi hasil proyek bisnis Anda.</p>
                    </div>

                    <!-- CARD RINGKASAN -->
                    <section class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="premium-card bg-white p-6 space-y-2">
                            <p class="text-[10px] text-gray-700 font-bold uppercase">Total Modal Investasi</p>
                            <h3 class="text-lg font-extrabold text-black" id="payoutTotalModal">Rp120.000.000</h3>
                        </div>
                        <div class="premium-card bg-white p-6 space-y-2">
                            <p class="text-[10px] text-gray-700 font-bold uppercase">Sudah Dikembangkan</p>
                            <h3 class="text-lg font-extrabold text-brand-green" id="payoutTotalReturned">Rp35.800.000</h3>
                        </div>
                        <div class="premium-card bg-white p-6 space-y-2">
                            <p class="text-[10px] text-gray-700 font-bold uppercase">Sisa Modal Terhutang</p>
                            <h3 class="text-lg font-extrabold text-black" id="payoutTotalSisa">Rp84.200.000</h3>
                        </div>
                        <div class="premium-card bg-white p-6 space-y-2">
                            <p class="text-[10px] text-gray-700 font-bold uppercase">Rata-rata ROI</p>
                            <h3 class="text-lg font-extrabold text-brand-green">14.8% p.a.</h3>
                        </div>
                    </section>

                    <!-- DAFTAR PENGEMBALIAN & DETAILED SIDE PANEL -->
                    <div class="grid lg:grid-cols-12 gap-8">
                        
                        <!-- List Cards (Left) -->
                        <div class="lg:col-span-8 space-y-4" id="payoutsListContainer">
                            <!-- Populated dynamically -->
                        </div>

                        <!-- Detailed Panel Container (Right) -->
                        <div class="lg:col-span-4 bg-white p-6 rounded-[14px] border border-gray-100 shadow-sm space-y-6" id="detailPanel">
                            <div class="text-center py-12 text-gray-700" id="detailPlaceholder">
                                <svg class="w-10 h-10 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                <p class="text-xs font-bold">Pilih salah satu proyek untuk melihat rincian pengembalian modal detail.</p>
                            </div>

                            <!-- Panel content hidden by default -->
                            <div class="hidden space-y-6" id="detailContent">
                                <div class="flex items-center space-x-3 border-b border-gray-50 pb-4">
                                    <div id="detLogo" class="w-10 h-10 rounded-xl bg-brand-red/10 text-brand-red flex items-center justify-center font-bold text-base"></div>
                                    <div>
                                        <h4 id="detName" class="font-bold text-xs text-black"></h4>
                                        <p id="detCompany" class="text-[9px] text-gray-700"></p>
                                    </div>
                                </div>

                                <!-- Stats info -->
                                <div class="grid grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <p class="text-[9px] text-gray-700 uppercase">Modal Investasi</p>
                                        <p id="detModal" class="font-bold"></p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] text-gray-700 uppercase">Imbal Hasil (ROI)</p>
                                        <p id="detRoi" class="font-bold text-brand-green"></p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] text-gray-700 uppercase">Keuntungan Diterima</p>
                                        <p id="detProfit" class="font-bold text-brand-green"></p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] text-gray-700 uppercase">Sisa Modal Pokok</p>
                                        <p id="detSisa" class="font-bold"></p>
                                    </div>
                                    <div class="col-span-2">
                                        <p class="text-[9px] text-gray-700 uppercase">Jatuh Tempo Kontrak</p>
                                        <p id="detDueDate" class="font-bold text-brand-red"></p>
                                    </div>
                                </div>

                                <!-- Progress Bar detail -->
                                <div class="space-y-1">
                                    <div class="flex justify-between text-[10px] font-bold">
                                        <span>Progress Pengembalian</span>
                                        <span id="detProgVal"></span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                        <div id="detProgBar" class="bg-brand-red h-full"></div>
                                    </div>
                                </div>

                                <!-- Klaim Button -->
                                <div id="claimContainer" class="pt-2">
                                    <!-- Populated by JS -->
                                </div>

                                <!-- Histori Pembayaran -->
                                <div class="space-y-3">
                                    <h4 class="font-bold text-xs text-black">Riwayat Pengembalian</h4>
                                    <div class="space-y-2 text-[10px]" id="payoutHistoryContainer">
                                        <!-- History items -->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </main>

            </div>

        </div>

        <script>
            const defaultPayouts = @json($payouts);

            let activeIndex = null;

            function initPayouts() {
                localStorage.setItem('payouts_list', JSON.stringify(defaultPayouts));
                renderPayouts();
            }

            function getPayouts() {
                return JSON.parse(localStorage.getItem('payouts_list') || '[]');
            }

            function renderPayouts() {
                const list = getPayouts();
                const container = document.getElementById('payoutsListContainer');
                container.innerHTML = '<h3 class="font-bold text-sm text-black">Daftar Proyek & Status Pengembalian</h3>';

                if (list.length === 0) {
                    container.innerHTML += `
                        <div class="bg-white p-8 rounded-[14px] border border-gray-100 text-center text-xs text-gray-500 font-extrabold uppercase tracking-wider py-12">
                            💼 Anda belum memiliki portofolio investasi aktif untuk dipantau pengembalian modalnya.
                        </div>
                    `;
                    document.getElementById('payoutTotalModal').textContent = "Rp0";
                    document.getElementById('payoutTotalReturned').textContent = "Rp0";
                    document.getElementById('payoutTotalSisa').textContent = "Rp0";
                    return;
                }

                let totalModal = 0;
                let totalRet = 0;

                list.forEach((p, idx) => {
                    totalModal += p.initial;
                    totalRet += p.returned;

                    const card = document.createElement('div');
                    card.className = "bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm space-y-4 hover:shadow-md transition-shadow cursor-pointer";
                    card.onclick = () => selectPayout(idx);
                    
                    const isDone = p.progress === '100%';
                    
                    card.innerHTML = `
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl bg-brand-red/10 text-brand-red flex items-center justify-center font-bold text-base">${p.logo}</div>
                                <div>
                                    <h4 class="font-bold text-xs text-black">${p.title}</h4>
                                    <p class="text-[10px] text-gray-700">${p.company}</p>
                                </div>
                            </div>
                            <span class="w-fit px-3 py-1 ${isDone ? 'bg-green-50 text-brand-green' : 'bg-yellow-50 text-amber-600'} rounded text-[9px] font-bold uppercase">${isDone ? 'Selesai' : 'Sedang Berjalan'}</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs font-bold border-t border-b border-gray-50 py-3">
                            <div>
                                <p class="text-[9px] text-gray-700 uppercase">Modal Awal</p>
                                <p class="font-bold text-black">Rp${p.initial.toLocaleString('id-ID')}</p>
                            </div>
                            <div>
                                <p class="text-[9px] text-gray-700 uppercase">Telah Kembali</p>
                                <p class="text-brand-green font-bold">Rp${p.returned.toLocaleString('id-ID')}</p>
                            </div>
                            <div>
                                <p class="text-[9px] text-gray-700 uppercase">Sisa Modal</p>
                                <p class="font-bold text-black">Rp${p.sisa.toLocaleString('id-ID')}</p>
                            </div>
                            <div>
                                <p class="text-[9px] text-gray-700 uppercase">Estimasi ROI</p>
                                <p class="text-brand-green font-bold">${p.roi}% p.a.</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <div class="w-full flex items-center space-x-4">
                                <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                    <div class="bg-brand-red h-full" style="width: ${p.progress}"></div>
                                </div>
                                <span class="text-xs font-bold text-black shrink-0">${p.progress}</span>
                            </div>
                            <button class="bg-brand-light hover:bg-brand-red hover:text-white text-black text-[10px] font-bold px-4 py-2 rounded-xl transition-all whitespace-nowrap">Lihat Rincian</button>
                        </div>
                    `;
                    container.appendChild(card);
                });

                document.getElementById('payoutTotalModal').textContent = "Rp" + totalModal.toLocaleString('id-ID');
                document.getElementById('payoutTotalReturned').textContent = "Rp" + totalRet.toLocaleString('id-ID');
                document.getElementById('payoutTotalSisa').textContent = "Rp" + (totalModal - totalRet).toLocaleString('id-ID');

                // Re-render selected details if active
                if (activeIndex !== null) {
                    showDetailsPanel(activeIndex);
                }
            }

            function selectPayout(idx) {
                activeIndex = idx;
                showDetailsPanel(idx);
            }

            function showDetailsPanel(idx) {
                const list = getPayouts();
                const p = list[idx];

                document.getElementById('detailPlaceholder').classList.add('hidden');
                document.getElementById('detailContent').classList.remove('hidden');

                document.getElementById('detLogo').textContent = p.logo;
                document.getElementById('detName').textContent = p.title;
                document.getElementById('detCompany').textContent = p.company;
                document.getElementById('detModal').textContent = "Rp" + p.initial.toLocaleString('id-ID');
                document.getElementById('detRoi').textContent = p.roi + "% p.a.";
                document.getElementById('detProfit').textContent = "Rp" + p.profit.toLocaleString('id-ID');
                document.getElementById('detSisa').textContent = "Rp" + p.sisa.toLocaleString('id-ID');
                document.getElementById('detDueDate').textContent = p.due_date;
                document.getElementById('detProgVal').textContent = p.progress;
                document.getElementById('detProgBar').style.width = p.progress;

                // Render Payout Claim Button
                const btnContainer = document.getElementById('claimContainer');
                btnContainer.innerHTML = '';

                if (p.claimable > 0 && !p.claimed) {
                    const btn = document.createElement('button');
                    btn.className = "w-full bg-brand-green hover:bg-green-700 text-white font-bold py-3 rounded-xl text-xs shadow-lg transition-all text-center uppercase tracking-wide";
                    btn.textContent = `Klaim Bagi Hasil (Rp${p.claimable.toLocaleString('id-ID')})`;
                    btn.onclick = () => claimPayout(idx);
                    btnContainer.appendChild(btn);
                } else if (p.claimed && p.claimable > 0) {
                    btnContainer.innerHTML = `<div class="text-center py-2 bg-gray-50 border border-gray-100 text-brand-green font-bold text-xs rounded-xl uppercase">Telah Diklaim Ke Buku Tabungan</div>`;
                }

                // Render history
                const hist = document.getElementById('payoutHistoryContainer');
                hist.innerHTML = '';

                if (p.returned > 0) {
                    const item = document.createElement('div');
                    item.className = "flex justify-between p-2.5 bg-brand-light rounded-xl";
                    item.innerHTML = `
                        <div>
                            <p class="font-bold text-black">Bagi Hasil Berhasil Dicairkan</p>
                            <p class="text-gray-700">Terkirim ke Buku Tabungan</p>
                        </div>
                        <span class="font-bold text-brand-green">+Rp${p.returned.toLocaleString('id-ID')}</span>
                    `;
                    hist.appendChild(item);
                } else {
                    hist.innerHTML = `<p class="text-[10px] text-gray-700 text-center py-4">Belum ada riwayat pengembalian.</p>`;
                }
            }

            // Toast notification helper
            document.write('<script src="/js/toast.js"><\\/script>');

            function claimPayout(idx) {
                let list = getPayouts();
                const p = list[idx];

                const claimAmount = p.claimable;
                p.claimed = true;
                p.returned += claimAmount;
                p.sisa = Math.max(0, p.sisa - claimAmount);
                p.progress = Math.round((p.returned / p.initial) * 100) + "%";

                // Re-save payouts list
                localStorage.setItem('payouts_list', JSON.stringify(list));

                // 1. Add claim to Wallet Balance
                let wallet_balance = parseFloat(localStorage.getItem('wallet_balance') || '12450000');
                localStorage.setItem('wallet_balance', (wallet_balance + claimAmount).toString());

                // 2. Add claim to Total Returns
                let total_returns = parseFloat(localStorage.getItem('total_returns') || '35800000');
                localStorage.setItem('total_returns', (total_returns + claimAmount).toString());

                // 3. Add transaction record to Buku Tabungan mutations
                let mutasi = JSON.parse(localStorage.getItem('mutasi_saldo_list') || '[]');
                const date = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                mutasi.unshift({
                    date: date,
                    desc: `Pencairan Bagi Hasil Proyek ${p.title}`,
                    type: 'Pengembalian',
                    amount: claimAmount
                });
                localStorage.setItem('mutasi_saldo_list', JSON.stringify(mutasi));

                // Re-render
                window.showToast('✔ Bagi hasil berhasil diklaim dan langsung masuk ke Buku Tabungan Anda!', 'success');
                renderPayouts();
            }
        </script>
    </body>
</html>
