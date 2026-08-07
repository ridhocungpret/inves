<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Admin - MBA (Management Brain App)</title>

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
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
            .sidebar-link-active {
                background: linear-gradient(90deg, rgba(211,47,47,0.1) 0%, rgba(211,47,47,0.05) 100%);
                color: #D32F2F;
                border-left: 4px solid #D32F2F;
                font-weight: 700 !important;
            }
            .sidebar-link-hover:hover {
                background-color: rgba(197, 168, 128, 0.1);
                color: #C5A880;
            }
            .premium-card {
                border-radius: 16px;
                box-shadow: 0 4px 20px -2px rgba(0,0,0,0.02), 0 2px 8px -1px rgba(0,0,0,0.02);
                border: 1px solid #f1f3f7;
            }
        </style>
        @yield('styles')
    </head>
            
    <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="initAdminPanel()">
        <!-- Top Brand Gradient Accent Line -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex relative overflow-hidden">

            <!-- SIDEBAR -->
            <aside id="adminSidebar" class="flex flex-col w-[260px] bg-white border-r border-gray-100 shrink-0 transition-all duration-300 relative z-30">
                <div class="h-16 flex items-center justify-between px-6 border-b border-gray-50">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-2">
                        <span class="text-2xl font-extrabold tracking-tight">
                            <span class="text-yellow-500 font-bold">M</span><span class="text-amber-500 font-bold">B</span><span class="text-brand-red font-bold">A</span>
                        </span>
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-gold"></span>
                        <span class="text-[8px] bg-brand-red/10 text-brand-red font-bold px-1.5 py-0.5 rounded tracking-wide uppercase">Admin Panel</span>
                    </a>
                    <button onclick="toggleSidebar()" class="lg:hidden p-1.5 hover:bg-gray-50 rounded-xl text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <nav class="flex-1 py-4 space-y-1 overflow-y-auto px-3">
                    <div class="text-[9px] font-bold text-gray-400 uppercase px-3 mb-1 tracking-wider">Main</div>
                    <a href="{{ route('admin.dashboard') }}" id="btn-dashboard" class="{{ Request::routeIs('admin.dashboard') && !request('tab') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>🏠</span>
                        <span>Dashboard</span>
                    </a>

                    <div class="text-[9px] font-bold text-gray-400 uppercase px-3 pt-3 mb-1 tracking-wider">Investasi & Proyek</div>
                    <a href="{{ route('admin.dashboard', ['tab' => 'investor']) }}" id="btn-investor" class="{{ Request::routeIs('admin.dashboard') && request('tab') == 'investor' ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>👤</span>
                        <span>Manajemen Investor</span>
                    </a>
                    <a href="{{ route('admin.dashboard', ['tab' => 'proyek']) }}" id="btn-proyek" class="{{ Request::routeIs('admin.dashboard') && request('tab') == 'proyek' ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>🏢</span>
                        <span>Manajemen Proyek</span>
                    </a>
                    <a href="{{ route('admin.dashboard', ['tab' => 'verifikasi']) }}" id="btn-verifikasi" class="{{ Request::routeIs('admin.dashboard') && request('tab') == 'verifikasi' ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left justify-between">
                        <div class="flex items-center space-x-3">
                            <span>💳</span>
                            <span>Verifikasi Pembayaran</span>
                        </div>
                        <span id="badgeVerifikasi" class="hidden px-2 py-0.5 bg-brand-red/10 text-brand-red text-[8px] font-extrabold rounded-full">0</span>
                    </a>
                    <a href="{{ route('admin.persetujuan-rekening') }}" id="btn-rekening" class="{{ Request::routeIs('admin.persetujuan-rekening') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left justify-between">
                        <div class="flex items-center space-x-3">
                            <span>🏦</span>
                            <span>Persetujuan Rekening</span>
                        </div>
                        <span id="badgeRekening" class="hidden px-2 py-0.5 bg-brand-red/10 text-brand-red text-[8px] font-extrabold rounded-full">0</span>
                    </a>

                    <div class="text-[9px] font-bold text-gray-400 uppercase px-3 pt-3 mb-1 tracking-wider">Keuangan</div>
                    <a href="{{ route('admin.pengembalian-modal') }}" id="btn-pengembalian" class="{{ Request::routeIs('admin.pengembalian-modal') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>💰</span>
                        <span>Pengembalian Modal</span>
                    </a>
                    <a href="{{ route('admin.laporan-keuangan') }}" id="btn-keuangan" class="{{ Request::routeIs('admin.laporan-keuangan') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>📊</span>
                        <span>Laporan Keuangan</span>
                    </a>

                    <div class="text-[9px] font-bold text-gray-400 uppercase px-3 pt-3 mb-1 tracking-wider">Sistem & Pengaturan</div>
                    <a href="{{ route('admin.aktivitas-sistem') }}" id="btn-aktivitas" class="{{ Request::routeIs('admin.aktivitas-sistem') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>📝</span>
                        <span>Aktivitas Sistem</span>
                    </a>
                    <a href="{{ route('admin.pengaturan-website') }}" id="btn-pengaturan" class="{{ Request::routeIs('admin.pengaturan-website') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>⚙</span>
                        <span>Pengaturan Website</span>
                    </a>
                    <a href="{{ route('admin.profile-admin') }}" id="btn-profil" class="{{ Request::routeIs('admin.profile-admin') ? 'sidebar-link-active' : 'sidebar-link-hover text-gray-700' }} flex items-center space-x-3 w-full px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all text-left">
                        <span>👤</span>
                        <span>Profil Admin</span>
                    </a>

                    <div class="h-px bg-gray-100 my-4"></div>
                    <a href="{{ route('logout') }}" class="sidebar-link-hover text-gray-500 hover:text-brand-red flex items-center space-x-3 px-3 h-[42px] text-[11px] font-semibold rounded-lg transition-all">
                        <span>🚪</span>
                        <span>Logout</span>
                    </a>
                </nav>

                <!-- Sidebar Collapse Button -->
                <div class="p-4 border-t border-gray-50 hidden lg:block">
                    <button onclick="toggleSidebarCollapse()" class="w-full bg-brand-light hover:bg-gray-100 text-gray-600 font-bold py-2 rounded-xl text-[10px] transition-colors text-center uppercase tracking-wider">
                        ← Collapse Sidebar
                    </button>
                </div>
            </aside>

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen relative">

                <!-- TOPBAR / HEADER -->
                <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-6 shrink-0 relative z-25">
                    <div class="flex items-center space-x-4">
                        <button onclick="toggleSidebar()" class="lg:hidden p-1.5 hover:bg-gray-50 rounded-xl text-gray-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        <div class="hidden sm:block">
                            <h1 class="text-xs font-extrabold text-black uppercase tracking-widest">Selamat Datang, Admin MBA</h1>
                            <p class="text-[9px] text-gray-400 font-semibold mt-0.5" id="realtimeClock">Memuat waktu...</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="relative hidden md:block">
                            <input type="text" placeholder="Cari investor / proyek..." class="w-60 bg-brand-light border border-gray-200 rounded-xl pl-9 pr-4 py-2 text-xs focus:outline-none focus:border-brand-red font-semibold text-black">
                            <span class="absolute left-3 top-2.5 text-gray-400 text-xs">🔍</span>
                        </div>

                        <!-- Notification Bell Dropdown -->
                        <div class="relative">
                            <button onclick="toggleNotificationDropdown()" class="relative p-2 bg-brand-light hover:bg-gray-100 rounded-xl text-gray-600 transition-colors">
                                <span>🔔</span>
                                <span id="notifBadge" class="absolute top-1.5 right-1.5 w-2 h-2 bg-brand-red rounded-full hidden"></span>
                            </button>
                            
                            <!-- Dropdown Panel -->
                            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 overflow-hidden text-left">
                                <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                                    <span class="text-xs font-bold text-black uppercase tracking-wider">Notifikasi Admin</span>
                                    <button onclick="markAllNotificationsAsRead()" class="text-[9px] text-brand-red hover:underline font-extrabold uppercase">Tandai semua dibaca</button>
                                </div>
                                <div id="notifListContainer" class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                                    <!-- Dynamic JS Injection -->
                                </div>
                            </div>
                        </div>

                        <!-- Admin Photo -->
                        <div class="flex items-center space-x-3">
                            <img src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-brand-gold">
                            <div class="text-left hidden sm:block">
                                <p class="text-[10px] font-bold text-black uppercase tracking-wider">{{ Auth::user()->name }}</p>
                                <p class="text-[8px] text-brand-gold font-bold uppercase tracking-widest">Super Administrator</p>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- SKELETON LOADER OVERLAY -->
                <div id="skeletonOverlay" class="hidden absolute inset-0 bg-white/95 backdrop-blur-sm z-50 flex items-center justify-center">
                    <div class="w-full max-w-4xl p-8 space-y-6">
                        <div class="h-8 bg-gray-200 rounded-lg animate-pulse w-1/4"></div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
                            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
                            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
                            <div class="h-24 bg-gray-200 rounded-xl animate-pulse"></div>
                        </div>
                        <div class="h-64 bg-gray-200 rounded-2xl animate-pulse"></div>
                    </div>
                </div>

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-8 space-y-8 flex-1 pb-24">
                    @yield('content')
                </main>
            </div>
        </div>

        <!-- Toast Notification Helper -->
        <script src="/js/toast.js"></script>

        <script>
            // Global DB variables fallback to avoid crashes if variables are missing
            const dbUsers = @json($users ?? []);
            const dbPendingBanks = @json($pendingBanks ?? []);
            const dbPendingInvestments = @json($pendingInvestments ?? []);
            const dbProjects = @json($projects ?? []);
            const dbActivities = @json($activities ?? []);
            const dbNotifications = @json($notifications ?? []);
            const dbSettings = @json($settings ?? []);
            const dbSystemLogs = @json($systemLogs ?? []);

            function formatRupiah(number) {
                return 'Rp' + Math.round(number).toLocaleString('id-ID');
            }

            function toggleSidebar() {
                const sidebar = document.getElementById('adminSidebar');
                sidebar.classList.toggle('-translate-x-full');
                sidebar.classList.toggle('absolute');
            }

            function toggleSidebarCollapse() {
                const sidebar = document.getElementById('adminSidebar');
                const isCollapsed = sidebar.classList.contains('w-[80px]');
                
                if (isCollapsed) {
                    sidebar.className = "flex flex-col w-[260px] bg-white border-r border-gray-100 shrink-0 transition-all duration-300 relative z-30";
                } else {
                    sidebar.className = "flex flex-col w-[80px] bg-white border-r border-gray-100 shrink-0 transition-all duration-300 relative z-30 overflow-hidden";
                }
            }

            // Notification dropdown rendering
            function toggleNotificationDropdown() {
                const dropdown = document.getElementById('notifDropdown');
                dropdown.classList.toggle('hidden');
            }

            function renderNotificationDropdown() {
                const container = document.getElementById('notifListContainer');
                if (!container) return;
                container.innerHTML = '';

                const unreadNotifs = dbNotifications.filter(n => !n.is_read);
                const badge = document.getElementById('notifBadge');
                if (unreadNotifs.length > 0) {
                    if (badge) badge.classList.remove('hidden');
                } else {
                    if (badge) badge.classList.add('hidden');
                }

                if (dbNotifications.length === 0) {
                    container.innerHTML = `
                        <div class="p-6 text-center text-gray-500 font-bold text-[11px] uppercase tracking-wider">
                            Tidak ada notifikasi baru.
                        </div>
                    `;
                    return;
                }

                dbNotifications.forEach(n => {
                    const el = document.createElement('div');
                    el.className = "p-4 hover:bg-gray-50/80 transition-colors relative cursor-pointer " + (n.is_read ? 'opacity-60' : 'bg-brand-red/[0.02]');
                    const timeAgo = new Date(n.created_at).toLocaleDateString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    el.innerHTML = `
                        <div class="flex items-start justify-between space-x-2">
                            <div class="space-y-0.5">
                                <h4 class="font-extrabold text-black tracking-wide uppercase text-[10px]">${n.title}</h4>
                                <p class="text-[10px] text-gray-500 font-medium leading-relaxed">${n.message}</p>
                                <span class="block text-[8px] font-bold text-gray-400 font-mono mt-1">${timeAgo}</span>
                            </div>
                            ${!n.is_read ? `<button onclick="markNotificationAsRead(event, ${n.id})" class="text-[8px] font-extrabold text-brand-red uppercase tracking-wider hover:underline">Baca</button>` : ''}
                        </div>
                    `;
                    container.appendChild(el);
                });
            }

            function markNotificationAsRead(event, id) {
                event.stopPropagation();
                fetch(`/admin/api/notifications/read/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const notif = dbNotifications.find(n => n.id === id);
                        if (notif) notif.is_read = true;
                        renderNotificationDropdown();
                        // Update specific page badges/numbers if they exist
                        const dbPendingPayments = dbPendingInvestments.filter(i => i.status === 'Menunggu Verifikasi').length;
                        const dbPendingAccounts = dbPendingBanks.filter(a => a.status === 'Menunggu Verifikasi').length;
                        const bVer = document.getElementById('badgeVerifikasi');
                        if (bVer) {
                            if (dbPendingPayments > 0) { bVer.textContent = dbPendingPayments; bVer.classList.remove('hidden'); }
                            else { bVer.classList.add('hidden'); }
                        }
                        const bRek = document.getElementById('badgeRekening');
                        if (bRek) {
                            if (dbPendingAccounts > 0) { bRek.textContent = dbPendingAccounts; bRek.classList.remove('hidden'); }
                            else { bRek.classList.add('hidden'); }
                        }
                    }
                });
            }

            function markAllNotificationsAsRead() {
                fetch("/admin/api/notifications/read-all", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        dbNotifications.forEach(n => n.is_read = true);
                        renderNotificationDropdown();
                        window.showToast('Semua notifikasi ditandai dibaca.', 'success');
                    }
                });
            }

            function initAdminPanel() {
                try {
                    // Realtime DateTime Clock
                    setInterval(() => {
                        try {
                            const clock = document.getElementById('realtimeClock');
                            if (clock) {
                                const d = new Date();
                                clock.textContent = d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + " - " + d.toLocaleTimeString('id-ID');
                            }
                        } catch (e) { console.error(e); }
                    }, 1000);

                    // Close dropdown on outside click
                    window.addEventListener('click', function(e) {
                        try {
                            const dropdown = document.getElementById('notifDropdown');
                            if (dropdown) {
                                const bellBtn = dropdown.previousElementSibling;
                                if (bellBtn && !dropdown.contains(e.target) && !bellBtn.contains(e.target)) {
                                    dropdown.classList.add('hidden');
                                }
                            }
                        } catch (err) { console.error(err); }
                    });

                    // Set notification counts in navigation badges initially
                    const pendingPayments = dbPendingInvestments.filter(i => i.status === 'Menunggu Verifikasi').length;
                    const pendingAccounts = dbPendingBanks.filter(a => a.status === 'Menunggu Verifikasi').length;
                    const bVer = document.getElementById('badgeVerifikasi');
                    if (bVer) {
                        if (pendingPayments > 0) {
                            bVer.textContent = pendingPayments;
                            bVer.classList.remove('hidden');
                        } else {
                            bVer.classList.add('hidden');
                        }
                    }
                    const bRek = document.getElementById('badgeRekening');
                    if (bRek) {
                        if (pendingAccounts > 0) {
                            bRek.textContent = pendingAccounts;
                            bRek.classList.remove('hidden');
                        } else {
                            bRek.classList.add('hidden');
                        }
                    }

                    renderNotificationDropdown();

                    // If page has page-specific init function, call it
                    if (typeof initPage === 'function') {
                        initPage();
                    }
                } catch (error) {
                    console.error("Crash during initAdminPanel:", error);
                }
            }
        </script>
        @yield('scripts')
    </body>
</html>
