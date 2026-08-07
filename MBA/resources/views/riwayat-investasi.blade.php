<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Riwayat Investasi - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-brand-dark antialiased selection:bg-brand-red selection:text-white" onload="initHistory()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-6 space-y-6 flex-1">
                    
                    <div class="premium-card bg-white overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-brand-light text-[10px] text-gray-400 font-bold uppercase tracking-wider border-b border-gray-100">
                                    <tr>
                                        <th class="p-4">Tanggal</th>
                                        <th class="p-4">Nama Proyek</th>
                                        <th class="p-4">Nominal</th>
                                        <th class="p-4">ROI</th>
                                        <th class="p-4">Pengembalian Modal</th>
                                        <th class="p-4">Durasi</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 font-medium" id="historyTableBody">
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
            function initHistory() {
                renderRiwayat();
            }

            const dbInvestments = @json($investments);

            function renderRiwayat() {
                const body = document.getElementById('historyTableBody');
                body.innerHTML = '';

                dbInvestments.forEach(item => {
                    const row = document.createElement('tr');
                    row.className = "hover:bg-brand-light/50 transition-colors";
                    
                    let badgeClass = 'bg-emerald-50 text-brand-green border-emerald-100';
                    if (item.status === 'Menunggu Verifikasi') {
                        badgeClass = 'bg-amber-50 text-amber-600 border-amber-100';
                    } else if (item.status === 'Ditolak') {
                        badgeClass = 'bg-rose-50 text-rose-600 border-rose-100';
                    }

                    const dateStr = new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

                    row.innerHTML = `
                        <td class="p-4 text-gray-700">${dateStr}</td>
                        <td class="p-4 font-bold text-black">${item.project.name}</td>
                        <td class="p-4 text-brand-red font-bold">Rp${item.amount.toLocaleString('id-ID')}</td>
                        <td class="p-4 text-brand-green font-bold">${item.project.roi}% p.a.</td>
                        <td class="p-4 text-gray-700">Rp0</td>
                        <td class="p-4 text-gray-700">${item.project.duration_months} Bulan</td>
                        <td class="p-4"><span class="px-2 py-0.5 rounded-full text-[9px] font-bold border uppercase ${badgeClass}">${item.status}</span></td>
                        <td class="p-4 text-right">
                            <a href="/bursa-proyek/${item.project_id}" class="text-brand-red hover:underline font-bold">Detail</a>
                        </td>
                    `;
                    body.appendChild(row);
                });
            }
        </script>
    </body>
</html>
