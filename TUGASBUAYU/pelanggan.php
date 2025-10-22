<?php
// pelanggan.php
require_once 'db.php';

 $pelanggans = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
?>
<h2>Manajemen Pelanggan</h2>
<a href="index.php?page=pelanggan_proses&act=add" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Pelanggan</a> <!-- Diubah -->
<?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
<?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while($row = $pelanggans->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_pelanggan']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['telepon']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <a href="index.php?page=pelanggan_proses&act=edit&id=<?php echo $row['id_pelanggan']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a> <!-- Diubah -->
                <a href="index.php?page=pelanggan_proses&act=delete&id=<?php echo $row['id_pelanggan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i> Hapus</a> <!-- Diubah -->
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>