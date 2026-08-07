<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Portofolio Saya - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-brand-dark antialiased selection:bg-brand-red selection:text-white" onload="loadPortfolio()">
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
                    
                    <!-- Overview Portofolio -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="premium-card bg-white p-5 space-y-2">
                            <span class="block text-[10px] text-gray-600 font-bold uppercase tracking-wider">Total Investasi</span>
                            <h3 class="text-lg font-extrabold text-black" id="totalInvestasiVal">Rp120.000.000</h3>
                        </div>
                        <div class="premium-card bg-white p-5 space-y-2">
                            <span class="block text-[10px] text-gray-600 font-bold uppercase tracking-wider">Investasi Aktif</span>
                            <h3 class="text-lg font-extrabold text-black" id="investasiAktifCount">4 Proyek</h3>
                        </div>
                        <div class="premium-card bg-white p-5 space-y-2">
                            <span class="block text-[10px] text-gray-600 font-bold uppercase tracking-wider">Total Pengembalian Modal</span>
                            <h3 class="text-lg font-extrabold text-brand-green" id="totalReturnsVal">Rp 35.800.000</h3>
                        </div>
                        <div class="premium-card bg-white p-5 space-y-2">
                            <span class="block text-[10px] text-gray-600 font-bold uppercase tracking-wider">Rata-rata ROI</span>
                            <h3 class="text-lg font-extrabold text-brand-green">14.8% p.a.</h3>
                        </div>
                    </div>

                    <!-- List Proyek Diikuti -->
                    <div class="space-y-4">
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Daftar Proyek Yang Diikuti</h2>
                        <div class="grid md:grid-cols-2 gap-6" id="portofolioList">
                            <!-- Populated dynamically by JS -->
                        </div>
                    </div>

                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            const dbInvestments = @json($investments);
            const dbTotalPortofolio = @json($investments->sum('amount'));
            const dbActiveCount = @json($investments->count());
            const dbTotalReturns = @json(Auth::user()->ledgers()->where('type', 'ROI')->sum('amount'));

            function loadPortfolio() {
                document.getElementById('totalInvestasiVal').textContent = "Rp" + dbTotalPortofolio.toLocaleString('id-ID');
                document.getElementById('investasiAktifCount').textContent = dbActiveCount + " Proyek";
                document.getElementById('totalReturnsVal').textContent = "Rp" + dbTotalReturns.toLocaleString('id-ID');

                renderPortfolioProjects();
            }

            function renderPortfolioProjects() {
                const container = document.getElementById('portofolioList');
                container.innerHTML = '';

                if (dbInvestments.length === 0) {
                    container.innerHTML = '<p class="text-xs text-gray-500 py-6 text-center col-span-2">Anda belum memiliki investasi aktif.</p>';
                    return;
                }

                dbInvestments.forEach(p => {
                    const progressVal = Math.round((p.project.gathered_funding / p.project.target_funding) * 100);
                    renderCard({
                        project: p.project.name,
                        category: p.project.category,
                        amount: p.amount,
                        roi: p.project.roi,
                        progress: progressVal + '%',
                        id: p.project_id,
                        status: p.status
                    }, container);
                });
            }

            function renderCard(p, container) {
                const card = document.createElement('div');
                card.className = "premium-card bg-white p-5 space-y-4";
                card.innerHTML = `
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xs font-bold text-black">${p.project}</h3>
                            <span class="px-2 py-0.5 rounded-full bg-brand-red/5 text-[9px] font-bold text-brand-red uppercase">${p.category}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold border uppercase bg-emerald-50 text-brand-green border-emerald-100">${p.status}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="block text-[10px] text-gray-700 font-semibold">Modal Disetor</span>
                            <strong class="text-black">Rp${p.amount.toLocaleString('id-ID')}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-700 font-semibold">Estimasi ROI</span>
                            <strong class="text-brand-green">${p.roi}% p.a.</strong>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex justify-between text-[10px] text-gray-700 font-semibold">
                            <span>Progres Proyek</span>
                            <span>${p.progress}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1 rounded-full overflow-hidden">
                            <div class="bg-brand-red h-full" style="width: ${p.progress}"></div>
                        </div>
                    </div>
                    <a href="/bursa-proyek/${p.id}" class="block text-center bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold py-2 rounded-xl text-xs transition-colors">
                        Lihat Detail
                    </a>
                `;
                container.appendChild(card);
            }
        </script>
    </body>
</html>
