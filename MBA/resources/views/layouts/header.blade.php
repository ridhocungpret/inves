<header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-6 shrink-0 relative z-25 shadow-sm">
    <div class="flex items-center space-x-4">
        <!-- Sidebar Toggle for Mobile -->
        <button onclick="toggleInvestorSidebar()" class="lg:hidden p-1.5 hover:bg-gray-50 rounded-xl text-gray-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        
        <button onclick="toggleNotifPanel()" class="relative p-1.5 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
            <span id="notifBadge" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-brand-red border-2 border-white animate-pulse hidden"></span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        </button>
    </div>
    
    <!-- Right: User Profil & Status -->
    <div class="flex items-center space-x-4">
        <div class="relative inline-block text-left">
            <button onclick="toggleProfileDropdown(event)" class="flex items-center space-x-3 focus:outline-none">
                <img id="navbarAvatar" src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&q=80' }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-brand-gold">
                <div class="text-left hidden sm:block">
                    <p class="text-[10px] font-bold text-black uppercase tracking-wider">{{ Auth::user()->name }}</p>
                    <p class="text-[8px] text-brand-gold font-bold uppercase tracking-widest">Mitra Investor</p>
                </div>
                <span class="text-gray-400 text-xs">▼</span>
            </button>
            
            <!-- Dropdown menu -->
            <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-100 shadow-2xl rounded-2xl p-2 z-50 text-xs font-semibold">
                <a href="{{ route('profil') }}" class="block px-4 py-2 text-gray-700 hover:bg-brand-light hover:text-brand-red rounded-xl transition-colors">👤 Profil Saya</a>
                <a href="{{ route('rekening-saya') }}" class="block px-4 py-2 text-gray-700 hover:bg-brand-light hover:text-brand-red rounded-xl transition-colors">⚙ Pengaturan</a>
                <hr class="my-1 border-gray-50">
                <a href="{{ route('logout') }}" class="block px-4 py-2 text-brand-red hover:bg-brand-light rounded-xl transition-colors">🚪 Logout</a>
            </div>
        </div>
    </div>
</header>

<!-- NOTIFICATION PANEL -->
<div id="notifPanel" class="hidden absolute right-6 top-16 bg-white w-80 border border-gray-100 shadow-2xl rounded-2xl p-4 z-40 space-y-3">
    <div class="flex justify-between items-center border-b border-gray-50 pb-2">
        <h4 class="font-bold text-xs text-black">Notifikasi Terbaru</h4>
        <button onclick="markNotificationsRead()" class="text-[9px] text-brand-red font-bold hover:underline">Tandai Dibaca</button>
    </div>
    <div class="space-y-3 divide-y divide-gray-50 max-h-60 overflow-y-auto" id="notifItemsContainer">
        <!-- Loaded via AJAX -->
    </div>
</div>

<script>
    function toggleProfileDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('hidden');
    }
    function toggleNotifPanel() {
        const panel = document.getElementById('notifPanel');
        if (panel) {
            panel.classList.toggle('hidden');
        }
    }
    window.addEventListener('click', function() {
        const dropdown = document.getElementById('profileDropdown');
        if (dropdown && !dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
        }
    });

    function loadRealtimeNotifications() {
        fetch('/api/notifications')
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('notifItemsContainer');
                const badge = document.getElementById('notifBadge');
                if (data.length > 0) {
                    badge.classList.remove('hidden');
                    let html = '';
                    data.forEach(item => {
                        html += `
                            <div class="pt-2 text-[11px] space-y-1">
                                <p class="font-bold text-black">${item.title}</p>
                                <p class="text-gray-700">${item.message}</p>
                                <span class="text-[9px] text-gray-300">Baru saja</span>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                    
                    // Also trigger a modern toast if it was a new notification
                    const lastNotifCount = sessionStorage.getItem('last_notif_count') || 0;
                    if (data.length > lastNotifCount) {
                        const latest = data[0];
                        if (window.showToast) {
                            window.showToast(`🔔 ${latest.title}: ${latest.message}`, 'info');
                        }
                    }
                    sessionStorage.setItem('last_notif_count', data.length);
                } else {
                    badge.classList.add('hidden');
                    container.innerHTML = '<p class="text-[10px] text-gray-400 text-center py-4">Tidak ada notifikasi baru.</p>';
                    sessionStorage.setItem('last_notif_count', 0);
                }
            });
    }

    function markNotificationsRead() {
        fetch('/api/notifications/read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(() => {
            loadRealtimeNotifications();
            if (window.showToast) {
                window.showToast('Semua notifikasi ditandai sebagai telah dibaca.', 'success');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', loadRealtimeNotifications);
    setInterval(loadRealtimeNotifications, 8000);
</script>
