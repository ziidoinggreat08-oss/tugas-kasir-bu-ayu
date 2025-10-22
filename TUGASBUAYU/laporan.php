<?php
// laporan.php
require_once 'db.php';

 $tanggal_awal = isset($_POST['tanggal_awal']) ? $_POST['tanggal_awal'] : date('Y-m-01');
 $tanggal_akhir = isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-d');

 $sql = "SELECT bmk.*, p.nama_produk 
        FROM barang_masuk_keluar bmk 
        JOIN produk p ON bmk.id_produk = p.id_produk 
        WHERE bmk.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
        ORDER BY bmk.tanggal DESC, bmk.id DESC";
 $laporan = $conn->query($sql);
?>

<h2>Laporan Barang Masuk & Keluar</h2>

<!-- Tombol print disembunyikan saat cetak -->
<div class="d-print-none mb-3">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Laporan</button>
</div>

<form action="index.php?page=laporan" method="POST" class="row g-3 mb-4 d-print-none">
    <div class="col-md">
        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
        <input type="date" class="form-control" name="tanggal_awal" value="<?php echo $tanggal_awal; ?>">
    </div>
    <div class="col-md">
        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
        <input type="date" class="form-control" name="tanggal_akhir" value="<?php echo $tanggal_akhir; ?>">
    </div>
    <div class="col-md-auto d-flex align-items-end">
        <button type="submit" class="btn btn-secondary">Tampilkan</button>
    </div>
</form>

<h4 class="text-center">Periode: <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></h4>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Tipe</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if($laporan->num_rows > 0): ?>
            <?php while($row = $laporan->fetch_assoc()): ?>
            <tr>
                <td><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                <td><?php echo $row['nama_produk']; ?></td>
                <td>
                    <?php if ($row['tipe'] == 'masuk'): ?>
                        <span class="badge bg-success">Masuk</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Keluar</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $row['jumlah']; ?></td>
                <td><?php echo $row['keterangan']; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data pada periode ini.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>