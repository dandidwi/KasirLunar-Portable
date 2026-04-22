<?php
// 🔥 SETUP DATABASE SIMPLE
if (file_exists('config.php')) {
    include 'config.php';
} elseif (file_exists('kasir/config.php')) {
    include 'kasir/config.php'; 
}

// 🔥 AMBIL DATA BARANG DARI DB (Pakai PDO SQLite)
$barang_db = [];
if (isset($conn) && $conn) {
    try {
        $stmt = $conn->query("SELECT nama, harga, satuan FROM produk ORDER BY nama ASC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $barang_db[] = [
                'nama' => $row['nama'],
                'harga' => (int)$row['harga'],
                'satuan' => $row['satuan'] ?: 'pcs'
            ];
        }
    } catch (PDOException $e) {
        // Abaikan jika tabel belum ada saat pertama kali run
    }
}
?>

<!DOCTYPE html>
<html lang="id"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir Lunar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class', 
            theme: { 
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        primary: { 50: '#eef2ff', 100: '#e0e7ff', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca', 900: '#312e81' },
                        slate: { 850: '#1e293b', 900: '#0f172a' }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(255, 255, 255, 0.5);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f1f5f9;
            background-image: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-size: 100% 600px; background-repeat: no-repeat; color: #1e293b; min-height: 100vh;
        }
        .glass-panel { background: var(--glass-bg); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid var(--glass-border); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); }
        .form-input-premium { width: 100%; padding: 0.625rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #f8fafc; color: #0f172a; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease; }
        .form-input-premium:focus { background-color: #fff; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15); outline: none; }
        .btn-action { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 600; font-size: 0.875rem; transition: all 0.2s ease; cursor: pointer; border: none; }
        .btn-action:active { transform: scale(0.98); }
        .btn-primary { background: #4f46e5; color: white; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3); }
        .btn-primary:hover { background: #4338ca; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4); }
        .btn-secondary { background: #fff; color: #475569; border: 1px solid #e2e8f0; }
        .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-danger-soft { background: #fff1f2; color: #e11d48; }
        .btn-danger-soft:hover { background: #ffe4e6; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.25rem; border-radius: 0.75rem; font-weight: 600; color: #cbd5e1; transition: all 0.2s; text-decoration: none; }
        .nav-item:hover { color: #fff; background: rgba(255,255,255,0.1); }
        .nav-item.active { background: #fff; color: #4f46e5; box-shadow: var(--shadow-md); }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        .autocomplete-box { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 0.75rem; margin-top: 0.5rem; max-height: 240px; overflow-y: auto; z-index: 50; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1); }
        .suggestion-item { padding: 0.75rem 1rem; cursor: pointer; border-bottom: 1px solid #f1f5f9; transition: bg 0.1s; }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover, .suggestion-item.active { background-color: #f1f5f9; }
        .font-struk { font-family: 'JetBrains Mono', monospace; font-size: 12px; }
        @media print { .no-print { display: none !important; } body { background: white; -webkit-print-color-adjust: exact; } .glass-panel { box-shadow: none; border: none; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-up { animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .msg-type-btn.active { background-color: #ffffff; color: #4f46e5; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); }
        .msg-type-btn.inactive { color: #64748b; }
        .msg-type-btn.inactive:hover { color: #4f46e5; }
    </style>
</head>
<body class="antialiased pb-12">

    <!-- Top Navigation -->
    <nav class="container mx-auto max-w-7xl px-4 py-6 mb-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="text-white">
                <h1 class="text-3xl font-extrabold tracking-tight">Kasir<span class="text-indigo-400">Lunar</span></h1>
                <p class="text-indigo-200 text-sm font-medium opacity-90">Point of Sale & Management System</p>
            </div>
            
            <div class="flex flex-wrap gap-2 overflow-x-auto pb-2 md:pb-0">
                <a href="index.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="kasir.php" class="nav-item active"><i class="fas fa-cash-register"></i> Kasir</a>
                <a href="barang.php" class="nav-item"><i class="fas fa-boxes"></i> Inventori</a>
                <a href="alamat.php" class="nav-item"><i class="fas fa-map-marked-alt"></i> Alamat</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto max-w-7xl px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- LEFT COLUMN: INPUT -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Add Item Card -->
                <div class="glass-panel p-6 animate-slide-up">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-indigo-50">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">
                            <i class="fas fa-cart-plus text-lg"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Tambah Item</h2>
                        
                        <!-- DB Status Indicator -->
                        <div class="ml-auto">
                            <?php if(!empty($barang_db)): ?>
                                <span class="flex h-3 w-3 relative" title="Database Connected">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                                </span>
                            <?php else: ?>
                                <span class="h-3 w-3 rounded-full bg-rose-500" title="Offline Mode"></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="relative z-20">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Nama Barang</label>
                            <input type="text" id="namaBarang" class="form-input-premium" placeholder="Cari barang..." autocomplete="off">
                            <div id="autocompleteSuggestions" class="autocomplete-box hidden custom-scroll"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Jumlah</label>
                                <input type="number" id="jumlahBarang" class="form-input-premium text-center" value="1">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Satuan</label>
                                <select id="satuanBarang" class="form-input-premium bg-white custom-scroll" size="1" onfocus="this.size=4" onblur="this.size=1" onchange="this.size=1; this.blur()">
                                    <option value="pcs">pcs</option><option value="yard">yard</option>
                                    <option value="kg">kg</option><option value="roll">roll</option>
                                    <option value="meter">meter</option><option value="box">box</option>
                                    <option value="lusin">lusin</option><option value="gram">gram</option>
                                    <option value="liter">liter</option><option value="ml">ml</option>
                                    <option value="zak">zak</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Harga Jual</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                <input type="text" id="hargaBarang" class="form-input-premium pl-10 auto-dot" placeholder="0">
                            </div>
                        </div>

                        <button onclick="addBarang()" class="btn-action btn-primary w-full mt-2">
                            <i class="fas fa-plus"></i> Masukkan Keranjang
                        </button>
                    </div>
                </div>

                <!-- Transaction Settings Card -->
                <div class="glass-panel p-6 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-indigo-50">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shadow-sm">
                            <i class="fas fa-sliders-h text-lg"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Opsi Tambahan</h2>
                    </div>

                    <div class="space-y-4">
                         <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Ekspedisi</label>
                                <input type="text" id="namaExpedisi" class="form-input-premium" placeholder="-">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Ongkir</label>
                                <input type="text" id="hargaOngkir" class="form-input-premium auto-dot" placeholder="0">
                            </div>
                        </div>

                        <div class="flex items-center p-3.5 bg-slate-50 rounded-lg border border-slate-200 hover:border-indigo-300 transition-colors cursor-pointer" onclick="document.getElementById('codCheckbox').click()">
                            <input type="checkbox" id="codCheckbox" class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-3 text-sm font-semibold text-slate-700">Aktifkan COD (Bayar Ditempat)</span>
                        </div>

                         <div class="grid grid-cols-2 gap-4 pt-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">DP (%)</label>
                                <input type="text" id="downPayment" class="form-input-premium auto-dot" placeholder="0">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Potongan (Rp)</label>
                                <input type="text" id="customReduction" class="form-input-premium auto-dot" placeholder="0">
                            </div>
                        </div>
                        
                        <div>
                             <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Catatan Potongan</label>
                             <input type="text" id="customReductionReason" class="form-input-premium" placeholder="Contoh: Diskon Member">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CART & ACTIONS -->
            <div class="lg:col-span-8 flex flex-col h-full gap-6">
                <!-- Main Cart Card -->
                <div class="glass-panel flex flex-col overflow-hidden animate-slide-up h-full" style="animation-delay: 0.2s;">
                    <div class="p-6 border-b border-indigo-50 bg-white/50 flex flex-wrap justify-between items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">Keranjang Belanja</h2>
                                <p class="text-xs text-slate-500 font-medium" id="cartItemCount">0 Item ditambahkan</p>
                            </div>
                        </div>
                        <button onclick="clearForm()" class="btn-action btn-danger-soft text-xs py-2 px-4 shadow-none">
                            <i class="fas fa-trash-alt"></i> Reset
                        </button>
                    </div>

                    <div class="flex-grow overflow-x-auto bg-white min-h-[300px]">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100 sticky top-0">
                                <tr>
                                    <th class="px-6 py-4 font-bold">Produk</th>
                                    <th class="px-6 py-4 text-center font-bold">Qty</th>
                                    <th class="px-6 py-4 text-right font-bold hidden sm:table-cell">Harga</th>
                                    <th class="px-6 py-4 text-right font-bold">Total</th>
                                    <th class="px-6 py-4 text-center font-bold w-20">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="listBarang" class="divide-y divide-slate-100">
                                <tr id="emptyCartRow">
                                    <td colspan="5" class="px-6 py-24 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-300">
                                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                <i class="fas fa-basket-shopping text-4xl text-slate-200"></i>
                                            </div>
                                            <p class="font-bold text-lg text-slate-400">Keranjang Masih Kosong</p>
                                            <p class="text-sm text-slate-400 mt-1">Belum ada barang yang ditambahkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 bg-slate-50 border-t border-slate-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2.5 text-sm">
                                <div class="flex justify-between items-center text-slate-600">
                                    <span>Subtotal Barang</span>
                                    <span class="font-bold text-slate-800" id="totalHarga">Rp 0</span>
                                </div>
                                <div class="flex justify-between items-center text-rose-500 hidden" id="rowDP">
                                    <span>Dikurangi DP</span>
                                    <span class="font-bold">- <span id="valDP">Rp 0</span></span>
                                </div>
                                <div class="flex justify-between items-center text-emerald-600 hidden" id="rowDiskon">
                                    <span id="labelDiskon">Potongan</span>
                                    <span class="font-bold">- <span id="valDiskon">Rp 0</span></span>
                                </div>
                                <div class="flex justify-between items-center text-indigo-600 hidden" id="rowOngkir">
                                    <span>Biaya Ongkir</span>
                                    <span class="font-bold">+ <span id="valOngkir">Rp 0</span></span>
                                </div>
                            </div>
                            <div class="bg-indigo-600 rounded-2xl p-5 text-white shadow-xl shadow-indigo-200 flex flex-col justify-center items-end relative overflow-hidden group">
                                <div class="absolute -left-6 -top-6 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform"></div>
                                <span class="text-indigo-100 text-xs font-bold uppercase tracking-wider mb-1 relative z-10">Total Pembayaran</span>
                                <span class="text-3xl lg:text-4xl font-black relative z-10" id="totalBayar">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-end gap-3 mb-3 px-1">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Format Pesan:</span>
                        <div class="flex bg-slate-200 rounded-lg p-1">
                            <button onclick="setMsgType('payment')" id="btnTypePayment" class="msg-type-btn active px-3 py-1.5 rounded-md text-xs font-bold transition-all">Pembayaran</button>
                            <button onclick="setMsgType('po')" id="btnTypePO" class="msg-type-btn inactive px-3 py-1.5 rounded-md text-xs font-bold transition-all">PO</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 no-print">
                        <button onclick="showPrintPreview()" class="btn-action bg-slate-800 text-white hover:bg-slate-900 shadow-lg shadow-slate-200/50 py-4 text-base"><i class="fas fa-receipt mr-2"></i> Preview & Cetak Nota</button>
                        <button onclick="convertToText()" class="btn-action bg-emerald-600 text-white hover:bg-emerald-700 shadow-lg shadow-emerald-200/50 py-4 text-base"><i class="fab fa-whatsapp mr-2"></i> Copy Pesan WhatsApp</button>
                    </div>
                </div>
                
                <div id="previewTextContainer" class="glass-panel overflow-hidden hidden transition-all duration-300 mt-6">
                    <div class="p-4 bg-emerald-50 border-b border-emerald-100 flex justify-between items-center">
                        <span class="font-bold text-emerald-800 flex items-center gap-2"><i class="fab fa-whatsapp"></i> Preview Pesan</span>
                        <button onclick="copyText()" class="btn-action py-1.5 px-3 bg-emerald-600 text-white text-xs hover:bg-emerald-700">Salin Teks</button>
                    </div>
                    <textarea id="previewText" rows="12" class="w-full bg-white p-4 text-sm font-mono border-0 focus:ring-0 resize-y text-slate-700 leading-relaxed" readonly></textarea>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Print Preview -->
    <div class="modal fade" id="modalPrintNota" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-panel border-0 overflow-hidden">
                <div class="modal-header border-b border-slate-100 p-5 bg-white">
                    <h5 class="modal-title font-bold text-lg text-slate-800">Preview Nota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-slate-50 p-6 flex justify-center">
                    <div id="printArea" class="bg-white p-8 w-full max-w-[380px] shadow-2xl text-slate-900 font-struk relative">
                        <div class="absolute top-0 left-0 w-full h-2 bg-[linear-gradient(45deg,transparent_75%,#fff_75%),linear-gradient(-45deg,transparent_75%,#fff_75%)] bg-[length:10px_10px] -mt-2"></div>
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold tracking-tight mb-1">LUNAR INDONESIA</h2>
                            <p class="text-[10px] text-slate-500 uppercase tracking-wide">Jl. Contoh Alamat No. 123, Surabaya<br>0812-3456-7890</p>
                            <div class="mt-4 pb-2 border-b-2 border-dashed border-slate-200 flex justify-between text-[10px] text-slate-400">
                                <span id="strukDate">01/01/2026</span><span>CASHIER #01</span>
                            </div>
                        </div>
                        <div id="strukItems" class="space-y-2 mb-4 text-[11px]"></div>
                        <div class="pt-2 border-t-2 border-dashed border-slate-200 text-[11px] space-y-1">
                            <div class="flex justify-between font-bold text-slate-600"><span>Total Barang</span><span id="strukTotalBarang">0</span></div>
                            <div id="strukExtra" class="space-y-1"></div>
                        </div>
                        <div class="mt-4 pt-2 border-t-2 border-slate-800 flex justify-between items-center">
                            <span class="font-bold text-sm">TOTAL</span><span id="strukGrandTotal" class="text-lg font-black">Rp 0</span>
                        </div>
                        <div class="text-center mt-8 pt-4 border-t border-slate-100">
                            <p class="text-[10px] text-slate-400 font-medium">Terima kasih telah berbelanja!</p>
                            <p class="text-[9px] text-slate-300 mt-1">Barang yang dibeli tidak dapat dikembalikan</p>
                        </div>
                         <div class="absolute bottom-0 left-0 w-full h-2 bg-[linear-gradient(135deg,transparent_75%,#fff_75%),linear-gradient(-135deg,transparent_75%,#fff_75%)] bg-[length:10px_10px] -mb-2"></div>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-100 p-4 bg-white">
                    <button type="button" class="btn-action bg-slate-100 text-slate-600 hover:bg-slate-200" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn-action btn-primary flex-1" onclick="window.print()"><i class="fas fa-print"></i> Cetak Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-[60] hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity">
        <div class="glass-panel w-full max-w-sm p-6 bg-white animate-slide-up">
            <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Edit Item</h3>
            <input type="hidden" id="editRowIndex">
            <div class="space-y-4">
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Barang</label><input type="text" id="editNamaBarang" class="form-input-premium bg-white"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jumlah</label><input type="number" id="editJumlahBarang" class="form-input-premium"></div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Satuan</label>
                        <select id="editSatuanBarang" class="form-input-premium custom-scroll" size="1" onfocus="this.size=4" onblur="this.size=1" onchange="this.size=1; this.blur()">
                           <option value="pcs">pcs</option><option value="yard">yard</option><option value="kg">kg</option><option value="roll">roll</option><option value="meter">meter</option><option value="box">box</option><option value="lusin">lusin</option><option value="gram">gram</option><option value="liter">liter</option><option value="ml">ml</option><option value="zak">zak</option>
                        </select>
                    </div>
                </div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Harga Satuan</label><input type="text" id="editHargaBarang" class="form-input-premium auto-dot"></div>
            </div>
            <div class="mt-6 flex gap-3">
                <button onclick="closeEditModal()" class="btn-action btn-secondary flex-1">Batal</button>
                <button onclick="saveEdit()" class="btn-action btn-primary flex-1">Simpan</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const dbBarang = <?= json_encode($barang_db) ?>;
        const rp = (num) => 'Rp ' + parseFloat(num).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
        const formatInputDot = (val) => { let num = val.replace(/[^\d]/g, ''); if (num === '') return ''; return parseInt(num).toLocaleString('id-ID'); };
        const cleanVal = (val) => { if (typeof val !== 'string') val = String(val); return parseFloat(val.replace(/[^\d]/g, '')) || 0; };
        const getEl = (id) => document.getElementById(id);

        document.querySelectorAll('.auto-dot').forEach(inp => {
            inp.addEventListener('input', function() {
                let cursorPosition = this.selectionStart;
                let oldLength = this.value.length;
                this.value = formatInputDot(this.value);
                let newLength = this.value.length;
                cursorPosition = cursorPosition + (newLength - oldLength);
                this.setSelectionRange(cursorPosition, cursorPosition);
            });
        });

        const inputNama = getEl('namaBarang');
        const suggestBox = getEl('autocompleteSuggestions');
        let currentFocus = -1;

        inputNama.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            suggestBox.innerHTML = '';
            currentFocus = -1;
            if (!val || dbBarang.length === 0) { suggestBox.classList.add('hidden'); return; }
            const tokens = val.split(" ").filter(t => t.trim() !== "");
            const filtered = dbBarang.filter(i => {
                const n = i.nama.toLowerCase();
                return tokens.every(t => n.includes(t));
            }).slice(0, 8);
            if (filtered.length > 0) {
                suggestBox.classList.remove('hidden');
                filtered.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'suggestion-item';
                    div.innerHTML = `<div class="font-medium text-slate-800">${item.nama}</div><div class="text-xs text-indigo-500 font-mono mt-0.5">${rp(item.harga)} / ${item.satuan}</div>`;
                    div.onclick = () => selectItem(item);
                    suggestBox.appendChild(div);
                });
            } else { suggestBox.classList.add('hidden'); }
        });

        inputNama.addEventListener('keydown', function(e) {
            let items = suggestBox.getElementsByClassName('suggestion-item');
            if (e.key === 'ArrowDown') { currentFocus++; addActive(items); }
            else if (e.key === 'ArrowUp') { currentFocus--; addActive(items); }
            else if (e.key === 'Enter') {
                e.preventDefault();
                if (suggestBox.classList.contains('hidden')) { getEl('jumlahBarang').focus(); }
                else if (currentFocus > -1 && items) { items[currentFocus].click(); }
            }
        });

        function addActive(x) { if (!x) return false; removeActive(x); if (currentFocus >= x.length) currentFocus = 0; if (currentFocus < 0) currentFocus = (x.length - 1); x[currentFocus].classList.add('active'); x[currentFocus].scrollIntoView({block:"nearest"}); }
        function removeActive(x) { for (let i=0; i<x.length; i++) x[i].classList.remove('active'); }

        function selectItem(item) {
            inputNama.value = item.nama;
            getEl('hargaBarang').value = formatInputDot(String(item.harga));
            const sel = getEl('satuanBarang');
            const dbSatuan = item.satuan.toLowerCase();
            let opt = Array.from(sel.options).find(o => o.value === dbSatuan);
            if (!opt) { opt = document.createElement('option'); opt.value = dbSatuan; opt.text = dbSatuan; sel.add(opt); }
            sel.value = dbSatuan;
            suggestBox.classList.add('hidden');
            getEl('jumlahBarang').focus();
            getEl('jumlahBarang').select();
        }

        function addBarang() {
            const nama = getEl('namaBarang').value.trim();
            const qty = parseFloat(getEl('jumlahBarang').value);
            const harga = cleanVal(getEl('hargaBarang').value);
            const satuan = getEl('satuanBarang').value;

            if (!nama) return alert('Nama barang tidak boleh kosong');
            if (!qty || qty <= 0) return alert('Jumlah harus lebih dari 0');
            const emptyRow = getEl('emptyCartRow');
            if (emptyRow) emptyRow.remove();

            const subtotal = qty * harga;
            const tbody = getEl('listBarang');
            const row = tbody.insertRow();
            row.className = "hover:bg-slate-50 transition-colors group";
            row.innerHTML = `
                <td class="px-6 py-4"><div class="font-bold text-slate-700 item-name">${nama}</div></td>
                <td class="px-6 py-4 text-center"><span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">${qty} ${satuan}</span></td>
                <td class="px-6 py-4 text-right text-slate-500 font-mono text-xs hidden sm:table-cell">${rp(harga)}</td>
                <td class="px-6 py-4 text-right"><span class="font-bold text-indigo-600">${rp(subtotal)}</span></td>
                <td class="px-6 py-4 text-center"><div class="flex items-center justify-center gap-2"><button onclick="editRow(this)" class="w-8 h-8 rounded flex items-center justify-center text-amber-500 bg-amber-50 hover:bg-amber-100 transition shadow-sm" title="Edit"><i class="fas fa-pen text-xs"></i></button><button onclick="deleteRow(this)" class="w-8 h-8 rounded flex items-center justify-center text-rose-500 bg-rose-50 hover:bg-rose-100 transition shadow-sm" title="Hapus"><i class="fas fa-trash text-xs"></i></button></div></td>
            `;
            resetInput(); calcTotal(); updateItemCount();
        }

        function resetInput() { getEl('namaBarang').value = ""; getEl('hargaBarang').value = ""; getEl('jumlahBarang').value = "1"; getEl('namaBarang').focus(); }
        function deleteRow(btn) { if(!confirm('Hapus item ini?')) return; btn.closest('tr').remove(); if (getEl('listBarang').rows.length === 0) showEmptyState(); calcTotal(); updateItemCount(); }
        function showEmptyState() { getEl('listBarang').innerHTML = `<tr id="emptyCartRow"><td colspan="5" class="px-6 py-24 text-center"><div class="flex flex-col items-center justify-center text-slate-300"><div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-4"><i class="fas fa-basket-shopping text-4xl text-slate-200"></i></div><p class="font-bold text-lg text-slate-400">Keranjang Masih Kosong</p><p class="text-sm text-slate-400">Belum ada barang yang ditambahkan.</p></div></td></tr>`; }
        function updateItemCount() { const count = getEl('listBarang').querySelectorAll('tr:not(#emptyCartRow)').length; getEl('cartItemCount').innerText = `${count} Item ditambahkan`; }

        function calcTotal() {
            let total = 0;
            getEl('listBarang').querySelectorAll('tr:not(#emptyCartRow)').forEach(row => { total += cleanVal(row.cells[3].innerText); });
            const dpPercent = cleanVal(getEl('downPayment').value) || 0;
            const pengurangan = cleanVal(getEl('customReduction').value) || 0;
            const ongkir = cleanVal(getEl('hargaOngkir').value) || 0;
            const isCOD = getEl('codCheckbox').checked;

            const dpNominal = (dpPercent / 100) * total;
            let grandTotal = total - dpNominal - pengurangan;
            if (!isCOD) grandTotal += ongkir;
            if (grandTotal < 0) grandTotal = 0;

            getEl('totalHarga').innerText = rp(total);
            getEl('totalBayar').innerText = rp(grandTotal);

            updateSummaryRow('rowDP', 'valDP', dpNominal);
            const reason = getEl('customReductionReason').value;
            getEl('labelDiskon').innerText = reason ? reason : "Potongan";
            updateSummaryRow('rowDiskon', 'valDiskon', pengurangan);

            const showOngkir = (isCOD || ongkir > 0);
            const ongkirEl = getEl('rowOngkir');
            if (showOngkir) { ongkirEl.classList.remove('hidden'); ongkirEl.classList.add('flex'); getEl('valOngkir').innerText = isCOD ? "(COD)" : rp(ongkir); } else { ongkirEl.classList.add('hidden'); ongkirEl.classList.remove('flex'); }
        }

        function updateSummaryRow(rowId, valId, value) { const el = getEl(rowId); if (value > 0) { el.classList.remove('hidden'); el.classList.add('flex'); getEl(valId).innerText = rp(value); } else { el.classList.add('hidden'); el.classList.remove('flex'); } }
        
        ['downPayment', 'customReduction', 'hargaOngkir', 'codCheckbox', 'customReductionReason'].forEach(id => {
            getEl(id).addEventListener(getEl(id).type === 'checkbox' ? 'change' : 'input', () => {
                const isCOD = getEl('codCheckbox').checked;
                if(id === 'codCheckbox') { const inp = getEl('hargaOngkir'); if(isCOD) { inp.disabled = true; inp.classList.add('bg-slate-100'); } else { inp.disabled = false; inp.classList.remove('bg-slate-100'); } }
                calcTotal();
            });
        });
        
        ['jumlahBarang', 'hargaBarang'].forEach(id => { getEl(id).addEventListener('keypress', e => { if(e.key === 'Enter') addBarang(); }); });
        document.addEventListener('click', e => { if (!inputNama.contains(e.target) && !suggestBox.contains(e.target)) suggestBox.classList.add('hidden'); });

        let msgType = 'payment'; 
        function setMsgType(type) {
            msgType = type;
            const btnPay = getEl('btnTypePayment'), btnPO = getEl('btnTypePO');
            if(type === 'payment') { btnPay.classList.remove('inactive'); btnPay.classList.add('active'); btnPO.classList.remove('active'); btnPO.classList.add('inactive'); }
            else { btnPO.classList.remove('inactive'); btnPO.classList.add('active'); btnPay.classList.remove('active'); btnPay.classList.add('inactive'); }
        }

        function showPrintPreview() {
            const rows = getEl('listBarang').querySelectorAll('tr:not(#emptyCartRow)');
            if (rows.length === 0) { alert('Keranjang kosong!'); return; }
            getEl('strukDate').innerText = new Date().toLocaleString('id-ID', { dateStyle:'short', timeStyle:'short'});
            const cont = getEl('strukItems'); cont.innerHTML = '';
            rows.forEach(row => { const c = row.cells; cont.innerHTML += `<div class="flex justify-between items-start border-b border-dashed border-slate-100 pb-1"><div class="flex-1 pr-2"><div class="font-bold text-slate-800">${c[0].innerText}</div><div class="text-[9px] text-slate-500">${c[1].innerText} x ${c[2].innerText}</div></div><div class="font-bold">${c[3].innerText}</div></div>`; });
            
            const dpVal = getEl('valDP').innerText, diskonVal = getEl('valDiskon').innerText, ongkirVal = getEl('valOngkir').innerText;
            const isDP = !getEl('rowDP').classList.contains('hidden'), isDiskon = !getEl('rowDiskon').classList.contains('hidden'), isOngkir = !getEl('rowOngkir').classList.contains('hidden');
            
            getEl('strukTotalBarang').innerText = getEl('totalHarga').innerText; getEl('strukGrandTotal').innerText = getEl('totalBayar').innerText;
            
            let extra = '';
            if(isDP) extra += `<div class="flex justify-between text-slate-500"><span>DP</span><span>- ${dpVal}</span></div>`;
            if(isDiskon) extra += `<div class="flex justify-between text-slate-500"><span>${getEl('labelDiskon').innerText}</span><span>- ${diskonVal}</span></div>`;
            if(isOngkir) extra += `<div class="flex justify-between text-slate-500"><span>Ongkir</span><span>${ongkirVal}</span></div>`;
            getEl('strukExtra').innerHTML = extra;
            new bootstrap.Modal(getEl('modalPrintNota')).show();
        }

        function convertToText() {
            const rows = getEl('listBarang').querySelectorAll('tr:not(#emptyCartRow)');
            if (rows.length === 0) return alert('Keranjang kosong!');
            const now = new Date(); const dateString = `${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()}`;
            const titleHeader = msgType === 'po' ? '*Rincian PO*' : '*Rincian Pesanan & Pembayaran*';
            let txt = `*LUNAR TEXTILE INDONESIA*\n${titleHeader}\nTanggal: ${dateString}\n\n*Detail Pesanan*\n`;
            rows.forEach(row => { const c = row.cells; const name = c[0].innerText.trim(); const qtyUnit = c[1].innerText.trim().replace(/\s+/g, ' '); const unitPrice = c[2].textContent.trim(); const subTotal = c[3].innerText.trim(); txt += `- ${name} (${qtyUnit} x ${unitPrice}) = *${subTotal}*\n`; });
            txt += `\n*Ringkasan Pembayaran*\n- Total Barang: *${getEl('totalHarga').innerText}*\n`;
            if(!getEl('rowDP').classList.contains('hidden')) { const dpPct = cleanVal(getEl('downPayment').value); const dpVal = getEl('valDP').innerText; const label = dpPct ? `DP (${dpPct}%)` : `DP`; txt += `- ${label}: *${dpVal}*\n`; }
            if(!getEl('rowDiskon').classList.contains('hidden')) { const reason = getEl('labelDiskon').innerText; const val = getEl('valDiskon').innerText; txt += `- ${reason}: *${val}*\n`; }
            if(!getEl('rowOngkir').classList.contains('hidden')) { const expName = getEl('namaExpedisi').value || 'Ekspedisi'; const val = getEl('valOngkir').innerText; txt += `- Ongkir (${expName}): *${val}*\n`; }
            const totalBayar = getEl('totalBayar').innerText; txt += `\n*TOTAL BAYAR: ${totalBayar}*\n\n*Informasi Pembayaran:*\n- Bank: *BCA*\n- Nomor Rekening: *7881-222-217*\n- Atas Nama: *An. Lunar Indonesia cv*\n\n*Mohon lakukan transfer sebesar ${totalBayar} dan kirim bukti pembayaran. Terima kasih atas pesanannya!☺️🙏*`;
            const area = getEl('previewText'); area.value = txt; getEl('previewTextContainer').classList.remove('hidden'); getEl('previewTextContainer').scrollIntoView({behavior: "smooth", block: "end"});
        }

        function copyText() { getEl('previewText').select(); document.execCommand('copy'); alert('Teks berhasil disalin!'); }

        function clearForm() {
            if(!confirm('Reset ulang keranjang?')) return;
            resetInput(); getEl('namaExpedisi').value = ""; getEl('hargaOngkir').value = ""; getEl('customReduction').value = ""; getEl('customReductionReason').value = ""; getEl('downPayment').value = ""; getEl('codCheckbox').checked = false;
            getEl('listBarang').innerHTML = ''; showEmptyState(); calcTotal(); updateItemCount(); getEl('previewTextContainer').classList.add('hidden');
        }

        function editRow(btn) {
            const row = btn.closest('tr'); const cells = row.cells;
            const qtyText = cells[1].innerText.trim(); const qtyMath = parseFloat(qtyText); const satuan = qtyText.replace(qtyMath, '').trim();
            const harga = cleanVal(cells[2].textContent);
            getEl('editRowIndex').value = row.rowIndex; 
            getEl('editNamaBarang').value = cells[0].querySelector('.item-name').innerText;
            getEl('editJumlahBarang').value = qtyMath;
            getEl('editSatuanBarang').value = satuan;
            getEl('editHargaBarang').value = formatInputDot(String(harga));
            getEl('editModal').classList.remove('hidden');
        }

        function closeEditModal() { getEl('editModal').classList.add('hidden'); }
        
        function saveEdit() {
            const idx = getEl('editRowIndex').value; const row = document.querySelector('table').rows[idx];
            const n = getEl('editNamaBarang').value.trim(); const q = parseFloat(getEl('editJumlahBarang').value); const s = getEl('editSatuanBarang').value; const h = cleanVal(getEl('editHargaBarang').value);
            if(!n) return alert("Nama barang wajib diisi!");
            const sub = q * h;
            row.cells[0].innerHTML = `<div class="font-bold text-slate-700 item-name">${n}</div>`;
            row.cells[1].innerHTML = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">${q} ${s}</span>`;
            row.cells[2].innerText = rp(h); row.cells[3].innerHTML = `<span class="font-bold text-indigo-600">${rp(sub)}</span>`;
            closeEditModal(); calcTotal();
        }
    </script>
</body>
</html>