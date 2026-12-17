<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalla Beton — Manajemen Sparepart Multi-Gudang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    @verbatim
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar for clean UI */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .fade-in {
            animation: fadeIn 0.2s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @endverbatim
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-brand-100 selection:text-brand-900">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col">
            <!-- Brand Logo -->
            <div class="flex items-center justify-between h-16 px-6 bg-slate-950 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold shadow-md shadow-brand-600/30">
                        <i class="fa-solid fa-gears text-sm"></i>
                    </div>
                    <div>
                        <span class="font-bold text-white tracking-tight text-lg block leading-none">Kalla<span class="text-brand-500">Beton</span></span>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-medium">Warehouse Sistem</span>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Warehouse Network Status Pill -->
            <div class="px-4 py-3 mx-3 mt-4 rounded-xl bg-slate-800/80 border border-slate-700/60">
                <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                    <span>Jaringan Gudang</span>
                    <span class="flex items-center gap-1 text-emerald-400 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Aktif
                    </span>
                </div>
                <div class="text-xs font-semibold text-white">1 Utama + 5 Cabang</div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <button onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors bg-brand-600 text-white">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard Ringkasan</span>
                </button>
                <button onclick="switchTab('matrix')" id="nav-matrix" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-warehouse w-5 text-center"></i>
                    <span>Stok Multi-Gudang</span>
                </button>
                <button onclick="switchTab('transactions')" id="nav-transactions" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-right-left w-5 text-center"></i>
                    <span>Transaksi & Mutasi</span>
                </button>
                <button onclick="switchTab('transfers')" id="nav-transfers" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-truck-fast w-5 text-center"></i>
                    <span>Pengiriman Mutasi</span>
                    <span id="nav-transfers-badge" class="hidden ml-auto min-w-[20px] h-5 px-1.5 rounded-full bg-amber-500 text-white text-[11px] font-bold items-center justify-center">0</span>
                </button>
                <button onclick="switchTab('master')" id="nav-master" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                    <span>Master Sparepart</span>
                </button>
                <button onclick="switchTab('history')" id="nav-history" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                    <span>Laporan & Riwayat</span>
                </button>
                <button onclick="switchTab('users')" id="nav-users" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-users-gear w-5 text-center"></i>
                    <span>Pengguna</span>
                </button>
            </nav>

            <!-- Footer akun dan logout -->
            <div class="p-4 border-t border-slate-800 space-y-2">
                <div class="px-3 py-2 rounded-xl bg-slate-800/70 border border-slate-700/60">
                    <div class="text-[10px] uppercase tracking-wider text-brand-500 font-bold">{{ auth()->user()->role === 'admin' ? 'Admin Pusat' : 'Admin Gudang' }}</div>
                    <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    @if (auth()->user()->role !== 'admin')
                        <div class="text-[11px] text-slate-400 truncate"><i class="fa-solid fa-warehouse"></i> {{ auth()->user()->warehouse->name ?? 'Belum ada gudang' }}</div>
                    @endif
                </div>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/80 rounded-lg transition-colors">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
</div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 text-slate-600 hover:bg-slate-100 rounded-lg">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h1 id="page-title" class="text-lg sm:text-xl font-bold text-slate-900">Dashboard Ringkasan</h1>
                        <p id="page-subtitle" class="text-xs text-slate-500 hidden sm:block">Pemantauan stok real-time 1 Gudang Utama & 5 Gudang Cabang</p>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex items-center gap-2">
                    <button onclick="quickTransaction('IN')" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-medium bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-xs transition-colors">
                        <i class="fa-solid fa-arrow-down-to-bracket"></i>
                        <span class="hidden sm:inline">Barang Masuk</span>
                    </button>
                    <button onclick="quickTransaction('TRANSFER')" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-medium bg-brand-600 hover:bg-brand-700 text-white rounded-xl shadow-xs transition-colors">
                        <i class="fa-solid fa-truck-arrow-right"></i>
                        <span class="hidden sm:inline">Mutasi Gudang</span>
                    </button>
                    <button onclick="quickTransaction('OUT')" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-medium bg-amber-600 hover:bg-amber-700 text-white rounded-xl shadow-xs transition-colors">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i>
                        <span class="hidden sm:inline">Barang Keluar</span>
                    </button>
                </div>
            </header>

            <!-- Main Workspace Container -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">

                <!-- ==================== TAB 1: DASHBOARD ==================== -->
                <section id="tab-dashboard" class="tab-content space-y-6 fade-in">
                    <div id="dash-transfer-banner" class="hidden"></div>
                    <!-- KPI Summary Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Item SKU</span>
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-barcode"></i>
                                </div>
                            </div>
                            <div id="kpi-total-sku" class="text-2xl font-bold text-slate-900">0</div>
                            <p class="text-xs text-slate-500 mt-1">Jenis suku cadang terdaftar</p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Fisik Stok</span>
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <i class="fa-solid fa-cubes"></i>
                                </div>
                            </div>
                            <div id="kpi-total-qty" class="text-2xl font-bold text-slate-900">0</div>
                            <p class="text-xs text-slate-500 mt-1">Unit tersebar di 6 gudang</p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estimasi Nilai Aset</span>
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                    <i class="fa-solid fa-rupiah-sign"></i>
                                </div>
                            </div>
                            <div id="kpi-total-value" class="text-xl sm:text-2xl font-bold text-slate-900 truncate">Rp 0</div>
                            <p class="text-xs text-slate-500 mt-1">Akumulasi seluruh gudang</p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Peringatan Stok Menipis</span>
                                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                            </div>
                            <div id="kpi-low-stock" class="text-2xl font-bold text-rose-600">0</div>
                            <p class="text-xs text-slate-500 mt-1">Titik gudang di bawah minimum</p>
                        </div>
                    </div>

                    <!-- Warehouse Distribution Cards (1 Central + 5 Branches) -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-base font-bold text-slate-800">Distribusi Stok Per Gudang (1 Utama + 5 Cabang)</h2>
                            <button onclick="switchTab('matrix')" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lihat Matriks Detail &rarr;</button>
                        </div>
                        <div id="warehouse-cards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Populated by JS -->
                        </div>
                    </div>

                    <!-- Bottom Grid: Low Stock Alerts & Recent Activity -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Low Stock Alerts -->
                        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex flex-col">
                            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                    <h3 class="font-bold text-slate-800 text-sm sm:text-base">Peringatan Stok Menipis (Low Stock Alert)</h3>
                                </div>
                                <span id="alert-badge-count" class="px-2.5 py-0.5 text-xs font-bold bg-rose-100 text-rose-700 rounded-full">0</span>
                            </div>
                            <div id="low-stock-list" class="p-4 divide-y divide-slate-100 max-h-96 overflow-y-auto">
                                <!-- Populated by JS -->
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex flex-col">
                            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                                <h3 class="font-bold text-slate-800 text-sm sm:text-base">Aktivitas Transaksi Terbaru</h3>
                                <button onclick="switchTab('history')" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Semua Riwayat</button>
                            </div>
                            <div id="recent-activity-list" class="p-4 divide-y divide-slate-100 max-h-96 overflow-y-auto">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ==================== TAB 2: STOK MULTI-GUDANG (MATRIX) ==================== -->
                <section id="tab-matrix" class="tab-content hidden space-y-5 fade-in">
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="relative">
                                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                    <input type="text" id="matrix-search" oninput="renderMatrix()" placeholder="Cari Code Item atau nama part..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                </div>
                                <select id="matrix-category" onchange="renderMatrix()" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                    <option value="ALL">Semua Kategori</option>
                                    <option value="Engine">Engine</option>
                                    <option value="Hydraulic">Hydraulic</option>
                                    <option value="Electrical">Electrical</option>
                                    <option value="Undercarriage">Ban</option>
                                    <option value="Filter">Filter</option>
                                    <option value="Oli & Pelumas">Oli & Pelumas</option>
                                </select>
                                <select id="matrix-status" onchange="renderMatrix()" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                    <option value="ALL">Semua Status Stok</option>
                                    <option value="LOW">Ada Cabang/Utama Menipis</option>
                                    <option value="OUT">Ada Gudang Kosong (0)</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-rose-100 border border-rose-300"></span> &le; Min. Stok</span>
                                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-50 border border-emerald-200"></span> Aman</span>
                            </div>
                        </div>
                    </div>

                    <!-- Matrix Table -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider">
                                        <th class="py-3.5 px-4 font-semibold sticky left-0 bg-slate-900 z-10 min-w-[200px]">Sparepart / SKU</th>
                                        <th class="py-3.5 px-3 font-semibold text-center bg-blue-950/90 min-w-[110px]">
                                            <div class="text-blue-300 text-[10px]">PUSAT</div>
                                            Gudang Utama
                                        </th>
                                        <th class="py-3.5 px-3 font-semibold text-center min-w-[95px]">Cabang 1</th>
                                        <th class="py-3.5 px-3 font-semibold text-center min-w-[95px]">Cabang 2</th>
                                        <th class="py-3.5 px-3 font-semibold text-center min-w-[95px]">Cabang 3</th>
                                        <th class="py-3.5 px-3 font-semibold text-center min-w-[95px]">Cabang 4</th>
                                        <th class="py-3.5 px-3 font-semibold text-center min-w-[95px]">Cabang 5</th>
                                        <th class="py-3.5 px-4 font-semibold text-right bg-slate-800 min-w-[100px]">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="matrix-table-body" class="divide-y divide-slate-100 text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- ==================== TAB 3: TRANSAKSI INVENTARIS ==================== -->
                <section id="tab-transactions" class="tab-content hidden space-y-6 fade-in">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Form Transaksi -->
                        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                            <h2 class="text-lg font-bold text-slate-900 mb-1">Input Transaksi Inventaris</h2>
                            <p class="text-xs text-slate-500 mb-5">Catat penerimaan barang, pemakaian unit, atau mutasi antar gudang.</p>

                            <!-- Transaction Type Selector -->
                            <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 rounded-xl mb-6">
                                <button type="button" onclick="setTxType('IN')" id="tx-btn-IN" class="tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all bg-white text-emerald-700 shadow-xs">
                                    <i class="fa-solid fa-arrow-down-to-bracket"></i>
                                    <span>Barang Masuk</span>
                                </button>
                                <button type="button" onclick="setTxType('OUT')" id="tx-btn-OUT" class="tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all text-slate-600 hover:text-slate-900">
                                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                    <span>Barang Keluar</span>
                                </button>
                                <button type="button" onclick="setTxType('TRANSFER')" id="tx-btn-TRANSFER" class="tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all text-slate-600 hover:text-slate-900">
                                    <i class="fa-solid fa-right-left"></i>
                                    <span>Mutasi Gudang</span>
                                </button>
                            </div>

                            <form id="transaction-form" onsubmit="handleTransactionSubmit(event)" class="space-y-4">
                                <input type="hidden" id="tx-type" value="IN">

                                <!-- Sparepart Select -->
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-xs font-semibold text-slate-700">Pilih Sparepart <span class="text-rose-500">*</span></label>
                                        <button type="button" onclick="openPartModalFromTx()" class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-brand-700 bg-brand-50 hover:bg-brand-100 rounded-lg transition-colors">
                                            <i class="fa-solid fa-plus text-[10px]"></i> Barang Baru
                                        </button>
                                    </div>
                                    <div class="relative">
                                        <input type="hidden" id="tx-part-id" value="">
                                        <input
                                            type="text"
                                            id="tx-part-search"
                                            autocomplete="off"
                                            placeholder="Ketik nama, kode, SKU, atau kategori sparepart..."
                                            oninput="document.getElementById('tx-part-id').value=''; searchTransactionParts()"
                                            onfocus="searchTransactionParts()"
                                            onblur="setTimeout(() => { const box = document.getElementById('tx-part-suggestions'); if (!box.contains(document.activeElement)) box.classList.add('hidden'); }, 180)"
                                            onkeydown="handleTransactionPartKeydown(event)"
                                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white"
                                            aria-label="Cari sparepart"
                                            aria-autocomplete="list"
                                            aria-controls="tx-part-suggestions"
                                        >
                                        <div id="tx-part-suggestions" class="hidden absolute z-50 left-0 right-0 mt-1 max-h-64 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-lg" role="listbox"></div>
                                        <p class="mt-1 text-[11px] text-slate-500">Pilih salah satu barang yang terdaftar di Master Sparepart. Teks bebas tidak dapat digunakan.</p>
                                    </div>
                                </div>

                                <!-- Warehouse Selection Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div id="tx-source-wrapper">
                                        <label id="tx-source-label" class="block text-xs font-semibold text-slate-700 mb-1.5">Gudang Tujuan Penerimaan <span class="text-rose-500">*</span></label>
                                        <select id="tx-source-wh" onchange="updateTxStockPreview()" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                            <!-- Populated by JS -->
                                        </select>
                                        <p id="tx-scope-note" class="hidden mt-1.5 text-[11px] text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-1.5"></p>
                                    </div>

                                    <div id="tx-dest-wrapper" class="hidden">
                                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Gudang Tujuan Mutasi <span class="text-rose-500">*</span></label>
                                        <select id="tx-dest-wh" onchange="updateTxStockPreview()" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                            <!-- Populated by JS -->
                                        </select>
                                    </div>
                                </div>

                                <!-- Live Stock Indicator Box -->
                                <div id="tx-stock-info" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <!-- Populated dynamically -->
                                </div>

                                <!-- Quantity & Reference -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah (Qty) <span class="text-rose-500">*</span></label>
                                        <input type="number" id="tx-qty" min="1" required placeholder="Contoh: 5" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                    </div>
                                    <div>
                                        <label id="tx-ref-label" class="block text-xs font-semibold text-slate-700 mb-1.5">No. PO / Surat Jalan Supplier</label>
                                        <input type="text" id="tx-ref" required placeholder="Contoh: PO-2026-0891 / PT Trakindo" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Tambahan / Keterangan</label>
                                    <input type="text" id="tx-notes" placeholder="Opsional: Keterangan kondisi barang atau mekanik penerima" class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                </div>

                                <div class="pt-2">
                                    <button type="submit" id="tx-submit-btn" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Simpan Transaksi Barang Masuk</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Side Panel: Panduan & Ringkasan Cepat -->
                        <div class="lg:col-span-5 space-y-4">
                            <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-xs">
                                <h3 class="font-bold text-base mb-3 flex items-center gap-2">
                                    <i class="fa-solid fa-circle-info text-brand-400"></i>
                                    <span>Alur Operasional Gudang</span>
                                </h3>
                                <ul class="space-y-3 text-xs text-slate-300 leading-relaxed">
                                    <li class="flex gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 font-bold flex items-center justify-center shrink-0">1</span>
                                        <span><strong class="text-white">Barang Masuk (Inbound):</strong> Penerimaan dari supplier umumnya masuk ke <em>Gudang Utama</em>, namun juga mendukung pengiriman langsung ke cabang.</span>
                                    </li>
                                    <li class="flex gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-brand-500/20 text-brand-400 font-bold flex items-center justify-center shrink-0">2</span>
                                        <span><strong class="text-white">Mutasi Antar Gudang:</strong> Stok langsung keluar dari gudang pengirim dan berstatus <em>Dalam Pengiriman</em>. Stok gudang tujuan baru bertambah setelah admin tujuan menekan <em>Terima</em> di menu Pengiriman Mutasi.</span>
                                    </li>
                                    <li class="flex gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-400 font-bold flex items-center justify-center shrink-0">3</span>
                                        <span><strong class="text-white">Barang Keluar (Outbound):</strong> Pengeluaran sparepart untuk maintenance/perbaikan unit alat berat atau armada (sertakan Kode Unit/HM).</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                                <h4 class="font-bold text-sm text-slate-800 mb-3">Stok Sparepart Terpilih di Semua Lokasi</h4>
                                <div id="tx-all-wh-breakdown" class="space-y-2 text-xs">
                                    <!-- Populated by JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ==================== TAB 4: MASTER DATA SPAREPART ==================== -->
                <section id="tab-transfers" class="tab-content hidden space-y-5 fade-in">
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                        <h3 class="font-bold text-slate-900 text-sm mb-3">Alur Pengiriman Mutasi Antar Gudang</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100"><div class="font-bold text-slate-800 mb-0.5">1. Dikirim</div><div class="text-slate-500">Admin gudang asal membuat mutasi. Stok gudang asal langsung berkurang.</div></div>
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-100"><div class="font-bold text-amber-800 mb-0.5">2. Dalam Perjalanan</div><div class="text-amber-700">Barang belum masuk stok gudang mana pun sampai dikonfirmasi penerima.</div></div>
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100"><div class="font-bold text-emerald-800 mb-0.5">3. Diterima</div><div class="text-emerald-700">Admin gudang tujuan menekan Terima. Stok gudang tujuan bertambah.</div></div>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3">Kiriman bisa dibatalkan oleh pengirim, atau ditolak oleh penerima, selama belum diterima. Stok otomatis kembali ke gudang asal.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                            <h3 id="transfer-incoming-title" class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-inbox text-emerald-600"></i> Menunggu Diterima</h3>
                            <span id="transfer-incoming-count" class="text-xs font-semibold text-slate-500"></span>
                        </div>
                        <div id="transfer-incoming-list" class="divide-y divide-slate-100"></div>
                    </div>

                    <div id="transfer-outgoing-card" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-truck-fast text-amber-600"></i> Kiriman dari Gudang Anda (Dalam Perjalanan)</h3>
                        </div>
                        <div id="transfer-outgoing-list" class="divide-y divide-slate-100"></div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-list-check text-slate-500"></i> Status Pengiriman Terbaru</h3>
                        </div>
                        <div id="transfer-other-list" class="divide-y divide-slate-100"></div>
                    </div>
                </section>

                <section id="tab-users" class="tab-content hidden space-y-5 fade-in">
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Akun Admin Pusat, Admin Gudang Cabang &amp; Mekanik</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Admin Gudang Cabang melihat stok semua gudang tetapi hanya mengubah stok gudang tugasnya, dan hanya mengelola pengguna di gudangnya. Mekanik hanya bisa scan pengeluaran dari gudang tugasnya.</p>
                        </div>
                        <button onclick="openUserModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Tambah Pengguna</span>
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        <th class="py-3.5 px-4">Nama</th>
                                        <th class="py-3.5 px-4">Username</th>
                                        <th class="py-3.5 px-4">Peran</th>
                                        <th class="py-3.5 px-4">Gudang Tugas</th>
                                        <th class="py-3.5 px-4">Status</th>
                                        <th class="py-3.5 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="users-table-body" class="divide-y divide-slate-100 text-sm"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="tab-master" class="tab-content hidden space-y-5 fade-in">
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex-1 flex flex-col sm:flex-row gap-3">
                            <div class="relative flex-1 max-w-md">
                                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input type="text" id="master-search" oninput="renderMasterTable()" placeholder="Cari kode SKU, nama sparepart, atau kategori..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                            </div>
                            <select id="master-category-filter" onchange="renderMasterTable()" class="px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                <option value="ALL">Semua Kategori</option>
                                <option value="Engine">Engine</option>
                                <option value="Hydraulic">Hydraulic</option>
                                <option value="Electrical">Electrical</option>
                                <option value="Undercarriage">Ban</option>
                                <option value="Filter">Filter</option>
                                <option value="Oli & Pelumas">Oli & Pelumas</option>
                            </select>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <button onclick="downloadAllQrZip()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl border border-slate-200 shadow-xs transition-colors" title="Unduh label QR semua part yang tampil di tabel (ZIP berisi PNG)">
                                <i class="fa-solid fa-file-zipper"></i>
                                <span>Unduh Semua QR</span>
                            </button>
                            <button onclick="printQrLabels()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl border border-slate-200 shadow-xs transition-colors" title="Cetak label QR semua part yang tampil di tabel">
                                <i class="fa-solid fa-print"></i>
                                <span>Cetak Label QR</span>
                            </button>
                            <button onclick="openPartModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors">
                                <i class="fa-solid fa-plus"></i>
                                <span>Tambah Sparepart Baru</span>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        <th class="py-3.5 px-4">Code Item</th>
                                        <th class="py-3.5 px-4">Nama Sparepart</th>
                                        <th class="py-3.5 px-4">Kategori</th>
                                        <th class="py-3.5 px-4">Satuan</th>
                                        <th class="py-3.5 px-4 text-right">Harga Satuan</th>
                                        <th class="py-3.5 px-4 text-center">Min. Stok / Gudang</th>
                                        <th class="py-3.5 px-4 text-center">Total Stok</th>
                                        <th class="py-3.5 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="master-table-body" class="divide-y divide-slate-100 text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- ==================== TAB 5: LAPORAN & RIWAYAT MUTASI ==================== -->
                <section id="tab-history" class="tab-content hidden space-y-5 fade-in">
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
                                <select id="history-wh-filter" onchange="renderHistoryTable()" class="px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    <option value="ALL">Semua Gudang</option>
                                    <!-- Populated by JS -->
                                </select>
                                <select id="history-type-filter" onchange="renderHistoryTable()" class="px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    <option value="ALL">Semua Jenis Transaksi</option>
                                    <option value="IN">Barang Masuk (Inbound)</option>
                                    <option value="OUT">Barang Keluar (Outbound)</option>
                                    <option value="TRANSFER">Mutasi Antar Gudang</option>
                                </select>
                                <div class="relative">
                                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                    <input type="text" id="history-search" oninput="renderHistoryTable()" placeholder="Cari SKU, part, atau referensi..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                </div>
                            </div>
                            <button onclick="exportTransactionsCSV()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">
                                <i class="fa-solid fa-file-csv text-emerald-400"></i>
                                <span>Ekspor Laporan CSV</span>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        <th class="py-3.5 px-4">Waktu & ID</th>
                                        <th class="py-3.5 px-4">Jenis</th>
                                        <th class="py-3.5 px-4">Sparepart</th>
                                        <th class="py-3.5 px-4">Alur Gudang</th>
                                        <th class="py-3.5 px-4 text-right">Qty</th>
                                        <th class="py-3.5 px-4">Referensi / Unit & Catatan</th>
                                    </tr>
                                </thead>
                                <tbody id="history-table-body" class="divide-y divide-slate-100 text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <!-- ==================== MODAL: TAMBAH / EDIT SPAREPART ==================== -->
    <div id="modal-part" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden fade-in">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="modal-part-title" class="font-bold text-slate-900 text-base">Tambah Sparepart Baru</h3>
                <button onclick="closeModal('modal-part')" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form id="part-form" onsubmit="handlePartSubmit(event)" class="p-6 space-y-4">
                <input type="hidden" id="part-edit-id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code Item <span class="text-rose-500">*</span></label>
                        <input type="text" id="part-sku" required placeholder="Contoh: CAT-1R-0750" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select id="part-category" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="Engine">Engine</option>
                            <option value="Hydraulic">Hydraulic</option>
                            <option value="Electrical">Electrical</option>
                            <option value="Undercarriage">Ban</option>
                            <option value="Filter">Filter</option>
                            <option value="Oli & Pelumas">Oli & Pelumas</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sparepart <span class="text-rose-500">*</span></label>
                    <input type="text" id="part-name" required placeholder="Contoh: Fuel Filter Spin-On High Efficiency" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan <span class="text-rose-500">*</span></label>
                        <select id="part-unit" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="Pcs">Pcs</option>
                            <option value="Set">Set</option>
                            <option value="Unit">Unit</option>
                            <option value="Liter">Liter</option>
                            <option value="Drum">Drum</option>
                            <option value="Box">Box</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="part-price" min="0" required placeholder="450000" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Min. Stok / Gudang <span class="text-rose-500">*</span></label>
                        <input type="number" id="part-min-stock" min="1" required placeholder="5" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <div id="initial-stock-section" class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-100">
                    <label id="init-stock-label" class="block text-xs font-semibold text-blue-900 mb-1">Stok Awal di Gudang Utama (Opsional)</label>
                    <input type="number" id="part-init-stock" min="0" value="0" class="w-full px-3.5 py-2 text-sm bg-white border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <p id="init-stock-note" class="text-[11px] text-blue-700 mt-1">Stok di Gudang Cabang 1–5 otomatis dimulai dari 0 dan dapat diisi melalui menu Mutasi Gudang.</p>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-part')" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-brand-600 hover:bg-brand-700 text-white rounded-xl shadow-xs">Simpan Sparepart</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: QR CODE SPAREPART ==================== -->
    <div id="modal-qr" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-sm w-full shadow-xl border border-slate-200 overflow-hidden fade-in">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-base">QR Code Sparepart</h3>
                <button onclick="closeModal('modal-qr')" class="text-slate-400 hover:text-slate-600 p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <div class="p-6 text-center">
                <div id="qr-modal-canvas" class="inline-block p-3 bg-white border border-slate-200 rounded-xl"></div>
                <p id="qr-modal-sku" class="mt-3 font-mono font-bold text-brand-700 text-sm"></p>
                <p id="qr-modal-name" class="text-sm text-slate-700 mt-0.5"></p>
                <div class="mt-5 flex items-center justify-center gap-2">
                    <button id="qr-modal-download" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        <i class="fa-solid fa-download"></i> Unduh PNG
                    </button>
                    <button id="qr-modal-print" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl border border-slate-200 transition-colors">
                        <i class="fa-solid fa-print"></i> Cetak
                    </button>
                </div>
                <p class="mt-3 text-[11px] text-slate-400">Gambar sudah berisi QR, kode SKU, dan nama part, siap dicetak sebagai stiker.</p>
            </div>
        </div>
    </div>

    <div id="modal-user" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-xl border border-slate-200 overflow-hidden fade-in">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="modal-user-title" class="font-bold text-slate-900 text-base">Tambah Pengguna</h3>
                <button onclick="closeModal('modal-user')" class="text-slate-400 hover:text-slate-600 p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <form id="user-form" onsubmit="handleUserSubmit(event)" class="p-6 space-y-4">
                <input type="hidden" id="user-edit-id" value="">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" id="user-name" required maxlength="100" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username <span class="text-rose-500">*</span></label>
                    <input type="text" id="user-username" required maxlength="40" autocapitalize="none" placeholder="huruf kecil, angka, - atau _" class="w-full px-3.5 py-2 text-sm font-mono bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 disabled:opacity-60">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password <span id="user-password-hint" class="text-rose-500">*</span></label>
                    <input type="password" id="user-password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Peran <span class="text-rose-500">*</span></label>
                        <select id="user-role" onchange="onUserRoleChange()" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="mekanik">Mekanik (scan saja)</option>
                            <option value="admin_gudang">Admin Gudang Cabang</option>
                            <option value="admin">Admin Pusat (semua akses)</option>
                        </select>
                    </div>
                    <div id="user-wh-wrapper">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gudang Tugas <span class="text-rose-500">*</span></label>
                        <select id="user-warehouse" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500"></select>
                    </div>
                </div>
                <label id="user-active-wrapper" class="hidden flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" id="user-active" checked class="rounded border-slate-300"> Akun aktif (bisa login)
                </label>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-user')" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold bg-brand-600 hover:bg-brand-700 text-white rounded-xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@verbatim
    <script>
        // ==================== KONFIGURASI GUDANG (1 UTAMA + 5 CABANG) ====================
        // Data gudang, sparepart, dan transaksi dimuat dari server (Laravel + database).
        let WAREHOUSES = [];
        let appState = { parts: [], transactions: [], transfers: [] };

        // Identitas & hak akses pengguna yang sedang login (dikirim server; server tetap memvalidasi ulang).
        let ME = { role: 'admin', warehouseId: null, name: '' };
        function isSuperAdmin() { return ME.role === 'admin'; }
        function canWriteWarehouse(whId) { return isSuperAdmin() || ME.warehouseId === whId; }
        function canEditPart(part) { return isSuperAdmin() || (!!part.createdWh && part.createdWh === ME.warehouseId); }

        // ==================== API CLIENT ====================
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

        async function api(method, url, body = null) {
            const res = await fetch(url, {
                method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body ? JSON.stringify(body) : null
            });

            let data = {};
            try { data = await res.json(); } catch (e) { /* respons bukan JSON */ }

            if (!res.ok) {
                if (res.status === 401) { window.location.href = '/login'; throw new Error('Sesi berakhir. Silakan masuk kembali.'); }
                let msg = data.message || `Terjadi kesalahan (HTTP ${res.status}).`;
                if (data.errors) msg = Object.values(data.errors)[0][0];
                if (res.status === 419) msg = 'Sesi habis. Muat ulang halaman lalu coba lagi.';
                throw new Error(msg);
            }
            return data;
        }

        function applyState(state) {
            WAREHOUSES = state.warehouses;
            if (state.me) ME = state.me;
            appState = { parts: state.parts, transactions: state.transactions, transfers: state.transfers || [] };
        }

        async function loadState() {
            try {
                applyState(await api('GET', '/api/state'));
            } catch (e) {
                showToast('Gagal memuat data dari server: ' + e.message, 'error');
            }
        }

        // ==================== HELPER UTILITIES ====================
        function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(num);
        }

        function getWarehouseName(whId) {
            const wh = WAREHOUSES.find(w => w.id === whId);
            return wh ? wh.name : whId;
        }

        function getWarehouseShortName(whId) {
            const wh = WAREHOUSES.find(w => w.id === whId);
            return wh ? wh.shortName : whId;
        }

        function getPartById(partId) {
            return appState.parts.find(p => p.id === partId);
        }

        function getPartTotalStock(part) {
            return WAREHOUSES.reduce((sum, wh) => sum + (Number(part.stocks[wh.id]) || 0), 0);
        }

        function getCurrentTimestamp() {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}`;
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const styles = {
                success: 'bg-slate-900 text-white border-emerald-500',
                error: 'bg-rose-950 text-white border-rose-500',
                info: 'bg-brand-900 text-white border-brand-400'
            };
            const icons = {
                success: '<i class="fa-solid fa-circle-check text-emerald-400"></i>',
                error: '<i class="fa-solid fa-circle-exclamation text-rose-400"></i>',
                info: '<i class="fa-solid fa-circle-info text-brand-400"></i>'
            };

            toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border-l-4 text-xs sm:text-sm font-medium transition-all transform translate-y-2 opacity-0 ${styles[type] || styles.success}`;
            toast.innerHTML = `${icons[type] || icons.success} <span>${message}</span>`;

            container.appendChild(toast);
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 250);
            }, 3200);
        }

        // ==================== NAVIGATION & MODALS ====================
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.getElementById(`tab-${tabName}`).classList.remove('hidden');

            // Update sidebar active state
            document.querySelectorAll('.nav-item').forEach(btn => {
                btn.classList.remove('bg-brand-600', 'text-white');
                btn.classList.add('text-slate-300', 'hover:bg-slate-800', 'hover:text-white');
            });
            const activeBtn = document.getElementById(`nav-${tabName}`);
            if (activeBtn) {
                activeBtn.classList.add('bg-brand-600', 'text-white');
                activeBtn.classList.remove('text-slate-300', 'hover:bg-slate-800', 'hover:text-white');
            }

            // Update Header Titles
            const titles = {
                dashboard: ['Dashboard Ringkasan', 'Pemantauan stok real-time 1 Gudang Utama & 5 Gudang Cabang'],
                matrix: ['Matriks Stok Multi-Gudang', 'Perbandingan ketersediaan sparepart di seluruh jaringan gudang'],
                transactions: ['Transaksi & Mutasi Inventaris', 'Catat barang masuk, pemakaian unit, dan transfer antar gudang'],
                master: ['Master Data Sparepart', 'Kelola katalog suku cadang, harga satuan, dan batas minimum stok'],
                history: ['Laporan & Riwayat Mutasi', 'Audit log lengkap seluruh pergerakan barang dengan ekspor CSV'],
                transfers: ['Pengiriman Mutasi', 'Pantau kiriman antar gudang: dikirim, dalam perjalanan, dan diterima'],
                users: ['Manajemen Pengguna', 'Kelola akun admin gudang dan mekanik lapangan']
            };
            document.getElementById('page-title').textContent = titles[tabName][0];
            document.getElementById('page-subtitle').textContent = titles[tabName][1];

            // Close mobile sidebar if open
            const sidebar = document.getElementById('sidebar');
            if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                toggleSidebar();
            }

            refreshAllViews();
            if (tabName === 'users') loadUsers();
        }

        function openModal(modalId) {
            const el = document.getElementById(modalId);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(modalId) {
            const el = document.getElementById(modalId);
            el.classList.add('hidden');
            el.classList.remove('flex');
            if (modalId === 'modal-part') partModalFromTx = false;
        }

        function quickTransaction(type, partId = null, sourceWh = null, destWh = null) {
            switchTab('transactions');
            setTxType(type);
            if (partId) {
                selectTransactionPart(partId);
            }
            if (sourceWh) {
                document.getElementById('tx-source-wh').value = sourceWh;
            }
            if (destWh && type === 'TRANSFER') {
                document.getElementById('tx-dest-wh').value = destWh;
            }
            updateTxStockPreview();
        }

        // ==================== RENDER: DASHBOARD ====================
        function renderDashboard() {
            const totalSku = appState.parts.length;
            let totalQty = 0;
            let totalValue = 0;
            let lowStockAlerts = [];

            // Warehouse stats accumulator
            const whStats = {};
            WAREHOUSES.forEach(wh => {
                whStats[wh.id] = { qty: 0, value: 0, lowCount: 0 };
            });

            appState.parts.forEach(part => {
                WAREHOUSES.forEach(wh => {
                    const qty = Number(part.stocks[wh.id]) || 0;
                    totalQty += qty;
                    totalValue += qty * part.price;

                    whStats[wh.id].qty += qty;
                    whStats[wh.id].value += qty * part.price;

                    if (qty <= part.minStock) {
                        whStats[wh.id].lowCount += 1;
                        lowStockAlerts.push({
                            part,
                            wh,
                            qty,
                            minStock: part.minStock
                        });
                    }
                });
            });

            // Update KPI Cards
            document.getElementById('kpi-total-sku').textContent = totalSku;
            document.getElementById('kpi-total-qty').textContent = totalQty.toLocaleString('id-ID');
            document.getElementById('kpi-total-value').textContent = formatRupiah(totalValue);
            document.getElementById('kpi-low-stock').textContent = lowStockAlerts.length;
            document.getElementById('alert-badge-count').textContent = `${lowStockAlerts.length} Peringatan`;

            // Render 6 Warehouse Cards (1 Central + 5 Branches)
            const whGrid = document.getElementById('warehouse-cards-grid');
            whGrid.innerHTML = WAREHOUSES.map(wh => {
                const stat = whStats[wh.id];
                const isMain = wh.type === 'CENTRAL';
                return `
                    <div class="p-5 rounded-2xl border transition-all ${isMain ? 'bg-slate-900 text-white border-slate-800 shadow-md' : 'bg-white text-slate-800 border-slate-200/80 shadow-xs hover:border-brand-300'}">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md mb-1.5 ${isMain ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-600'}">
                                    ${isMain ? 'Gudang Pusat' : 'Gudang Cabang'}
                                </span>
                                <h3 class="font-bold text-base leading-tight">${wh.name}</h3>
                                <p class="text-xs ${isMain ? 'text-slate-400' : 'text-slate-500'} mt-0.5">${wh.location}</p>
                            </div>
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 ${isMain ? 'bg-slate-800 text-brand-400' : 'bg-slate-50 text-slate-600'}">
                                <i class="fa-solid ${isMain ? 'fa-building-shield' : 'fa-warehouse'}"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t ${isMain ? 'border-slate-800' : 'border-slate-100'}">
                            <div>
                                <span class="text-[11px] ${isMain ? 'text-slate-400' : 'text-slate-500'} block">Total Stok Fisik</span>
                                <span class="text-lg font-bold">${stat.qty.toLocaleString('id-ID')} <span class="text-xs font-normal opacity-75">item</span></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[11px] ${isMain ? 'text-slate-400' : 'text-slate-500'} block">Status Stok</span>
                                ${stat.lowCount > 0 
                                    ? `<span class="inline-flex items-center gap-1 text-xs font-semibold ${isMain ? 'text-rose-400' : 'text-rose-600'}"><i class="fa-solid fa-circle-exclamation"></i> ${stat.lowCount} Menipis</span>`
                                    : `<span class="inline-flex items-center gap-1 text-xs font-semibold ${isMain ? 'text-emerald-400' : 'text-emerald-600'}"><i class="fa-solid fa-circle-check"></i> Aman</span>`
                                }
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            // Render Low Stock Alert List
            const lowStockContainer = document.getElementById('low-stock-list');
            if (lowStockAlerts.length === 0) {
                lowStockContainer.innerHTML = `
                    <div class="py-10 text-center text-slate-400">
                        <i class="fa-solid fa-circle-check text-3xl text-emerald-400 mb-2"></i>
                        <p class="text-sm font-medium text-slate-600">Seluruh stok di 6 gudang dalam batas aman.</p>
                    </div>
                `;
            } else {
                // Sort by lowest ratio first
                lowStockAlerts.sort((a, b) => (a.qty / a.minStock) - (b.qty / b.minStock));
                lowStockContainer.innerHTML = lowStockAlerts.map(item => {
                    const isMain = item.wh.id === 'WH-MAIN';
                    const btnClass = 'shrink-0 px-3 py-1.5 text-xs font-semibold rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100 transition-colors';
                    let actionBtn = '';
                    if (isSuperAdmin()) {
                        actionBtn = `<button onclick="quickTransaction('${isMain ? 'IN' : 'TRANSFER'}', '${item.part.id}', 'WH-MAIN', '${item.wh.id}')" class="${btnClass}">${isMain ? '+ Restock' : 'Kirim Stok'}</button>`;
                    } else if (item.wh.id === ME.warehouseId) {
                        actionBtn = `<button onclick="quickTransaction('IN', '${item.part.id}', '${item.wh.id}')" class="${btnClass}">+ Restock</button>`;
                    }
                    return `
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">${item.wh.shortName}</span>
                                    <span class="text-xs font-mono text-slate-500">${item.part.sku}</span>
                                </div>
                                <p class="text-sm font-semibold text-slate-800 truncate mt-0.5">${item.part.name}</p>
                                <p class="text-xs text-rose-600 font-medium">Sisa: <strong>${item.qty} ${item.part.unit}</strong> (Min: ${item.minStock})</p>
                            </div>
                            ${actionBtn}
                        </div>
                    `;
                }).join('');
            }

            // Render Recent Activity List
            const recentContainer = document.getElementById('recent-activity-list');
            const recentTxs = appState.transactions.slice(0, 6);
            if (recentTxs.length === 0) {
                recentContainer.innerHTML = `<p class="py-8 text-center text-sm text-slate-400">Belum ada riwayat transaksi.</p>`;
            } else {
                recentContainer.innerHTML = recentTxs.map(tx => {
                    const part = getPartById(tx.partId);
                    const partName = part ? part.name : 'Part Dihapus';
                    const partUnit = part ? part.unit : 'Pcs';

                    let badge = '';
                    let routeText = '';
                    if (tx.type === 'IN') {
                        badge = '<span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-700">MASUK</span>';
                        routeText = `Ke <strong>${getWarehouseShortName(tx.sourceWh)}</strong>`;
                    } else if (tx.type === 'OUT') {
                        badge = '<span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-700">KELUAR</span>';
                        routeText = `Dari <strong>${getWarehouseShortName(tx.sourceWh)}</strong>`;
                    } else {
                        badge = '<span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-100 text-blue-700">MUTASI</span>';
                        routeText = `<strong>${getWarehouseShortName(tx.sourceWh)}</strong> &rarr; <strong>${getWarehouseShortName(tx.destWh)}</strong>`;
                    }

                    return `
                        <div class="py-3 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    ${badge}
                                    <span class="text-xs text-slate-600">${routeText}</span>
                                </div>
                                <p class="text-sm font-semibold text-slate-800 truncate">${partName}</p>
                                <p class="text-xs text-slate-500 truncate">${tx.ref}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-sm font-bold ${tx.type === 'IN' ? 'text-emerald-600' : tx.type === 'OUT' ? 'text-amber-600' : 'text-brand-600'}">
                                    ${tx.type === 'IN' ? '+' : tx.type === 'OUT' ? '-' : ''}${tx.qty} ${partUnit}
                                </span>
                                <span class="block text-[11px] text-slate-400 mt-0.5">${tx.date.split(' ')[1] || tx.date}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            }
        }

        // ==================== RENDER: MULTI-WAREHOUSE MATRIX ====================
        function renderMatrix() {
            const search = document.getElementById('matrix-search').value.toLowerCase();
            const category = document.getElementById('matrix-category').value;
            const statusFilter = document.getElementById('matrix-status').value;

            const filtered = appState.parts.filter(part => {
                const matchText = part.sku.toLowerCase().includes(search) || part.name.toLowerCase().includes(search);
                const matchCat = category === 'ALL' || part.category === category;
                if (!matchText || !matchCat) return false;

                if (statusFilter === 'LOW') {
                    return WAREHOUSES.some(wh => (part.stocks[wh.id] || 0) <= part.minStock);
                }
                if (statusFilter === 'OUT') {
                    return WAREHOUSES.some(wh => (part.stocks[wh.id] || 0) === 0);
                }
                return true;
            });

            const tbody = document.getElementById('matrix-table-body');
            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400 text-sm">Tidak ada sparepart yang sesuai dengan filter pencarian.</td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(part => {
                const total = getPartTotalStock(part);
                const cells = WAREHOUSES.map(wh => {
                    const qty = Number(part.stocks[wh.id]) || 0;
                    const isLow = qty <= part.minStock;
                    const isMain = wh.id === 'WH-MAIN';

                    let cellStyle = isMain ? 'bg-blue-50/40 font-bold text-slate-900' : 'text-slate-700';
                    if (qty === 0) {
                        cellStyle = 'bg-rose-100/80 text-rose-800 font-bold';
                    } else if (isLow) {
                        cellStyle = 'bg-rose-50 text-rose-700 font-semibold';
                    }

                    return `
                        <td class="py-3 px-3 text-center border-l border-slate-100 ${cellStyle}">
                            <div class="inline-flex flex-col items-center">
                                <span>${qty}</span>
                                ${isLow ? `<span class="text-[9px] uppercase tracking-tighter text-rose-600 font-bold">Min ${part.minStock}</span>` : ''}
                            </div>
                        </td>
                    `;
                }).join('');

                return `
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4 sticky left-0 bg-white z-10 border-r border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono font-bold text-brand-700 bg-brand-50 px-1.5 py-0.5 rounded-xs">${part.sku}</span>
                                <span class="text-[11px] text-slate-400">${part.category}</span>
                            </div>
                            <div class="font-semibold text-slate-800 text-sm mt-0.5">${part.name}</div>
                        </td>
                        ${cells}
                        <td class="py-3 px-4 text-right font-bold text-slate-900 bg-slate-50/70 border-l border-slate-200">
                            ${total} <span class="text-xs font-normal text-slate-500">${part.unit}</span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // ==================== TRANSACTIONS LOGIC ====================
        let pendingSelectPartId = null;
        let partModalFromTx = false;

        function openPartModalFromTx() {
            partModalFromTx = true;
            openPartModal(null);
        }

        function populateTransactionSelects() {
            const partIdInput = document.getElementById('tx-part-id');
            const currentPartVal = partIdInput.value;

            if (currentPartVal && appState.parts.some(p => String(p.id) === String(currentPartVal))) {
                selectTransactionPart(currentPartVal, false);
            } else if (currentPartVal) {
                partIdInput.value = '';
                document.getElementById('tx-part-search').value = '';
            }

            // Setelah "Barang Baru" disimpan, langsung pilih barang tersebut.
            if (pendingSelectPartId && appState.parts.some(p => String(p.id) === String(pendingSelectPartId))) {
                selectTransactionPart(pendingSelectPartId, false);
                pendingSelectPartId = null;
            }

            const optionsFor = list => list.map(wh => `<option value="${wh.id}">${wh.name} — ${wh.location}</option>`).join('');
            const sourceSelect = document.getElementById('tx-source-wh');
            const destSelect = document.getElementById('tx-dest-wh');

            const prevSource = sourceSelect.value;
            const prevDest = destSelect.value;

            // Gudang asal/penerima transaksi hanya gudang yang boleh ditulis; tujuan mutasi boleh semua gudang.
            sourceSelect.innerHTML = optionsFor(WAREHOUSES.filter(wh => canWriteWarehouse(wh.id)));
            destSelect.innerHTML = optionsFor(WAREHOUSES);

            if (prevSource) sourceSelect.value = prevSource;
            if (prevDest) {
                destSelect.value = prevDest;
            } else {
                destSelect.value = 'WH-BR1';
            }
            if (destSelect.value === sourceSelect.value) {
                const alt = WAREHOUSES.find(w => w.id !== sourceSelect.value);
                if (alt) destSelect.value = alt.id;
            }

            const scopeNote = document.getElementById('tx-scope-note');
            if (scopeNote) {
                if (isSuperAdmin()) {
                    scopeNote.classList.add('hidden');
                } else {
                    scopeNote.classList.remove('hidden');
                    scopeNote.textContent = `Anda hanya dapat mencatat transaksi pada ${getWarehouseName(ME.warehouseId)}. Stok gudang lain hanya bisa dilihat.`;
                }
            }

            updateTxStockPreview();
        }

        function setTxType(type) {
            document.getElementById('tx-type').value = type;

            // Update Tabs UI
            document.querySelectorAll('.tx-type-btn').forEach(btn => {
                btn.className = 'tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all text-slate-600 hover:text-slate-900';
            });

            const activeBtn = document.getElementById(`tx-btn-${type}`);
            const submitBtn = document.getElementById('tx-submit-btn');
            const sourceLabel = document.getElementById('tx-source-label');
            const destWrapper = document.getElementById('tx-dest-wrapper');
            const refLabel = document.getElementById('tx-ref-label');
            const refInput = document.getElementById('tx-ref');

            if (type === 'IN') {
                activeBtn.className = 'tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all bg-white text-emerald-700 shadow-xs';
                sourceLabel.innerHTML = 'Gudang Tujuan Penerimaan <span class="text-rose-500">*</span>';
                destWrapper.classList.add('hidden');
                refLabel.textContent = 'No. PO / Surat Jalan Supplier';
                refInput.placeholder = 'Contoh: PO-2026-0891 / PT Trakindo';
                submitBtn.className = 'w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2';
                submitBtn.innerHTML = '<i class="fa-solid fa-check-circle"></i><span>Simpan Transaksi Barang Masuk</span>';
            } else if (type === 'OUT') {
                activeBtn.className = 'tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all bg-white text-amber-700 shadow-xs';
                sourceLabel.innerHTML = 'Gudang Asal Pengeluaran <span class="text-rose-500">*</span>';
                destWrapper.classList.add('hidden');
                refLabel.textContent = 'Kode Unit Alat Berat / Work Order';
                refInput.placeholder = 'Contoh: WO-EXC-02 (Excavator PC200-02)';
                submitBtn.className = 'w-full py-3 px-4 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2';
                submitBtn.innerHTML = '<i class="fa-solid fa-check-circle"></i><span>Simpan Transaksi Barang Keluar</span>';
            } else {
                activeBtn.className = 'tx-type-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition-all bg-white text-brand-700 shadow-xs';
                sourceLabel.innerHTML = 'Gudang Asal (Pengirim) <span class="text-rose-500">*</span>';
                destWrapper.classList.remove('hidden');
                refLabel.textContent = 'No. Surat Jalan Mutasi / DO';
                refInput.placeholder = 'Contoh: DO-MUT-2026-045';
                submitBtn.className = 'w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2';
                submitBtn.innerHTML = '<i class="fa-solid fa-right-left"></i><span>Kirim Mutasi (Menunggu Diterima)</span>';
            }

            updateTxStockPreview();
        }


        function selectTransactionPart(partId, refreshPreview = true) {
            const part = appState.parts.find(p => String(p.id) === String(partId));
            const idInput = document.getElementById('tx-part-id');
            const searchInput = document.getElementById('tx-part-search');
            const suggestions = document.getElementById('tx-part-suggestions');
            if (!part) {
                idInput.value = '';
                searchInput.value = '';
                if (suggestions) suggestions.classList.add('hidden');
                if (refreshPreview) updateTxStockPreview();
                return;
            }
            idInput.value = part.id;
            searchInput.value = `[${part.sku}] ${part.name} (${part.unit})`;
            suggestions.classList.add('hidden');
            if (refreshPreview) updateTxStockPreview();
        }

        function searchTransactionParts() {
            const input = document.getElementById('tx-part-search');
            const box = document.getElementById('tx-part-suggestions');
            const query = input.value.trim().toLowerCase();
            const matches = appState.parts.filter(p => {
                const haystack = [p.sku, p.name, p.category, p.unit, p.brand, p.code].filter(Boolean).join(' ').toLowerCase();
                return !query || haystack.includes(query);
            }).slice(0, 30);

            if (!matches.length) {
                box.innerHTML = `<div class="px-3.5 py-3 text-xs text-slate-500">Tidak ada sparepart yang cocok. Daftarkan barang terlebih dahulu di Master Sparepart.</div>`;
            } else {
                box.innerHTML = matches.map(p => `
                    <button type="button" role="option" onclick="selectTransactionPart('${String(p.id).replace(/\\/g, '\\\\').replace(/'/g, "\\'")}')" class="w-full text-left px-3.5 py-2.5 hover:bg-brand-50 border-b border-slate-100 last:border-0 focus:bg-brand-50 focus:outline-none">
                        <div class="text-xs font-semibold text-slate-800">${escapeHtml(p.name)}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(p.sku || '-')} · ${escapeHtml(p.category || 'Tanpa kategori')} · ${escapeHtml(p.unit || '')}</div>
                    </button>`).join('');
            }
            box.classList.remove('hidden');
        }

        function handleTransactionPartKeydown(event) {
            if (event.key === 'Escape') {
                document.getElementById('tx-part-suggestions').classList.add('hidden');
                return;
            }
            if (event.key === 'Enter') {
                const first = document.querySelector('#tx-part-suggestions button[role="option"]');
                if (first && !document.getElementById('tx-part-suggestions').classList.contains('hidden')) {
                    event.preventDefault();
                    first.click();
                }
            }
        }

        function updateTxStockPreview() {
            const type = document.getElementById('tx-type').value;
            const partId = document.getElementById('tx-part-id').value;
            const sourceWh = document.getElementById('tx-source-wh').value;
            const destWh = document.getElementById('tx-dest-wh').value;
            const part = getPartById(partId);

            const infoBox = document.getElementById('tx-stock-info');
            const breakdownBox = document.getElementById('tx-all-wh-breakdown');

            if (!part) return;

            const sourceQty = Number(part.stocks[sourceWh]) || 0;
            const destQty = Number(part.stocks[destWh]) || 0;

            if (type === 'TRANSFER') {
                infoBox.innerHTML = `
                    <div>
                        <span class="text-slate-500">Stok ${getWarehouseShortName(sourceWh)}:</span>
                        <strong class="text-slate-900 ml-1">${sourceQty} ${part.unit}</strong>
                    </div>
                    <i class="fa-solid fa-arrow-right text-brand-500"></i>
                    <div>
                        <span class="text-slate-500">Stok ${getWarehouseShortName(destWh)}:</span>
                        <strong class="text-slate-900 ml-1">${destQty} ${part.unit}</strong>
                    </div>
                `;
            } else {
                infoBox.innerHTML = `
                    <div>
                        <span class="text-slate-500">Stok Saat Ini di <strong>${getWarehouseName(sourceWh)}</strong>:</span>
                        <strong class="text-slate-900 ml-1">${sourceQty} ${part.unit}</strong>
                    </div>
                    <span class="text-slate-400">Min. Stok: ${part.minStock} ${part.unit}</span>
                `;
            }

            // Render breakdown in right panel
            breakdownBox.innerHTML = WAREHOUSES.map(wh => {
                const qty = Number(part.stocks[wh.id]) || 0;
                const isLow = qty <= part.minStock;
                return `
                    <div class="flex items-center justify-between py-1.5 px-2.5 rounded-lg ${wh.id === 'WH-MAIN' ? 'bg-blue-50/70 font-semibold' : 'bg-slate-50'}">
                        <span class="text-slate-700">${wh.name}</span>
                        <span class="${isLow ? 'text-rose-600 font-bold' : 'text-slate-900 font-semibold'}">${qty} ${part.unit}</span>
                    </div>
                `;
            }).join('');
        }

        async function handleTransactionSubmit(e) {
            e.preventDefault();
            const type = document.getElementById('tx-type').value;
            const partId = document.getElementById('tx-part-id').value;
            const sourceWh = document.getElementById('tx-source-wh').value;
            const destWh = document.getElementById('tx-dest-wh').value;
            const qty = parseInt(document.getElementById('tx-qty').value, 10);
            const ref = document.getElementById('tx-ref').value.trim();
            const notes = document.getElementById('tx-notes').value.trim();

            const part = getPartById(partId);
            if (!part) return;

            // Validasi cepat di browser (validasi final tetap dilakukan server)
            if (isNaN(qty) || qty <= 0) {
                showToast('Jumlah transaksi harus lebih dari 0.', 'error');
                return;
            }
            if (type === 'TRANSFER' && sourceWh === destWh) {
                showToast('Gudang asal dan gudang tujuan mutasi tidak boleh sama.', 'error');
                return;
            }

            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const data = await api('POST', '/api/transactions', {
                    type, partId, sourceWh,
                    destWh: type === 'TRANSFER' ? destWh : null,
                    qty, ref, notes
                });

                applyState(data.state);

                document.getElementById('tx-qty').value = '';
                document.getElementById('tx-ref').value = '';
                document.getElementById('tx-notes').value = '';

                refreshAllViews();
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        }

        // ==================== MASTER DATA SPAREPART ====================
        function renderMasterTable() {
            const search = document.getElementById('master-search').value.toLowerCase();
            const catFilter = document.getElementById('master-category-filter').value;

            const filtered = appState.parts.filter(p => {
                const matchText = p.sku.toLowerCase().includes(search) || p.name.toLowerCase().includes(search) || p.category.toLowerCase().includes(search);
                const matchCat = catFilter === 'ALL' || p.category === catFilter;
                return matchText && matchCat;
            });

            const tbody = document.getElementById('master-table-body');
            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" class="py-10 text-center text-slate-400 text-sm">Data sparepart tidak ditemukan.</td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(part => {
                const total = getPartTotalStock(part);
                return `
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-brand-700">${part.sku}</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">${part.name}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-100 text-slate-700">${part.category}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">${part.unit}</td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-700">${formatRupiah(part.price)}</td>
                        <td class="py-3.5 px-4 text-center text-slate-600">${part.minStock}</td>
                        <td class="py-3.5 px-4 text-center font-bold text-slate-900">${total}</td>
                        <td class="py-3.5 px-4 text-right">
                            <button onclick="openQrModal('${part.id}')" class="p-2 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors" title="Lihat / Cetak QR">
                                <i class="fa-solid fa-qrcode"></i>
                            </button>
                            ${canEditPart(part) ? `
                            <button onclick="openPartModal('${part.id}')" class="p-2 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors" title="Edit Sparepart">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateInitStockText() {
            const label = document.getElementById('init-stock-label');
            const note = document.getElementById('init-stock-note');
            if (isSuperAdmin()) {
                label.textContent = 'Stok Awal di Gudang Utama (Opsional)';
                note.textContent = 'Stok di Gudang Cabang 1–5 otomatis dimulai dari 0 dan dapat diisi melalui menu Mutasi Gudang.';
            } else {
                label.textContent = `Stok Awal di ${getWarehouseName(ME.warehouseId)} (Opsional)`;
                note.textContent = 'Stok awal hanya masuk ke gudang tugas Anda. Gudang lain dimulai dari 0.';
            }
        }

        function openPartModal(partId = null) {
            updateInitStockText();
            const form = document.getElementById('part-form');
            form.reset();
            const initSection = document.getElementById('initial-stock-section');

            if (partId) {
                const part = getPartById(partId);
                if (!part) return;
                document.getElementById('modal-part-title').textContent = 'Edit Data Sparepart';
                document.getElementById('part-edit-id').value = part.id;
                document.getElementById('part-sku').value = part.sku;
                document.getElementById('part-category').value = part.category;
                document.getElementById('part-name').value = part.name;
                document.getElementById('part-unit').value = part.unit;
                document.getElementById('part-price').value = part.price;
                document.getElementById('part-min-stock').value = part.minStock;
                initSection.classList.add('hidden');
            } else {
                document.getElementById('modal-part-title').textContent = 'Tambah Sparepart Baru';
                document.getElementById('part-edit-id').value = '';
                document.getElementById('part-init-stock').value = 0;
                initSection.classList.remove('hidden');
            }

            openModal('modal-part');
        }

        async function handlePartSubmit(e) {
            e.preventDefault();
            const editId = document.getElementById('part-edit-id').value;

            const payload = {
                sku: document.getElementById('part-sku').value.trim().toUpperCase(),
                category: document.getElementById('part-category').value,
                name: document.getElementById('part-name').value.trim(),
                unit: document.getElementById('part-unit').value,
                price: Number(document.getElementById('part-price').value) || 0,
                minStock: parseInt(document.getElementById('part-min-stock').value, 10) || 1
            };
            if (!editId) {
                payload.initStock = parseInt(document.getElementById('part-init-stock').value, 10) || 0;
            }

            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const oldIds = new Set(appState.parts.map(p => p.id));
                const data = editId
                    ? await api('PUT', '/api/parts/' + encodeURIComponent(editId), payload)
                    : await api('POST', '/api/parts', payload);

                applyState(data.state);

                if (!editId && partModalFromTx) {
                    const created = data.state.parts.find(p => !oldIds.has(p.id));
                    if (created) pendingSelectPartId = created.id;
                }
                partModalFromTx = false;
                closeModal('modal-part');
                refreshAllViews();
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        }

        // ==================== HISTORY & CSV EXPORT ====================
        function populateHistoryWarehouseFilter() {
            const select = document.getElementById('history-wh-filter');
            const currentVal = select.value;
            select.innerHTML = `<option value="ALL">Semua Gudang (Utama & Cabang)</option>` +
                WAREHOUSES.map(wh => `<option value="${wh.id}">${wh.name}</option>`).join('');
            if (currentVal) select.value = currentVal;
        }

        function getFilteredTransactions() {
            const whFilter = document.getElementById('history-wh-filter').value;
            const typeFilter = document.getElementById('history-type-filter').value;
            const search = document.getElementById('history-search').value.toLowerCase();

            return appState.transactions.filter(tx => {
                const matchWh = whFilter === 'ALL' || tx.sourceWh === whFilter || tx.destWh === whFilter;
                const matchType = typeFilter === 'ALL' || tx.type === typeFilter;
                const part = getPartById(tx.partId);
                const partText = part ? `${part.sku} ${part.name}`.toLowerCase() : '';
                const matchSearch = partText.includes(search) || tx.ref.toLowerCase().includes(search) || tx.id.toLowerCase().includes(search);

                return matchWh && matchType && matchSearch;
            });
        }

        function renderHistoryTable() {
            const filtered = getFilteredTransactions();
            const tbody = document.getElementById('history-table-body');

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-slate-400 text-sm">Tidak ada riwayat transaksi yang sesuai filter.</td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(tx => {
                const part = getPartById(tx.partId);
                const sku = part ? part.sku : '-';
                const name = part ? part.name : 'Part Terhapus';
                const unit = part ? part.unit : 'Pcs';

                let badge = '';
                let flow = '';
                let qtyClass = '';

                if (tx.type === 'IN') {
                    badge = '<span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-emerald-100 text-emerald-700">Masuk</span>';
                    flow = `<span class="text-slate-700">Supplier &rarr; <strong>${getWarehouseName(tx.sourceWh)}</strong></span>`;
                    qtyClass = 'text-emerald-600';
                } else if (tx.type === 'OUT') {
                    badge = '<span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-amber-100 text-amber-700">Keluar</span>';
                    flow = `<span class="text-slate-700"><strong>${getWarehouseName(tx.sourceWh)}</strong> &rarr; Pemakaian Unit</span>`;
                    qtyClass = 'text-amber-600';
                } else {
                    badge = '<span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-blue-100 text-blue-700">Mutasi</span>';
                    flow = `<span class="text-slate-700"><strong>${getWarehouseName(tx.sourceWh)}</strong> &rarr; <strong>${getWarehouseName(tx.destWh)}</strong></span>`;
                    qtyClass = 'text-brand-600';

                    const tf = tx.transferId ? (appState.transfers || []).find(t => t.id === tx.transferId) : null;
                    const meta = tf ? transferStatusMeta(tf.status) : { label: 'Selesai', cls: 'bg-slate-100 text-slate-600', icon: 'fa-circle-check' };
                    badge += `<div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md ${meta.cls}"><i class="fa-solid ${meta.icon}"></i> ${meta.label}</span></div>`;
                    if (tf && tf.status === 'RECEIVED') {
                        flow += `<div class="text-[11px] text-emerald-600 mt-0.5">Diterima ${tf.receivedAt} oleh ${escapeHtml(tf.receivedBy || '-')}</div>`;
                    } else if (tf && tf.status === 'CANCELLED') {
                        flow += `<div class="text-[11px] text-slate-500 mt-0.5">Dibatalkan ${tf.cancelledAt} oleh ${escapeHtml(tf.cancelledBy || '-')}</div>`;
                    }
                }

                return `
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="text-xs font-semibold text-slate-800">${tx.date}</div>
                            <div class="text-[11px] font-mono text-slate-400">${tx.id}</div>
                        </td>
                        <td class="py-3.5 px-4">${badge}</td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-mono font-bold text-slate-600">${sku}</div>
                            <div class="text-sm font-semibold text-slate-800">${name}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs sm:text-sm">${flow}</td>
                        <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap ${qtyClass}">
                            ${tx.type === 'IN' ? '+' : tx.type === 'OUT' ? '-' : ''}${tx.qty} ${unit}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-semibold text-slate-700">${tx.ref}</div>
                            <div class="text-xs text-slate-500">${escapeHtml(tx.notes)}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5"><i class="fa-solid fa-user"></i> ${escapeHtml(tx.user || '-')}</div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function exportTransactionsCSV() {
            const rows = getFilteredTransactions();
            if (rows.length === 0) {
                showToast('Tidak ada data transaksi untuk diekspor.', 'error');
                return;
            }

            const headers = ['ID Transaksi', 'Waktu', 'Jenis', 'Kode SKU', 'Nama Sparepart', 'Gudang Asal/Tujuan', 'Gudang Tujuan Mutasi', 'Jumlah', 'Satuan', 'Referensi', 'Catatan', 'Petugas', 'Status Mutasi'];
            const csvLines = [headers.join(',')];

            rows.forEach(tx => {
                const part = getPartById(tx.partId);
                const typeLabel = tx.type === 'IN' ? 'Barang Masuk' : tx.type === 'OUT' ? 'Barang Keluar' : 'Mutasi Antar Gudang';
                const line = [
                    tx.id,
                    `"${tx.date}"`,
                    `"${typeLabel}"`,
                    `"${part ? part.sku : '-'}"`,
                    `"${part ? part.name.replace(/"/g, '""') : 'Part Terhapus'}"`,
                    `"${getWarehouseName(tx.sourceWh)}"`,
                    `"${tx.destWh ? getWarehouseName(tx.destWh) : '-'}"`,
                    tx.qty,
                    `"${part ? part.unit : 'Pcs'}"`,
                    `"${tx.ref.replace(/"/g, '""')}"`,
                    `"${tx.notes.replace(/"/g, '""')}"`,
                    `"${String(tx.user || '-').replace(/"/g, '""')}"`,
                    `"${transferStatusLabel(tx)}"`
                ];
                csvLines.push(line.join(','));
            });

            const csvContent = '\uFEFF' + csvLines.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `Laporan_Warehouse_Sparepart_${new Date().toISOString().slice(0, 10)}.csv`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);

            showToast('Laporan CSV berhasil diunduh.', 'success');
        }


        // ==================== LABEL QR SPAREPART ====================
        // Isi QR tiap sparepart: "PARTHUB:<SKU>". Dipindai lewat halaman Scan milik mekanik.
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        // ---------- Pembuatan & cetak QR ----------
        function qrPayload(part) { return 'PARTHUB:' + part.sku; }

        function qrDataUrl(text, size) {
            const tmp = document.createElement('div');
            new QRCode(tmp, { text, width: size, height: size, correctLevel: QRCode.CorrectLevel.M });
            const canvas = tmp.querySelector('canvas');
            if (canvas) return canvas.toDataURL('image/png');
            const img = tmp.querySelector('img');
            return img ? img.src : '';
        }

        function openQrModal(partId) {
            const part = getPartById(partId);
            if (!part) return;
            if (typeof QRCode === 'undefined') {
                showToast('Library QR gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            const box = document.getElementById('qr-modal-canvas');
            box.innerHTML = '';
            new QRCode(box, { text: qrPayload(part), width: 200, height: 200, correctLevel: QRCode.CorrectLevel.M });
            document.getElementById('qr-modal-sku').textContent = part.sku;
            document.getElementById('qr-modal-name').textContent = part.name;
            document.getElementById('qr-modal-print').onclick = () => printQrLabels([part.id]);
            document.getElementById('qr-modal-download').onclick = () => downloadQrPng(part.id);
            openModal('modal-qr');
        }


        // Part yang sedang tampil di tabel Master (mengikuti pencarian & filter kategori)
        function getFilteredMasterParts() {
            const search = document.getElementById('master-search').value.toLowerCase();
            const catFilter = document.getElementById('master-category-filter').value;
            return appState.parts.filter(p => {
                const matchText = p.sku.toLowerCase().includes(search) || p.name.toLowerCase().includes(search) || p.category.toLowerCase().includes(search);
                const matchCat = catFilter === 'ALL' || p.category === catFilter;
                return matchText && matchCat;
            });
        }

        function safeFileName(str) {
            return String(str).replace(/[^A-Za-z0-9_-]+/g, '_').replace(/^_+|_+$/g, '') || 'part';
        }

        function loadImage(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = src;
            });
        }

        function wrapCanvasText(ctx, text, maxWidth, maxLines) {
            const words = String(text).split(/\s+/);
            const lines = [];
            let cur = '';
            for (const word of words) {
                const test = cur ? cur + ' ' + word : word;
                if (!cur || ctx.measureText(test).width <= maxWidth) {
                    cur = test;
                } else {
                    lines.push(cur);
                    cur = word;
                }
            }
            if (cur) lines.push(cur);
            if (lines.length > maxLines) {
                lines.length = maxLines;
                let last = lines[maxLines - 1];
                while (last.length > 1 && ctx.measureText(last + '…').width > maxWidth) last = last.slice(0, -1);
                lines[maxLines - 1] = last + '…';
            }
            return lines;
        }

        // Gambar label siap cetak: QR + SKU + nama + kategori (600 x 760 px)
        async function makeLabelCanvas(part) {
            const W = 600, H = 760, PAD = 40, QR = 480;
            const canvas = document.createElement('canvas');
            canvas.width = W;
            canvas.height = H;
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, W, H);
            ctx.strokeStyle = '#111111';
            ctx.lineWidth = 4;
            ctx.strokeRect(8, 8, W - 16, H - 16);

            const img = await loadImage(qrDataUrl(qrPayload(part), QR));
            ctx.imageSmoothingEnabled = false;
            ctx.drawImage(img, (W - QR) / 2, PAD, QR, QR);

            ctx.textAlign = 'center';
            ctx.fillStyle = '#111111';

            let size = 44;
            ctx.font = `bold ${size}px monospace`;
            while (ctx.measureText(part.sku).width > W - 2 * PAD && size > 18) {
                size -= 2;
                ctx.font = `bold ${size}px monospace`;
            }
            ctx.fillText(part.sku, W / 2, 585);

            ctx.font = '600 30px Arial, sans-serif';
            wrapCanvasText(ctx, part.name, W - 2 * PAD, 2).forEach((line, i) => {
                ctx.fillText(line, W / 2, 635 + i * 38);
            });

            ctx.font = '24px Arial, sans-serif';
            ctx.fillStyle = '#555555';
            ctx.fillText(part.category, W / 2, H - 36);

            return canvas;
        }

        function canvasToBlob(canvas) {
            return new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
        }

        function downloadBlob(blob, fileName) {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        async function downloadQrPng(partId) {
            const part = getPartById(partId);
            if (!part) return;
            if (typeof QRCode === 'undefined') {
                showToast('Library QR gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            try {
                const blob = await canvasToBlob(await makeLabelCanvas(part));
                downloadBlob(blob, `QR_${safeFileName(part.sku)}.png`);
                showToast(`Label QR ${part.sku} diunduh.`, 'success');
            } catch (e) {
                showToast('Gagal membuat gambar QR: ' + e.message, 'error');
            }
        }

        async function downloadAllQrZip() {
            if (typeof QRCode === 'undefined' || typeof JSZip === 'undefined') {
                showToast('Library QR/ZIP gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            const parts = getFilteredMasterParts();
            if (parts.length === 0) {
                showToast('Tidak ada sparepart untuk diunduh.', 'error');
                return;
            }
            showToast(`Menyiapkan ${parts.length} label QR...`, 'success');
            try {
                const zip = new JSZip();
                const used = new Set();
                for (const part of parts) {
                    let name = `QR_${safeFileName(part.sku)}`;
                    let unique = name, n = 2;
                    while (used.has(unique)) unique = `${name}_${n++}`;
                    used.add(unique);
                    zip.file(unique + '.png', await canvasToBlob(await makeLabelCanvas(part)));
                }
                const out = await zip.generateAsync({ type: 'blob' });
                downloadBlob(out, `Label_QR_Sparepart_${new Date().toISOString().slice(0, 10)}.zip`);
                showToast(`${parts.length} label QR berhasil diunduh.`, 'success');
            } catch (e) {
                showToast('Gagal membuat ZIP: ' + e.message, 'error');
            }
        }

        function printQrLabels(partIds = null) {
            if (typeof QRCode === 'undefined') {
                showToast('Library QR gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            const parts = partIds ? appState.parts.filter(p => partIds.includes(p.id)) : getFilteredMasterParts();
            if (parts.length === 0) {
                showToast('Belum ada sparepart untuk dicetak.', 'error');
                return;
            }

            const labels = parts.map(p => `
                <div class="label">
                    <img src="${qrDataUrl(qrPayload(p), 180)}" alt="QR ${escapeHtml(p.sku)}">
                    <div class="sku">${escapeHtml(p.sku)}</div>
                    <div class="name">${escapeHtml(p.name)}</div>
                    <div class="cat">${escapeHtml(p.category)}</div>
                </div>`).join('');

            const w = window.open('', '_blank');
            if (!w) {
                showToast('Popup diblokir browser. Izinkan popup untuk situs ini lalu coba lagi.', 'error');
                return;
            }
            w.document.write(`<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Label QR Sparepart</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 12px; }
                    .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
                    .label { border: 1px solid #333; border-radius: 6px; padding: 8px; text-align: center; break-inside: avoid; }
                    .label img { width: 130px; height: 130px; }
                    .sku { font-family: monospace; font-weight: bold; font-size: 13px; margin-top: 4px; }
                    .name { font-size: 11px; margin-top: 2px; }
                    .cat { font-size: 10px; color: #555; margin-top: 2px; }
                    @media print { body { margin: 0; } }
                </style></head><body><div class="grid">${labels}</div></body></html>`);
            w.document.close();
            setTimeout(() => { w.focus(); w.print(); }, 500);
        }


        // ==================== MANAJEMEN PENGGUNA ====================
        const ROLE_LABELS = { admin: 'Admin Pusat', admin_gudang: 'Admin Gudang Cabang', mekanik: 'Mekanik' };
        const ROLE_STYLES = {
            admin: 'bg-brand-100 text-brand-700',
            admin_gudang: 'bg-emerald-100 text-emerald-700',
            mekanik: 'bg-amber-100 text-amber-700'
        };
        let usersCache = [];
        let usersMeId = null;

        async function loadUsers() {
            try {
                const data = await api('GET', '/api/users');
                usersCache = data.users;
                usersMeId = data.meId;
                renderUsersTable();
            } catch (e) {
                showToast(e.message, 'error');
            }
        }

        function renderUsersTable() {
            const tbody = document.getElementById('users-table-body');
            if (!tbody) return;
            if (usersCache.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-slate-400 text-sm">Belum ada data pengguna.</td></tr>`;
                return;
            }
            tbody.innerHTML = usersCache.map(u => `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-3.5 px-4 font-semibold text-slate-800">${escapeHtml(u.name)}${u.id === usersMeId ? ' <span class="text-[10px] font-bold text-brand-600">(Anda)</span>' : ''}</td>
                    <td class="py-3.5 px-4 font-mono text-xs text-slate-600">${escapeHtml(u.username || '-')}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-lg ${ROLE_STYLES[u.role] || ''}">${ROLE_LABELS[u.role] || u.role}</span>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600">${u.role !== 'admin' ? escapeHtml(u.warehouse || '-') : 'Semua gudang'}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-lg ${u.isActive ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600'}">${u.isActive ? 'Aktif' : 'Nonaktif'}</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button onclick="openUserModal(${u.id})" class="p-2 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors" title="Edit pengguna">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </td>
                </tr>`).join('');
        }

        function onUserRoleChange() {
            const needsWh = document.getElementById('user-role').value !== 'admin';
            document.getElementById('user-wh-wrapper').classList.toggle('hidden', !needsWh);
        }

        function openUserModal(id = null) {
            document.getElementById('user-form').reset();
            const roleOptions = isSuperAdmin()
                ? [['mekanik', 'Mekanik (scan saja)'], ['admin_gudang', 'Admin Gudang Cabang'], ['admin', 'Admin Pusat (semua akses)']]
                : [['mekanik', 'Mekanik (scan saja)'], ['admin_gudang', 'Admin Gudang Cabang']];
            document.getElementById('user-role').innerHTML = roleOptions.map(([v, l]) => `<option value="${v}">${l}</option>`).join('');
            document.getElementById('user-warehouse').innerHTML = WAREHOUSES
                .filter(wh => canWriteWarehouse(wh.id))
                .map(wh => `<option value="${wh.id}">${escapeHtml(wh.name)}</option>`).join('');

            const usernameEl = document.getElementById('user-username');
            const passEl = document.getElementById('user-password');
            const activeWrap = document.getElementById('user-active-wrapper');

            if (id) {
                const u = usersCache.find(x => x.id === id);
                if (!u) return;
                document.getElementById('modal-user-title').textContent = 'Edit Pengguna';
                document.getElementById('user-edit-id').value = u.id;
                document.getElementById('user-name').value = u.name;
                usernameEl.value = u.username || '';
                usernameEl.disabled = true;
                passEl.required = false;
                passEl.placeholder = 'Kosongkan jika tidak diubah';
                document.getElementById('user-password-hint').textContent = '';
                document.getElementById('user-role').value = u.role;
                if (u.warehouseId) document.getElementById('user-warehouse').value = u.warehouseId;
                document.getElementById('user-active').checked = u.isActive;
                activeWrap.classList.remove('hidden');
            } else {
                document.getElementById('modal-user-title').textContent = 'Tambah Pengguna';
                document.getElementById('user-edit-id').value = '';
                usernameEl.disabled = false;
                passEl.required = true;
                passEl.placeholder = 'Minimal 8 karakter';
                document.getElementById('user-password-hint').textContent = '*';
                document.getElementById('user-role').value = 'mekanik';
                activeWrap.classList.add('hidden');
            }
            onUserRoleChange();
            openModal('modal-user');
        }

        async function handleUserSubmit(e) {
            e.preventDefault();
            const editId = document.getElementById('user-edit-id').value;
            const role = document.getElementById('user-role').value;

            const payload = {
                name: document.getElementById('user-name').value.trim(),
                role,
                warehouse_id: role !== 'admin' ? document.getElementById('user-warehouse').value : null
            };
            const password = document.getElementById('user-password').value;
            if (password) payload.password = password;

            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                let data;
                if (editId) {
                    payload.is_active = document.getElementById('user-active').checked;
                    data = await api('PUT', '/api/users/' + encodeURIComponent(editId), payload);
                } else {
                    payload.username = document.getElementById('user-username').value.trim();
                    data = await api('POST', '/api/users', payload);
                }
                usersCache = data.users;
                usersMeId = data.meId;
                closeModal('modal-user');
                renderUsersTable();
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        }


        // ==================== PENGIRIMAN MUTASI (KIRIM -> TERIMA) ====================
        function transferStatusMeta(status) {
            return {
                SHIPPED:   { label: 'Dalam Pengiriman', cls: 'bg-amber-100 text-amber-700',     icon: 'fa-truck-fast' },
                RECEIVED:  { label: 'Diterima',         cls: 'bg-emerald-100 text-emerald-700', icon: 'fa-circle-check' },
                CANCELLED: { label: 'Dibatalkan',       cls: 'bg-slate-200 text-slate-600',     icon: 'fa-ban' }
            }[status] || { label: status, cls: 'bg-slate-100 text-slate-600', icon: 'fa-circle' };
        }

        function transferStatusLabel(tx) {
            if (tx.type !== 'TRANSFER') return '';
            if (!tx.transferId) return 'Selesai';
            const tf = (appState.transfers || []).find(t => t.id === tx.transferId);
            return tf ? transferStatusMeta(tf.status).label : 'Selesai';
        }

        function canReceiveTransfer(t) {
            return t.status === 'SHIPPED' && (isSuperAdmin() || ME.warehouseId === t.destWh);
        }
        function canCancelTransfer(t) {
            return t.status === 'SHIPPED' && (isSuperAdmin() || ME.warehouseId === t.sourceWh || ME.warehouseId === t.destWh);
        }

        function transferStepper(t) {
            const dot = (cls, icon, pulse = '') =>
                `<span class="mt-0.5 w-5 h-5 rounded-full ${cls} text-white text-[10px] flex items-center justify-center shrink-0 ${pulse}"><i class="fa-solid ${icon}"></i></span>`;

            const sent = `<div class="flex items-start gap-2">${dot('bg-emerald-500', 'fa-check')}
                <div><div class="text-xs font-semibold text-slate-800">Dikirim</div>
                <div class="text-[11px] text-slate-500">${t.shippedAt} · ${escapeHtml(t.shippedBy)}</div></div></div>`;

            let second;
            if (t.status === 'RECEIVED') {
                second = `<div class="flex items-start gap-2">${dot('bg-emerald-500', 'fa-check')}
                    <div><div class="text-xs font-semibold text-slate-800">Diterima</div>
                    <div class="text-[11px] text-slate-500">${t.receivedAt} · ${escapeHtml(t.receivedBy || '-')}</div></div></div>`;
            } else if (t.status === 'CANCELLED') {
                second = `<div class="flex items-start gap-2">${dot('bg-slate-400', 'fa-xmark')}
                    <div><div class="text-xs font-semibold text-slate-800">Dibatalkan</div>
                    <div class="text-[11px] text-slate-500">${t.cancelledAt} · ${escapeHtml(t.cancelledBy || '-')} · stok kembali ke gudang asal</div></div></div>`;
            } else {
                second = `<div class="flex items-start gap-2">${dot('bg-amber-500', 'fa-truck-fast', 'animate-pulse')}
                    <div><div class="text-xs font-semibold text-amber-700">Dalam perjalanan</div>
                    <div class="text-[11px] text-slate-500">Menunggu konfirmasi ${escapeHtml(getWarehouseName(t.destWh))}</div></div></div>`;
            }
            return `<div class="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-6 mt-2">${sent}${second}</div>`;
        }

        function renderTransferRow(t) {
            const part = getPartById(t.partId);
            const sku = part ? part.sku : '-';
            const name = part ? part.name : 'Part Terhapus';
            const unit = part ? part.unit : 'Pcs';
            const meta = transferStatusMeta(t.status);

            const buttons = [];
            if (canReceiveTransfer(t)) {
                buttons.push(`<button onclick="receiveTransferAction('${t.id}')" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition-colors"><i class="fa-solid fa-circle-check"></i> Terima Barang</button>`);
            }
            if (canCancelTransfer(t)) {
                const label = (!isSuperAdmin() && ME.warehouseId === t.destWh) ? 'Tolak' : 'Batalkan';
                buttons.push(`<button onclick="cancelTransferAction('${t.id}')" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 transition-colors">${label}</button>`);
            }

            return `
                <div class="px-5 py-4 flex flex-col lg:flex-row lg:items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[11px] font-mono text-slate-400">${t.id}</span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md ${meta.cls}"><i class="fa-solid ${meta.icon}"></i> ${meta.label}</span>
                        </div>
                        <div class="text-xs font-mono font-bold text-slate-600">${escapeHtml(sku)}</div>
                        <div class="text-sm font-semibold text-slate-800">${escapeHtml(name)}</div>
                        <div class="text-xs text-slate-600 mt-0.5"><strong>${escapeHtml(getWarehouseName(t.sourceWh))}</strong> &rarr; <strong>${escapeHtml(getWarehouseName(t.destWh))}</strong> · <span class="font-bold text-brand-600">${t.qty} ${escapeHtml(unit)}</span></div>
                        <div class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(t.ref)}${t.notes && t.notes !== '-' ? ' · ' + escapeHtml(t.notes) : ''}</div>
                        ${transferStepper(t)}
                    </div>
                    <div class="flex gap-2 shrink-0">${buttons.join('')}</div>
                </div>`;
        }

        function renderTransfers() {
            const incomingEl = document.getElementById('transfer-incoming-list');
            if (!incomingEl) return;

            const all = appState.transfers || [];
            const inTransit = all.filter(t => t.status === 'SHIPPED');
            const incoming = isSuperAdmin() ? inTransit : inTransit.filter(t => t.destWh === ME.warehouseId);
            const outgoing = isSuperAdmin() ? [] : inTransit.filter(t => t.sourceWh === ME.warehouseId);
            const shown = new Set([...incoming, ...outgoing].map(t => t.id));
            const others = all.filter(t => !shown.has(t.id)).slice(0, 40);

            const empty = (text) => `<div class="py-8 text-center text-sm text-slate-400">${text}</div>`;

            document.getElementById('transfer-incoming-title').innerHTML = isSuperAdmin()
                ? '<i class="fa-solid fa-truck-fast text-amber-600"></i> Semua Kiriman Dalam Perjalanan'
                : '<i class="fa-solid fa-inbox text-emerald-600"></i> Menunggu Diterima di Gudang Anda';
            document.getElementById('transfer-incoming-count').textContent = incoming.length ? `${incoming.length} kiriman` : '';
            incomingEl.innerHTML = incoming.length ? incoming.map(renderTransferRow).join('') : empty('Tidak ada kiriman yang menunggu diterima.');

            document.getElementById('transfer-outgoing-card').classList.toggle('hidden', isSuperAdmin());
            document.getElementById('transfer-outgoing-list').innerHTML = outgoing.length ? outgoing.map(renderTransferRow).join('') : empty('Tidak ada kiriman keluar yang sedang dalam perjalanan.');

            document.getElementById('transfer-other-list').innerHTML = others.length ? others.map(renderTransferRow).join('') : empty('Belum ada riwayat pengiriman.');

            // Lencana menu
            const badge = document.getElementById('nav-transfers-badge');
            badge.textContent = incoming.length;
            badge.classList.toggle('hidden', incoming.length === 0);
            badge.classList.toggle('flex', incoming.length > 0);

            // Banner dashboard
            const banner = document.getElementById('dash-transfer-banner');
            const transitQty = inTransit.reduce((sum, t) => sum + t.qty, 0);
            if (incoming.length > 0) {
                banner.className = 'p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                banner.innerHTML = `<div class="text-sm text-amber-900"><i class="fa-solid fa-truck-fast mr-1.5"></i><strong>${incoming.length} kiriman</strong> menunggu diterima${isSuperAdmin() ? '' : ' di gudang Anda'}.</div>
                    <button onclick="switchTab('transfers')" class="px-4 py-2 text-xs font-semibold rounded-lg bg-amber-600 hover:bg-amber-700 text-white">Lihat &amp; Terima</button>`;
            } else if (inTransit.length > 0) {
                banner.className = 'p-4 rounded-2xl bg-slate-100 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3';
                banner.innerHTML = `<div class="text-sm text-slate-700"><i class="fa-solid fa-truck-fast mr-1.5"></i>${inTransit.length} kiriman (${transitQty} unit) sedang dalam perjalanan antar gudang.</div>
                    <button onclick="switchTab('transfers')" class="px-4 py-2 text-xs font-semibold rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-200">Lihat Status</button>`;
            } else {
                banner.className = 'hidden';
                banner.innerHTML = '';
            }
        }

        async function receiveTransferAction(id) {
            if (!confirm('Konfirmasi barang sudah diterima secara fisik? Stok gudang tujuan akan bertambah.')) return;
            try {
                const data = await api('POST', `/api/transfers/${encodeURIComponent(id)}/receive`);
                applyState(data.state);
                refreshAllViews();
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
                await loadState();
                refreshAllViews();
            }
        }

        async function cancelTransferAction(id) {
            const t = (appState.transfers || []).find(x => x.id === id);
            const rejecting = t && !isSuperAdmin() && ME.warehouseId === t.destWh;
            const text = rejecting
                ? 'Tolak kiriman ini? Barang akan dikembalikan ke stok gudang pengirim.'
                : 'Batalkan pengiriman ini? Stok akan dikembalikan ke gudang asal.';
            if (!confirm(text)) return;
            try {
                const data = await api('POST', `/api/transfers/${encodeURIComponent(id)}/cancel`);
                applyState(data.state);
                refreshAllViews();
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
                await loadState();
                refreshAllViews();
            }
        }

        // ==================== INITIALIZATION ====================
        function refreshAllViews() {
            renderDashboard();
            renderMatrix();
            populateTransactionSelects();
            renderMasterTable();
            populateHistoryWarehouseFilter();
            renderHistoryTable();
            renderUsersTable();
            renderTransfers();
        }

        window.addEventListener('DOMContentLoaded', async () => {
            await loadState();
            refreshAllViews();
        });
    </script>
    @endverbatim
</body>
</html>