<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profil Investor - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-brand-dark antialiased selection:bg-brand-red selection:text-white">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            <!-- SIDEBAR (w-[250px], menu height 50px, icons 20px) -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-6 space-y-6 flex-1 max-w-2xl mx-auto w-full">
                    
                    <div class="premium-card bg-white p-6 space-y-6">
                        
                        <div class="flex flex-col items-center space-y-3">
                            <div class="relative">
                                <img id="profileImagePreview" src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&q=80' }}" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                                <button onclick="document.getElementById('profilePhotoInput').click()" class="absolute bottom-0 right-0 p-1.5 rounded-full bg-brand-red text-white hover:bg-red-700 transition-colors shadow shadow-brand-red/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </button>
                                <input type="file" id="profilePhotoInput" class="hidden" accept="image/*" onchange="previewProfilePhoto(this)">
                            </div>
                            <div class="text-center">
                                <h2 class="text-base font-bold text-black">{{ Auth::user()->name }}</h2>
                                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Mitra Investor</span>
                            </div>
                        </div>

                        <form id="profileForm" onsubmit="submitProfileForm(event)" class="space-y-4 text-xs text-gray-500">
                            <div class="space-y-1">
                                <label class="font-bold text-black">Nama Lengkap</label>
                                <input type="text" id="profileName" value="{{ Auth::user()->name }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-brand-red font-semibold text-black">
                            </div>
                            <div class="space-y-1">
                                <label class="font-bold text-black">Email</label>
                                <input type="email" id="profileEmail" value="{{ Auth::user()->email }}" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-brand-red">
                            </div>
                            <div class="space-y-1">
                                <label class="font-bold text-black">Ubah Password Baru</label>
                                <input type="password" id="profilePassword" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-brand-red">
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold py-3.5 rounded-xl text-xs shadow-lg shadow-brand-red/10 transition-all uppercase tracking-wide">
                                SIMPAN PERUBAHAN
                            </button>
                        </form>
                    </div>

                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            function previewProfilePhoto(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('profileImagePreview').src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);

                    // Automatically upload photo to Laravel storage immediately
                    const formData = new FormData();
                    formData.append('photo', input.files[0]);
                    formData.append('name', document.getElementById('profileName').value);
                    formData.append('email', document.getElementById('profileEmail').value);

                    fetch("{{ route('profil.update') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.showToast('✔ Foto profil berhasil diperbarui.', 'success');
                            const newPhotoUrl = data.user.photo;
                            
                            // Update DOM elements instantly
                            document.getElementById('profileImagePreview').src = newPhotoUrl;
                            
                            // Navbar
                            const navImg = document.getElementById('navbarAvatar');
                            if (navImg) navImg.src = newPhotoUrl;
                            
                            // Sidebar
                            const sideImg = document.getElementById('sidebarAvatar');
                            if (sideImg) sideImg.src = newPhotoUrl;

                            // Dashboard welcome avatar
                            const dashImg = document.getElementById('dashboardAvatar');
                            if (dashImg) dashImg.src = newPhotoUrl;
                        } else {
                            window.showToast('⚠ ' + (data.message || 'Gagal mengunggah foto.'), 'error');
                        }
                    })
                    .catch(err => {
                        window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
                    });
                }
            }

            function submitProfileForm(e) {
                e.preventDefault();
                const name = document.getElementById('profileName').value;
                const email = document.getElementById('profileEmail').value;
                const password = document.getElementById('profilePassword').value;

                const formData = new FormData();
                formData.append('name', name);
                formData.append('email', email);
                if (password) {
                    formData.append('password', password);
                }

                fetch("{{ route('profil.update') }}", {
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
                    } else {
                        window.showToast('⚠ ' + (data.message || 'Terjadi kesalahan.'), 'error');
                    }
                })
                .catch(err => {
                    window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
                });
            }
        </script>
    </body>
</html>
