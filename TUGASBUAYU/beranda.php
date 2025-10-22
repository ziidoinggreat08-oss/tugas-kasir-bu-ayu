<?php
// beranda.php
require_once 'db.php';

// Hitung total produk
 $total_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];

// Hitung total pelanggan
 $total_pelanggan = $conn->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];

// Hitung total transaksi hari ini
 $hari_ini = date('Y-m-d');
 $total_transaksi_hari_ini = $conn->query("SELECT COUNT(*) as total FROM penjualan WHERE tanggal_penjualan = '$hari_ini'")->fetch_assoc()['total'];
?>
<h2>Dashboard</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="card-text display-4"><?php echo $total_produk; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Pelanggan</h5>
                <p class="card-text display-4"><?php echo $total_pelanggan; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Transaksi Hari Ini</h5>
                <p class="card-text display-4"><?php echo $total_transaksi_hari_ini; ?></p>
            </div>
        </div>
    </div>
</div>