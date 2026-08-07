<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MBA - Investasi Proyek Bisnis Nyata Aman & Transparan</title>

        <!-- Google Fonts: Poppins -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        
        <!-- Standard Tailwind Play CDN to guarantee instant rendering even if Vite/dev server is not running -->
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
            .glow-effect {
                position: relative;
            }
            .glow-effect::after {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: inherit;
                padding: 1px;
                background: linear-gradient(135deg, rgba(211, 47, 47, 0.4), rgba(197, 168, 128, 0.4));
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
            }
            .skeleton {
                background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
                background-size: 200% 100%;
                animation: loading 1.5s infinite;
            }
            @keyframes loading {
                0% { background-position: 200% 0; }
                100% { background-position: -200% 0; }
            }
        </style>
    </head>
    <body class="bg-white text-brand-dark antialiased overflow-x-hidden selection:bg-brand-red selection:text-white">

        <!-- NAVBAR -->
        <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-transparent bg-white/90 backdrop-blur-md py-4">
            <div class="max-w-7xl mx-auto px-6 md:px-8 flex items-center justify-between">
                <!-- Logo MBA -->
                <a href="#home" class="flex items-center space-x-2">
                    <span class="text-2xl font-extrabold tracking-tight flex items-center">
                        <span class="text-brand-red">M</span>
                        <span class="text-brand-dark">B</span>
                        <span class="text-brand-red">A</span>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-brand-gold ml-1 animate-pulse"></span>
                    </span>
                    <span class="hidden md:inline-block text-[10px] uppercase font-bold tracking-widest text-gray-400 border-l border-gray-200 pl-2">Management Braint App</span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="#home" class="text-sm font-medium text-brand-dark hover:text-brand-red transition-colors duration-200">Beranda</a>
                    <a href="#about" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">Tentang MBA</a>
                    <a href="#how-it-works" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">Cara Kerja</a>
                    <a href="#projects" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">Proyek</a>
                    <a href="#why-choose-us" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">Keunggulan</a>
                    <a href="#faq" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">FAQ</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 hover:text-brand-red transition-colors duration-200">Kontak</a>
                </div>

                <!-- CTA Buttons -->
                <div class="hidden lg:flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-brand-dark hover:text-brand-red transition-colors duration-200 px-4 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white text-sm font-semibold px-6 py-2.5 rounded-lg shadow-lg shadow-brand-red/10 hover:shadow-brand-red/20 transition-all duration-300 transform hover:-translate-y-0.5 border border-transparent hover:border-brand-gold/30">Daftar</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 text-brand-dark focus:outline-none" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path id="menu-icon-hamburger" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden lg:hidden bg-white border-b border-gray-100 px-6 py-4 absolute top-full left-0 right-0 shadow-xl transition-all duration-300">
                <div class="flex flex-col space-y-4">
                    <a href="#home" class="mobile-nav-link text-sm font-medium text-brand-dark hover:text-brand-red py-1">Beranda</a>
                    <a href="#about" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">Tentang MBA</a>
                    <a href="#how-it-works" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">Cara Kerja</a>
                    <a href="#projects" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">Proyek</a>
                    <a href="#why-choose-us" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">Keunggulan</a>
                    <a href="#faq" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">FAQ</a>
                    <a href="#contact" class="mobile-nav-link text-sm font-medium text-gray-600 hover:text-brand-red py-1">Kontak</a>
                    <div class="pt-2 border-t border-gray-100 flex flex-col space-y-3">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-brand-dark text-center py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-brand-red text-white text-sm font-semibold text-center py-2.5 rounded-lg">Daftar</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <header id="home" class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-gradient-to-b from-[#F8F9FB] to-white">
            <!-- Elemen Background Abstrak Elegan -->
            <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
                <div class="absolute top-1/4 left-1/10 w-96 h-96 bg-brand-red/5 rounded-full filter blur-[100px]"></div>
                <div class="absolute bottom-1/4 right-1/10 w-[500px] h-[500px] bg-brand-gold/5 rounded-full filter blur-[120px]"></div>
                <!-- Grid Overlay -->
                <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(circle, #111 1px, transparent 1px); background-size: 24px 24px;"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 md:px-8 relative z-10">
                <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                    
                    <!-- Kiri: Judul dan CTA -->
                    <div class="lg:col-span-7 space-y-6 text-left animate-fade-in-up">
                        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-brand-red/5 border border-brand-red/10 text-xs font-semibold tracking-wide text-brand-red">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-gold animate-pulse"></span>
                            <span>Platform Investasi Proyek Bisnis Riil V2</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-brand-dark leading-[1.1]">
                            Investasi Pada <span class="text-brand-red relative inline-block">Proyek Bisnis<span class="absolute bottom-1 left-0 w-full h-1 bg-brand-gold/60 rounded"></span></span> Nyata Dengan Aman, Transparan, dan Menguntungkan
                        </h1>
                        <p class="text-base sm:text-lg text-gray-500 max-w-xl font-normal leading-relaxed">
                            MBA mempertemukan investor profesional dengan perusahaan terverifikasi yang membutuhkan modal kerja. Dapatkan return kompetitif berbasis hasil proyek riil, bukan spekulatif.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 pt-2">
                            <a href="#projects" class="inline-flex items-center justify-center bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-brand-red/20 transition-all duration-300 transform hover:-translate-y-0.5 group">
                                <span>Mulai Investasi</span>
                                <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                            <a href="#about" class="inline-flex items-center justify-center bg-white hover:bg-brand-light text-brand-dark border border-gray-200 hover:border-gray-300 font-semibold px-8 py-4 rounded-xl shadow-sm transition-all duration-300">
                                <span>Pelajari Selengkapnya</span>
                            </a>
                        </div>

                        <!-- Brand Logotypes -->
                        <div class="pt-6 border-t border-gray-100 flex flex-wrap items-center gap-6 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                            <span>Kategori Sektor:</span>
                            <span class="hover:text-brand-dark transition-colors">Manufaktur</span>
                            <span class="hover:text-brand-dark transition-colors">Pertanian</span>
                            <span class="hover:text-brand-dark transition-colors">Teknologi</span>
                            <span class="hover:text-brand-dark transition-colors">Energi</span>
                            <span class="hover:text-brand-dark transition-colors">Logistik</span>
                        </div>
                    </div>

                    <!-- Kanan: Mockup Dashboard & Floating Card -->
                    <div class="lg:col-span-5 relative flex justify-center items-center">
                        <!-- Mockup Frame -->
                        <div class="relative w-full max-w-[460px] bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden transform hover:scale-[1.02] transition-transform duration-500 glow-effect">
                            <!-- Dashboard Header Mockup -->
                            <div class="bg-brand-dark text-white px-5 py-4 flex items-center justify-between border-b border-gray-800">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <span class="text-xs font-semibold text-gray-400">MBA Dashboard v2.4</span>
                                <div class="w-6 h-6 rounded-full bg-gray-700 flex items-center justify-center text-[10px] font-bold">JD</div>
                            </div>
                            <!-- Dashboard Body Mockup -->
                            <div class="p-6 space-y-6 bg-brand-light">
                                <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Total Nilai Portofolio</p>
                                        <p class="text-xl font-bold text-brand-dark">Rp145.250.000</p>
                                    </div>
                                    <span class="text-xs font-semibold text-brand-green bg-green-50 px-2 py-1 rounded-full flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path></svg>
                                        +14.8%
                                    </span>
                                </div>

                                <!-- Dynamic Graph Simulation -->
                                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm space-y-3">
                                    <div class="flex justify-between items-center">
                                        <p class="text-xs font-bold text-brand-dark">Grafik Dividen & Imbal Hasil</p>
                                        <span class="text-[10px] text-gray-400">6 Bulan Terakhir</span>
                                    </div>
                                    <div class="h-28 flex items-end justify-between space-x-2 pt-2">
                                        <div class="w-full bg-gray-100 rounded-t-md h-[40%] hover:bg-brand-red/30 transition-colors"></div>
                                        <div class="w-full bg-gray-100 rounded-t-md h-[55%] hover:bg-brand-red/30 transition-colors"></div>
                                        <div class="w-full bg-gray-100 rounded-t-md h-[50%] hover:bg-brand-red/30 transition-colors"></div>
                                        <div class="w-full bg-gray-100 rounded-t-md h-[70%] hover:bg-brand-red/30 transition-colors"></div>
                                        <div class="w-full bg-brand-red/10 rounded-t-md h-[85%] relative">
                                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 bg-brand-dark text-white text-[9px] px-1.5 py-0.5 rounded shadow mb-1">Rp24.5M</div>
                                            <div class="w-full bg-brand-red rounded-t-md h-full"></div>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-t-md h-[65%] hover:bg-brand-red/30 transition-colors"></div>
                                    </div>
                                </div>

                                <!-- List Project Active Mini -->
                                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm space-y-3">
                                    <p class="text-xs font-bold text-brand-dark">Investasi Aktif Anda</p>
                                    <div class="flex justify-between items-center text-xs pb-2 border-b border-gray-100">
                                        <span class="font-medium text-gray-600">Pabrik Kemasan Bio-Degradable</span>
                                        <span class="font-bold text-brand-green">ROI 15%</span>
                                    </div>
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-medium text-gray-600">Perkebunan Kelapa Sawit Riau</span>
                                        <span class="font-bold text-brand-green">ROI 13.8%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FLOATING CARD 1: Total Investor -->
                        <div class="absolute -top-6 -left-6 bg-white p-3.5 rounded-xl shadow-xl border border-gray-100 flex items-center space-x-3 transform -rotate-2 hover:rotate-0 transition-transform duration-300">
                            <div class="p-2.5 rounded-lg bg-red-50 text-brand-red">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5-3.07M9 3a9 9 0 019 9v1m-9-1a9 9 0 00-9 9v1h5m0-12a3 3 0 100-6 3 3 0 000 6zm8-3a3 3 0 100-6 3 3 0 000 6z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-semibold uppercase">Total Investor</p>
                                <p class="text-sm font-extrabold text-brand-dark">45,280+ Member</p>
                            </div>
                        </div>

                        <!-- FLOATING CARD 2: Dana Terkelola -->
                        <div class="absolute -bottom-6 -right-6 bg-white p-3.5 rounded-xl shadow-xl border border-gray-100 flex items-center space-x-3 transform rotate-3 hover:rotate-0 transition-transform duration-300">
                            <div class="p-2.5 rounded-lg bg-yellow-50 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-semibold uppercase">Dana Terkelola</p>
                                <p class="text-sm font-extrabold text-brand-dark">Rp 850+ Miliar</p>
                            </div>
                        </div>

                        <!-- FLOATING CARD 3: ROI Rata-rata -->
                        <div class="absolute top-1/2 -right-8 bg-white p-3 rounded-xl shadow-lg border border-gray-100 flex items-center space-x-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-green animate-ping"></span>
                            <div>
                                <p class="text-[10px] text-gray-400 font-semibold">Avg. ROI</p>
                                <p class="text-xs font-bold text-brand-green">14.5% p.a.</p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </header>

        <!-- STATISTIK PLATFORM -->
        <section class="py-12 bg-white relative z-20">
            <div class="max-w-7xl mx-auto px-6 md:px-8">
                <div class="bg-brand-dark text-white rounded-3xl p-8 lg:p-12 shadow-2xl border border-gray-800 relative overflow-hidden">
                    <!-- Background Grid -->
                    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 20px 20px;"></div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 relative z-10 text-center md:text-left divide-y md:divide-y-0 lg:divide-x divide-gray-800">
                        <!-- Stat 1 -->
                        <div class="pt-6 md:pt-0 lg:px-4 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white">45.282</h3>
                            <p class="text-xs text-gray-400 font-medium">Total Investor</p>
                        </div>
                        
                        <!-- Stat 2 -->
                        <div class="pt-6 md:pt-0 lg:px-6 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white">328</h3>
                            <p class="text-xs text-gray-400 font-medium">Total Proyek</p>
                        </div>

                        <!-- Stat 3 -->
                        <div class="pt-6 md:pt-0 lg:px-6 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white">852.4M</h3>
                            <p class="text-xs text-gray-400 font-medium">Dana Terkelola</p>
                        </div>

                        <!-- Stat 4 -->
                        <div class="pt-6 md:pt-0 lg:px-6 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white">612.8M</h3>
                            <p class="text-xs text-gray-400 font-medium">Pengembalian Modal</p>
                        </div>

                        <!-- Stat 5 -->
                        <div class="pt-6 md:pt-0 lg:px-6 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-brand-green">14.5%</h3>
                            <p class="text-xs text-gray-400 font-medium">ROI Rata-rata</p>
                        </div>

                        <!-- Stat 6 -->
                        <div class="pt-6 md:pt-0 lg:px-6 flex flex-col items-center md:items-start space-y-2">
                            <div class="p-2 rounded-lg bg-white/5 text-brand-gold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-white">78</h3>
                            <p class="text-xs text-gray-400 font-medium">Perusahaan Mitra</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TENTANG MBA -->
        <section id="about" class="py-20 bg-brand-light">
            <div class="max-w-7xl mx-auto px-6 md:px-8">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                            <span>Tentang Management Braint App</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-brand-dark">
                            Kami Menghubungkan Investor Profesional dengan Sektor Riil Terkurasi
                        </h2>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            Management Braint App (MBA) adalah gerbang investasi eksklusif yang memfasilitasi ekspansi modal untuk proyek bisnis nyata yang memiliki profitabilitas teruji. Dengan mengedepankan kepatuhan hukum, transparansi operasional, serta analisis risiko berlapis.
                        </p>
                        <div class="grid grid-cols-2 gap-6 pt-4">
                            <div class="space-y-2">
                                <span class="text-brand-gold font-bold text-lg">✔ Kepatuhan Legal</span>
                                <p class="text-xs text-gray-400">Kerangka hukum terstruktur menggunakan perjanjian syirkah/musyarakah/kemitraan formal.</p>
                            </div>
                            <div class="space-y-2">
                                <span class="text-brand-gold font-bold text-lg">✔ Transparansi Penuh</span>
                                <p class="text-xs text-gray-400">Laporan keuangan, arus kas, dan progress proyek dapat dipantau langsung dari dashboard.</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 space-y-4">
                            <h4 class="text-sm font-bold text-brand-dark">Portofolio Sektor Investasi Riil</h4>
                            <div class="space-y-3">
                                <!-- Progress Bars for Sectors (Simple indicator for sector volume, not donation progress) -->
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold">
                                        <span>Manufaktur & Industri Kemasan</span>
                                        <span>35%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-brand-red h-full" style="width: 35%"></div>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold">
                                        <span>Energi Terbarukan (Solar Power)</span>
                                        <span>25%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-brand-red h-full" style="width: 25%"></div>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold">
                                        <span>Pertanian & Peternakan Presisi</span>
                                        <span>20%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-brand-red h-full" style="width: 20%"></div>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold">
                                        <span>Logistik & Distribusi UMKM</span>
                                        <span>15%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-brand-red h-full" style="width: 15%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CARA KERJA MBA -->
        <section id="how-it-works" class="py-20 bg-white relative z-20">
            <div class="max-w-7xl mx-auto px-6 md:px-8 text-center space-y-12">
                <div class="space-y-4 max-w-2xl mx-auto">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                        <span>Langkah Mudah Berinvestasi</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Cara Kerja Investasi di MBA</h2>
                    <p class="text-gray-500">Proses investasi profesional yang terstruktur dari hulu hingga hilir demi keamanan dana Anda.</p>
                </div>

                <!-- Timeline Horizontal -->
                <div class="relative grid md:grid-cols-4 lg:grid-cols-7 gap-8 pt-8">
                    <!-- Step 1 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            1
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Daftar Akun</h4>
                        <p class="text-xs text-gray-400 px-4">Lakukan pendaftaran & verifikasi KYC instan.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            2
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Pilih Proyek</h4>
                        <p class="text-xs text-gray-400 px-4">Telusuri berbagai sektor proyek bisnis riil.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            3
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Analisis Proyek</h4>
                        <p class="text-xs text-gray-400 px-4">Pelajari prospektus keuangan & profil risiko.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            4
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Tanam Modal</h4>
                        <p class="text-xs text-gray-400 px-4">Tentukan nominal penyertaan modal Anda.</p>
                    </div>

                    <!-- Step 5 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            5
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Verifikasi Bayar</h4>
                        <p class="text-xs text-gray-400 px-4">Konfirmasi dana melalui bank kustodian escrow.</p>
                    </div>

                    <!-- Step 6 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-red text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-red/20 group-hover:scale-110 transition-transform duration-300">
                            6
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Investasi Aktif</h4>
                        <p class="text-xs text-gray-400 px-4">Proyek berjalan & dimonitor berkala.</p>
                    </div>

                    <!-- Step 7 -->
                    <div class="space-y-3 relative group">
                        <div class="w-12 h-12 rounded-full bg-brand-gold text-white flex items-center justify-center font-bold text-lg mx-auto shadow-lg shadow-brand-gold/20 group-hover:scale-110 transition-transform duration-300">
                            7
                        </div>
                        <h4 class="font-bold text-sm text-brand-dark">Pengembalian</h4>
                        <p class="text-xs text-gray-400 px-4">Pembagian modal pokok beserta bagi hasil.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEUNGGULAN MBA -->
        <section id="why-choose-us" class="py-20 bg-brand-light">
            <div class="max-w-7xl mx-auto px-6 md:px-8 text-center space-y-12">
                <div class="space-y-4 max-w-2xl mx-auto">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                        <span>Standar Profesional Fintech</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Mengapa Berinvestasi Melalui MBA?</h2>
                    <p class="text-gray-500">Kami menjunjung tinggi keamanan aset investor dengan implementasi standar pengawasan industri keuangan terpadu.</p>
                </div>

                <!-- Grid Card Keunggulan -->
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                    <!-- Keunggulan 1 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-red-50 text-brand-red flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Perusahaan Terverifikasi</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Due diligence ketat mencakup legalitas, performa historis, dan reputasi pendiri perusahaan.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 2 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-yellow-50 text-brand-gold flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Analisis Risiko Berlapis</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Setiap proyek diklasifikasikan dengan matriks mitigasi risiko finansial dan operasional yang transparan.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 3 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-green-50 text-brand-green flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">ROI Transparan</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Skema bagi hasil rasional berdasarkan performa laba proyek yang diverifikasi auditor eksternal.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 4 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Monitoring Investasi</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Dapatkan update berkala berformat video/dokumen kemajuan proyek di dalam dasbor Anda.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 5 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Pembayaran Aman</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Setiap transaksi menggunakan virtual account unik, terjamin aman, dan tercatat otomatis.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 6 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Pengembalian Modal</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Termin pengembalian modal pokok yang jelas dan tercantum secara hukum pada surat perjanjian.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 7 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Dashboard Lengkap</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Visualisasi performa investasi, histori deviden, serta penarikan dana instan satu tombol.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 8 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="w-10 h-10 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <h3 class="font-bold text-base text-brand-dark">Dukungan Admin 24/7</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Tim Account Manager handal siap melayani Anda untuk konsultasi & kendala teknis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROYEK UNGGULAN -->
        <section id="projects" class="py-20 bg-white relative z-20">
            <div class="max-w-7xl mx-auto px-6 md:px-8 space-y-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-4">
                        <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                            <span>Sektor Bisnis Potensial</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Daftar Proyek Bisnis Pilihan</h2>
                        <p class="text-gray-500 max-w-xl">Telusuri proyek bisnis nyata yang telah lolos uji kelayakan finansial mendalam oleh analis internal MBA.</p>
                    </div>
                    <!-- Filter Sektor -->
                    <div class="flex flex-wrap gap-2 text-xs font-semibold" id="sectorFilterButtons">
                        <button onclick="filterSector('all', this)" class="px-4 py-2 rounded-lg bg-brand-dark text-white cursor-pointer transition-all focus:outline-none">Semua Sektor</button>
                        <button onclick="filterSector('manufaktur', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Manufaktur</button>
                        <button onclick="filterSector('energi', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Energi</button>
                        <button onclick="filterSector('pertanian', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Pertanian</button>
                        <button onclick="filterSector('peternakan', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Peternakan</button>
                        <button onclick="filterSector('perkebunan', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Perkebunan</button>
                        <button onclick="filterSector('kelautan', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Kelautan</button>
                        <button onclick="filterSector('logistik', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Logistik</button>
                        <button onclick="filterSector('teknologi', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">Teknologi</button>
                        <button onclick="filterSector('umkm', this)" class="px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none">UMKM</button>
                    </div>
                </div>

                <!-- Grid Proyek -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6">
                    @forelse($projects as $p)
                    @php
                        $words = explode(' ', $p->name);
                        $lastWord = end($words);
                        if (in_array(strtolower($lastWord), ['riau', 'ambon', 'boyolali', 'aceh', 'lombok', 'bali', 'jakarta', 'surabaya', 'bandung', 'medan'])) {
                            $location = $lastWord . ', Indonesia';
                        } else {
                            $location = 'Indonesia';
                        }
                        
                        if ($p->category === 'Perkebunan') {
                            $payoutSchedule = 'Setiap Kuartal';
                        } elseif ($p->category === 'Kelautan') {
                            $payoutSchedule = 'Setiap Semester';
                        } else {
                            $payoutSchedule = 'Bulanan';
                        }

                        $hiddenClass = $loop->index >= 6 ? 'hidden-project-card hidden' : '';
                    @endphp
                    <div class="project-card-item {{ $hiddenClass }} bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 flex flex-col justify-between glow-effect h-[410px]" data-category="{{ strtolower($p->category) }}">
                        <div>
                            <!-- Header Foto Proyek -->
                            <div class="relative h-40 bg-gray-100">
                                <img src="{{ $p->thumbnail ?? 'https://images.unsplash.com/photo-1530268729831-4b0b9e170218?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                                <div class="absolute top-4 left-4 bg-brand-dark/80 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                    {{ $p->category }}
                                </div>
                                <div class="absolute top-4 right-4 bg-brand-green text-white text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse mr-1"></span>
                                    Terverifikasi
                                </div>
                            </div>
                            
                            <!-- Detail Proyek -->
                            <div class="p-5 space-y-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-red/10 text-brand-red flex items-center justify-center font-bold text-xs uppercase">
                                        {{ $p->logo ?? 'MBA' }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-sm text-brand-dark line-clamp-1">{{ $p->name }}</h3>
                                        <p class="text-[10px] text-gray-400 font-semibold">{{ $location }}</p>
                                    </div>
                                </div>
                                
                                <div class="h-px bg-gray-100 my-1"></div>

                                <div class="grid grid-cols-2 gap-3 text-[11px]">
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase">Estimasi ROI</p>
                                        <p class="font-bold text-brand-green">{{ number_format($p->roi, 1) }}% p.a.</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase">Tenor/Durasi</p>
                                        <p class="font-bold text-brand-dark">{{ $p->duration_months }} Bulan</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase">Kategori Risiko</p>
                                        <span class="inline-block text-[9px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ $p->risk_level }}</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase">Bagi Hasil</p>
                                        <p class="font-bold text-brand-dark">{{ $payoutSchedule }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <a href="{{ route('project-detail', ['id' => $p->id]) }}" class="block text-center bg-brand-light hover:bg-brand-red hover:text-white text-brand-dark text-xs font-bold py-2.5 rounded-xl border border-gray-100 hover:border-transparent transition-all duration-300">
                                Lihat Detail Proyek
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center text-xs text-gray-400 font-extrabold uppercase">
                        🏢 Belum ada data proyek terverifikasi di database.
                    </div>
                    @endforelse
                </div>

                @if(count($projects) > 6)
                <div class="text-center pt-8" id="loadMoreProjectsContainer">
                    <button onclick="toggleLoadMoreProjects()" id="btnLoadMoreProjects" class="bg-white hover:bg-brand-red hover:text-white text-brand-dark border border-gray-200 hover:border-transparent font-bold text-xs px-8 py-3.5 rounded-xl transition-all shadow-sm focus:outline-none">
                        Lihat Semua Proyek
                    </button>
                </div>
                @endif
            </div>
        </section>

        <!-- MENGAPA MEMILIH MBA (Layout 2 Kolom) -->
        <section class="py-20 bg-brand-light">
            <div class="max-w-7xl mx-auto px-6 md:px-8">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    
                    <!-- Kiri: Ilustrasi / Infografik -->
                    <div class="relative bg-white p-8 rounded-3xl border border-gray-100 shadow-xl overflow-hidden glow-effect">
                        <div class="absolute inset-0 opacity-[0.01]" style="background-image: radial-gradient(circle, #000 1px, transparent 1px); background-size: 16px 16px;"></div>
                        <div class="space-y-6 relative z-10">
                            <div class="bg-brand-red/5 p-4 rounded-2xl flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-red/10 text-brand-red flex items-center justify-center font-bold text-sm">MBA</div>
                                    <span class="font-bold text-xs text-brand-dark">Manajemen Risiko Berlapis</span>
                                </div>
                                <span class="text-[10px] font-bold text-brand-red uppercase">Sertifikasi ISO</span>
                            </div>
                            
                            <!-- Diagram visual simulation -->
                            <div class="space-y-4 pt-2">
                                <div class="flex items-center justify-between text-xs font-medium">
                                    <span>Skor Risiko Portfolio: Rendah-Menengah</span>
                                    <span class="text-brand-green font-bold">Optimal</span>
                                </div>
                                <div class="flex space-x-1.5">
                                    <div class="h-4 w-full bg-brand-red rounded"></div>
                                    <div class="h-4 w-full bg-brand-red/80 rounded"></div>
                                    <div class="h-4 w-full bg-brand-gold rounded"></div>
                                    <div class="h-4 w-full bg-brand-gold/60 rounded"></div>
                                    <div class="h-4 w-full bg-gray-100 rounded"></div>
                                </div>
                                <p class="text-[10px] text-gray-400">Distribusi alokasi modal tersebar secara merata pada 5 sektor guna minimalisir fluktuasi kinerja bisnis.</p>
                            </div>

                            <!-- List Checklist -->
                            <div class="space-y-2 pt-2 text-xs font-medium text-gray-600">
                                <div class="flex items-center space-x-2">
                                    <span class="text-brand-green font-bold">✔</span>
                                    <span>Asuransi Aset Proyek Pihak Ketiga</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-brand-green font-bold">✔</span>
                                    <span>Kemitraan Notaris Publik Terakreditasi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Keunggulan Detail Poin -->
                    <div class="space-y-6">
                        <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                            <span>Kemitraan Jangka Panjang</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark leading-tight">
                            Investasi Sektor Riil Dengan Standardisasi Institusional
                        </h2>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            Kami menyaring ribuan pengajuan modal usaha pertahun secara selektif. Hanya perusahaan yang memenuhi kriteria profitabilitas berkelanjutan dan berbadan hukum PT yang kami tampilkan di platform MBA.
                        </p>
                        
                        <div class="space-y-4 pt-2">
                            <div class="flex items-start space-x-4">
                                <div class="p-2.5 rounded-xl bg-white border border-gray-100 text-brand-red shadow-sm shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-brand-dark">Kemitraan Eksklusif & Aspek Hukum Kuat</h4>
                                    <p class="text-xs text-gray-400 mt-1">Seluruh kerja sama dilindungi undang-undang dengan akta notaris resmi demi menjamin hak kepemilikan modal Anda.</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4">
                                <div class="p-2.5 rounded-xl bg-white border border-gray-100 text-brand-red shadow-sm shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-brand-dark">Skema Imbal Hasil Tanpa Manipulasi</h4>
                                    <p class="text-xs text-gray-400 mt-1">Return mengalir berdasarkan realisasi profit dan performa penjualan di lapangan tanpa embel-embel rekayasa finansial.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- TESTIMONI (Slider) -->
        <section class="py-20 bg-white relative z-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 md:px-8 space-y-12">
                <div class="text-center space-y-4 max-w-2xl mx-auto">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                        <span>Testimoni Investor</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Apa Kata Mereka Yang Telah Bergabung?</h2>
                    <p class="text-gray-500">Ulasan tulus dari para investor profesional yang mempercayakan penyertaan modal mereka melalui MBA.</p>
                </div>

                <!-- Slider Container -->
                <div class="relative max-w-4xl mx-auto">
                    <div class="flex transition-transform duration-500 ease-in-out" id="testimonial-slider">
                        <!-- Slide 1 -->
                        <div class="w-full shrink-0 px-4">
                            <div class="bg-brand-light p-8 rounded-3xl border border-gray-100 space-y-6 text-center">
                                <div class="flex justify-center text-brand-gold space-x-1">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>
                                <p class="text-sm md:text-base text-gray-600 italic leading-relaxed">
                                    "MBA membuka akses saya ke proyek riil manufaktur Jawa Timur yang sebelumnya sulit dijangkau investor ritel individu. Transparansi laporan keuangan kuartalan membuat saya merasa tenang."
                                </p>
                                <div class="flex items-center justify-center space-x-4">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 overflow-hidden">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80" alt="Hendry" class="w-full h-full object-cover">
                                    </div>
                                    <div class="text-left">
                                        <h4 class="font-bold text-sm text-brand-dark">Hendry Lesmana</h4>
                                        <p class="text-[10px] text-gray-400">Investor Profesional & Wirausaha</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ (Accordion) -->
        <section id="faq" class="py-20 bg-brand-light">
            <div class="max-w-4xl mx-auto px-6 md:px-8 space-y-12">
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                        <span>Tanya Jawab</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">Pertanyaan Yang Sering Diajukan</h2>
                    <p class="text-gray-500">Informasi komprehensif mengenai mekanisme kepatuhan, modal, dan imbal hasil di platform MBA.</p>
                </div>

                <!-- Accordion -->
                <div class="space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden transition-all shadow-sm">
                        <button class="w-full p-6 text-left font-bold text-sm sm:text-base text-brand-dark flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                            <span>Apakah terdapat jaminan keamanan modal dari pihak MBA?</span>
                            <span class="text-brand-red font-semibold text-lg transition-transform duration-200">+</span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-6 pt-0 text-xs sm:text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                MBA memitigasi risiko dengan proses kurasi yang ketat terhadap mitra bisnis, penggunaan akta notaris, serta pengawasan performa secara berkala. Namun, investasi di sektor riil tetap memiliki risiko bisnis yang harus dipahami oleh investor.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden transition-all shadow-sm">
                        <button class="w-full p-6 text-left font-bold text-sm sm:text-base text-brand-dark flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                            <span>Bagaimana aspek hukum dan legalitas investasi di MBA?</span>
                            <span class="text-brand-red font-semibold text-lg transition-transform duration-200">+</span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-6 pt-0 text-xs sm:text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                Setiap proyek yang ditawarkan terikat perjanjian kemitraan komersial formal (syirkah/musyarakah/keperdataan) yang disusun oleh konsultan hukum dan disahkan melalui notaris publik terdaftar. Ini menjamin kepatuhan hak serta kewajiban antara investor dengan pihak pelaku bisnis secara penuh.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden transition-all shadow-sm">
                        <button class="w-full p-6 text-left font-bold text-sm sm:text-base text-brand-dark flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                            <span>Bagaimana imbal hasil (ROI) dihitung dan didistribusikan?</span>
                            <span class="text-brand-red font-semibold text-lg transition-transform duration-200">+</span>
                        </button>
                        <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="p-6 pt-0 text-xs sm:text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                Imbal hasil dihitung berdasarkan kinerja performa finansial nyata proyek bisnis (misal: volume produksi manufaktur terjual atau penjualan panen pertanian). Pembagian keuntungan disalurkan secara berkala langsung ke saldo akun investor Anda (bulanan, kuartalan, atau semesteran) sesuai detail prospektus proyek yang Anda pilih.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CALL TO ACTION (Background Merah) -->
        <section class="py-20 bg-brand-red text-white relative overflow-hidden">
            <!-- Background Gold Details -->
            <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
                <div class="absolute -top-1/4 -right-1/4 w-[600px] h-[600px] bg-brand-gold/15 rounded-full filter blur-[150px]"></div>
                <div class="absolute -bottom-1/4 -left-1/4 w-[400px] h-[400px] bg-white/5 rounded-full filter blur-[100px]"></div>
            </div>

            <div class="max-w-4xl mx-auto px-6 md:px-8 text-center relative z-10 space-y-8">
                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Mulai Investasi Bersama MBA Sekarang</h2>
                <p class="text-white/80 max-w-xl mx-auto text-sm sm:text-base">
                    Jadilah bagian dari ekosistem investasi profesional terpercaya. Dukung pertumbuhan sektor riil dan raih dividen optimal secara transparan.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-yellow-400 via-yellow-500 to-brand-red text-white hover:brightness-110 font-bold px-10 py-4 rounded-xl shadow-2xl transition-all duration-300 transform hover:-translate-y-0.5 border border-transparent hover:border-brand-gold">
                        Daftar Akun Sekarang
                    </a>
                </div>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" class="py-20 bg-white relative z-20">
            <div class="max-w-7xl mx-auto px-6 md:px-8">
                <div class="grid lg:grid-cols-2 gap-12">
                    
                    <!-- Kiri: Info Kontak -->
                    <div class="space-y-8">
                        <div class="space-y-4">
                            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-brand-red/5 text-xs font-semibold text-brand-red">
                                <span>Hubungi Kami</span>
                            </div>
                            <h2 class="text-3xl font-extrabold text-brand-dark">Layanan Kemitraan Investor</h2>
                            <p class="text-gray-500 text-sm">Hubungi representatif kami untuk mendapatkan bantuan teknis, informasi legalitas proyek, atau detail mekanisme pembagian keuntungan investasi.</p>
                        </div>
                        
                        <div class="space-y-4 text-sm text-gray-600">
                            <div class="flex items-center space-x-3">
                                <span class="font-bold text-brand-red">📍 Kantor Pusat:</span>
                                <span>Sudirman Central Business District (SCBD) Lot 28, Jakarta Selatan</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="font-bold text-brand-red">✉ Email Resmi:</span>
                                <span>partnership@mba.co.id</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="font-bold text-brand-red">📞 Telepon/WA:</span>
                                <span>+62 21 8089 9000</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Premium Info Box (Tanpa Formulir Chat/Pesan) -->
                    <div class="bg-brand-light p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between">
                        <div class="space-y-4">
                            <h3 class="text-sm font-bold text-black uppercase tracking-wider">Jam Operasional Layanan</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Tim representatif kami siap melayani seluruh pertanyaan dan urusan administrasi investasi pada hari kerja:</p>
                            <div class="space-y-2 text-xs font-semibold text-gray-700">
                                <div class="flex justify-between py-1.5 border-b border-gray-200/55">
                                    <span>Senin - Jumat:</span>
                                    <span class="text-black font-extrabold">08.00 - 17.00 WIB</span>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-gray-200/55">
                                    <span>Sabtu:</span>
                                    <span class="text-black font-extrabold">09.00 - 13.00 WIB</span>
                                </div>
                                <div class="flex justify-between py-1.5 text-brand-red">
                                    <span>Minggu & Hari Libur Nasional:</span>
                                    <span class="font-extrabold">Tutup</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-6 border-t border-gray-200/50 mt-6">
                            <p class="text-[10px] text-gray-400 font-medium">Seluruh penawaran investasi rill telah diaudit dan tunduk pada kepatuhan peraturan hukum Republik Indonesia.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-brand-dark text-white py-16">
            <div class="max-w-7xl mx-auto px-6 md:px-8">
                <div class="grid md:grid-cols-4 gap-12 pb-12">
                    
                    <!-- Brand Column -->
                    <div class="col-span-2 md:col-span-1 space-y-4">
                        <span class="text-2xl font-extrabold tracking-tight text-white">
                            <span class="text-brand-red">M</span>B<span class="text-brand-red">A</span>
                        </span>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Management Braint App (MBA) adalah wadah investasi alternatif profesional yang menyalurkan pendanaan eksklusif kepada sektor bisnis riil terverifikasi.
                        </p>
                        <div class="flex space-x-3 text-xs text-gray-400 font-semibold uppercase">
                            <a href="#" class="hover:text-white transition-colors">LinkedIn</a>
                            <span>•</span>
                            <a href="#" class="hover:text-white transition-colors">Instagram</a>
                            <span>•</span>
                            <a href="#" class="hover:text-white transition-colors">YouTube</a>
                        </div>
                    </div>

                    <!-- Menu Produk -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-brand-gold uppercase tracking-wider">Produk & Layanan</h4>
                        <ul class="space-y-2 text-xs text-gray-400">
                            <li><a href="#projects" class="hover:text-white transition-colors">Investasi Manufaktur</a></li>
                            <li><a href="#projects" class="hover:text-white transition-colors">Investasi Agrobisnis</a></li>
                            <li><a href="#projects" class="hover:text-white transition-colors">Pendanaan Energi</a></li>
                            <li><a href="#projects" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                        </ul>
                    </div>

                    <!-- Kontak & Support -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-brand-gold uppercase tracking-wider">Dukungan</h4>
                        <ul class="space-y-2 text-xs text-gray-400">
                            <li><a href="#faq" class="hover:text-white transition-colors">Pusat Bantuan (FAQ)</a></li>
                            <li><a href="#contact" class="hover:text-white transition-colors">Hubungi Layanan Admin</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Mitigasi Risiko</a></li>
                        </ul>
                    </div>

                    <!-- Alamat Legalitas -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-brand-gold uppercase tracking-wider">Kantor Hukum & Operasional</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            PT Solusi Braint Manajemen<br>
                            Gedung Equity Tower Lt. 38, SCBD Kav. 52-53, Jakarta Selatan, DKI Jakarta 12190
                        </p>
                    </div>
                </div>

                <div class="h-px bg-gray-800"></div>

                <!-- Legal Disclaimer & Copyright -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 text-[10px] text-gray-500 leading-relaxed">
                    <p>
                        © 2026 Management Braint App (MBA). Hak Cipta Dilindungi Undang-Undang. Investasi proyek bisnis memiliki tingkat risiko tertentu. Pastikan Anda membaca prospektus penawaran secara komprehensif sebelum mengambil keputusan investasi.
                    </p>
                    <p class="shrink-0 text-gray-400 font-semibold">
                        v2.0.4 Premium Enterprise Edition
                    </p>
                </div>
            </div>
        </footer>

        <!-- JS: Accordion Toggle, Scroll Sticky, Mobile Menu -->
        <script>
            // Sticky Navbar
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('shadow-md', 'py-3');
                    navbar.classList.remove('py-4', 'border-transparent');
                    navbar.classList.add('border-gray-100');
                } else {
                    navbar.classList.remove('shadow-md', 'py-3');
                    navbar.classList.add('py-4', 'border-transparent');
                    navbar.classList.remove('border-gray-100');
                }
            });

            // Mobile Menu Toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburgerIcon = document.getElementById('menu-icon-hamburger');
            const closeIcon = document.getElementById('menu-icon-close');

            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                hamburgerIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });

            // Close mobile menu on click link
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                });
            });

            // FAQ Accordion
            function toggleFaq(button) {
                const content = button.nextElementSibling;
                const sign = button.querySelector('span:last-child');
                
                // Toggle sign
                if (content.style.maxHeight && content.style.maxHeight !== '0px') {
                    content.style.maxHeight = '0px';
                    sign.textContent = '+';
                } else {
                    // Close all other accordions first
                    const allContents = document.querySelectorAll('#faq .overflow-hidden');
                    const allSigns = document.querySelectorAll('#faq button span:last-child');
                    allContents.forEach(c => c.style.maxHeight = '0px');
                    allSigns.forEach(s => s.textContent = '+');

                    content.style.maxHeight = content.scrollHeight + 'px';
                    sign.textContent = '−';
                }
            }

            function filterSector(sector, btn) {
                // Update active button styling
                const buttons = document.querySelectorAll('#sectorFilterButtons button');
                buttons.forEach(b => {
                    b.className = "px-4 py-2 rounded-lg bg-brand-light text-gray-600 hover:bg-gray-100 cursor-pointer transition-all focus:outline-none";
                });
                btn.className = "px-4 py-2 rounded-lg bg-brand-dark text-white cursor-pointer transition-all focus:outline-none";

                // Filter cards
                const cards = document.querySelectorAll('.project-card-item');
                cards.forEach(card => {
                    const cat = card.getAttribute('data-category').toLowerCase();
                    if (sector === 'all' || cat === sector) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            let showAllProjects = false;
            function toggleLoadMoreProjects() {
                showAllProjects = !showAllProjects;
                const hiddenCards = document.querySelectorAll('.hidden-project-card');
                hiddenCards.forEach(c => {
                    if (showAllProjects) {
                        c.classList.remove('hidden');
                    } else {
                        c.classList.add('hidden');
                    }
                });
                document.getElementById('btnLoadMoreProjects').textContent = showAllProjects ? "Tampilkan Lebih Sedikit" : "Lihat Semua Proyek";
            }
        </script>
        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
    </body>
</html>
