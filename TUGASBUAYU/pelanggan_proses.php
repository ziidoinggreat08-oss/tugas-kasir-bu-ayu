<?php
// pelanggan_proses.php
require_once 'db.php';

 $act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    ?>
    <h2>Tambah Pelanggan</h2>
    <form action="index.php?page=pelanggan_proses&act=save" method="POST"> <!-- Diubah -->
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?page=pelanggan" class="btn btn-secondary">Batal</a>
    </form>
    <?php
} elseif ($act == 'save') {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO pelanggan (nama_pelanggan, alamat, telepon, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $alamat, $telepon, $email);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Pelanggan berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan pelanggan!";
    }
    $stmt->close();
    header("Location: index.php?page=pelanggan");

} elseif ($act == 'edit') {
    $id = $_GET['id'];
    $pelanggan = $conn->query("SELECT * FROM pelanggan WHERE id_pelanggan = $id")->fetch_assoc();
    ?>
    <h2>Edit Pelanggan</h2>
    <form action="index.php?page=pelanggan_proses&act=update" method="POST"> <!-- Diubah -->
        <input type="hidden" name="id" value="<?php echo $pelanggan['id_pelanggan']; ?>">
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="<?php echo $pelanggan['nama_pelanggan']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control"><?php echo $pelanggan['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?php echo $pelanggan['telepon']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $pelanggan['email']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php?page=pelanggan" class="btn btn-secondary">Batal</a>
    </form>
    <?php
} elseif ($act == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE pelanggan SET nama_pelanggan = ?, alamat = ?, telepon = ?, email = ? WHERE id_pelanggan = ?");
    $stmt->bind_param("ssssi", $nama, $alamat, $telepon, $email, $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Pelanggan berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal update pelanggan!";
    }
    $stmt->close();
    header("Location: index.php?page=pelanggan");

} elseif ($act == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM pelanggan WHERE id_pelanggan = $id");
    $_SESSION['success'] = "Pelanggan berhasil dihapus!";
    header("Location: index.php?page=pelanggan");
}
?>