<?php
// produk_proses.php
require_once 'db.php';

 $act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    ?>
    <h2>Tambah Produk</h2>
    <form action="index.php?page=produk_proses&act=save" method="POST"> <!-- Diubah -->
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stok Awal</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?page=produk" class="btn btn-secondary">Batal</a>
    </form>
    <?php
} elseif ($act == 'save') {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->bind_param("sdi", $nama, $harga, $stok);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Produk berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan produk!";
    }
    $stmt->close();
    header("Location: index.php?page=produk");

} elseif ($act == 'edit') {
    $id = $_GET['id'];
    $produk = $conn->query("SELECT * FROM produk WHERE id_produk = $id")->fetch_assoc();
    ?>
    <h2>Edit Produk</h2>
    <form action="index.php?page=produk_proses&act=update" method="POST"> <!-- Diubah -->
        <input type="hidden" name="id" value="<?php echo $produk['id_produk']; ?>">
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="<?php echo $produk['nama_produk']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="<?php echo $produk['harga']; ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php?page=produk" class="btn btn-secondary">Batal</a>
    </form>
    <?php
} elseif ($act == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];

    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ? WHERE id_produk = ?");
    $stmt->bind_param("sdi", $nama, $harga, $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Produk berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal update produk!";
    }
    $stmt->close();
    header("Location: index.php?page=produk");

} elseif ($act == 'stok') {
    $id = $_GET['id'];
    $produk = $conn->query("SELECT * FROM produk WHERE id_produk = $id")->fetch_assoc();
    ?>
    <h2>Update Stok: <?php echo $produk['nama_produk']; ?></h2>
    <p>Stok Saat Ini: <strong><?php echo $produk['stok']; ?></strong></p>
    <form action="index.php?page=produk_proses&act=save_stok" method="POST"> <!-- Diubah -->
        <input type="hidden" name="id" value="<?php echo $produk['id_produk']; ?>">
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="masuk">Barang Masuk</option>
                <option value="keluar">Barang Keluar</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?page=produk" class="btn btn-secondary">Batal</a>
    </form>
    <?php
} elseif ($act == 'save_stok') {
    $id = $_POST['id'];
    $jumlah = $_POST['jumlah'];
    $tipe = $_POST['tipe'];
    $tanggal = date('Y-m-d');
    $id_user = $_SESSION['user_id'];

    // Ambil stok lama
    $stok_lama = $conn->query("SELECT stok FROM produk WHERE id_produk = $id")->fetch_assoc()['stok'];
    
    // Hitung stok baru
    if ($tipe == 'masuk') {
        $stok_baru = $stok_lama + $jumlah;
    } else {
        if ($jumlah > $stok_lama) {
            $_SESSION['error'] = "Stok tidak mencukupi untuk dikeluarkan!";
            header("Location: index.php?page=produk");
            exit();
        }
        $stok_baru = $stok_lama - $jumlah;
    }

    // Update stok di tabel produk
    $stmt1 = $conn->prepare("UPDATE produk SET stok = ? WHERE id_produk = ?");
    $stmt1->bind_param("ii", $stok_baru, $id);
    $stmt1->execute();

    // Catat di barang_masuk_keluar
    $stmt2 = $conn->prepare("INSERT INTO barang_masuk_keluar (id_produk, tipe, jumlah, tanggal, id_user) VALUES (?, ?, ?, ?, ?)");
    $stmt2->bind_param("isisi", $id, $tipe, $jumlah, $tanggal, $id_user);
    $stmt2->execute();

    $_SESSION['success'] = "Stok berhasil diperbarui!";
    header("Location: index.php?page=produk");

} elseif ($act == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM produk WHERE id_produk = $id");
    $_SESSION['success'] = "Produk berhasil dihapus!";
    header("Location: index.php?page=produk");
}
?>