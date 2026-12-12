<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PartHub WMS — Manajemen Sparepart Multi-Gudang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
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
                        <span class="font-bold text-white tracking-tight text-lg block leading-none">PartHub<span class="text-brand-500">WMS</span></span>
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-medium">Fleet & Heavy Parts</span>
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
                <button onclick="switchTab('master')" id="nav-master" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                    <span>Master Sparepart</span>
                </button>
                <button onclick="switchTab('history')" id="nav-history" class="nav-item w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                    <span>Laporan & Riwayat</span>
                </button>
            </nav>

            <!-- Footer / Reset Data -->
            <div class="p-4 border-t border-slate-800 space-y-2">
                <button onclick="openModal('modal-reset')" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-slate-400 hover:text-rose-400 hover:bg-slate-800/80 rounded-lg transition-colors">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset Data Simulasi</span>
                </button>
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
                                    <input type="text" id="matrix-search" oninput="renderMatrix()" placeholder="Cari SKU atau nama part..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                </div>
                                <select id="matrix-category" onchange="renderMatrix()" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                    <option value="ALL">Semua Kategori</option>
                                    <option value="Engine">Engine</option>
                                    <option value="Hydraulic">Hydraulic</option>
                                    <option value="Electrical">Electrical</option>
                                    <option value="Undercarriage">Undercarriage</option>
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
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Sparepart <span class="text-rose-500">*</span></label>
                                    <select id="tx-part-id" onchange="updateTxStockPreview()" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                        <!-- Populated by JS -->
                                    </select>
                                </div>

                                <!-- Warehouse Selection Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div id="tx-source-wrapper">
                                        <label id="tx-source-label" class="block text-xs font-semibold text-slate-700 mb-1.5">Gudang Tujuan Penerimaan <span class="text-rose-500">*</span></label>
                                        <select id="tx-source-wh" onchange="updateTxStockPreview()" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white">
                                            <!-- Populated by JS -->
                                        </select>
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
                                        <span><strong class="text-white">Mutasi Antar Gudang:</strong> Distribusi stok dari Gudang Utama ke Cabang 1–5 atau relokasi darurat antar cabang. Sistem memvalidasi ketersediaan stok asal secara otomatis.</span>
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
                                <option value="Undercarriage">Undercarriage</option>
                                <option value="Filter">Filter</option>
                                <option value="Oli & Pelumas">Oli & Pelumas</option>
                            </select>
                        </div>
                        <button onclick="openPartModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Sparepart Baru</span>
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        <th class="py-3.5 px-4">Kode SKU</th>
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Part / SKU <span class="text-rose-500">*</span></label>
                        <input type="text" id="part-sku" required placeholder="Contoh: CAT-1R-0750" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select id="part-category" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="Engine">Engine</option>
                            <option value="Hydraulic">Hydraulic</option>
                            <option value="Electrical">Electrical</option>
                            <option value="Undercarriage">Undercarriage</option>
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
                    <label class="block text-xs font-semibold text-blue-900 mb-1">Stok Awal di Gudang Utama (Opsional)</label>
                    <input type="number" id="part-init-stock" min="0" value="0" class="w-full px-3.5 py-2 text-sm bg-white border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <p class="text-[11px] text-blue-700 mt-1">Stok di Gudang Cabang 1–5 otomatis dimulai dari 0 dan dapat diisi melalui menu Mutasi Gudang.</p>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-part')" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-brand-600 hover:bg-brand-700 text-white rounded-xl shadow-xs">Simpan Sparepart</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: KONFIRMASI RESET DATA ==================== -->
    <div id="modal-reset" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 fade-in">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Reset Data ke Simulasi Awal?</h3>
            <p class="text-sm text-slate-600 mb-6">Semua perubahan stok, sparepart baru, dan riwayat transaksi Anda akan dihapus dan dikembalikan ke data awal simulasi alat berat.</p>
            <div class="flex justify-end gap-2">
                <button onclick="closeModal('modal-reset')" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                <button onclick="resetAllData()" class="px-4 py-2 text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white rounded-xl">Ya, Reset Data</button>
            </div>
        </div>
    </div>

    <script>
        // ==================== KONFIGURASI GUDANG (1 UTAMA + 5 CABANG) ====================
        const WAREHOUSES = [{
                id: 'WH-MAIN',
                name: 'Gudang Utama',
                shortName: 'Utama',
                type: 'CENTRAL',
                location: 'Hub Pusat Logistik'
            },
            {
                id: 'WH-BR1',
                name: 'Gudang Cabang 1',
                shortName: 'Cabang 1',
                type: 'BRANCH',
                location: 'Site Tambang Utara'
            },
            {
                id: 'WH-BR2',
                name: 'Gudang Cabang 2',
                shortName: 'Cabang 2',
                type: 'BRANCH',
                location: 'Site Tambang Selatan'
            },
            {
                id: 'WH-BR3',
                name: 'Gudang Cabang 3',
                shortName: 'Cabang 3',
                type: 'BRANCH',
                location: 'Workshop Pelabuhan'
            },
            {
                id: 'WH-BR4',
                name: 'Gudang Cabang 4',
                shortName: 'Cabang 4',
                type: 'BRANCH',
                location: 'Proyek Infrastruktur Timur'
            },
            {
                id: 'WH-BR5',
                name: 'Gudang Cabang 5',
                shortName: 'Cabang 5',
                type: 'BRANCH',
                location: 'Depot Armada Barat'
            }
        ];

        const STORAGE_KEY = 'parthub_wms_data_v1';

        // ==================== DATA AWAL REALISTIS (HEAVY EQUIPMENT & FLEET) ====================
        const DEFAULT_STATE = {
            parts: [{
                    id: 'P-101',
                    sku: 'CAT-1R-0750',
                    name: 'Fuel Filter Spin-On High Efficiency',
                    category: 'Filter',
                    unit: 'Pcs',
                    price: 485000,
                    minStock: 10,
                    stocks: {
                        'WH-MAIN': 65,
                        'WH-BR1': 14,
                        'WH-BR2': 8,
                        'WH-BR3': 18,
                        'WH-BR4': 12,
                        'WH-BR5': 6
                    }
                },
                {
                    id: 'P-102',
                    sku: 'KOM-600-211-1340',
                    name: 'Engine Oil Filter Cartridge PC200/300',
                    category: 'Filter',
                    unit: 'Pcs',
                    price: 390000,
                    minStock: 12,
                    stocks: {
                        'WH-MAIN': 80,
                        'WH-BR1': 20,
                        'WH-BR2': 15,
                        'WH-BR3': 9,
                        'WH-BR4': 16,
                        'WH-BR5': 14
                    }
                },
                {
                    id: 'P-103',
                    sku: 'HYD-708-2L-00300',
                    name: 'Main Hydraulic Pump Seal Kit',
                    category: 'Hydraulic',
                    unit: 'Set',
                    price: 3450000,
                    minStock: 3,
                    stocks: {
                        'WH-MAIN': 14,
                        'WH-BR1': 4,
                        'WH-BR2': 2,
                        'WH-BR3': 5,
                        'WH-BR4': 3,
                        'WH-BR5': 1
                    }
                },
                {
                    id: 'P-104',
                    sku: 'UND-20Y-30-00014',
                    name: 'Track Roller Assembly Heavy Duty',
                    category: 'Undercarriage',
                    unit: 'Unit',
                    price: 4200000,
                    minStock: 4,
                    stocks: {
                        'WH-MAIN': 24,
                        'WH-BR1': 6,
                        'WH-BR2': 4,
                        'WH-BR3': 8,
                        'WH-BR4': 2,
                        'WH-BR5': 5
                    }
                },
                {
                    id: 'P-105',
                    sku: 'LUB-SAE15W40-209L',
                    name: 'Oli Mesin Diesel SAE 15W-40 CI-4 (Drum)',
                    category: 'Oli & Pelumas',
                    unit: 'Drum',
                    price: 7850000,
                    minStock: 2,
                    stocks: {
                        'WH-MAIN': 18,
                        'WH-BR1': 5,
                        'WH-BR2': 3,
                        'WH-BR3': 4,
                        'WH-BR4': 2,
                        'WH-BR5': 3
                    }
                },
                {
                    id: 'P-106',
                    sku: 'ELC-600-815-7650',
                    name: 'Alternator Assembly 24V 90A',
                    category: 'Electrical',
                    unit: 'Unit',
                    price: 6750000,
                    minStock: 2,
                    stocks: {
                        'WH-MAIN': 9,
                        'WH-BR1': 3,
                        'WH-BR2': 2,
                        'WH-BR3': 1,
                        'WH-BR4': 2,
                        'WH-BR5': 2
                    }
                },
                {
                    id: 'P-107',
                    sku: 'ENG-6754-71-1210',
                    name: 'Common Rail Fuel Injector Assy',
                    category: 'Engine',
                    unit: 'Pcs',
                    price: 8900000,
                    minStock: 4,
                    stocks: {
                        'WH-MAIN': 18,
                        'WH-BR1': 6,
                        'WH-BR2': 4,
                        'WH-BR3': 6,
                        'WH-BR4': 3,
                        'WH-BR5': 4
                    }
                },
                {
                    id: 'P-108',
                    sku: 'HYD-HOSE-R12-1IN',
                    name: 'Hydraulic Hose High Pressure 1" x 2.5m',
                    category: 'Hydraulic',
                    unit: 'Pcs',
                    price: 920000,
                    minStock: 6,
                    stocks: {
                        'WH-MAIN': 40,
                        'WH-BR1': 10,
                        'WH-BR2': 7,
                        'WH-BR3': 12,
                        'WH-BR4': 8,
                        'WH-BR5': 5
                    }
                },
                {
                    id: 'P-109',
                    sku: 'UND-195-78-21331',
                    name: 'Bucket Tooth Point Rock Chisel (Kuku Bucket)',
                    category: 'Undercarriage',
                    unit: 'Pcs',
                    price: 680000,
                    minStock: 10,
                    stocks: {
                        'WH-MAIN': 75,
                        'WH-BR1': 18,
                        'WH-BR2': 12,
                        'WH-BR3': 20,
                        'WH-BR4': 9,
                        'WH-BR5': 15
                    }
                },
                {
                    id: 'P-110',
                    sku: 'ELC-7861-93-1651',
                    name: 'Hydraulic Oil Pressure Sensor',
                    category: 'Electrical',
                    unit: 'Pcs',
                    price: 1450000,
                    minStock: 3,
                    stocks: {
                        'WH-MAIN': 15,
                        'WH-BR1': 4,
                        'WH-BR2': 3,
                        'WH-BR3': 5,
                        'WH-BR4': 2,
                        'WH-BR5': 3
                    }
                }
            ],
            transactions: [{
                    id: 'TX-20261207-01',
                    date: '2026-12-07 08:30',
                    type: 'IN',
                    partId: 'P-101',
                    sourceWh: 'WH-MAIN',
                    destWh: null,
                    qty: 30,
                    ref: 'PO-2026-1142 (PT Trakindo Utama)',
                    notes: 'Restock bulanan filter bahan bakar'
                },
                {
                    id: 'TX-20261207-02',
                    date: '2026-12-07 09:15',
                    type: 'TRANSFER',
                    partId: 'P-104',
                    sourceWh: 'WH-MAIN',
                    destWh: 'WH-BR1',
                    qty: 4,
                    ref: 'DO-MUT-089',
                    notes: 'Pengiriman rutin armada truk logistik ke Site Utara'
                },
                {
                    id: 'TX-20261207-03',
                    date: '2026-12-07 10:05',
                    type: 'OUT',
                    partId: 'P-103',
                    sourceWh: 'WH-BR2',
                    destWh: null,
                    qty: 1,
                    ref: 'WO-EXC-04 (Unit Excavator PC300-04)',
                    notes: 'Perbaikan kebocoran main pump HM 12.450'
                },
                {
                    id: 'TX-20261207-04',
                    date: '2026-12-07 10:45',
                    type: 'OUT',
                    partId: 'P-101',
                    sourceWh: 'WH-BR5',
                    destWh: null,
                    qty: 4,
                    ref: 'WO-DT-19 (Dump Truck HD785-19)',
                    notes: 'Periodic Service PS-500'
                },
                {
                    id: 'TX-20261207-05',
                    date: '2026-12-07 11:20',
                    type: 'TRANSFER',
                    partId: 'P-106',
                    sourceWh: 'WH-MAIN',
                    destWh: 'WH-BR3',
                    qty: 1,
                    ref: 'DO-MUT-090',
                    notes: 'Permintaan darurat workshop pelabuhan'
                }
            ]
        };

        let appState = loadState();

        // ==================== STORAGE MANAGEMENT ====================
        function loadState() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (!raw) {
                    saveState(DEFAULT_STATE);
                    return JSON.parse(JSON.stringify(DEFAULT_STATE));
                }
                return JSON.parse(raw);
            } catch (e) {
                console.error('Gagal memuat localStorage:', e);
                return JSON.parse(JSON.stringify(DEFAULT_STATE));
            }
        }

        function saveState(stateToSave = appState) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(stateToSave));
            } catch (e) {
                showToast('Gagal menyimpan data ke browser.', 'error');
            }
        }

        function resetAllData() {
            appState = JSON.parse(JSON.stringify(DEFAULT_STATE));
            saveState();
            closeModal('modal-reset');
            refreshAllViews();
            showToast('Data berhasil dikembalikan ke simulasi awal.', 'success');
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
                history: ['Laporan & Riwayat Mutasi', 'Audit log lengkap seluruh pergerakan barang dengan ekspor CSV']
            };
            document.getElementById('page-title').textContent = titles[tabName][0];
            document.getElementById('page-subtitle').textContent = titles[tabName][1];

            // Close mobile sidebar if open
            const sidebar = document.getElementById('sidebar');
            if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                toggleSidebar();
            }

            refreshAllViews();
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
        }

        function quickTransaction(type, partId = null, sourceWh = null, destWh = null) {
            switchTab('transactions');
            setTxType(type);
            if (partId) {
                document.getElementById('tx-part-id').value = partId;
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
                whStats[wh.id] = {
                    qty: 0,
                    value: 0,
                    lowCount: 0
                };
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
                            <button onclick="quickTransaction('${isMain ? 'IN' : 'TRANSFER'}', '${item.part.id}', '${isMain ? 'WH-MAIN' : 'WH-MAIN'}', '${item.wh.id}')" class="shrink-0 px-3 py-1.5 text-xs font-semibold rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100 transition-colors">
                                ${isMain ? '+ Restock' : 'Kirim Stok'}
                            </button>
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
        function populateTransactionSelects() {
            const partSelect = document.getElementById('tx-part-id');
            const currentPartVal = partSelect.value;

            partSelect.innerHTML = appState.parts.map(p =>
                `<option value="${p.id}">[${p.sku}] ${p.name} (${p.unit})</option>`
            ).join('');

            if (currentPartVal && appState.parts.some(p => p.id === currentPartVal)) {
                partSelect.value = currentPartVal;
            }

            const whOptions = WAREHOUSES.map(wh => `<option value="${wh.id}">${wh.name} — ${wh.location}</option>`).join('');
            const sourceSelect = document.getElementById('tx-source-wh');
            const destSelect = document.getElementById('tx-dest-wh');

            const prevSource = sourceSelect.value;
            const prevDest = destSelect.value;

            sourceSelect.innerHTML = whOptions;
            destSelect.innerHTML = whOptions;

            if (prevSource) sourceSelect.value = prevSource;
            if (prevDest) {
                destSelect.value = prevDest;
            } else {
                destSelect.value = 'WH-BR1';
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
                submitBtn.innerHTML = '<i class="fa-solid fa-right-left"></i><span>Proses Mutasi Antar Gudang</span>';
            }

            updateTxStockPreview();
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

        function handleTransactionSubmit(e) {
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

            if (isNaN(qty) || qty <= 0) {
                showToast('Jumlah transaksi harus lebih dari 0.', 'error');
                return;
            }

            const currentSourceStock = Number(part.stocks[sourceWh]) || 0;

            if (type === 'OUT') {
                if (qty > currentSourceStock) {
                    showToast(`Stok tidak mencukupi! Sisa di ${getWarehouseName(sourceWh)} hanya ${currentSourceStock} ${part.unit}.`, 'error');
                    return;
                }
                part.stocks[sourceWh] = currentSourceStock - qty;
            } else if (type === 'TRANSFER') {
                if (sourceWh === destWh) {
                    showToast('Gudang asal dan gudang tujuan mutasi tidak boleh sama.', 'error');
                    return;
                }
                if (qty > currentSourceStock) {
                    showToast(`Stok asal tidak mencukupi! Sisa di ${getWarehouseName(sourceWh)} hanya ${currentSourceStock} ${part.unit}.`, 'error');
                    return;
                }
                part.stocks[sourceWh] = currentSourceStock - qty;
                part.stocks[destWh] = (Number(part.stocks[destWh]) || 0) + qty;
            } else if (type === 'IN') {
                part.stocks[sourceWh] = currentSourceStock + qty;
            }

            // Record Transaction Log
            const newTx = {
                id: 'TX-' + Date.now().toString().slice(-6),
                date: getCurrentTimestamp(),
                type,
                partId,
                sourceWh,
                destWh: type === 'TRANSFER' ? destWh : null,
                qty,
                ref: ref || '-',
                notes: notes || '-'
            };

            appState.transactions.unshift(newTx);
            saveState();

            // Reset inputs
            document.getElementById('tx-qty').value = '';
            document.getElementById('tx-ref').value = '';
            document.getElementById('tx-notes').value = '';

            refreshAllViews();
            showToast(`Transaksi ${type === 'IN' ? 'Barang Masuk' : type === 'OUT' ? 'Barang Keluar' : 'Mutasi Gudang'} berhasil disimpan.`, 'success');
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
                            <button onclick="openPartModal('${part.id}')" class="p-2 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors" title="Edit Sparepart">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function openPartModal(partId = null) {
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

        function handlePartSubmit(e) {
            e.preventDefault();
            const editId = document.getElementById('part-edit-id').value;
            const sku = document.getElementById('part-sku').value.trim().toUpperCase();
            const category = document.getElementById('part-category').value;
            const name = document.getElementById('part-name').value.trim();
            const unit = document.getElementById('part-unit').value;
            const price = Number(document.getElementById('part-price').value) || 0;
            const minStock = parseInt(document.getElementById('part-min-stock').value, 10) || 1;

            // Check duplicate SKU
            const duplicate = appState.parts.find(p => p.sku === sku && p.id !== editId);
            if (duplicate) {
                showToast(`Kode SKU "${sku}" sudah digunakan oleh sparepart lain.`, 'error');
                return;
            }

            if (editId) {
                const part = getPartById(editId);
                if (part) {
                    part.sku = sku;
                    part.category = category;
                    part.name = name;
                    part.unit = unit;
                    part.price = price;
                    part.minStock = minStock;
                }
                showToast('Data sparepart berhasil diperbarui.', 'success');
            } else {
                const initStock = parseInt(document.getElementById('part-init-stock').value, 10) || 0;
                const newPartId = 'P-' + Date.now().toString().slice(-5);
                const stocks = {};
                WAREHOUSES.forEach(wh => {
                    stocks[wh.id] = wh.id === 'WH-MAIN' ? initStock : 0;
                });

                appState.parts.unshift({
                    id: newPartId,
                    sku,
                    name,
                    category,
                    unit,
                    price,
                    minStock,
                    stocks
                });

                if (initStock > 0) {
                    appState.transactions.unshift({
                        id: 'TX-' + Date.now().toString().slice(-6),
                        date: getCurrentTimestamp(),
                        type: 'IN',
                        partId: newPartId,
                        sourceWh: 'WH-MAIN',
                        destWh: null,
                        qty: initStock,
                        ref: 'SALDO-AWAL-MASTER',
                        notes: 'Input saldo awal saat pendaftaran master sparepart'
                    });
                }

                showToast('Sparepart baru berhasil ditambahkan ke katalog.', 'success');
            }

            saveState();
            closeModal('modal-part');
            refreshAllViews();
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
                            <div class="text-xs text-slate-500">${tx.notes}</div>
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

            const headers = ['ID Transaksi', 'Waktu', 'Jenis', 'Kode SKU', 'Nama Sparepart', 'Gudang Asal/Tujuan', 'Gudang Tujuan Mutasi', 'Jumlah', 'Satuan', 'Referensi', 'Catatan'];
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
                    `"${tx.notes.replace(/"/g, '""')}"`
                ];
                csvLines.push(line.join(','));
            });

            const csvContent = '\uFEFF' + csvLines.join('\n');
            const blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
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

        // ==================== INITIALIZATION ====================
        function refreshAllViews() {
            renderDashboard();
            renderMatrix();
            populateTransactionSelects();
            renderMasterTable();
            populateHistoryWarehouseFilter();
            renderHistoryTable();
        }

        window.addEventListener('DOMContentLoaded', () => {
            refreshAllViews();
        });
    </script>
</body>

</html>