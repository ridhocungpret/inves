<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftar Investor - MBA (Management Braint App)</title>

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
        </style>
    </head>
    <body class="bg-brand-light text-brand-dark antialiased min-h-screen flex items-center justify-center p-4 selection:bg-brand-red selection:text-white">

        <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 lg:p-10 space-y-6">
            
            <!-- Header -->
            <div class="text-center space-y-2">
                <a href="{{ route('welcome') }}" class="inline-flex items-center space-x-2">
                    <span class="text-3xl font-extrabold tracking-tight">
                        <span class="text-brand-red font-bold text-black">M</span>B<span class="text-brand-red font-bold text-black">A</span>
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-gold"></span>
                </a>
                <h2 class="text-xl font-bold text-black">Daftar Akun Investor</h2>
                <p class="text-xs text-gray-700">Buat akun untuk mulai mendanai proyek bisnis terkurasi.</p>
            </div>

            <!-- Form Register -->
            <form id="registerForm" class="space-y-4" onsubmit="handleRegister(event)">
                <!-- Nama Lengkap -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap</label>
                    <input type="text" id="name" placeholder="John Doe" class="w-full bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red transition-all font-medium text-black" required>
                </div>

                <!-- Email -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-700 uppercase tracking-wider">Alamat Email</label>
                    <input type="email" id="email" placeholder="john@example.com" class="w-full bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red transition-all font-medium text-black" required>
                    <p id="emailError" class="text-[10px] text-brand-red hidden">Email tidak valid.</p>
                </div>

                <!-- Nomor HP -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-700 uppercase tracking-wider">Nomor Handphone</label>
                    <input type="tel" id="phone" placeholder="0812XXXXXXXX" class="w-full bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red transition-all font-medium text-black" required>
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-700 uppercase tracking-wider">Password</label>
                    <input type="password" id="password" placeholder="••••••••" class="w-full bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red transition-all font-medium text-black" required minlength="6">
                </div>

                <!-- Konfirmasi Password -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-700 uppercase tracking-wider">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" placeholder="••••••••" class="w-full bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red transition-all font-medium text-black" required>
                    <p id="passwordError" class="text-[10px] text-brand-red hidden">Konfirmasi password tidak cocok.</p>
                </div>

                <!-- Checkbox Syarat & Ketentuan -->
                <div class="flex items-start space-x-2 py-1">
                    <input type="checkbox" id="terms" class="w-4 h-4 mt-0.5 rounded text-brand-red focus:ring-brand-red border-gray-300" required>
                    <label for="terms" class="text-[10px] text-gray-500 font-medium cursor-pointer leading-relaxed">
                        Saya menyetujui <a href="#terms" class="text-brand-red hover:underline">syarat & ketentuan</a> yang berlaku di platform MBA.
                    </label>
                </div>

                <!-- Button Daftar Sekarang (Loading Simulation) -->
                <button type="submit" id="submitBtn" class="w-full bg-brand-red hover:bg-red-700 text-white font-semibold py-3.5 rounded-xl text-xs tracking-wide transition-all shadow-lg shadow-brand-red/10 hover:shadow-brand-red/20 flex items-center justify-center">
                    <span id="btnText" class="font-bold">Daftar Sekarang</span>
                    <!-- Spinner -->
                    <svg id="loadingSpinner" class="animate-spin -ml-1 mr-3 h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>

                <!-- Link Login -->
                <div class="text-center pt-2">
                    <p class="text-xs text-gray-700">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-red hover:underline">Masuk di sini</a></p>
                </div>
            </form>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            function handleRegister(e) {
                e.preventDefault();

                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const phone = document.getElementById('phone').value;
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;
                const terms = document.getElementById('terms').checked;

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
                if (password !== confirmPassword) {
                    passwordError.classList.remove('hidden');
                    isValid = false;
                }

                if (!isValid) return;

                // Simulate loading state
                submitBtn.disabled = true;
                btnText.textContent = "Mendaftarkan...";
                loadingSpinner.classList.remove('hidden');

                fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        password: password,
                        password_confirmation: confirmPassword
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.showToast(data.message, 'success');

                        // Store investor data in localStorage for future admin/user modules
                        const registeredInvestor = { name, email, phone, registeredAt: new Date().toISOString(), status: 'Aktif' };
                        localStorage.setItem('current_investor', JSON.stringify(registeredInvestor));
                        
                        let allInvestors = JSON.parse(localStorage.getItem('all_investors') || '[]');
                        allInvestors.push(registeredInvestor);
                        localStorage.setItem('all_investors', JSON.stringify(allInvestors));

                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    } else {
                        submitBtn.disabled = false;
                        btnText.textContent = "Daftar Sekarang";
                        loadingSpinner.classList.add('hidden');
                        window.showToast(data.message || 'Pendaftaran gagal.', 'error');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    btnText.textContent = "Daftar Sekarang";
                    loadingSpinner.classList.add('hidden');
                    window.showToast('Gagal terhubung ke server.', 'error');
                });
            }
        </script>

    </body>
</html>
