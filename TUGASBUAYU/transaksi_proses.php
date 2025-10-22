<?php
// transaksi_proses.php
require_once 'db.php';

 $conn->begin_transaction(); // Mulai transaksi

try {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = date('Y-m-d');
    $total_harga = 0;
    $items_beli = [];

    // 1. Hitung total harga dan siapkan item yang dibeli
    foreach ($_POST['jumlah'] as $id_produk => $jumlah) {
        if ($jumlah > 0) {
            $harga = $_POST['harga'][$id_produk];
            $subtotal = $harga * $jumlah;
            $total_harga += $subtotal;
            $items_beli[] = [
                'id_produk' => $id_produk,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal
            ];
        }
    }

    if (empty($items_beli)) {
        throw new Exception("Tidak ada produk yang dipilih.");
    }

    // 2. Insert ke tabel penjualan
    $stmt_penjualan = $conn->prepare("INSERT INTO penjualan (id_pelanggan, tanggal_penjualan, total_harga) VALUES (?, ?, ?)");
    $stmt_penjualan->bind_param("isd", $id_pelanggan, $tanggal, $total_harga);
    $stmt_penjualan->execute();
    $id_penjualan = $conn->insert_id; // Dapatkan ID penjualan baru
    $stmt_penjualan->close();

    // 3. Insert ke tabel detail_penjualan dan update stok
    foreach ($items_beli as $item) {
        // Insert detail
        $stmt_detail = $conn->prepare("INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, subtotal, harga_satuan) VALUES (?, ?, ?, ?, ?)");
        $stmt_detail->bind_param("iiidd", $id_penjualan, $item['id_produk'], $item['jumlah'], $item['subtotal'], $item['harga']);
        $stmt_detail->execute();
        $stmt_detail->close();

        // Update stok produk
        $conn->query("UPDATE produk SET stok = stok - {$item['jumlah']} WHERE id_produk = {$item['id_produk']}");

        // Catat barang keluar
        $stmt_keluar = $conn->prepare("INSERT INTO barang_masuk_keluar (id_produk, tipe, jumlah, tanggal, id_user) VALUES (?, 'keluar', ?, ?, ?)");
        $id_user = $_SESSION['user_id'];
        $stmt_keluar->bind_param("iisi", $item['id_produk'], $item['jumlah'], $tanggal, $id_user);
        $stmt_keluar->execute();
        $stmt_keluar->close();
    }

    $conn->commit(); // Jika semua berhasil, commit transaksi
    $_SESSION['success'] = "Transaksi berhasil!";
    header("Location: index.php?page=struk&id=" . $id_penjualan);

} catch (Exception $e) {
    $conn->rollback(); // Jika ada error, rollback
    $_SESSION['error'] = "Transaksi gagal: " . $e->getMessage();
    header("Location: index.php?page=transaksi");
}
?>