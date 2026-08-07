<style>
    .sidebar-link-active {
        background: linear-gradient(90deg, rgba(211,47,47,0.1) 0%, rgba(211,47,47,0.05) 100%);
        color: #D32F2F;
        border-left: 4px solid #D32F2F;
        font-weight: 700 !important;
    }
</style>

<aside id="investorSidebar" class="flex flex-col w-[260px] bg-white/80 backdrop-blur-md border-r border-gray-100/50 shrink-0 transition-all duration-300 relative z-30 shadow-lg">
    <div class="h-16 flex items-center justify-between px-6 border-b border-gray-50/50">
        <a href="{{ route('welcome') }}" class="flex items-center space-x-2">
            <span class="text-2xl font-extrabold tracking-tight">
                <span class="text-brand-red">M</span><span class="text-brand-dark">B</span><span class="text-brand-red">A</span>
            </span>
            <span class="w-2.5 h-2.5 rounded-full bg-brand-gold"></span>
        </a>
        <button onclick="toggleInvestorSidebar()" class="lg:hidden p-1.5 hover:bg-gray-50 rounded-xl text-gray-500">
            ✕
        </button>
    </div>

    <!-- User Profile Card in Sidebar -->
    <div class="px-6 py-4 border-b border-gray-50/50 flex items-center space-x-3 sidebar-label">
        <img id="sidebarAvatar" src="{{ Auth::user()->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&q=80' }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-brand-gold shadow-sm">
        <div class="min-w-0">
            <p class="text-[10px] font-bold text-black uppercase tracking-wider truncate">{{ Auth::user()->name }}</p>
            <p class="text-[8px] text-brand-gold font-bold uppercase tracking-widest">Mitra Investor</p>
        </div>
    </div>

    @php
        $route = Route::currentRouteName();
    @endphp

    <nav class="flex-1 py-6 space-y-1 px-3">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'dashboard' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">🏠</span>
            <span class="sidebar-label">Dashboard</span>
        </a>
        <a href="{{ route('bursa-proyek') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ in_array($route, ['bursa-proyek', 'project-detail', 'tanam-modal', 'pembayaran']) ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">🏢</span>
            <span class="sidebar-label">Bursa Proyek</span>
        </a>
        <a href="{{ route('portofolio') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'portofolio' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">💼</span>
            <span class="sidebar-label">Portofolio</span>
        </a>
        <a href="{{ route('payouts') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'payouts' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">💰</span>
            <span class="sidebar-label">Pengembalian Modal</span>
        </a>
        <a href="{{ route('buku-tabungan') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'buku-tabungan' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">📖</span>
            <span class="sidebar-label">Buku Tabungan</span>
        </a>
        <a href="{{ route('riwayat-investasi') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'riwayat-investasi' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">📜</span>
            <span class="sidebar-label">Riwayat Investasi</span>
        </a>
        <a href="{{ route('rekening-saya') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'rekening-saya' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">🏦</span>
            <span class="sidebar-label">Rekening Saya</span>
        </a>
        <a href="{{ route('profil') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold rounded-xl transition-all {{ $route == 'profil' ? 'sidebar-link-active' : 'text-gray-700 hover:bg-brand-gold/10 hover:text-brand-gold' }}">
            <span class="text-base">👤</span>
            <span class="sidebar-label">Profil</span>
        </a>
        <div class="h-px bg-gray-100/50 my-4"></div>
        <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-3 h-[46px] text-xs font-bold text-gray-500 hover:text-brand-red rounded-xl transition-all">
            <span class="text-base">🚪</span>
            <span class="sidebar-label">Logout</span>
        </a>
    </nav>

    <!-- Sidebar Collapse Button -->
    <div class="p-4 border-t border-gray-100/50 hidden lg:block">
        <button onclick="toggleInvestorSidebarCollapse()" class="w-full bg-brand-light hover:bg-gray-100/50 text-gray-600 font-bold py-2.5 rounded-xl text-[10px] transition-colors text-center uppercase tracking-wider">
            ← Collapse
        </button>
    </div>
</aside>

<script>
    function toggleInvestorSidebar() {
        const sidebar = document.getElementById('investorSidebar');
        if (sidebar) {
            sidebar.classList.toggle('-translate-x-full');
            sidebar.classList.toggle('lg:flex');
        }
    }
    function toggleInvestorSidebarCollapse() {
        const sidebar = document.getElementById('investorSidebar');
        const isCollapsed = sidebar.classList.contains('w-[80px]');
        const labels = document.querySelectorAll('.sidebar-label');
        
        if (isCollapsed) {
            sidebar.className = "flex flex-col w-[260px] bg-white/80 backdrop-blur-md border-r border-gray-100/50 shrink-0 transition-all duration-300 relative z-30 shadow-lg";
            labels.forEach(l => l.classList.remove('hidden'));
        } else {
            sidebar.className = "flex flex-col w-[80px] bg-white/80 backdrop-blur-md border-r border-gray-100/50 shrink-0 transition-all duration-300 relative z-30 shadow-lg overflow-hidden";
            labels.forEach(l => l.classList.add('hidden'));
        }
    }
</script>
