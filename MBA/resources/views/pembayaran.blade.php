<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pembayaran Investasi - MBA (Management Braint App)</title>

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
            .step-active {
                background-color: #D32F2F;
                color: #ffffff;
            }
            .step-inactive {
                background-color: #f3f4f6;
                color: #9ca3af;
            }
        </style>
    </head>
            
        <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="loadPaymentPageData()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <!-- Dynamic PHP Data Simulation -->
        @php
            $projectId = $project->id;
            $nominal = '10000000';
            $currentProject = [
                'name' => $project->name,
                'bank' => 'Bank Mandiri',
                'account_name' => $project->name,
                'account_number' => '102-00-0987654-3'
            ];
        @endphp

        @php
            $backUrl = route('tanam-modal', ['id' => $projectId]) . "?nominal=" . $nominal;
            $backText = 'Kembali ke Detail Proyek';
        @endphp

        <div class="min-h-screen flex">

            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- SCROLLABLE BODY (Padding 24px, Gap 20px) -->
                <main class="p-6 md:p-6 space-y-6 flex-1 max-w-4xl mx-auto w-full">

                    <!-- STEPPER (Horizontal timeline of progress) -->
                    <div class="premium-card bg-white p-5 flex justify-between items-center text-[10px] sm:text-xs">
                        <div class="flex items-center space-x-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center bg-gray-100 text-gray-700 font-bold">1</span>
                            <span class="text-gray-700 font-semibold hidden md:inline">Pilih Proyek</span>
                        </div>
                        <div class="h-px bg-gray-100 flex-1 mx-2"></div>
                        <div class="flex items-center space-x-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center bg-gray-100 text-gray-700 font-bold">2</span>
                            <span class="text-gray-700 font-semibold hidden md:inline">Detail Investasi</span>
                        </div>
                        <div class="h-px bg-gray-100 flex-1 mx-2"></div>
                        <div class="flex items-center space-x-2">
                            <span id="step3Circle" class="w-5 h-5 rounded-full flex items-center justify-center step-active font-bold">3</span>
                            <span id="step3Label" class="text-brand-red font-bold">Pembayaran</span>
                        </div>
                        <div class="h-px bg-gray-100 flex-1 mx-2"></div>
                        <div class="flex items-center space-x-2">
                            <span id="step4Circle" class="w-5 h-5 rounded-full flex items-center justify-center step-inactive font-bold">4</span>
                            <span id="step4Label" class="text-gray-700 font-semibold">Verifikasi Admin</span>
                        </div>
                        <div class="h-px bg-gray-100 flex-1 mx-2"></div>
                        <div class="flex items-center space-x-2">
                            <span id="step5Circle" class="w-5 h-5 rounded-full flex items-center justify-center step-inactive font-bold">5</span>
                            <span id="step5Label" class="text-gray-700 font-semibold">Investasi Aktif</span>
                        </div>
                    </div>

                    <!-- Payment Details and Receipt Upload -->
                    <div class="grid md:grid-cols-2 gap-6">

                        <!-- Kiri: Target Transfer & Rekening Investor -->
                        <div class="space-y-6">
                            
                            <!-- Rekening Penerima Proyek -->
                            <div class="premium-card bg-white p-5 space-y-4">
                                <h3 class="text-xs font-bold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Kirim Transfer Ke</h3>
                                <div class="p-4 bg-brand-light rounded-xl border border-gray-100 space-y-3 text-xs">
                                    <div>
                                        <span class="block text-[10px] text-gray-700 uppercase">Bank Tujuan</span>
                                        <span class="font-bold text-black text-xs">{{ $currentProject['bank'] }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-gray-700 uppercase">Nama Rekening Penerima</span>
                                        <span class="font-bold text-black text-xs">{{ $currentProject['account_name'] }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <span class="block text-[10px] text-gray-700 uppercase">Nomor Rekening</span>
                                            <span class="font-bold text-brand-red text-sm" id="destAccountNumber">{{ $currentProject['account_number'] }}</span>
                                        </div>
                                        <button onclick="copyAccount()" class="bg-white border border-gray-200 hover:bg-gray-50 px-3 py-1.5 rounded-lg text-[10px] font-bold text-black transition-all">Salin</button>
                                    </div>
                                    <div class="border-t border-gray-200/50 pt-2 text-[11px] text-gray-700">
                                        Nominal yang harus dikirim: <strong class="text-black" id="destNominal">Rp {{ number_format(floatval($nominal), 0, ',', '.') }}</strong> <span class="ml-2 text-[9px] bg-brand-red/10 text-brand-red px-1.5 py-0.5 rounded font-bold uppercase tracking-wider select-none">Terkunci (Tidak Kurang / Lebih)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Rekening Pengirim (Investor) -->
                            <div class="premium-card bg-white p-5 space-y-4">
                                <h3 class="text-xs font-bold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Rekening Pengirim Anda</h3>
                                
                                <div class="space-y-3" id="accountsSelectContainer">
                                    <!-- Populated dynamically by JS -->
                                </div>

                                <div class="pt-2" id="addAccountButtonContainer">
                                    <a href="{{ route('rekening-saya') }}" class="text-xs font-bold text-brand-red hover:underline flex items-center space-x-1">
                                        <span>+ Tambah/Kelola Rekening Saya</span>
                                    </a>
                                </div>
                            </div>

                        </div>

                        <!-- Kanan: Upload Bukti Transfer & Status Flow -->
                        <div class="space-y-6">
                            
                            <!-- File Upload Receipt -->
                            <div class="premium-card bg-white p-5 space-y-4">
                                <h3 class="text-xs font-bold text-black uppercase tracking-wider border-b border-gray-50 pb-2">Upload Bukti Transfer</h3>
                                
                                <div class="space-y-3">
                                    <div class="border-2 border-dashed border-gray-200 hover:border-brand-red rounded-xl p-6 text-center cursor-pointer transition-colors relative bg-brand-light" id="dropArea" onclick="document.getElementById('fileInput').click()">
                                        <input type="file" id="fileInput" class="hidden" accept=".jpg,.png,.pdf" onchange="handleFileSelect(this)">
                                        <div class="space-y-2 text-xs" id="uploadPlaceholder">
                                            <svg class="w-10 h-10 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            <p class="font-bold text-black">Pilih bukti transfer (JPG, PNG, PDF)</p>
                                            <p class="text-[10px] text-gray-700">Maksimal ukuran file 5 MB</p>
                                        </div>
                                        <div class="hidden space-y-2 text-xs text-brand-green font-bold" id="fileSelectedView">
                                            <span class="block">✔ File Berhasil Dipilih</span>
                                            <span class="block text-gray-700 font-normal text-[10px]" id="fileNameLabel">bukti_transfer.jpg</span>
                                        </div>
                                    </div>
                                </div>

                                <button onclick="submitReceipt()" class="w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold py-3.5 rounded-xl text-xs shadow-lg shadow-brand-red/10 transition-all uppercase tracking-wide">
                                    KIRIM BUKTI PEMBAYARAN
                                </button>
                            </div>

                            <!-- Status Timeline (State Machine) -->
                            <div class="premium-card bg-white p-6 space-y-5 shadow-sm rounded-xl">
                                <h3 class="text-xs font-bold text-black uppercase tracking-wider border-b border-gray-100 pb-3">Progress Status Pembayaran</h3>
                                
                                <div class="space-y-6 relative border-l-2 border-dashed border-gray-200 pl-6 ml-3 text-xs">
                                    <!-- Step 1: Upload Bukti -->
                                    <div class="relative flex items-start space-x-3 text-gray-700" id="statusStep1">
                                        <span class="absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-brand-red flex items-center justify-center text-[10px] text-white font-bold shadow" id="status1Dot">●</span>
                                        <div>
                                            <p class="font-extrabold text-black" id="status1Label">Upload Bukti Transfer</p>
                                            <p class="text-[10px] text-gray-700 mt-0.5">Investor mengunggah berkas bukti transaksi transfer.</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 2: Menunggu Verifikasi Admin -->
                                    <div class="relative flex items-start space-x-3 text-gray-400" id="statusStep2">
                                        <span class="absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-[10px] text-white font-bold shadow" id="status2Dot">○</span>
                                        <div>
                                            <p class="font-bold text-gray-700" id="status2Label">Menunggu Verifikasi Admin</p>
                                            <p class="text-[10px] text-gray-700 mt-0.5">Tim Keuangan MBA memverifikasi mutasi bank.</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 3: Pembayaran Disetujui -->
                                    <div class="relative flex items-start space-x-3 text-gray-400" id="statusStep3">
                                        <span class="absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-[10px] text-white font-bold shadow" id="status3Dot">○</span>
                                        <div>
                                            <p class="font-bold text-gray-700" id="status3Label">Pembayaran Disetujui</p>
                                            <p class="text-[10px] text-gray-700 mt-0.5">Transfer dana dinyatakan valid.</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 4: Investasi Aktif -->
                                    <div class="relative flex items-start space-x-3 text-gray-400" id="statusStep4">
                                        <span class="absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-[10px] text-white font-bold shadow" id="status4Dot">○</span>
                                        <div>
                                            <p class="font-bold text-gray-700" id="status4Label">Investasi Aktif</p>
                                            <p class="text-[10px] text-gray-700 mt-0.5">Dana penyertaan modal resmi ditempatkan ke proyek.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>

        <script>
            function maskAccountNumber(number) {
                const clean = number.replace(/\D/g, '');
                if (clean.length > 4) {
                    return '****' + clean.slice(-4);
                }
                return '****' + number.slice(-4);
            }

            function loadPaymentPageData() {
                loadInvestorAccounts();
            }

            const dbAccounts = @json($bankAccounts);

            function loadInvestorAccounts() {
                const accounts = dbAccounts.map(a => ({
                    id: a.id,
                    bank: a.bank_name,
                    holder: a.account_holder,
                    number: a.account_number,
                    primary: true
                }));

                const container = document.getElementById('accountsSelectContainer');
                
                if (accounts.length === 0) {
                    container.innerHTML = `
                        <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl text-center space-y-3">
                            <p class="text-xs font-bold text-amber-800">Silakan tambahkan rekening terlebih dahulu.</p>
                            <a href="{{ route('rekening-saya') }}" class="inline-block bg-brand-red hover:bg-red-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition-all shadow-md">
                                Tambah Rekening
                            </a>
                        </div>
                    `;
                    return;
                }

                let optionsHTML = '';
                let activeAccount = accounts[0];

                accounts.forEach((acc, index) => {
                    const isSelected = (index === 0);
                    let badgeBg = 'bg-blue-600 text-white';
                    if (acc.bank.toUpperCase() === 'MANDIRI') badgeBg = 'bg-amber-500 text-white';
                    if (acc.bank.toUpperCase() === 'BNI') badgeBg = 'bg-orange-600 text-white';
                    if (acc.bank.toUpperCase() === 'BRI') badgeBg = 'bg-blue-800 text-white';

                    optionsHTML += `
                        <div onclick="selectSourceAccount(${index})" class="p-3 hover:bg-brand-light rounded-xl cursor-pointer flex items-center gap-3 border ${isSelected ? 'border-brand-red bg-red-50/10 font-bold' : 'border-gray-100'} transition-all">
                            <div class="w-8 h-8 rounded-full ${badgeBg} flex items-center justify-center font-extrabold text-[10px] shrink-0 uppercase">${acc.bank.slice(0, 3)}</div>
                            <div class="flex-1 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-black">${acc.bank} - ${acc.holder}</span>
                                </div>
                                <span class="text-gray-700 block mt-0.5">No. Rek: ${maskAccountNumber(acc.number)}</span>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML = `
                    <label class="text-[10px] font-bold text-gray-700 uppercase block mb-1">Pilih Rekening Pengirim</label>
                    <div class="space-y-2">
                        ${optionsHTML}
                    </div>
                    <input type="hidden" id="selectedAccountNumber" value="${activeAccount.number}">
                    <input type="hidden" id="selectedAccountBank" value="${activeAccount.bank}">
                `;
            }

            function selectSourceAccount(index) {
                const accounts = dbAccounts;
                const container = document.getElementById('accountsSelectContainer');
                const divs = container.querySelectorAll('.cursor-pointer');
                
                divs.forEach((d, i) => {
                    if (i === index) {
                        d.classList.remove('border-gray-100');
                        d.classList.add('border-brand-red', 'bg-red-50/10', 'font-bold');
                    } else {
                        d.classList.remove('border-brand-red', 'bg-red-50/10', 'font-bold');
                        d.classList.add('border-gray-100');
                    }
                });

                document.getElementById('selectedAccountNumber').value = accounts[index].account_number;
                document.getElementById('selectedAccountBank').value = accounts[index].bank_name;
            }

            function copyAccount() {
                const accountNum = document.getElementById('destAccountNumber').textContent;
                navigator.clipboard.writeText(accountNum);
                window.showToast('✔ Nomor rekening penerima berhasil disalin.', 'success');
            }

            function handleFileSelect(input) {
                if (input.files && input.files[0]) {
                    document.getElementById('uploadPlaceholder').classList.add('hidden');
                    document.getElementById('fileSelectedView').classList.remove('hidden');
                    document.getElementById('fileNameLabel').textContent = input.files[0].name;
                }
            }

            function submitReceipt() {
                const fileInput = document.getElementById('fileInput');
                if (!fileInput.files || !fileInput.files[0]) {
                    window.showToast('⚠ Harap pilih berkas bukti transfer Anda terlebih dahulu.', 'warning');
                    return;
                }

                if (dbAccounts.length === 0) {
                    window.showToast('⚠ Silakan tambahkan rekening terlebih dahulu sebelum mengirim bukti pembayaran.', 'warning');
                    return;
                }

                const activeBankSelect = document.getElementById('selectedAccountNumber');
                const activeAccNumber = activeBankSelect.value;
                const activeAcc = dbAccounts.find(a => a.account_number === activeAccNumber) || dbAccounts[0];

                const formData = new FormData();
                formData.append('proof_file', fileInput.files[0]);
                formData.append('nominal', "{{ $nominal }}");
                formData.append('bank_account_id', activeAcc.id);

                fetch("{{ route('upload-receipt', ['id' => $projectId]) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Transition layout state to "Menunggu Verifikasi"
                        // Update Stepper
                        document.getElementById('step3Circle').className = "w-5 h-5 rounded-full flex items-center justify-center bg-emerald-100 text-emerald-600 font-bold";
                        document.getElementById('step3Label').className = "text-emerald-600 font-bold";
                        document.getElementById('step3Circle').textContent = "✔";

                        // Update Timeline Status
                        document.getElementById('status1Dot').className = "absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-brand-green flex items-center justify-center text-[10px] text-white font-bold shadow";
                        document.getElementById('status1Dot').textContent = "✓";
                        document.getElementById('status1Label').className = "font-bold text-gray-700";

                        document.getElementById('status2Dot').className = "absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-brand-gold flex items-center justify-center text-[10px] text-white font-bold shadow animate-pulse";
                        document.getElementById('status2Dot').textContent = "●";
                        document.getElementById('status2Label').className = "font-extrabold text-brand-gold";
                        document.getElementById('statusStep2').className = "relative flex items-start space-x-3";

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
