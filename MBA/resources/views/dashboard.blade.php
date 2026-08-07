<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Investor - MBA (Management Braint App)</title>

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
        <!-- Chart.js for premium financial analysis graphs -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            
        <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="loadDashboardData()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- MAIN SCROLLABLE CONTENT BODY -->
                <main class="p-6 md:p-8 space-y-8 flex-1">
                    
                    <!-- WELCOME CARD -->
                    <div class="bg-gradient-to-r from-brand-dark via-amber-950 to-brand-red border border-yellow-500/20 text-white p-6 lg:p-8 rounded-[14px] relative overflow-hidden shadow-xl">
                        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 20px 20px;"></div>
                        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex items-center space-x-4">
                                <img id="dashboardAvatar" src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&q=80' }}" alt="Avatar" class="w-12 h-12 rounded-full object-cover border-2 border-brand-gold shadow-md">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-extrabold" id="lblWelcomeName">Selamat Datang, {{ Auth::user()->name }}</h2>
                                    <p class="text-xs text-white/80 mt-1">Dashboard portofolio investasi Anda terintegrasi secara langsung dengan proyek bisnis sektor riil terverifikasi.</p>
                                </div>
                            </div>
                            <a href="{{ route('bursa-proyek') }}" class="bg-gradient-to-r from-yellow-400 via-yellow-500 to-brand-red text-white hover:brightness-110 font-bold text-xs px-5 py-3 rounded-xl transition-all shadow-lg shrink-0">
                                Mulai Investasi Proyek Baru
                            </a>
                        </div>
                    </div>

                    <!-- STATISTIK (Card Premium) -->
                    <section class="grid grid-cols-2 lg:grid-cols-6 gap-4">
                        <!-- Stat 1 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-red-50 text-brand-red w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Total Portofolio</p>
                                <h3 id="statTotalPortofolio" class="text-sm sm:text-base font-extrabold text-black mt-1">Rp{{ number_format($totalInvested, 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <!-- Stat 2 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-yellow-50 text-brand-gold w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Investasi Aktif</p>
                                <h3 id="statActiveProjects" class="text-sm sm:text-base font-extrabold text-black mt-1">{{ $activeInvestments }} Proyek</h3>
                            </div>
                        </div>

                        <!-- Stat 3 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-green-50 text-brand-green w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Total Modal Kembali</p>
                                <h3 id="statTotalReturned" class="text-sm sm:text-base font-extrabold text-black mt-1">Rp{{ number_format($totalROI, 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <!-- Stat 4 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-blue-50 text-blue-600 w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Estimasi ROI</p>
                                <h3 class="text-sm sm:text-base font-extrabold text-brand-green mt-1">18.0% p.a.</h3>
                            </div>
                        </div>

                        <!-- Stat 5 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-teal-50 text-teal-600 w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Saldo Tabungan</p>
                                <h3 id="statTabungan" class="text-sm sm:text-base font-extrabold text-black mt-1">Rp{{ number_format($balance, 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <!-- Stat 6 -->
                        <div class="bg-white p-5 rounded-[14px] border border-gray-100 shadow-sm flex flex-col justify-between space-y-3">
                            <div class="p-2 rounded-lg bg-indigo-50 text-indigo-600 w-fit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5-3.07M9 3a9 9 0 019 9v1m-9-1a9 9 0 00-9 9v1h5m0-12a3 3 0 100-6 3 3 0 000 6zm8-3a3 3 0 100-6 3 3 0 000 6z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Proyek Diikuti</p>
                                <h3 id="statProyekDiikuti" class="text-sm sm:text-base font-extrabold text-black mt-1">{{ $activeInvestments }} Proyek</h3>
                            </div>
                        </div>
                    </section>

                    <!-- GRAPHS & LISTS -->
                    <section class="grid lg:grid-cols-12 gap-8">
                        <!-- Kiri: Proyek Berjalan -->
                        <div class="lg:col-span-8 bg-white p-6 rounded-[14px] border border-gray-100 shadow-sm space-y-4">
                            <h3 class="font-bold text-sm text-black">Alokasi Proyek Berjalan</h3>
                             <div class="space-y-4" id="activeProjectsContainer">
                                 @forelse(Auth::user()->investments()->where('status', 'Aktif')->with('project')->latest()->get() as $inv)
                                 <div class="flex justify-between items-center p-4 bg-brand-light rounded-xl border border-gray-50">
                                     <div>
                                         <h4 class="font-bold text-xs text-black">{{ $inv->project->name }}</h4>
                                         <p class="text-[10px] text-gray-700 mt-0.5">Estimasi ROI: {{ $inv->project->roi }}% p.a. &bull; Modal: Rp{{ number_format($inv->amount, 0, ',', '.') }}</p>
                                     </div>
                                     <span class="px-2.5 py-0.5 bg-yellow-50 text-amber-600 rounded text-[9px] font-bold">Sedang Berjalan</span>
                                     <a href="{{ route('payouts') }}" class="text-[10px] font-bold text-brand-red hover:underline">Detail</a>
                                 </div>
                                 @empty
                                 <div class="text-center py-6 text-[11px] text-gray-400">Anda belum memiliki proyek berjalan.</div>
                                 @endforelse
                             </div>
                         </div>

                         <!-- Kanan: Aktivitas Terbaru (Timeline) -->
                         <div class="lg:col-span-4 bg-white p-6 rounded-[14px] border border-gray-100 shadow-sm space-y-4">
                             <h3 class="font-bold text-sm text-black">Aktivitas Terbaru</h3>
                             <div class="space-y-6 relative border-l border-gray-100 pl-4 ml-2 text-xs" id="activityTimeline">
                                 @forelse($recentActivities as $activity)
                                 <div class="relative space-y-1">
                                     @if($activity->type === 'Investasi Masuk')
                                     <span class="absolute -left-[22px] top-0 w-3 h-3 rounded-full bg-brand-red border-2 border-white shadow"></span>
                                     @elseif($activity->type === 'ROI')
                                     <span class="absolute -left-[22px] top-0 w-3 h-3 rounded-full bg-brand-green border-2 border-white shadow"></span>
                                     @else
                                     <span class="absolute -left-[22px] top-0 w-3 h-3 rounded-full bg-blue-600 border-2 border-white shadow"></span>
                                     @endif
                                     <p class="font-bold text-black">{{ $activity->type }}</p>
                                     <p class="text-gray-700">Rp{{ number_format(abs($activity->amount), 0, ',', '.') }} - {{ $activity->description }}</p>
                                     <span class="text-[9px] text-gray-300">{{ $activity->created_at->diffForHumans() }}</span>
                                 </div>
                                 @empty
                                 <div class="text-center py-4 text-[10px] text-gray-400">Belum ada aktivitas.</div>
                                 @endforelse
                             </div>
                         </div>
                    </section>



                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            function toggleNotifPanel() {
                const panel = document.getElementById('notifPanel');
                panel.classList.toggle('hidden');
            }

            function loadDashboardData() {
                // Show dynamic toast warning if parameter new_investment=true is in URL
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('new_investment')) {
                    if (window.showToast) {
                        window.showToast("✔ Investasi berhasil dibuat.", "success");
                    }
                    // Clear the query param
                    window.history.replaceState({}, document.title, window.location.pathname);
                }
            }
        </script>
    </body>
</html>
