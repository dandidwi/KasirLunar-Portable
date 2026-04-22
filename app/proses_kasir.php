<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $items = $data['items'];
    $errors = [];

    // Validasi stok pakai PDO
    foreach ($items as $item) {
        $no = (int)$item['no_barang'];
        $qty = (int)$item['qty'];
        
        $stmt = $conn->prepare("SELECT * FROM produk WHERE no_barang = ?");
        $stmt->execute([$no]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$p) {
            $errors[] = "Barang tidak ditemukan";
            break;
        }
        if ($qty > $p['stok']) {
            $errors[] = "❌ Stok {$p['nama']} hanya {$p['stok']}!";
            break;
        }
    }

    if (empty($errors)) {
        // Kurangi stok pakai PDO
        foreach ($items as $item) {
            $no = (int)$item['no_barang'];
            $qty = (int)$item['qty'];
            
            $stmt = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE no_barang = ?");
            $stmt->execute([$qty, $no]);
        }
        
        // Simpan transaksi
        $total = 0;
        foreach ($items as $item) {
            $no = (int)$item['no_barang'];
            $stmt = $conn->prepare("SELECT harga FROM produk WHERE no_barang = ?");
            $stmt->execute([$no]);
            $p = $stmt->fetch(PDO::FETCH_ASSOC);
            $total += $p['harga'] * $item['qty'];
        }
        
        $stmt_trx = $conn->prepare("INSERT INTO transaksi (total) VALUES (?)");
        $stmt_trx->execute([$total]);

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $errors[0]]);
    }
}
?>