<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Konfirmasi Investasi - MBA (Management Braint App)</title>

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
            
        <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="loadTanamDetail()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        @php
            $projectId = $id ?? 1;
            $nominal = '10000000';
        @endphp

        @php
            $backUrl = route('project-detail', ['id' => $projectId]);
            $backText = 'Kembali ke Detail Proyek';
        @endphp

        <div class="min-h-screen flex">

            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">

                @include('layouts.header')

                <!-- BODY -->
                <main class="p-6 md:p-6 flex-1 flex justify-center items-center">
                    <div class="w-full max-w-xl premium-card bg-white p-6 space-y-6">
                        
                        <div class="border-b border-gray-50 pb-3 text-center">
                            <span class="text-[10px] text-gray-700 font-bold uppercase tracking-wider">Konfirmasi Alokasi</span>
                            <h2 class="text-base font-bold text-black mt-1">Konfirmasi Penyertaan Modal</h2>
                        </div>

                        <!-- Project Short Specs -->
                        <div class="p-4 bg-brand-light rounded-xl border border-gray-100 text-xs space-y-2.5">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Nama Proyek:</span>
                                <span id="lblProjName" class="font-bold text-black">PT Perkebunan Kelapa Sawit Riau</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Kategori Sektor:</span>
                                <span id="lblProjCategory" class="font-bold text-black">Perkebunan</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Tingkat Risiko:</span>
                                <span id="lblProjRisk" class="font-bold text-black">Sedang</span>
                            </div>
                        </div>

                        <!-- Financial Summary -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-black">Rincian Investasi</h4>
                            <div class="border border-gray-100 rounded-xl p-4 text-xs space-y-3">
                                <div class="space-y-1.5">
                                    <span class="text-gray-700 font-bold">Nominal Investasi:</span>
                                    <input type="text" value="Rp{{ number_format(floatval($nominal), 0, ',', '.') }}" disabled class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 text-xs text-gray-500 font-bold select-none cursor-not-allowed">
                                    <span class="block text-[9px] bg-brand-red/10 text-brand-red px-1.5 py-0.5 rounded font-bold uppercase tracking-wider select-none w-fit">Nominal Terkunci (Pas)</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Estimasi ROI Proyek:</span>
                                    <strong id="lblProjRoi" class="text-brand-green font-bold">18.0% p.a.</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Durasi Kontrak:</span>
                                    <strong id="lblProjDuration" class="text-black">12 Bulan</strong>
                                </div>
                                <div class="flex justify-between border-t border-gray-50 pt-3">
                                    <span class="text-gray-700">Estimasi Total Pengembalian:</span>
                                    <strong id="lblProjReturn" class="text-brand-red font-bold">Rp11.800.000</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Rekening Tujuan Perusahaan -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-black">Rekening Escrow Penerima</h4>
                            <div class="bg-red-50/30 border border-red-100 rounded-xl p-4 text-xs space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Bank Penerima:</span>
                                    <span id="lblBank" class="font-bold text-black">Bank Mandiri</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Nama Rekening:</span>
                                    <span id="lblAccountName" class="font-bold text-black">PT Perkebunan Kelapa Sawit Riau</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Nomor Rekening:</span>
                                    <span id="lblAccountNumber" class="font-bold text-brand-red">102-00-0987654-3</span>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox & Submit -->
                        <div class="space-y-4 pt-2">
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" id="riskAgreement" class="mt-0.5 rounded border-gray-300 text-brand-red focus:ring-brand-red">
                                <span class="text-[11px] text-gray-700 leading-relaxed font-semibold">
                                    Saya telah membaca, memahami, dan menyetujui seluruh prospektus bisnis serta bersedia menanggung risiko investasi proyek yang timbul di kemudian hari.
                                </span>
                            </label>

                            <button id="btnSubmitTanam" disabled onclick="submitTanamModal()" class="w-full bg-gray-300 text-gray-500 cursor-not-allowed font-bold py-3.5 rounded-xl text-xs transition-all uppercase tracking-wide">
                                LANJUTKAN PEMBAYARAN
                            </button>
                        </div>

                    </div>
                </main>
            </div>
        </div>

        <!-- Toast notification helper -->
        <script src="/js/toast.js"></script>
        <script>
            let currentProj = {};
            const projectId = parseInt("{{ $projectId }}") || 1;
            const nominal = parseFloat("{{ $nominal }}") || 10000000;

            const dbProject = @json($project);

            function loadTanamDetail() {
                currentProj = {
                    name: dbProject.name,
                    category: dbProject.category,
                    roi: dbProject.roi,
                    duration: dbProject.duration_months,
                    risk: dbProject.risk_level,
                    bank: 'Bank Mandiri',
                    account_name: dbProject.name,
                    account_number: '102-00-0987654-3'
                };

                document.getElementById('lblProjName').textContent = currentProj.name;
                document.getElementById('lblProjCategory').textContent = currentProj.category;
                document.getElementById('lblProjRisk').textContent = currentProj.risk || 'Sedang';
                document.getElementById('lblProjRoi').textContent = (currentProj.roi || 18).toFixed(1) + "% p.a.";
                document.getElementById('lblProjDuration').textContent = (currentProj.duration || 12) + " Bulan";
                
                const roiRate = (currentProj.roi || 18) / 100;
                const estReturn = nominal + (nominal * roiRate * (currentProj.duration / 12));
                document.getElementById('lblProjReturn').textContent = "Rp" + Math.round(estReturn).toLocaleString('id-ID');

                document.getElementById('lblBank').textContent = currentProj.bank || 'Bank Mandiri';
                document.getElementById('lblAccountName').textContent = currentProj.account_name || currentProj.name;
                document.getElementById('lblAccountNumber').textContent = currentProj.account_number || '102-00-9988-77';

                // Monitor risk checkbox
                document.getElementById('riskAgreement').addEventListener('change', function() {
                    const btn = document.getElementById('btnSubmitTanam');
                    if (this.checked) {
                        btn.disabled = false;
                        btn.className = "w-full bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 shadow-md text-white font-bold py-3.5 rounded-xl text-xs shadow-lg shadow-brand-red/10 transition-all uppercase tracking-wide cursor-pointer";
                    } else {
                        btn.disabled = true;
                        btn.className = "w-full bg-gray-300 text-gray-500 cursor-not-allowed font-bold py-3.5 rounded-xl text-xs transition-all uppercase tracking-wide";
                    }
                });
            }

            function submitTanamModal() {
                const agree = document.getElementById('riskAgreement').checked;
                if (!agree) {
                    window.showToast('⚠ Harap menyetujui analisis risiko investasi terlebih dahulu.', 'warning');
                    return;
                }
                window.location.href = "{{ route('pembayaran', ['id' => $projectId]) }}?nominal=" + nominal;
            }
        </script>
    </body>
</html>
