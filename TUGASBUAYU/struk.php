<?php
// struk.php
require_once 'db.php';

 $id_penjualan = $_GET['id'];
 $penjualan = $conn->query("SELECT p.*, pl.nama_pelanggan FROM penjualan p JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan WHERE p.id_penjualan = $id_penjualan")->fetch_assoc();
 $details = $conn->query("SELECT dp.*, pr.nama_produk FROM detail_penjualan dp JOIN produk pr ON dp.id_produk = pr.id_produk WHERE dp.id_penjualan = $id_penjualan");
?>

<!-- Tombol print disembunyikan saat cetak -->
<div class="d-print-none mb-3">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Struk</button>
    <a href="index.php?page=transaksi" class="btn btn-secondary">Transaksi Baru</a>
</div>

<div id="struk-cetak" style="width: 350px; margin: 0 auto; font-family: 'Courier New', Courier, monospace; padding: 20px; border: 1px solid #ccc;">
    <h3 class="text-center">TOKO MADURA</h3>
    <p class="text-center">Jl. Contoh No. 123, Kota<br>Telp: 08123456789</p>
    <hr>
    
    <p><strong>No. Struk:</strong> #<?php echo str_pad($id_penjualan, 5, '0', STR_PAD_LEFT); ?></p>
    <p><strong>Tanggal:</strong> <?php echo date('d-m-Y', strtotime($penjualan['tanggal_penjualan'])); ?></p>
    <p><strong>Pelanggan:</strong> <?php echo $penjualan['nama_pelanggan']; ?></p>
    <hr>
    
    <table style="width: 100%;">
        <thead>
            <tr>
                <td colspan="3"><hr></td>
            </tr>
            <tr>
                <td style="width: 50%;"><strong>Produk</strong></td>
                <td style="width: 25%; text-align: center;"><strong>Qty</strong></td>
                <td style="width: 25%; text-align: right;"><strong>Subtotal</strong></td>
            </tr>
            <tr>
                <td colspan="3"><hr></td>
            </tr>
        </thead>
        <tbody>
            <?php while($d = $details->fetch_assoc()): ?>
            <tr>
                <td><?php echo $d['nama_produk']; ?></td>
                <td style="text-align: center;"><?php echo $d['jumlah']; ?></td>
                <td style="text-align: right;"><?php echo number_format($d['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="3"><hr></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;"><strong>Total:</strong></td>
                <td style="text-align: right;"><strong><?php echo number_format($penjualan['total_harga'], 0, ',', '.'); ?></strong></td>
            </tr>
        </tbody>
    </table>
    <hr>
    <p class="text-center">-- TERIMA KASIH --</p>
    <p class="text-center">Barang yang sudah dibeli<br>tidak dapat dikembalikan</p>
</div>