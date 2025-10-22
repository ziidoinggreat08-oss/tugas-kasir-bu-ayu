<?php
// produk.php
require_once 'db.php';

 $produks = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");
?>
<h2>Manajemen Produk</h2>
<a href="index.php?page=produk_proses&act=add" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Produk</a> <!-- Diubah -->
<?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
<?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while($row = $produks->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_produk']; ?></td>
            <td><?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td>
                <a href="index.php?page=produk_proses&act=edit&id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a> <!-- Diubah -->
                <a href="index.php?page=produk_proses&act=stok&id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-info"><i class="bi bi-arrow-up-down"></i> Stok</a> <!-- Diubah -->
                <a href="index.php?page=produk_proses&act=delete&id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i> Hapus</a> <!-- Diubah -->
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>