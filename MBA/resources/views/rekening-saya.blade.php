<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Rekening Saya - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-brand-dark antialiased selection:bg-brand-red selection:text-white" onload="loadAccounts()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">

            <!-- SIDEBAR (w-[250px], menu height 50px, icons 20px) -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-6 space-y-6 flex-1 max-w-4xl">
                    
                    <div class="flex justify-between items-center">
                        <h2 class="text-xs font-bold text-black uppercase tracking-wider">Rekening Bank Terdaftar</h2>
                        <button onclick="openAccountModal()" class="bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold text-xs px-4 py-2 rounded-xl transition-all shadow-md">+ Tambah Rekening</button>
                    </div>

                    <!-- Bank Accounts Grid -->
                    <div class="grid sm:grid-cols-2 gap-6" id="accountsGrid">
                        <!-- Accounts populated by JS -->
                    </div>

                    <!-- Modal Account -->
                    <div id="accountModal" class="hidden fixed inset-0 bg-brand-dark/50 z-50 flex items-center justify-center p-4">
                        <div class="bg-white rounded-2xl w-full max-w-md p-6 space-y-4">
                            <h3 class="text-xs font-bold text-black uppercase tracking-wider border-b border-gray-50 pb-2" id="modalTitle">Tambah Rekening Baru</h3>
                            <form id="accountForm" onsubmit="saveAccount(event)" class="space-y-4 text-xs text-gray-500">
                                <input type="hidden" id="accountIndex">
                                <div class="space-y-1">
                                    <label class="font-bold text-black">Nama Bank</label>
                                    <input type="text" id="bankName" required placeholder="Contoh: BCA" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-red">
                                </div>
                                <div class="space-y-1">
                                    <label class="font-bold text-black">Nama Pemilik Rekening</label>
                                    <input type="text" id="holderName" required placeholder="Sesuai buku tabungan" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-red">
                                </div>
                                <div class="space-y-1">
                                    <label class="font-bold text-black">Nomor Rekening</label>
                                    <input type="text" id="accountNumber" required placeholder="1234567890" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-red">
                                </div>
                                <div class="flex items-center space-x-2 pt-2">
                                    <input type="checkbox" id="isPrimary" class="rounded text-brand-red focus:ring-brand-red">
                                    <label class="text-xs text-gray-700">Jadikan rekening utama</label>
                                </div>
                                <div class="flex justify-end space-x-2 pt-2">
                                    <button type="button" onclick="closeAccountModal()" class="bg-gray-100 hover:bg-gray-200 text-brand-dark px-4 py-2 rounded-xl">Batal</button>
                                    <button type="submit" class="bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold px-4 py-2 rounded-xl">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            let dbAccounts = @json($bankAccounts);

            function loadAccounts() {
                const grid = document.getElementById('accountsGrid');
                grid.innerHTML = '';
                dbAccounts.forEach((acc, index) => {
                    const card = document.createElement('div');
                    let badgeClass = 'bg-yellow-100 text-yellow-800';
                    if (acc.status === 'Aktif') badgeClass = 'bg-emerald-100 text-emerald-800';
                    if (acc.status === 'Ditolak') badgeClass = 'bg-red-100 text-red-800';

                    card.className = `premium-card bg-white p-5 space-y-4 relative`;
                    card.innerHTML = `
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <span class="text-xs font-bold text-black">${acc.bank_name}</span>
                            <span class="${badgeClass} text-[8px] font-bold px-2 py-0.5 rounded-full uppercase">${acc.status}</span>
                        </div>
                        <div class="space-y-1.5 text-xs text-gray-600">
                            <div class="flex justify-between">
                                <span>No. Rekening:</span>
                                <strong class="text-black">${acc.account_number}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Atas Nama:</span>
                                <strong class="text-black">${acc.account_holder}</strong>
                            </div>
                            ${acc.rejection_reason ? `
                            <div class="flex flex-col mt-2 p-2 bg-red-50 text-[10px] rounded-lg text-red-700">
                                <span>Alasan Ditolak:</span>
                                <strong>${acc.rejection_reason}</strong>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    grid.appendChild(card);
                });
            }

            function openAccountModal() {
                document.getElementById('accountForm').reset();
                document.getElementById('accountIndex').value = '';
                document.getElementById('modalTitle').textContent = "Tambah Rekening Baru";
                document.getElementById('accountModal').classList.remove('hidden');
            }

            function closeAccountModal() {
                document.getElementById('accountModal').classList.add('hidden');
            }

            function saveAccount(e) {
                e.preventDefault();
                const bank_name = document.getElementById('bankName').value;
                const account_holder = document.getElementById('holderName').value;
                const account_number = document.getElementById('accountNumber').value;

                fetch("{{ route('bank-account.add') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        bank_name,
                        account_holder,
                        account_number
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.showToast(data.message, 'success');
                        closeAccountModal();
                        // Reload page to reflect verification submission
                        setTimeout(() => location.reload(), 1500);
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
