<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk - MBA (Management Braint App)</title>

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
        <style>
            body {
                font-family: 'Inter', 'Poppins', sans-serif;
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.35);
                box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.05);
            }
            @keyframes fadeInSlide {
                from {
                    opacity: 0;
                    transform: translateY(15px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .animate-fade-slide {
                animation: fadeInSlide 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
        </style>
    </head>
    <body class="bg-brand-light text-brand-dark antialiased min-h-screen flex items-center justify-center p-0 md:p-6 selection:bg-brand-red selection:text-white">

        <!-- Split Screen Container -->
        <div class="max-w-6xl w-full min-h-[680px] bg-white md:rounded-3xl shadow-2xl overflow-hidden grid lg:grid-cols-12 border border-gray-100/50">
            
            <!-- LEFT COLUMN: Brand Presentation & Carousel -->
            <div class="lg:col-span-6 bg-gradient-to-tr from-brand-red via-red-800 to-yellow-500 text-white p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden">
                <!-- Decorative Circle Accent Overlay -->
                <div class="absolute -top-24 -left-24 w-[380px] h-[380px] rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-[380px] h-[380px] rounded-full bg-yellow-400/10 blur-3xl pointer-events-none"></div>

                <!-- Brand Header Logo -->
                <div class="relative z-10">
                    <a href="{{ route('welcome') }}" class="inline-flex items-center space-x-2">
                        <span class="text-3xl font-extrabold tracking-tight">
                            <span class="text-white">M</span><span class="text-yellow-400">B</span><span class="text-white">A</span>
                        </span>
                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                    </a>
                </div>

                <!-- Headline & Intro -->
                <div class="relative z-10 my-8 space-y-4 animate-fade-slide">
                    <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight uppercase">
                        Investasi Bisnis Nyata Secara Profesional
                    </h1>
                    <p class="text-white/80 text-xs sm:text-sm leading-relaxed max-w-md">
                        Sistem manajemen penanaman modal ritel terintegrasi untuk mendistribusikan likuiditas modal usaha ke proyek industri riil dengan aman, transparan, dan berkinerja tinggi.
                    </p>
                </div>

                <!-- Interactive Project Showcase (Auto Carousel) -->
                <div class="relative z-10 bg-white/10 border border-white/10 p-5 rounded-2xl space-y-3.5 backdrop-blur-sm shadow-inner">
                    <div class="flex justify-between items-center border-b border-white/10 pb-2">
                        <span class="text-[9px] font-extrabold text-yellow-400 uppercase tracking-widest">⭐ Proyek Unggulan Teratas</span>
                        <span id="carousel-count" class="text-[8px] font-bold bg-white/25 px-2 py-0.5 rounded">1 / 3</span>
                    </div>
                    
                    <div class="h-20 flex flex-col justify-center">
                        <div id="carousel-content" class="transition-all duration-500 transform space-y-1">
                            <h3 id="carousel-title" class="text-xs font-extrabold uppercase">PT Perkebunan Kelapa Sawit Riau</h3>
                            <p id="carousel-desc" class="text-[10px] text-white/70 line-clamp-2">Perluasan area kebun sawit rakyat mandiri berkapasitas produksi tinggi di Riau.</p>
                        </div>
                    </div>

                    <!-- Project Stats inside Carousel -->
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-white/5 text-[9px] font-semibold text-white/90">
                        <div>
                            <span class="block text-white/50 text-[7px] uppercase font-bold">ROI P.A.</span>
                            <strong id="carousel-roi" class="text-yellow-400 text-[10px] font-extrabold">18.0% p.a.</strong>
                        </div>
                        <div>
                            <span class="block text-white/50 text-[7px] uppercase font-bold">Tenor Kontrak</span>
                            <strong id="carousel-tenor" class="text-[10px] font-extrabold">12 Bulan</strong>
                        </div>
                        <div>
                            <span class="block text-white/50 text-[7px] uppercase font-bold">Min. Investasi</span>
                            <strong id="carousel-min" class="text-[10px] font-extrabold">Rp10.000.000</strong>
                        </div>
                    </div>
                </div>

                <!-- Platform Statistics -->
                <div class="relative z-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-6 mt-6">
                    <div>
                        <span class="block text-[8px] text-white/50 uppercase font-bold">Dana Tersalurkan</span>
                        <strong class="text-xs lg:text-sm font-extrabold text-yellow-400">Rp4.6T+</strong>
                    </div>
                    <div>
                        <span class="block text-[8px] text-white/50 uppercase font-bold">Investor Aktif</span>
                        <strong class="text-xs lg:text-sm font-extrabold">48K+</strong>
                    </div>
                    <div>
                        <span class="block text-[8px] text-white/50 uppercase font-bold">Rata-rata ROI</span>
                        <strong class="text-xs lg:text-sm font-extrabold text-green-400">17.8%</strong>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Elegant Login Form with Glassmorphism -->
            <div class="lg:col-span-6 p-8 lg:p-14 flex flex-col justify-center bg-gray-50 relative z-10">
                <div class="glass-card p-6 md:p-8 rounded-3xl space-y-6">
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-brand-dark uppercase tracking-tight">Otentikasi Investor</h2>
                        <p class="text-xs text-gray-500 mt-1">Gunakan alamat email dan kata sandi terdaftar Anda.</p>
                    </div>

                    <!-- Login Form -->
                    <form id="loginForm" class="space-y-4" onsubmit="handleLogin(event)">
                        <!-- Email Input -->
                        <div class="space-y-1.5">
                            <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-xs">✉</span>
                                <input type="email" id="email" placeholder="nama@email.com" class="w-full bg-white border border-gray-250 rounded-xl pl-9 pr-4 py-3 text-xs focus:outline-none focus:border-brand-red font-semibold text-black transition-all" required>
                            </div>
                            <p id="emailError" class="text-[9px] text-brand-red font-bold hidden">Alamat email tidak valid.</p>
                        </div>

                        <!-- Password Input -->
                        <div class="space-y-1.5">
                            <div class="flex justify-between items-center">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest">Kata Sandi</label>
                                <a href="#" onclick="event.preventDefault(); window.showToast('Silakan hubungi admin untuk reset password.', 'info');" class="text-[9px] font-extrabold text-brand-red hover:underline">Lupa Sandi?</a>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-xs">🔑</span>
                                <input type="password" id="password" placeholder="••••••••" class="w-full bg-white border border-gray-250 rounded-xl pl-9 pr-4 py-3 text-xs focus:outline-none focus:border-brand-red font-semibold text-black transition-all" required minlength="6">
                            </div>
                            <p id="passwordError" class="text-[9px] text-brand-red font-bold hidden">Sandi minimal 6 karakter.</p>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center space-x-2 py-1">
                            <input type="checkbox" id="remember" class="w-4 h-4 rounded text-brand-red focus:ring-brand-red border-gray-300 cursor-pointer">
                            <label for="remember" class="text-[10px] text-gray-500 font-bold uppercase tracking-wider cursor-pointer select-none">Ingat Perangkat Ini</label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn" class="w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 text-white font-extrabold py-3.5 rounded-xl text-xs uppercase tracking-wider transition-all shadow-lg shadow-brand-red/10 flex items-center justify-center space-x-2">
                            <span id="btnText">Masuk Sekarang</span>
                            <!-- Loading Spinner -->
                            <svg id="loadingSpinner" class="animate-spin h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>

                        <div class="relative py-2 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                            <span class="relative z-10 px-3 bg-white text-[9px] font-extrabold text-gray-400 uppercase tracking-widest">ATAU</span>
                        </div>

                        <!-- Google Sign-In Placeholder -->
                        <button type="button" disabled class="w-full bg-white border border-gray-200 text-gray-400 font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider flex items-center justify-center space-x-2 cursor-not-allowed opacity-65">
                            <span>🌐</span>
                            <span>Masuk dengan Google (Segera Hadir)</span>
                        </button>

                        <!-- Sign Up Account -->
                        <a href="{{ route('register') }}" class="block text-center w-full bg-white hover:bg-gray-100 text-brand-dark border border-gray-200 font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider transition-all">
                            Daftar Akun Baru
                        </a>
                    </form>
                </div>
            </div>

        </div>

        <!-- Toast helper -->
        <script src="/js/toast.js"></script>
        <script>
            // Projects Carousel Data
            const carouselItems = [
                {
                    title: "PT Perkebunan Kelapa Sawit Riau",
                    desc: "Perluasan area kebun sawit rakyat mandiri berkapasitas produksi tinggi di Riau.",
                    roi: "18.0% p.a.",
                    tenor: "12 Bulan",
                    min: "Rp10.000.000"
                },
                {
                    title: "PT Perikanan Tuna Modern Ambon",
                    desc: "Ekspansi armada kapal tuna modern dan fasilitas cold storage integrasi di Ambon.",
                    roi: "21.5% p.a.",
                    tenor: "18 Bulan",
                    min: "Rp10.000.000"
                },
                {
                    title: "PT Peternakan Sapi Potong Boyolali",
                    desc: "Pembangunan kandang sapi modern terintegrasi IoT untuk optimalisasi bobot sapi.",
                    roi: "15.2% p.a.",
                    tenor: "8 Bulan",
                    min: "Rp10.000.000"
                }
            ];

            let carouselIndex = 0;
            function rotateCarousel() {
                carouselIndex = (carouselIndex + 1) % carouselItems.length;
                const item = carouselItems[carouselIndex];
                
                // Fade out transition
                const content = document.getElementById('carousel-content');
                content.style.opacity = '0';
                content.style.transform = 'translateY(-5px)';
                
                setTimeout(() => {
                    document.getElementById('carousel-title').textContent = item.title;
                    document.getElementById('carousel-desc').textContent = item.desc;
                    document.getElementById('carousel-roi').textContent = item.roi;
                    document.getElementById('carousel-tenor').textContent = item.tenor;
                    document.getElementById('carousel-min').textContent = item.min;
                    document.getElementById('carousel-count').textContent = (carouselIndex + 1) + " / " + carouselItems.length;
                    
                    // Fade in transition
                    content.style.opacity = '1';
                    content.style.transform = 'translateY(0)';
                }, 300);
            }

            setInterval(rotateCarousel, 5000);

            function handleLogin(e) {
                e.preventDefault();

                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                const emailError = document.getElementById('emailError');
                const passwordError = document.getElementById('passwordError');
                const submitBtn = document.getElementById('submitBtn');
                const btnText = document.getElementById('btnText');
                const loadingSpinner = document.getElementById('loadingSpinner');

                emailError.classList.add('hidden');
                passwordError.classList.add('hidden');

                let isValid = true;

                if (!email.includes('@')) {
                    emailError.classList.remove('hidden');
                    isValid = false;
                }
                if (password.length < 6) {
                    passwordError.classList.remove('hidden');
                    isValid = false;
                }

                if (!isValid) return;

                submitBtn.disabled = true;
                btnText.textContent = "Verifikasi Kredensial...";
                loadingSpinner.classList.remove('hidden');

                fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password,
                        remember: document.getElementById('remember').checked
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.showToast(data.message, 'success');
                        
                        const current_investor = { name: data.name, email: data.email, registeredAt: new Date().toISOString(), status: 'Aktif' };
                        localStorage.setItem('current_investor', JSON.stringify(current_investor));

                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1200);
                    } else {
                        submitBtn.disabled = false;
                        btnText.textContent = "Masuk Sekarang";
                        loadingSpinner.classList.add('hidden');
                        window.showToast(data.message || 'Gagal masuk.', 'error');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    btnText.textContent = "Masuk Sekarang";
                    loadingSpinner.classList.add('hidden');
                    window.showToast('Gagal terhubung ke server.', 'error');
                });
            }

            @if(session('warning'))
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    if (window.showToast) {
                        window.showToast("{{ session('warning') }}", "warning");
                    }
                }, 100);
            });
            @endif
        </script>
    </body>
</html>
