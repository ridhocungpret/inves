<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bursa Proyek Investasi - MBA (Management Braint App)</title>

        <!-- Google Fonts: Poppins, Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                            sans: ['Inter', 'Poppins', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                font-family: 'Inter', 'Poppins', sans-serif;
            }
            .premium-card {
                border-radius: 16px;
                box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03), 0 2px 8px -1px rgba(0,0,0,0.02);
                border: 1px solid #f3f4f6;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .premium-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 30px -4px rgba(211, 47, 47, 0.05), 0 4px 12px -2px rgba(197, 168, 128, 0.05);
                border-color: #C5A880;
            }
        </style>
    </head>
            
    <body class="bg-brand-light text-black antialiased selection:bg-brand-red selection:text-white" onload="initBursa()">
        <!-- Top Brand Gradient Accent Line (Kuning + Emas + Merah) -->
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-600 to-brand-red w-full shrink-0"></div>

        <div class="min-h-screen flex">
            <!-- SIDEBAR -->
            @include('layouts.sidebar')

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">
                @include('layouts.header')

                <!-- SCROLLABLE BODY -->
                <main class="p-6 md:p-8 space-y-6 flex-1 max-w-7xl mx-auto w-full">
                    
                    <!-- Header Banner (Simulation Removed) -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h1 class="text-xl md:text-2xl font-extrabold text-black uppercase tracking-tight">Marketplace Investasi Profesional</h1>
                            <p class="text-xs text-gray-500 mt-1 font-bold">Investasikan dana Anda secara aman pada berbagai proyek bisnis riil terkurasi.</p>
                        </div>
                    </div>

                    <!-- Search and Filters Panel -->
                    <div class="premium-card bg-white p-6 space-y-6">
                        <!-- Search and Sort Row -->
                        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
                            <!-- Search Input -->
                            <div class="flex-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 text-sm font-bold">🔍</span>
                                <input type="text" id="searchProject" placeholder="Cari nama proyek, perusahaan, atau industri..." class="w-full bg-brand-light border border-gray-200 focus:border-brand-red focus:bg-white rounded-xl pl-10 pr-4 py-3 text-xs focus:outline-none transition-all font-bold text-black">
                            </div>

                            <!-- Sorting -->
                            <div class="flex items-center space-x-3">
                                <span class="text-xs text-gray-500 font-extrabold uppercase tracking-wider shrink-0">Urutkan:</span>
                                <select id="sortBy" onchange="renderBursa()" class="bg-brand-light border border-gray-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-brand-red text-black font-extrabold cursor-pointer">
                                    <option value="roi-desc">ROI Tertinggi</option>
                                    <option value="roi-asc">ROI Terendah</option>
                                    <option value="newest">Terbaru</option>
                                    <option value="popular">Populer</option>
                                </select>
                            </div>
                        </div>

                        <!-- Filter Rows -->
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 pt-2 border-t border-gray-50">
                            <!-- Kategori Sektor -->
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">Sektor Kategori</label>
                                <select id="filterCategory" onchange="renderBursa()" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-extrabold focus:outline-none focus:border-brand-red cursor-pointer">
                                    <option value="">Semua Sektor</option>
                                    <option value="perkebunan">Perkebunan</option>
                                    <option value="kelautan">Kelautan</option>
                                    <option value="peternakan">Peternakan</option>
                                    <option value="manufaktur">Manufaktur</option>
                                </select>
                            </div>

                            <!-- Filter ROI -->
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">ROI Minimum (%)</label>
                                <select id="filterRoi" onchange="renderBursa()" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-extrabold focus:outline-none focus:border-brand-red cursor-pointer">
                                    <option value="">Semua ROI</option>
                                    <option value="15">> 15.0% p.a.</option>
                                    <option value="18">> 18.0% p.a.</option>
                                    <option value="20">> 20.0% p.a.</option>
                                </select>
                            </div>

                            <!-- Filter Tenor -->
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">Durasi Kontrak</label>
                                <select id="filterDuration" onchange="renderBursa()" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-extrabold focus:outline-none focus:border-brand-red cursor-pointer">
                                    <option value="">Semua Tenor</option>
                                    <option value="12">Maks. 12 Bulan</option>
                                    <option value="18">Maks. 18 Bulan</option>
                                </select>
                            </div>

                            <!-- Filter Risiko -->
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">Tingkat Risiko</label>
                                <select id="filterRisk" onchange="renderBursa()" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-extrabold focus:outline-none focus:border-brand-red cursor-pointer">
                                    <option value="">Semua Risiko</option>
                                    <option value="Rendah">Rendah</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Tinggi">Tinggi</option>
                                </select>
                            </div>

                            <!-- Filter Status Pendanaan -->
                            <div class="space-y-1.5 col-span-2 md:col-span-1">
                                <label class="text-[9px] font-extrabold text-gray-400 uppercase tracking-widest block">Status Pendanaan</label>
                                <select id="filterStatus" onchange="renderBursa()" class="w-full bg-brand-light border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-black font-extrabold focus:outline-none focus:border-brand-red cursor-pointer">
                                    <option value="">Semua Status</option>
                                    <option value="OPEN INVESTMENT">OPEN INVESTMENT</option>
                                    <option value="FULLY FUNDED">FULLY FUNDED</option>
                                    <option value="CLOSED">CLOSED</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Marketplace Projects List -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="projectsContainer">
                        <!-- Populated by javascript -->
                    </div>
                </main>
            </div>
        </div>

        <script>
            // Database-driven projects passed from Laravel Controller
            const dbProjectsData = @json($projects);

            function initBursa() {
                // Completely clean up mock storage
                localStorage.removeItem('mba_bursa_projects');
                renderBursa();
            }

            function formatRupiah(number) {
                return 'Rp' + Math.round(number).toLocaleString('id-ID');
            }

            function renderBursa() {
                const container = document.getElementById('projectsContainer');
                container.innerHTML = '';
                
                const searchQuery = document.getElementById('searchProject').value.toLowerCase();
                const categoryFilter = document.getElementById('filterCategory').value.toLowerCase();
                const roiFilter = document.getElementById('filterRoi').value;
                const durationFilter = document.getElementById('filterDuration').value;
                const riskFilter = document.getElementById('filterRisk').value;
                const statusFilter = document.getElementById('filterStatus').value;
                const sorting = document.getElementById('sortBy').value;

                // Load directly from database variables
                let filtered = dbProjectsData.map(p => ({
                    id: p.id,
                    name: p.name,
                    category: p.category,
                    roi: p.roi,
                    duration: p.duration_months,
                    target: p.target_funding,
                    gathered: p.gathered_funding,
                    investors: 12,
                    image: p.thumbnail,
                    code: p.logo || 'MBA',
                    location: p.id === 1 ? 'Riau, Indonesia' : (p.id === 2 ? 'Ambon, Maluku' : 'Boyolali, Jawa Tengah'),
                    risk: p.risk_level,
                    description: p.description,
                    status: p.status
                })).filter(p => {
                    const matchSearch = p.name.toLowerCase().includes(searchQuery) || p.description.toLowerCase().includes(searchQuery);
                    const matchCategory = !categoryFilter || p.category.toLowerCase() === categoryFilter;
                    const matchRoi = !roiFilter || p.roi >= parseFloat(roiFilter);
                    const matchDuration = !durationFilter || p.duration <= parseInt(durationFilter);
                    const matchRisk = !riskFilter || p.risk === riskFilter;
                    
                    let fundingStatus = 'OPEN INVESTMENT';
                    if (p.gathered >= p.target) {
                        fundingStatus = 'FULLY FUNDED';
                    }
                    if (p.status === 'Selesai' || p.status === 'Closed') {
                        fundingStatus = 'CLOSED';
                    }
                    
                    const matchStatus = !statusFilter || fundingStatus === statusFilter;
                    return matchSearch && matchCategory && matchRoi && matchDuration && matchRisk && matchStatus;
                });

                if (sorting === 'roi-desc') {
                    filtered.sort((a, b) => b.roi - a.roi);
                } else if (sorting === 'roi-asc') {
                    filtered.sort((a, b) => a.roi - b.roi);
                } else if (sorting === 'newest') {
                    filtered.sort((a, b) => b.id - a.id);
                } else if (sorting === 'popular') {
                    filtered.sort((a, b) => b.investors - a.investors);
                }

                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="col-span-full py-12 text-center text-xs text-gray-500 font-extrabold bg-white rounded-3xl border border-gray-100 uppercase tracking-wider">
                            🏢 Tidak ada proyek investasi di database yang cocok dengan filter pencarian Anda.
                        </div>
                    `;
                    return;
                }

                filtered.forEach(p => {
                    let fundingStatus = 'OPEN INVESTMENT';
                    let statusColor = 'bg-brand-red/10 text-brand-red border-brand-red/20';
                    if (p.gathered >= p.target) {
                        fundingStatus = 'FULLY FUNDED';
                        statusColor = 'bg-brand-green/10 text-brand-green border-brand-green/20';
                    }
                    if (p.status === 'Selesai' || p.status === 'Closed') {
                        fundingStatus = 'CLOSED';
                        statusColor = 'bg-gray-100 text-gray-500 border-gray-200';
                    }

                    // Minimum Investment fixed packet standard
                    const minInvest = 10000000; // Rp10.000.000
                    const totalSlots = Math.round(p.target / minInvest);
                    const slotsFilled = Math.min(totalSlots, Math.round(p.gathered / minInvest));
                    const slotsLeft = Math.max(0, totalSlots - slotsFilled);
                    const percentProgress = Math.min(100, Math.round((p.gathered / p.target) * 100)) || 0;
                    const estimasiReturnVal = minInvest + (minInvest * (p.roi / 100) * (p.duration / 12));
                    const startDateStr = p.id === 1 ? '15 Agustus 2026' : (p.id === 2 ? '01 September 2026' : '10 Oktober 2026');

                    const item = document.createElement('div');
                    item.className = "premium-card bg-white overflow-hidden flex flex-col justify-between";
                    item.innerHTML = `
                        <div>
                            <!-- Large Image Cover (Foto cover besar) -->
                            <div class="w-full h-52 bg-gray-100 relative overflow-hidden">
                                <img src="${p.image || 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80'}" alt="${p.name}" class="w-full h-full object-cover">
                                
                                <!-- Floating Company Logo / Initials (Thumbnail/Logo Perusahaan) -->
                                <div class="absolute bottom-3 left-4 bg-white/95 p-1.5 rounded-xl shadow-lg border border-gray-100 flex items-center justify-center space-x-2">
                                    <div class="w-9 h-9 flex items-center justify-center font-extrabold text-sm text-white bg-gradient-to-br from-yellow-500 to-brand-red rounded-lg">${p.code || 'MBA'}</div>
                                    <div class="text-[9px] font-extrabold text-black pr-1 uppercase tracking-wider">${p.name.substring(0, 16)}...</div>
                                </div>

                                <!-- Floating Status Badges -->
                                <div class="absolute top-3 right-3 flex flex-col items-end gap-1.5">
                                    <span class="px-2.5 py-1 text-[8px] font-extrabold uppercase border rounded-lg ${statusColor} bg-white/90 backdrop-blur-sm shadow-sm">${fundingStatus}</span>
                                    <span class="px-2 py-0.5 text-[8px] font-extrabold uppercase text-white bg-black/75 rounded-md backdrop-blur-sm">${p.risk} RISK</span>
                                </div>
                            </div>

                            <!-- Content Details -->
                            <div class="p-5 space-y-4">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-0.5 rounded-md bg-brand-gold/10 text-[9px] font-extrabold text-yellow-800 uppercase">${p.category}</span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">📍 ${p.location}</span>
                                    </div>
                                    <h3 class="text-sm font-extrabold text-black leading-snug line-clamp-1 mt-1">${p.name}</h3>
                                    <p class="text-[11px] text-gray-500 font-medium leading-relaxed line-clamp-2">${p.description}</p>
                                </div>

                                <!-- Key Financial Metrics (Bibit/Stockbit style) -->
                                <div class="grid grid-cols-2 gap-4 py-3 bg-brand-light rounded-xl px-4 border border-gray-100">
                                    <div>
                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase tracking-wider">ROI Tahunan</span>
                                        <strong class="text-xs font-extrabold text-brand-green">${p.roi.toFixed(1)}% p.a.</strong>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase tracking-wider">Tenor Proyek</span>
                                        <strong class="text-xs font-extrabold text-black">${p.duration} Bulan</strong>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase tracking-wider">Target ROI</span>
                                        <strong class="text-xs font-extrabold text-brand-green">${(p.roi * (p.duration / 12)).toFixed(1)}%</strong>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] text-gray-400 font-extrabold uppercase tracking-wider">Min. Investasi</span>
                                        <strong class="text-xs font-extrabold text-black">${formatRupiah(minInvest)}</strong>
                                    </div>
                                </div>

                                <!-- Investment Details Grid -->
                                <div class="grid grid-cols-2 gap-x-4 gap-y-3 pt-2 text-[10px] border-t border-gray-50">
                                    <div>
                                        <span class="text-gray-400 font-bold block">Status Proyek:</span>
                                        <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-extrabold text-[9px] uppercase">${p.status}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 font-bold block">Status Verifikasi:</span>
                                        <span class="text-brand-green font-extrabold">✔ TERVERIFIKASI</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 font-bold block">Jadwal Bagi Hasil:</span>
                                        <strong class="text-black font-extrabold">${p.id === 1 ? 'Setiap Kuartal' : (p.id === 2 ? 'Setiap Semester' : 'Bulanan')}</strong>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 font-bold block">Jumlah Investor:</span>
                                        <strong class="text-black font-extrabold">${p.investors} Mitra</strong>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 font-bold block">Slot Tersisa:</span>
                                        <strong class="text-brand-red font-extrabold text-xs">${slotsLeft} Slot</strong>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 font-bold block">Mulai Investasi:</span>
                                        <strong class="text-black font-extrabold">${startDateStr}</strong>
                                    </div>
                                    <div class="col-span-2 pt-2 border-t border-gray-50/50">
                                        <span class="text-gray-400 font-bold block">Estimasi Pengembalian (Per Slot):</span>
                                        <strong class="text-brand-red font-extrabold text-xs">${formatRupiah(estimasiReturnVal)}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="p-5 pt-0 border-t border-gray-50 flex gap-2.5 mt-3">
                            <a href="/bursa-proyek/${p.id}" class="flex-1 text-center bg-gray-50 hover:bg-gray-100 border border-gray-200 text-black font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider transition-all">
                                Detail
                            </a>
                            ${fundingStatus === 'OPEN INVESTMENT' ? `
                                <a href="/bursa-proyek/${p.id}/tanam-modal" class="flex-1 text-center bg-gradient-to-r from-yellow-500 via-amber-500 to-brand-red hover:from-yellow-600 hover:via-amber-600 hover:to-red-700 text-white font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider transition-all shadow-md shadow-brand-red/10">
                                    Investasi
                                </a>
                            ` : `
                                <button disabled class="flex-1 text-center bg-gray-100 border border-gray-200 text-gray-400 font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider cursor-not-allowed">
                                    Penuh
                                </button>
                            `}
                        </div>
                    `;
                    container.appendChild(item);
                });
            }

            // Toast helper trigger
            document.write('<script src="/js/toast.js"><\\/script>');
            document.getElementById('searchProject').addEventListener('input', renderBursa);
        </script>
    </body>
</html>
