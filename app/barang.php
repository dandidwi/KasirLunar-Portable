<?php
session_start();
include 'config.php';

// --- TAMBAH BARANG ---
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga_raw = str_replace('.', '', $_POST['harga']);
    $harga = (int)$harga_raw;
    $satuan = $_POST['satuan'];
    $no_sheet = !empty($_POST['no_sheet']) ? (int)$_POST['no_sheet'] : null;
    
    // Pake PDO prepare biar aman
    $stmt = $conn->prepare("INSERT INTO produk (nama, harga, satuan, nomor_sheet) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama, $harga, $satuan, $no_sheet]);

    header("Location: barang.php?pesan=barang_baru");
    exit;
}

// --- EDIT BARANG (via AJAX) ---
if (isset($_POST['edit_ajax'])) {
    $no = (int)$_POST['no_barang'];
    $nama = $_POST['nama'];
    $harga_raw = str_replace('.', '', $_POST['harga']);
    $harga = (int)$harga_raw;
    $satuan = $_POST['satuan'];

    $stmt = $conn->prepare("UPDATE produk SET nama=?, harga=?, satuan=? WHERE no_barang=?");
    $stmt->execute([$nama, $harga, $satuan, $no]);

    echo json_encode(['success' => true]);
    exit;
}

// --- HAPUS BARANG ---
if (isset($_GET['hapus'])) {
    $no = (int)$_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM produk WHERE no_barang=?");
    $stmt->execute([$no]);
    header("Location: barang.php?pesan=barang_hapus");
    exit;
}

// --- DATA & PAGINATION LOGIC ---
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = 10;
$offset = ($page - 1) * $limit;

$where = $search ? "WHERE nama LIKE :search OR satuan LIKE :search" : '';

// Hitung total
$stmt_total = $conn->prepare("SELECT COUNT(*) FROM produk $where");
if ($search) $stmt_total->bindValue(':search', "%$search%");
$stmt_total->execute();
$total = $stmt_total->fetchColumn();
$total_pages = ceil($total / $limit);

// Ambil data
$stmt_data = $conn->prepare("SELECT * FROM produk $where ORDER BY COALESCE(nomor_sheet, no_barang) ASC LIMIT $limit OFFSET $offset");
if ($search) $stmt_data->bindValue(':search', "%$search%");
$stmt_data->execute();
$data_query = $stmt_data->fetchAll(PDO::FETCH_ASSOC);

// --- AJAX MODE: Hanya kirim isi tabel (Buat Live Search) ---
if (isset($_GET['ajax_search'])) {
    ?>
    <div class="overflow-x-auto flex-grow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold sticky top-0">
                <tr>
                    <th class="px-6 py-4 w-20">ID</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4 text-center w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (count($data_query) == 0): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center text-slate-400">
                            <i class="fas fa-box-open text-4xl mb-3 block opacity-30"></i>
                            Tidak ada data ditemukan
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data_query as $p): 
                        $id_dsp = $p['nomor_sheet'] ? '<span class="bg-slate-100 px-1.5 rounded text-slate-600">'.$p['nomor_sheet'].'</span>' : '#'.$p['no_barang'];
                    ?>
                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                        <td class="px-6 py-4 font-mono text-xs text-slate-400"><?= $id_dsp ?></td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-700"><?= htmlspecialchars($p['nama']) ?></div>
                            <div class="text-xs text-slate-400 font-mono mt-0.5">/ <?= htmlspecialchars($p['satuan']) ?></div>
                        </td>
                        <td class="px-6 py-4 font-bold text-indigo-600">
                            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                <button class="w-8 h-8 rounded bg-amber-50 text-amber-500 hover:bg-amber-100 transition flex items-center justify-center"
                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                    data-no="<?= $p['no_barang'] ?>" data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                    data-harga="<?= $p['harga'] ?>" data-satuan="<?= htmlspecialchars($p['satuan']) ?>">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                <a href="?hapus=<?= $p['no_barang'] ?>" onclick="return confirm('Hapus Permanen?')" class="w-8 h-8 rounded bg-rose-50 text-rose-500 hover:bg-rose-100 transition flex items-center justify-center">
                                    <i class="fas fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($total_pages > 1): ?>
    <div class="p-4 border-t border-slate-200 bg-slate-50 flex justify-center">
        <div class="flex gap-2">
             <?php if ($page > 1): ?>
                <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded bg-white border border-slate-200 text-slate-600 hover:bg-indigo-50"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded font-bold text-sm <?= $i==$page ? 'bg-indigo-600 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded bg-white border border-slate-200 text-slate-600 hover:bg-indigo-50"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php
    exit; 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventori - Kasir Lunar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class', 
            theme: { 
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], mono: ['"JetBrains Mono"', 'monospace'] },
                    colors: { primary: { 50:'#eef2ff', 600:'#4f46e5', 700:'#4338ca' } }
                }
            }
        }
    </script>
    <style>
        body { background: #f1f5f9; background-image: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(225,39%,30%,1) 0, transparent 50%); background-size: 100% 400px; background-repeat: no-repeat; min-height: 100vh; }
        .glass-panel { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 1rem; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
        .form-input { width: 100%; padding: 0.625rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #f8fafc; transition: all 0.2s; font-size: 0.875rem; }
        .form-input:focus { background-color: #fff; border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .modal { position: fixed; top: 0; left: 0; z-index: 1055; width: 100%; height: 100%; overflow-x: hidden; overflow-y: auto; outline: 0; display: none; }
        .modal.show { display: block; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); }
        .modal-dialog { position: relative; width: auto; margin: 0.5rem; pointer-events: none; max-width: 500px; margin: 1.75rem auto; }
        .modal-content { position: relative; display: flex; flex-direction: column; width: 100%; pointer-events: auto; background-color: #fff; border-radius: 1rem; outline: 0; overflow: hidden; border: none; box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25); }
    </style>
</head>
<body class="antialiased pb-12 text-slate-800">

    <nav class="container mx-auto max-w-7xl px-4 py-6 mb-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="text-white">
                <h1 class="text-3xl font-extrabold tracking-tight">Kasir<span class="text-indigo-400">Lunar</span></h1>
                <p class="text-indigo-200 text-sm font-medium opacity-90">Manajemen Inventori</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="index.php" class="px-4 py-2 rounded-xl font-semibold text-indigo-200 hover:text-white hover:bg-white/10 transition"><i class="fas fa-home"></i></a>
                <a href="kasir.php" class="px-4 py-2 rounded-xl font-semibold text-indigo-200 hover:text-white hover:bg-white/10 transition"><i class="fas fa-cash-register"></i> Kasir</a>
                <a href="barang.php" class="px-4 py-2 rounded-xl font-semibold bg-white text-indigo-600 shadow-lg"><i class="fas fa-boxes"></i> Inventori</a>
                <a href="alamat.php" class="px-4 py-2 rounded-xl font-semibold text-indigo-200 hover:text-white hover:bg-white/10 transition"><i class="fas fa-map-marked-alt"></i> Alamat</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto max-w-7xl px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- LEFT: ADD FORM -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-panel p-6 animate-fade-in sticky top-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-indigo-50">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fas fa-plus"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-800">Tambah Barang</h2>
                    </div>

                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Nama Produk</label>
                            <input type="text" name="nama" class="form-input" placeholder="Cth: Kemeja Polos" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Harga</label>
                                <input type="text" name="harga" class="form-input format-angka" placeholder="0" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Satuan</label>
                                <input type="text" name="satuan" class="form-input" placeholder="pcs" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">No. Sheet (Opsional)</label>
                            <input type="number" name="no_sheet" class="form-input" placeholder="Urutan...">
                        </div>
                        <button type="submit" name="tambah" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-indigo-200 transition-all active:scale-95">
                            Simpan Produk
                        </button>
                    </form>
                </div>
            </div>

            <!-- RIGHT: TABLE -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Toolbar Search -->
                <div class="glass-panel p-4 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div id="total-badge" class="h-8 px-3 rounded-full bg-slate-100 text-slate-600 font-bold text-sm flex items-center">
                            Total: <?= $total ?>
                        </div>
                    </div>
                    <div class="relative w-full sm:w-64">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" id="searchInput" value="<?= htmlspecialchars($search) ?>" class="form-input pl-9 py-2 rounded-full" placeholder="Cari barang...">
                        <div id="search-loader" class="absolute right-3 top-1/2 -translate-y-1/2 hidden">
                            <i class="fas fa-circle-notch fa-spin text-indigo-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Bagian Tabel yang akan di-update via AJAX -->
                <div class="glass-panel overflow-hidden min-h-[500px] flex flex-col" id="table-container">
                    <div class="overflow-x-auto flex-grow">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold sticky top-0">
                                <tr>
                                    <th class="px-6 py-4 w-20">ID</th>
                                    <th class="px-6 py-4">Nama Produk</th>
                                    <th class="px-6 py-4">Harga</th>
                                    <th class="px-6 py-4 text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (count($data_query) == 0): ?>
                                    <tr>
                                        <td colspan="4" class="px-6 py-20 text-center text-slate-400">
                                            <i class="fas fa-box-open text-4xl mb-3 block opacity-30"></i>
                                            Tidak ada data ditemukan
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data_query as $p): 
                                        $id_dsp = $p['nomor_sheet'] ? '<span class="bg-slate-100 px-1.5 rounded text-slate-600">'.$p['nomor_sheet'].'</span>' : '#'.$p['no_barang'];
                                    ?>
                                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                                        <td class="px-6 py-4 font-mono text-xs text-slate-400"><?= $id_dsp ?></td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-700"><?= htmlspecialchars($p['nama']) ?></div>
                                            <div class="text-xs text-slate-400 font-mono mt-0.5">/ <?= htmlspecialchars($p['satuan']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-indigo-600">
                                            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                                <button class="w-8 h-8 rounded bg-amber-50 text-amber-500 hover:bg-amber-100 transition flex items-center justify-center"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-no="<?= $p['no_barang'] ?>" data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                                    data-harga="<?= $p['harga'] ?>" data-satuan="<?= htmlspecialchars($p['satuan']) ?>">
                                                    <i class="fas fa-pen text-xs"></i>
                                                </button>
                                                <a href="?hapus=<?= $p['no_barang'] ?>" onclick="return confirm('Hapus Permanen?')" class="w-8 h-8 rounded bg-rose-50 text-rose-500 hover:bg-rose-100 transition flex items-center justify-center">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($total_pages > 1): ?>
                    <div class="p-4 border-t border-slate-200 bg-slate-50 flex justify-center">
                        <div class="flex gap-2">
                             <?php if ($page > 1): ?>
                                <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded bg-white border border-slate-200 text-slate-600 hover:bg-indigo-50"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded font-bold text-sm <?= $i==$page ? 'bg-indigo-600 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" class="w-8 h-8 flex items-center justify-center rounded bg-white border border-slate-200 text-slate-600 hover:bg-indigo-50"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="p-6 border-b border-slate-100">
                    <h5 class="font-bold text-lg">Edit Barang</h5>
                </div>
                <div class="p-6">
                    <input type="hidden" id="edit_no">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama</label>
                            <input type="text" id="edit_nama" class="form-input">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Harga</label>
                                <input type="text" id="edit_harga" class="form-input format-angka">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Satuan</label>
                                <input type="text" id="edit_satuan" class="form-input">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-t border-slate-100 flex justify-end gap-3 bg-slate-50">
                    <button type="button" class="px-4 py-2 rounded-lg font-bold text-slate-500 hover:bg-slate-200 transition" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnSimpanEdit" class="px-4 py-2 rounded-lg font-bold bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function formatAngka(angka) {
            let number_string = angka.replace(/[^0-9]/g, '').toString(),
                sisa = number_string.length % 3,
                rupiah = number_string.substr(0, sisa),
                ribuan = number_string.substr(sisa).match(/\d{3}/gi);
            if (ribuan) { let separator = sisa ? '.' : ''; rupiah += separator + ribuan.join('.'); }
            return rupiah;
        }

        $(document).on('keyup', '.format-angka', function() { $(this).val(formatAngka($(this).val())); });

        let typingTimer;
        let doneTypingInterval = 500;

        $('#searchInput').on('input', function() {
            clearTimeout(typingTimer);
            $('#search-loader').removeClass('hidden'); 
            typingTimer = setTimeout(performSearch, doneTypingInterval);
        });

        function performSearch() {
            const query = $('#searchInput').val();
            $.get('barang.php', { search: query, ajax_search: 1 }, function(data) {
                $('#table-container').html(data);
                $('#search-loader').addClass('hidden');
                const newUrl = window.location.pathname + (query ? '?search=' + encodeURIComponent(query) : '');
                window.history.replaceState({path: newUrl}, '', newUrl);
            });
        }

        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            $('#edit_no').val(btn.getAttribute('data-no'));
            $('#edit_nama').val(btn.getAttribute('data-nama'));
            $('#edit_harga').val(formatAngka(btn.getAttribute('data-harga')));
            $('#edit_satuan').val(btn.getAttribute('data-satuan'));
        });

        $('#btnSimpanEdit').click(function() {
            const btn = $(this);
            btn.prop('disabled', true).text('Menyimpan...');
            $.post('barang.php', {
                edit_ajax: 1,
                no_barang: $('#edit_no').val(),
                nama: $('#edit_nama').val(),
                harga: $('#edit_harga').val(),
                satuan: $('#edit_satuan').val()
            }, function(res) {
                 window.location.href = 'barang.php?pesan=database_updated';
            }, 'json').fail(() => {
                alert('Gagal menyimpan!');
                btn.prop('disabled', false).text('Simpan');
            });
        });
    </script>
</body>
</html>