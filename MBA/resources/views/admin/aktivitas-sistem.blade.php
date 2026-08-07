@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 8: AKTIVITAS SISTEM -->
<!-- ============================================== -->
<div id="tab-content-aktivitas" class="tab-pane space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Log Aktivitas Keamanan Sistem</h2>
        <p class="text-[10px] text-gray-500">Rekaman audit aktivitas admin, log perubahan status transaksi investor, dan riwayat login demi kepatuhan regulasi.</p>
    </div>

    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Waktu Log</th>
                    <th class="p-4">Aktor / User</th>
                    <th class="p-4">Kategori Tindakan</th>
                    <th class="p-4">Deskripsi Rinci Aktivitas</th>
                    <th class="p-4">Alamat IP</th>
                </tr>
            </thead>
            <tbody id="securityLogsTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Dynamic Security logs -->
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function initPage() {
        renderSystemActivity();
    }

    function renderSystemActivity() {
        const tbody = document.getElementById('securityLogsTableBody');
        if (!tbody) return;
        tbody.innerHTML = '';

        if (dbSystemLogs.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500 font-bold">Belum ada log aktivitas sistem.</td>
                </tr>
            `;
            return;
        }

        dbSystemLogs.forEach((log) => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            const dateStr = new Date(log.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) + ' ' + new Date(log.created_at).toLocaleTimeString('id-ID');
            
            row.innerHTML = `
                <td class="p-4 text-gray-500 font-mono">${dateStr}</td>
                <td class="p-4 text-black font-extrabold">${log.user ? log.user.name : 'System'}</td>
                <td class="p-4">
                    <span class="px-2 py-0.5 bg-brand-light text-brand-dark rounded text-[9px] font-bold uppercase border border-gray-100">${log.activity}</span>
                </td>
                <td class="p-4 text-gray-700">${log.description}</td>
                <td class="p-4 text-gray-500 font-mono">${log.ip_address || '-'}</td>
            `;
            tbody.appendChild(row);
        });
    }
</script>
@endsection
