<?php
session_start();
include 'config.php';

// --- UPDATE INFO TOKO ---
if (isset($_POST['update_toko'])) {
    $nama = $_POST['nama_pengirim'];
    $kota = $_POST['kota_pengirim'];
    $hp = $_POST['nomor_hp'];
    
    // Cek ada data toko nggak
    $check = $conn->query("SELECT COUNT(*) FROM toko WHERE id=1")->fetchColumn();
    if ($check > 0) {
        $stmt = $conn->prepare("UPDATE toko SET nama_pengirim=?, kota_pengirim=?, nomor_hp=? WHERE id=1");
        $stmt->execute([$nama, $kota, $hp]);
    } else {
        $stmt = $conn->prepare("INSERT INTO toko (id, nama_pengirim, kota_pengirim, nomor_hp) VALUES (1, ?, ?, ?)");
        $stmt->execute([$nama, $kota, $hp]);
    }
    header("Location: alamat.php?pesan=update_sukses");
    exit;
}

// --- AMBIL DATA TOKO ---
$toko = ['nama_pengirim' => 'NAMA TOKO', 'kota_pengirim' => 'Kota', 'nomor_hp' => '08xx-xxxx-xxxx'];
if ($conn) {
    try {
        $q = $conn->query("SELECT * FROM toko WHERE id=1");
        if ($q) {
            $data = $q->fetch(PDO::FETCH_ASSOC);
            if ($data) $toko = $data;
        }
    } catch (PDOException $e) { }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alamat - Kasir Lunar</title>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], mono: ['"JetBrains Mono"', 'monospace'] }, colors: { primary: { 50:'#eef2ff', 600:'#4f46e5', 700:'#4338ca' } } } } }
    </script>
    <style>
        body { background: #f1f5f9; background-image: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(160,39%,30%,1) 0, transparent 50%); background-size: 100% 400px; background-repeat: no-repeat; min-height: 100vh; }
        .glass-panel { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 1rem; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
        .form-input { width: 100%; padding: 0.625rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #f8fafc; transition: all 0.2s; font-size: 0.875rem; }
        .form-input:focus { background-color: #fff; border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .modal { position: fixed; top: 0; left: 0; z-index: 1055; width: 100%; height: 100%; overflow-x: hidden; overflow-y: auto; outline: 0; display: none; }
        .modal.show { display: block; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); }
        .modal-dialog { position: relative; width: auto; margin: 0.5rem; pointer-events: none; max-width: 500px; margin: 1.75rem auto; }
        .modal-dialog-centered { display: flex; align-items: center; min-height: calc(100% - 3.5rem); }
        .modal-content { position: relative; display: flex; flex-direction: column; width: 100%; pointer-events: auto; background-color: #fff; border-radius: 1rem; overflow: hidden; border: none; }
        @media print {
            @page { size: A6 landscape; margin: 0; }
            body { margin: 0; padding: 0; background: white; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            body * { visibility: hidden; }
            #labelCard, #labelCard * { visibility: visible; }
            #labelCard { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; margin: 0; border: 4px solid #000; border-radius: 0; box-shadow: none; padding: 15px; display: flex; flex-direction: column; justify-content: space-between; z-index: 9999; box-sizing: border-box; background: white; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="antialiased pb-12 text-slate-800">

    <nav class="container mx-auto max-w-7xl px-4 py-6 mb-4 no-print">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="text-white">
                <h1 class="text-3xl font-extrabold tracking-tight">Kasir<span class="text-indigo-400">Lunar</span></h1>
                <p class="text-emerald-200 text-sm font-medium opacity-90">Generator Alamat</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="index.php" class="px-4 py-2 rounded-xl font-semibold text-emerald-100 hover:text-white hover:bg-white/10 transition"><i class="fas fa-home"></i></a>
                <a href="kasir.php" class="px-4 py-2 rounded-xl font-semibold text-emerald-100 hover:text-white hover:bg-white/10 transition"><i class="fas fa-cash-register"></i> Kasir</a>
                <a href="barang.php" class="px-4 py-2 rounded-xl font-semibold text-emerald-100 hover:text-white hover:bg-white/10 transition"><i class="fas fa-boxes"></i> Inventori</a>
                <a href="alamat.php" class="px-4 py-2 rounded-xl font-semibold bg-white text-emerald-700 shadow-lg"><i class="fas fa-map-marked-alt"></i> Alamat</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto max-w-7xl px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div class="space-y-6 no-print">
                <div class="glass-panel p-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-indigo-50">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="fas fa-user"></i></div>
                        <h2 class="text-lg font-bold text-slate-800">Data Penerima</h2>
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nama Penerima</label><input type="text" id="nama" class="form-input" placeholder="Nama Lengkap" oninput="updatePreview()"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">No. HP / WA</label><input type="text" id="hp" class="form-input" placeholder="08xx..." oninput="updatePreview()"></div>
                        </div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Alamat Lengkap</label><textarea id="alamat" rows="3" class="form-input" placeholder="Jalan, RT/RW..." oninput="updatePreview()"></textarea></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kota / Kec</label><input type="text" id="kota" class="form-input" placeholder="Surabaya..." oninput="updatePreview()"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kode Pos</label><input type="text" id="kodepos" class="form-input" placeholder="60..." oninput="updatePreview()"></div>
                        </div>
                    </div>
                </div>

                <div class="glass-panel p-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-indigo-50">
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fas fa-box"></i></div>
                        <h2 class="text-lg font-bold text-slate-800">Info Paket</h2>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Ekspedisi</label><input type="text" id="ekspedisi" class="form-input" placeholder="JNE/J&T" oninput="updatePreview()"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Isi / Catatan</label><input type="text" id="catatan" class="form-input" placeholder="Fragile..." oninput="updatePreview()"></div>
                    </div>
                    <div class="flex items-center p-3 bg-slate-50 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-100 transition" onclick="document.getElementById('cod').click()">
                        <input type="checkbox" id="cod" class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500" onchange="updatePreview()">
                        <span class="ml-3 font-bold text-slate-700">Bayar Ditempat (COD)</span>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button onclick="resetForm()" class="flex-1 py-3 rounded-lg border border-slate-300 bg-white text-slate-600 font-bold hover:bg-slate-50 transition">Reset</button>
                    <button onclick="copyLabel()" class="flex-1 py-3 rounded-lg bg-indigo-600 text-white font-bold hover:bg-indigo-700 shadow-lg transition"><i class="fas fa-copy mr-2"></i> Salin Teks</button>
                    <button onclick="printLabel()" class="flex-1 py-3 rounded-lg bg-emerald-600 text-white font-bold hover:bg-emerald-700 shadow-lg transition"><i class="fas fa-print mr-2"></i> Print Label</button>
                </div>
            </div>

            <div class="sticky top-6 no-print">
                <div class="flex justify-between items-end mb-4">
                    <span class="text-xs font-bold text-white/80 uppercase tracking-widest">Live Preview</span>
                    <button data-bs-toggle="modal" data-bs-target="#modalToko" class="text-xs bg-white/20 hover:bg-white/30 text-white px-3 py-1.5 rounded-full transition font-semibold backdrop-blur-sm"><i class="fas fa-cog mr-1"></i> Edit Pengirim</button>
                </div>

                <div id="labelCard" class="bg-white rounded-xl shadow-2xl p-8 relative overflow-hidden border-4 border-slate-900 aspect-[1.48/1] flex flex-col justify-between">
                    <div class="flex justify-between items-start border-b-4 border-slate-900 pb-4 mb-4 z-10 relative">
                        <div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ekspedisi</div>
                            <div class="text-4xl font-black text-slate-900 leading-none" id="prevEkspedisi">JNE</div>
                            <div id="badgeCOD" class="hidden inline-block bg-black text-white text-sm font-black px-3 py-1 mt-2 rounded">COD</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pengirim</div>
                            <div class="font-bold text-slate-900 uppercase text-sm" id="senderName"><?= htmlspecialchars($toko['nama_pengirim']) ?></div>
                            <div class="text-xs text-slate-600" id="senderCity"><?= htmlspecialchars($toko['kota_pengirim']) ?></div>
                            <div class="text-xs text-slate-600 font-mono" id="senderPhone"><?= htmlspecialchars($toko['nomor_hp']) ?></div>
                        </div>
                    </div>
                    <div class="flex-grow z-10 relative">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Kepada Yth:</div>
                        <div class="text-2xl font-black text-slate-900 mb-1 leading-tight line-clamp-2" id="prevNama">Nama Penerima</div>
                        <div class="inline-block bg-slate-100 px-2 py-0.5 rounded text-lg font-mono font-bold text-slate-800 mb-3" id="prevHP">08xx-xxxx-xxxx</div>
                        <div class="pl-3 border-l-4 border-slate-300">
                             <div class="text-sm font-medium text-slate-800 leading-relaxed line-clamp-3" id="prevAlamat">Alamat lengkap penerima akan muncul disini...<br>Kota, Kecamatan</div>
                        </div>
                    </div>
                    <div class="border-t-2 border-slate-100 pt-3 mt-2 flex justify-between items-end z-10 relative">
                         <div class="pr-4 max-w-[70%]">
                             <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Catatan:</div>
                             <div class="text-sm font-bold text-slate-900 truncate" id="prevCatatan">-</div>
                         </div>
                         <div class="text-[9px] text-slate-300 font-mono">LUNAR LABEL</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalToko" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-6">
                <h5 class="font-bold text-lg mb-4">Edit Info Pengirim</h5>
                <form method="POST" class="space-y-4">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Toko</label><input type="text" name="nama_pengirim" class="form-input" value="<?= htmlspecialchars($toko['nama_pengirim']) ?>" required></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kota Asal</label><input type="text" name="kota_pengirim" class="form-input" value="<?= htmlspecialchars($toko['kota_pengirim']) ?>" required></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">No. HP</label><input type="text" name="nomor_hp" class="form-input" value="<?= htmlspecialchars($toko['nomor_hp']) ?>" required></div>
                    <button type="submit" name="update_toko" class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-bold hover:bg-indigo-700 mt-2">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updatePreview() {
            const val = (id) => document.getElementById(id).value;
            const set = (id, txt) => document.getElementById(id).innerText = txt;
            const setHtml = (id, html) => document.getElementById(id).innerHTML = html;

            set('prevNama', val('nama') || 'Nama Penerima'); set('prevHP', val('hp') || '08xx-xxxx-xxxx'); set('prevEkspedisi', val('ekspedisi') || 'EKSPEDISI'); set('prevCatatan', val('catatan') || '-');

            let alamatFull = val('alamat') || 'Alamat Lengkap...'; let city = val('kota'); let zip = val('kodepos');
            if(city) alamatFull += `<br><span class="font-bold">${city}</span>`; if(zip) alamatFull += ` - ${zip}`;
            setHtml('prevAlamat', alamatFull);

            const isCOD = document.getElementById('cod').checked;
            document.getElementById('badgeCOD').classList.toggle('hidden', !isCOD);
        }

        function resetForm() {
            if(!confirm("Reset Form?")) return;
            ['nama', 'hp', 'alamat', 'kota', 'kodepos', 'ekspedisi', 'catatan'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('cod').checked = false; updatePreview();
        }

        function copyLabel() {
            const val = (id) => document.getElementById(id).value;
            let txt = `*KEPADA*\nNama: ${val('nama')}\nHP: ${val('hp')}\n\n*ALAMAT*\n${val('alamat')}\n${val('kota')} ${val('kodepos') ? '('+val('kodepos')+')' : ''}\n\n*PENGIRIM*\n${document.getElementById('senderName').innerText} (${document.getElementById('senderCity').innerText})\n${document.getElementById('senderPhone').innerText}\n\nEkspedisi: ${val('ekspedisi')}${document.getElementById('cod').checked ? ' (COD)' : ''}\n`;
            if(val('catatan')) txt += `Catatan: ${val('catatan')}`;
            navigator.clipboard.writeText(txt).then(() => alert('Label berhasil disalin!'));
        }

        function printLabel() { window.print(); }
    </script>
</body>
</html>