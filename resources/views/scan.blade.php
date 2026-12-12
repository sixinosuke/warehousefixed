<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan Pengeluaran — PartHub WMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <div id="toast-container" class="fixed top-3 inset-x-3 z-50 flex flex-col gap-2 pointer-events-none sm:left-auto sm:right-4 sm:w-96"></div>

    <header class="sticky top-0 z-20 bg-slate-900 text-white">
        <div class="max-w-2xl mx-auto px-4 h-14 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-qrcode text-sm"></i></div>
                <div class="min-w-0">
                    <div class="text-sm font-bold leading-tight truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-slate-400 leading-tight truncate">
                        <i class="fa-solid fa-warehouse"></i> {{ auth()->user()->warehouse->name ?? 'Belum ada gudang' }}
                    </div>
                </div>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-800 hover:bg-slate-700 transition-colors">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-2xl mx-auto p-4 space-y-4 pb-28">

        @if (! auth()->user()->warehouse_id)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-sm text-amber-800">
                Akun Anda belum ditetapkan ke gudang. Hubungi admin gudang sebelum mulai mencatat pengeluaran.
            </div>
        @endif

        <!-- Kamera -->
        <section class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-camera text-blue-600"></i> Scan QR Sparepart</h2>
                <span id="scanner-status" class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-500">Kamera mati</span>
            </div>
            <div id="qr-reader" class="w-full rounded-xl overflow-hidden bg-slate-900/5 min-h-[110px] flex items-center justify-center text-xs text-slate-400 text-center px-3">Tekan "Mulai Scan" untuk membuka kamera</div>
            <div class="flex gap-2 mt-3">
                <button id="btn-scan-start" type="button" onclick="startScanner()" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <i class="fa-solid fa-play"></i> Mulai Scan
                </button>
                <button id="btn-scan-stop" type="button" onclick="stopScanner()" class="hidden flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <i class="fa-solid fa-stop"></i> Hentikan
                </button>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Atau scanner barcode / ketik kode SKU</label>
                <div class="flex gap-2">
                    <input type="text" id="scan-manual-input" list="sku-list" autocomplete="off" placeholder="Kode SKU..." onkeydown="if(event.key==='Enter'){event.preventDefault();submitManualScan();}" class="flex-1 min-w-0 px-3.5 py-2.5 text-sm font-mono bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    <button type="button" onclick="submitManualScan()" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">Tambah</button>
                </div>
                <datalist id="sku-list"></datalist>
            </div>
        </section>

        <!-- Daftar -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-cart-flatbed text-amber-600"></i> Barang yang Dipakai</h2>
                <button type="button" onclick="clearScanCart()" class="text-xs font-semibold text-slate-500 hover:text-rose-600">Kosongkan</button>
            </div>
            <div id="scan-cart-list" class="divide-y divide-slate-100"></div>

            <div class="p-4 border-t border-slate-100 space-y-3 bg-slate-50/50">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. Work Order / Unit</label>
                    <input type="text" id="scan-ref" placeholder="Contoh: WO-EXC-04 (PC300-04)" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan</label>
                    <input type="text" id="scan-notes" placeholder="Opsional: keperluan perbaikan" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </section>

        <!-- Riwayat saya -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-sm flex items-center gap-2"><i class="fa-solid fa-clock-rotate-left text-slate-500"></i> Pengeluaran Terakhir Saya</h2>
            </div>
            <div id="recent-list" class="divide-y divide-slate-100 text-sm"></div>
        </section>
    </main>

    <!-- Bar kirim (selalu terlihat) -->
    <div class="fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]" style="padding-bottom: env(safe-area-inset-bottom, 0px)">
        <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <div class="text-xs text-slate-600 min-w-0" id="scan-cart-summary">Belum ada barang.</div>
            <button id="btn-scan-submit" type="button" onclick="submitScanOut()" class="shrink-0 inline-flex items-center justify-center gap-2 px-5 py-3 bg-amber-600 hover:bg-amber-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-xl transition-colors">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Catat Pengeluaran
            </button>
        </div>
    </div>

    @verbatim
    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

        let state = { user: null, warehouse: null, parts: [], recent: [] };
        let scanCart = [];                 // [{ partId, qty }]
        let qrScanner = null;
        let scannerRunning = false;
        let lastScan = { text: '', time: 0 };

        // ---------- util ----------
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function showToast(message, type = 'success') {
            const box = document.getElementById('toast-container');
            const el = document.createElement('div');
            const color = type === 'error' ? 'bg-rose-600' : 'bg-emerald-600';
            el.className = `pointer-events-auto ${color} text-white text-sm font-medium px-4 py-3 rounded-xl shadow-lg`;
            el.textContent = message;
            box.appendChild(el);
            setTimeout(() => el.remove(), type === 'error' ? 5000 : 3000);
        }

        function playBeep(ok = true) {
            try {
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (Ctx) {
                    const ctx = new Ctx();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.frequency.value = ok ? 880 : 220;
                    gain.gain.value = 0.08;
                    osc.connect(gain); gain.connect(ctx.destination);
                    osc.start();
                    setTimeout(() => { osc.stop(); ctx.close(); }, ok ? 120 : 300);
                }
                if (navigator.vibrate) navigator.vibrate(ok ? 60 : [80, 60, 80]);
            } catch (e) { /* bunyi tidak wajib */ }
        }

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
            try { data = await res.json(); } catch (e) { /* bukan JSON */ }

            if (!res.ok) {
                if (res.status === 401) { window.location.href = '/login'; throw new Error('Sesi berakhir. Silakan masuk kembali.'); }
                let msg = data.message || `Terjadi kesalahan (HTTP ${res.status}).`;
                if (data.errors) msg = Object.values(data.errors)[0][0];
                if (res.status === 419) msg = 'Sesi habis. Muat ulang halaman lalu coba lagi.';
                throw new Error(msg);
            }
            return data;
        }

        // ---------- data ----------
        function applyState(s) {
            state = s;
            document.getElementById('sku-list').innerHTML =
                state.parts.map(p => `<option value="${escapeHtml(p.sku)}">${escapeHtml(p.name)}</option>`).join('');
            renderScanCart();
            renderRecent();
        }

        async function loadState() {
            try { applyState(await api('GET', '/api/scan/state')); }
            catch (e) { showToast('Gagal memuat data: ' + e.message, 'error'); }
        }

        function getPart(id) { return state.parts.find(p => p.id === id); }

        function findPartByCode(raw) {
            const code = String(raw || '').trim().replace(/^PARTHUB:/i, '').toLowerCase();
            if (!code) return null;
            return state.parts.find(p => p.sku.toLowerCase() === code)
                || state.parts.find(p => p.id.toLowerCase() === code)
                || null;
        }

        // ---------- keranjang scan ----------
        function handleScanResult(raw, fromCamera = false) {
            const text = String(raw || '').trim();
            if (!text) return;

            // Cegah satu QR terbaca berkali-kali oleh kamera dalam waktu singkat
            const now = Date.now();
            if (fromCamera && text === lastScan.text && now - lastScan.time < 2000) return;
            lastScan = { text, time: now };

            if (!state.warehouse) {
                playBeep(false);
                showToast('Akun Anda belum ditetapkan ke gudang. Hubungi admin.', 'error');
                return;
            }
            const part = findPartByCode(text);
            if (!part) {
                playBeep(false);
                showToast(`Kode "${text}" tidak ditemukan di master sparepart.`, 'error');
                return;
            }
            addToCart(part.id, 1);
        }

        function addToCart(partId, addQty) {
            const part = getPart(partId);
            if (!part) return;
            const line = scanCart.find(l => l.partId === partId);
            const newQty = (line ? line.qty : 0) + addQty;

            if (part.stock <= 0) {
                playBeep(false);
                showToast(`Stok ${part.sku} di gudang Anda kosong.`, 'error');
                return;
            }
            if (newQty > part.stock) {
                playBeep(false);
                showToast(`Stok ${part.sku} di gudang Anda hanya ${part.stock} ${part.unit}.`, 'error');
                return;
            }
            if (line) line.qty = newQty; else scanCart.unshift({ partId, qty: newQty });
            playBeep(true);
            renderScanCart();
        }

        function setQty(partId, value) {
            const line = scanCart.find(l => l.partId === partId);
            if (!line) return;
            const qty = parseInt(value, 10);
            line.qty = isNaN(qty) || qty < 1 ? 1 : qty;
            renderScanCart();
        }
        function changeQty(partId, delta) {
            const line = scanCart.find(l => l.partId === partId);
            if (line) setQty(partId, line.qty + delta);
        }
        function removeLine(partId) { scanCart = scanCart.filter(l => l.partId !== partId); renderScanCart(); }
        function clearScanCart() { scanCart = []; renderScanCart(); }

        function submitManualScan() {
            const input = document.getElementById('scan-manual-input');
            handleScanResult(input.value);
            input.value = '';
            input.focus();
        }

        function renderScanCart() {
            const list = document.getElementById('scan-cart-list');
            const summary = document.getElementById('scan-cart-summary');
            const submitBtn = document.getElementById('btn-scan-submit');

            scanCart = scanCart.filter(l => getPart(l.partId));

            if (scanCart.length === 0) {
                list.innerHTML = `<div class="py-10 text-center text-slate-400 px-4">
                    <i class="fa-solid fa-qrcode text-3xl mb-2"></i>
                    <p class="text-sm font-medium text-slate-500">Belum ada barang di-scan.</p>
                    <p class="text-xs mt-1">Arahkan kamera ke QR code pada sparepart.</p></div>`;
                summary.textContent = 'Belum ada barang.';
                submitBtn.disabled = true;
                return;
            }

            let hasInvalid = false, totalQty = 0;
            list.innerHTML = scanCart.map(line => {
                const part = getPart(line.partId);
                const invalid = line.qty > part.stock;
                if (invalid) hasInvalid = true;
                totalQty += line.qty;
                return `
                    <div class="px-4 py-3 ${invalid ? 'bg-rose-50/60' : ''}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-xs font-mono font-bold text-blue-700">${escapeHtml(part.sku)}</span>
                                <p class="text-sm font-semibold text-slate-800">${escapeHtml(part.name)}</p>
                                <p class="text-xs ${invalid ? 'text-rose-600 font-semibold' : 'text-slate-500'}">Stok gudang Anda: ${part.stock} ${escapeHtml(part.unit)}${invalid ? ' (jumlah melebihi stok)' : ''}</p>
                            </div>
                            <button type="button" onclick="removeLine('${part.id}')" class="w-9 h-9 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 shrink-0" title="Hapus"><i class="fa-solid fa-trash-can"></i></button>
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <button type="button" onclick="changeQty('${part.id}', -1)" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-lg font-bold">−</button>
                            <input type="number" inputmode="numeric" min="1" value="${line.qty}" onchange="setQty('${part.id}', this.value)" class="w-20 text-center px-2 py-2 text-base font-bold bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="changeQty('${part.id}', 1)" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-lg font-bold">+</button>
                            <span class="text-xs text-slate-500">${escapeHtml(part.unit)}</span>
                        </div>
                    </div>`;
            }).join('');

            summary.innerHTML = `<strong>${scanCart.length}</strong> jenis, <strong>${totalQty}</strong> item` +
                (hasInvalid ? '<br><span class="text-rose-600 font-semibold">Ada jumlah melebihi stok</span>' : '');
            submitBtn.disabled = hasInvalid;
        }

        function renderRecent() {
            const box = document.getElementById('recent-list');
            if (!state.recent.length) {
                box.innerHTML = '<p class="py-6 text-center text-xs text-slate-400">Belum ada pengeluaran.</p>';
                return;
            }
            box.innerHTML = state.recent.map(r => `
                <div class="px-4 py-2.5 flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-800 truncate">${escapeHtml(r.name)}</p>
                        <p class="text-xs text-slate-500 truncate"><span class="font-mono">${escapeHtml(r.sku)}</span> · ${escapeHtml(r.ref)}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-bold text-amber-600">-${r.qty} ${escapeHtml(r.unit)}</span>
                        <span class="block text-[11px] text-slate-400">${escapeHtml(r.date)}</span>
                    </div>
                </div>`).join('');
        }

        async function submitScanOut() {
            if (scanCart.length === 0) { showToast('Belum ada barang yang di-scan.', 'error'); return; }
            const btn = document.getElementById('btn-scan-submit');
            btn.disabled = true;
            try {
                const data = await api('POST', '/api/scan/out', {
                    items: scanCart.map(l => ({ partId: l.partId, qty: l.qty })),
                    ref: document.getElementById('scan-ref').value.trim(),
                    notes: document.getElementById('scan-notes').value.trim()
                });
                scanCart = [];
                document.getElementById('scan-ref').value = '';
                document.getElementById('scan-notes').value = '';
                applyState(data.state);
                showToast(data.message, 'success');
            } catch (err) {
                showToast(err.message, 'error');
                await loadState();   // sinkronkan stok terbaru bila ada perubahan dari pihak lain
            }
        }

        // ---------- kamera ----------
        function updateScannerUi() {
            document.getElementById('btn-scan-start').classList.toggle('hidden', scannerRunning);
            document.getElementById('btn-scan-stop').classList.toggle('hidden', !scannerRunning);
            const st = document.getElementById('scanner-status');
            st.textContent = scannerRunning ? 'Kamera aktif' : 'Kamera mati';
            st.className = 'text-[11px] font-semibold px-2 py-0.5 rounded-md ' +
                (scannerRunning ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500');
        }

        async function startScanner() {
            if (scannerRunning) return;
            if (typeof Html5Qrcode === 'undefined') {
                showToast('Library scanner gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            try {
                document.getElementById('qr-reader').innerHTML = '';
                qrScanner = new Html5Qrcode('qr-reader');
                await qrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    (text) => handleScanResult(text, true),
                    () => { /* frame tanpa QR diabaikan */ }
                );
                scannerRunning = true;
            } catch (err) {
                scannerRunning = false;
                const msg = err && err.message ? err.message : String(err);
                showToast('Kamera tidak bisa dibuka: ' + msg + ' (pastikan izin kamera diberikan dan situs memakai HTTPS).', 'error');
            }
            updateScannerUi();
        }

        async function stopScanner() {
            if (qrScanner && scannerRunning) {
                try { await qrScanner.stop(); qrScanner.clear(); } catch (e) { /* abaikan */ }
            }
            scannerRunning = false;
            updateScannerUi();
        }

        window.addEventListener('DOMContentLoaded', async () => {
            renderScanCart();
            renderRecent();
            await loadState();
        });
    </script>
    @endverbatim
</body>
</html>
