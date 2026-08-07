@extends('layouts.admin')

@section('content')
<!-- ============================================== -->
<!-- TAB 6: PENGEMBALIAN MODAL -->
<!-- ============================================== -->
<div id="tab-content-pengembalian" class="tab-pane space-y-8">
    <div>
        <h2 class="text-sm font-extrabold text-black uppercase tracking-wider">Kelola Pengembalian Modal & Bagi Hasil</h2>
        <p class="text-[10px] text-gray-500">Kirimkan nominal pengembalian berkala (Bagi Hasil / ROI) proyek bisnis langsung ke buku tabungan investor ritel.</p>
    </div>

    <!-- Capital Repayment Overview Table -->
    <div class="premium-card bg-white p-6 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-brand-light text-gray-700 uppercase tracking-wider font-bold border-b border-gray-100">
                    <th class="p-4">Logo</th>
                    <th class="p-4">Nama Proyek</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Target Dana</th>
                    <th class="p-4">Terkumpul</th>
                    <th class="p-4">Durasi</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="pengembalianTableBody" class="divide-y divide-gray-50 font-semibold text-gray-600">
                <!-- Dynamic rows -->
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: PAYOUT FORM (BAGI HASIL & PENGEMBALIAN MODAL) -->
<div id="payoutModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="relative max-w-lg w-full bg-white p-6 rounded-3xl shadow-2xl space-y-4 text-left">
        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
            <h3 class="text-xs font-bold text-black uppercase tracking-wider">Form Pengembalian Modal & Bagi Hasil</h3>
            <button onclick="closePayoutModal()" class="text-gray-400 hover:text-red-500 font-bold text-xs">✕ Tutup</button>
        </div>
        
        <form id="payoutForm" onsubmit="submitPayout(event)" class="space-y-4 text-xs">
            <input type="hidden" id="payoutProjectId">
            
            <div>
                <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Nama Proyek</label>
                <input type="text" id="payoutProjectName" disabled class="w-full bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-gray-500 cursor-not-allowed">
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Nama Investor</label>
                <select id="payoutInvestorSelect" onchange="onPayoutInvestorChange()" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red">
                    <option value="">-- Pilih Investor --</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Total Investasi</label>
                    <input type="text" id="payoutTotalInvest" disabled class="w-full bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-gray-500 cursor-not-allowed">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">ROI Proyek</label>
                    <input type="text" id="payoutRoi" disabled class="w-full bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-gray-500 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Nominal Bagi Hasil (ROI)</label>
                    <input type="number" id="payoutProfitAmount" value="0" min="0" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Nominal Pengembalian Modal</label>
                    <input type="number" id="payoutRefundAmount" value="0" min="0" required class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 uppercase text-[9px] mb-1">Catatan Admin</label>
                <textarea id="payoutNotes" placeholder="Tambahkan catatan untuk investor..." class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-black focus:outline-none focus:border-brand-red h-20"></textarea>
            </div>

            <div class="flex space-x-2 pt-2 justify-end">
                <button type="button" onclick="closePayoutModal()" class="bg-gray-100 hover:bg-gray-200 text-black font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Batal</button>
                <button type="submit" class="bg-brand-red hover:bg-red-700 text-white font-bold text-[10px] px-4 py-2.5 rounded-xl uppercase tracking-wider">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function initPage() {
        renderCapitalRepayments();
    }

    function renderCapitalRepayments() {
        const body = document.getElementById('pengembalianTableBody');
        if (!body) return;
        body.innerHTML = '';

        if (dbProjects.length === 0) {
            body.innerHTML = `
                <tr>
                    <td colspan="8" class="p-8 text-center text-gray-500 font-bold uppercase tracking-wider">
                        Belum ada proyek terdaftar.
                    </td>
                </tr>
            `;
            return;
        }

        dbProjects.forEach(p => {
            const row = document.createElement('tr');
            row.className = "hover:bg-gray-50/50 transition-colors";
            
            row.innerHTML = `
                <td class="p-4">
                    <div class="w-8 h-8 rounded-full bg-brand-light flex items-center justify-center font-extrabold text-[10px] border border-gray-100 text-brand-dark uppercase">${p.logo || 'KS'}</div>
                </td>
                <td class="p-4 text-black font-extrabold">${p.name}</td>
                <td class="p-4 text-gray-500 uppercase font-mono">${p.category}</td>
                <td class="p-4 font-bold text-black">${formatRupiah(p.target_funding)}</td>
                <td class="p-4 text-brand-green font-extrabold">${formatRupiah(p.gathered_funding)}</td>
                <td class="p-4 font-mono font-bold">${p.duration_months} Bulan</td>
                <td class="p-4">
                    <span class="px-2 py-0.5 bg-brand-light text-brand-dark border border-gray-150 rounded text-[9px] font-bold uppercase">
                        ${p.status}
                    </span>
                </td>
                <td class="p-4 flex items-center justify-center pt-6">
                    ${p.status === 'Sedang Berjalan' ? `
                        <button onclick="openPayoutModal(${p.id})" class="bg-gradient-to-r from-yellow-500 to-brand-red text-white hover:from-yellow-600 hover:to-red-700 font-bold text-[9px] px-3.5 py-2 rounded-xl uppercase tracking-wider transition-all shadow-md">Proses Payout</button>
                    ` : `<span class="text-gray-400 text-[10px] font-bold">TIDAK AKTIF</span>`}
                </td>
            `;
            body.appendChild(row);
        });
    }

    function openPayoutModal(projectId) {
        const p = dbProjects.find(item => item.id === projectId);
        if (!p) return;

        document.getElementById('payoutProjectId').value = projectId;
        document.getElementById('payoutProjectName').value = p.name;
        document.getElementById('payoutRoi').value = p.roi + '%';
        
        // Populate investor dropdown who invested in this project
        const investorSelect = document.getElementById('payoutInvestorSelect');
        investorSelect.innerHTML = '<option value="">-- Pilih Investor --</option>';

        const projectInvestors = dbPendingInvestments.filter(i => i.project_id === projectId && i.status === 'Aktif');
        
        if (projectInvestors.length === 0) {
            window.showToast('Tidak ada investor aktif untuk proyek ini.', 'warning');
            return;
        }

        // Get unique users
        const addedUserIds = [];
        projectInvestors.forEach(inv => {
            if (inv.user && !addedUserIds.includes(inv.user_id)) {
                addedUserIds.push(inv.user_id);
                const opt = document.createElement('option');
                opt.value = inv.user_id;
                opt.textContent = inv.user.name + ` (${inv.user.email})`;
                investorSelect.appendChild(opt);
            }
        });

        document.getElementById('payoutTotalInvest').value = '';
        document.getElementById('payoutProfitAmount').value = 0;
        document.getElementById('payoutRefundAmount').value = 0;
        document.getElementById('payoutNotes').value = '';

        document.getElementById('payoutModal').classList.remove('hidden');
    }

    function closePayoutModal() {
        document.getElementById('payoutModal').classList.add('hidden');
    }

    function onPayoutInvestorChange() {
        const pId = parseInt(document.getElementById('payoutProjectId').value);
        const uId = parseInt(document.getElementById('payoutInvestorSelect').value);
        
        if (!pId || !uId) {
            document.getElementById('payoutTotalInvest').value = '';
            return;
        }

        const inv = dbPendingInvestments.find(i => i.project_id === pId && i.user_id === uId && i.status === 'Aktif');
        if (inv) {
            document.getElementById('payoutTotalInvest').value = formatRupiah(inv.amount);
        } else {
            document.getElementById('payoutTotalInvest').value = '';
        }
    }

    function submitPayout(e) {
        e.preventDefault();
        
        const projectId = document.getElementById('payoutProjectId').value;
        const userId = document.getElementById('payoutInvestorSelect').value;
        const profit = document.getElementById('payoutProfitAmount').value;
        const refund = document.getElementById('payoutRefundAmount').value;
        const notes = document.getElementById('payoutNotes').value;

        fetch("/admin/payout/process", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                project_id: projectId,
                user_id: userId,
                profit_amount: profit,
                refund_amount: refund,
                notes: notes
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast(data.message, 'success');
                closePayoutModal();
                // Optionally reload data
                setTimeout(() => location.reload(), 1500);
            } else {
                window.showToast('⚠ ' + (data.message || 'Gagal memproses payout.'), 'error');
            }
        })
        .catch(() => {
            window.showToast('⚠ Terjadi kesalahan jaringan.', 'error');
        });
    }
</script>
@endsection
