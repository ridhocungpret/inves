@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 5: PERSETUJUAN REKENING -->
<!-- ============================================== -->
<div id="tab-content-rekening" class="tab-pane space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Persetujuan Rekening Investor Baru</h2>
        <p class="text-[10px] text-gray-500">Setujui atau tolak rekening bank baru yang didaftarkan oleh investor demi kelancaran pencairan bagi hasil.</p>
    </div>

    <!-- Bank Approval Table -->
    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Investor</th>
                    <th class="p-4">Nama Bank</th>
                    <th class="p-4">Nomor Rekening</th>
                    <th class="p-4">Nama Pemilik</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="rekeningTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Dynamic rows -->
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: REJECT BANK ACCOUNT -->
<div id="bankRejectModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="relative max-w-md w-full bg-white p-6 rounded-3xl shadow-2xl space-y-4 text-left">
        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
            <h3 class="text-xs font-bold text-black uppercase tracking-wider">Tolak Pendaftaran Rekening</h3>
            <button onclick="closeBankRejectModal()" class="text-gray-400 hover:text-red-500 font-bold text-xs">✕ Tutup</button>
        </div>
        
        <div class="space-y-3 text-xs text-gray-600">
            <div>
                <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Investor</span>
                <strong id="rejectBankInvestorName" class="text-black">-</strong>
            </div>
            <div>
                <span class="block font-bold text-gray-500 uppercase text-[9px]">Nama Bank</span>
                <strong id="rejectBankName" class="text-black">-</strong>
            </div>
            <div>
                <span class="block font-bold text-gray-500 uppercase text-[9px]">Nomor Rekening</span>
                <strong id="rejectBankAccountNumber" class="text-black font-mono">-</strong>
            </div>
            
            <form id="bankRejectForm" onsubmit="submitBankRejection(event)" class="space-y-3 pt-2">
                <input type="hidden" id="rejectBankId">
                <div>
                    <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Alasan Penolakan</label>
                    <textarea id="rejectBankReason" required placeholder="Tulis alasan penolakan rekening..." class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red h-24"></textarea>
                    <span id="rejectBankError" class="text-brand-red text-[10px] hidden font-bold mt-1 block"></span>
                </div>
                
                <div class="flex space-x-2 pt-2 justify-end">
                    <button type="button" onclick="closeBankRejectModal()" class="bg-gray-100 hover:bg-gray-200 text-black font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Batal</button>
                    <button type="submit" class="bg-brand-red hover:bg-red-700 text-white font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Tolak Rekening</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function initPage() {
        renderBankApprovalList();
    }

    function renderBankApprovalList() {
        const body = document.getElementById('rekeningTableBody');
        if (!body) return;
        body.innerHTML = '';

        const list = dbPendingBanks;
        if (list.length === 0) {
            body.innerHTML = `
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500 font-bold uppercase tracking-wider">
                        Tidak ada pengajuan persetujuan rekening baru.
                    </td>
                </tr>
            `;
            return;
        }

        list.forEach(acc => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            
            const user = acc.user ? acc.user.name : 'Unknown';
            const dateStr = new Date(acc.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            
            row.innerHTML = `
                <td class="p-4 text-black font-extrabold">${user}</td>
                <td class="p-4 uppercase font-mono">${acc.bank_name}</td>
                <td class="p-4 font-bold font-mono">${acc.account_number}</td>
                <td class="p-4">${acc.account_holder}</td>
                <td class="p-4">
                    <span class="px-2.5 py-0.5 ${acc.status === 'Aktif' ? 'bg-emerald-50 text-brand-green border border-emerald-100' : acc.status === 'Ditolak' ? 'bg-red-50 text-brand-red border border-red-100' : 'bg-yellow-50 text-amber-600 border border-yellow-100'} rounded text-[9px] font-bold uppercase">
                        ${acc.status}
                    </span>
                </td>
                <td class="p-4 font-mono">${dateStr}</td>
                <td class="p-4 flex items-center justify-center space-x-2 pt-6">
                    ${acc.status === 'Menunggu Verifikasi' ? `
                        <button onclick="verifyBankAccount(event, ${acc.id}, 'Setujui')" class="bg-brand-green text-white hover:bg-green-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Setujui</button>
                        <button onclick="openBankRejectModal(${acc.id})" class="bg-brand-red text-white hover:bg-red-700 font-bold text-[9px] px-2.5 py-1.5 rounded-xl uppercase tracking-wider transition-all">Tolak</button>
                    ` : `<span class="text-gray-400 text-[10px] font-bold">SELESAI</span>`}
                </td>
            `;
            body.appendChild(row);
        });
    }

    function verifyBankAccount(event, id, action) {
        event.stopPropagation();
        
        fetch(`/admin/bank/verify/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action: action })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                const acc = dbPendingBanks.find(a => a.id === id);
                if (acc) acc.status = action === 'Setujui' ? 'Aktif' : 'Ditolak';
                renderBankApprovalList();
            } else {
                window.showToast('⚠ Gagal memproses.', 'error');
            }
        });
    }

    function openBankRejectModal(id) {
        const acc = dbPendingBanks.find(a => a.id === id);
        if (!acc) return;

        document.getElementById('rejectBankId').value = id;
        document.getElementById('rejectBankInvestorName').textContent = acc.user ? acc.user.name : '-';
        document.getElementById('rejectBankName').textContent = acc.bank_name;
        document.getElementById('rejectBankAccountNumber').textContent = acc.account_number;
        document.getElementById('rejectBankReason').value = '';
        
        document.getElementById('bankRejectModal').classList.remove('hidden');
    }

    function closeBankRejectModal() {
        document.getElementById('bankRejectModal').classList.add('hidden');
    }

    function submitBankRejection(e) {
        e.preventDefault();
        const id = document.getElementById('rejectBankId').value;
        const reason = document.getElementById('rejectBankReason').value;

        fetch(`/admin/bank/verify/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action: 'Tolak', reason: reason })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                const acc = dbPendingBanks.find(a => a.id === parseInt(id));
                if (acc) acc.status = 'Ditolak';
                renderBankApprovalList();
                closeBankRejectModal();
            } else {
                window.showToast('⚠ Gagal memproses penolakan.', 'error');
            }
        });
    }
</script>
@endsection
