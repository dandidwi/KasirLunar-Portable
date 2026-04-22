<?php
// --- CONFIG PORTABLE (SQLite) ---
// Database akan otomatis terbuat berupa file 'kasir.sqlite' di folder yang sama
$db_file = __DIR__ . '/kasir.sqlite';

try {
    // Konek ke SQLite pakai PDO
    $conn = new PDO("sqlite:" . $db_file);
    // Set error mode ke exception biar gampang tracking kalau error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // AUTO-CREATE TABLE KALAU BELUM ADA (Biar nggak perlu phpmyadmin)
    $init_query = "
    CREATE TABLE IF NOT EXISTS produk (
        no_barang INTEGER PRIMARY KEY AUTOINCREMENT,
        nomor_sheet INTEGER DEFAULT NULL,
        nama TEXT DEFAULT NULL,
        harga INTEGER DEFAULT NULL,
        satuan TEXT NOT NULL,
        stok INTEGER DEFAULT NULL
    );

    CREATE TABLE IF NOT EXISTS toko (
        id INTEGER PRIMARY KEY DEFAULT 1,
        nama_pengirim TEXT DEFAULT NULL,
        kota_pengirim TEXT DEFAULT NULL,
        nomor_hp TEXT DEFAULT NULL
    );

    CREATE TABLE IF NOT EXISTS transaksi (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        total INTEGER DEFAULT NULL,
        tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    ";
    
    $conn->exec($init_query);

    // Bikin data toko default kalau tabelnya masih kosong
    $cek_toko = $conn->query("SELECT COUNT(*) FROM toko")->fetchColumn();
    if ($cek_toko == 0) {
        $conn->exec("INSERT INTO toko (id, nama_pengirim, kota_pengirim, nomor_hp) VALUES (1, 'LUNAR TEXTILE', 'Surabaya', '+62 896-8728-8182')");
    }

} catch(PDOException $e) {
    echo "Waduh Le, gagal konek database nih: " . $e->getMessage();
    exit();
}
?>