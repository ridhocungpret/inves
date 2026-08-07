<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Buku Tabungan - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-brand-dark antialiased selection:bg-brand-red selection:text-white" onload="loadBukuTabungan()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            <!-- SIDEBAR (w-[250px], menu height 50px, icons 20px) -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-6 space-y-6 flex-1">
                    
                    <!-- Balance Summary -->
                    <div class="premium-card bg-white p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="space-y-1">
                            <span class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Saldo Tabungan Ritel</span>
                            <h2 class="text-xl font-extrabold text-black" id="tabunganBalanceVal">Rp12.450.000</h2>
                            <p class="text-[10px] text-gray-700">Saldo siap ditarik ke rekening terdaftar Anda</p>
                        </div>
                        <div class="flex space-x-2 w-full sm:w-auto">
                            <button onclick="window.showToast('✔ Mengekspor laporan tabungan Excel...', 'success')" class="flex-1 sm:flex-none bg-white border border-gray-200 hover:bg-gray-50 text-black font-bold text-xs px-4 py-2.5 rounded-xl transition-all">Export Excel</button>
                            <button onclick="window.showToast('✔ Mengekspor laporan tabungan PDF...', 'success')" class="flex-1 sm:flex-none bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow-md">Export PDF</button>
                        </div>
                    </div>

                    <!-- Mutasi List & Filter -->
                    <div class="premium-card bg-white p-6 space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <h3 class="text-xs font-bold text-black uppercase tracking-wider">Riwayat Mutasi Saldo</h3>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-semibold text-gray-700">Filter Bulan:</span>
                                <select id="monthFilter" onchange="renderMutations()" class="bg-white border border-gray-200 rounded-xl px-2 py-1.5 text-xs focus:outline-none focus:border-brand-red text-black font-bold">
                                    <option value="all">Semua</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Mei">Mei</option>
                                </select>
                            </div>
                        </div>

                        <div class="overflow-x-auto w-full">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-50">
                                        <th class="p-3">Tanggal</th>
                                        <th class="p-3">Deskripsi Transaksi</th>
                                        <th class="p-3">Tipe</th>
                                        <th class="p-3 text-right font-bold">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody id="mutasiTableBody" class="divide-y divide-gray-50">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            const dbLedgers = @json($ledgers);
            const dbBalance = @json($balance);

            function loadBukuTabungan() {
                document.getElementById('tabunganBalanceVal').textContent = "Rp" + dbBalance.toLocaleString('id-ID');
                renderMutations();
            }

            function renderMutations() {
                const body = document.getElementById('mutasiTableBody');
                body.innerHTML = '';

                dbLedgers.forEach(m => {
                    const row = document.createElement('tr');
                    row.className = "hover:bg-brand-light/50";
                    
                    const isPositive = m.amount > 0;
                    const formatAmt = (isPositive ? '+Rp' : '-Rp') + Math.abs(m.amount).toLocaleString('id-ID');
                    const dateStr = new Date(m.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                    
                    row.innerHTML = `
                        <td class="p-3 text-gray-700">${dateStr}</td>
                        <td class="p-3 text-black font-semibold">${m.description}</td>
                        <td class="p-3 ${isPositive ? 'text-brand-green' : 'text-brand-red'} font-bold">${m.type}</td>
                        <td class="p-3 text-right ${isPositive ? 'text-brand-green' : 'text-brand-red'} font-bold">${formatAmt}</td>
                    `;
                    body.appendChild(row);
                });
            }
        </script>
    </body>
</html>
