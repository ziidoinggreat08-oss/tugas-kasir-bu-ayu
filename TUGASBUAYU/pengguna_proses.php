<?php
// pengguna_proses.php
require_once 'db.php';

// >>> TAMBAHKAN KEAMANAN DI SINI <<<
// Cek apakah user yang login adalah admin. Jika bukan, redirect ke beranda.
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak! Anda tidak memiliki izin untuk melakukan aksi ini.";
    header("Location: index.php?page=beranda"); // Diubah dari 'dashboard'
    exit(); // Hentikan eksekusi skrip
}

 $act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    ?>
    <h2>Tambah User Baru</h2>
    <form action="index.php?page=pengguna_proses&act=save" method="POST"> <!-- Diubah -->
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-control" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?page=pengguna" class="btn btn-secondary">Batal</a> <!-- Diubah -->
    </form>
    <?php
} elseif ($act == 'save') {
    $username = $_POST['username'];
    $password = $_POST['password']; // Dalam kasus nyata, gunakan password_hash()
    $level = $_POST['level'];

    // Cek apakah username sudah ada
    $cek_sql = "SELECT id FROM registrasi WHERE username = ?";
    $cek_stmt = $conn->prepare($cek_sql);
    $cek_stmt->bind_param("s", $username);
    $cek_stmt->execute();
    $cek_result = $cek_stmt->get_result();

    if ($cek_result->num_rows > 0) {
        $_SESSION['error'] = "Username sudah digunakan!";
    } else {
        $sql = "INSERT INTO registrasi (username, password, level) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $password, $level);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "User baru berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan user!";
        }
        $stmt->close();
    }
    $cek_stmt->close();
    header("Location: index.php?page=pengguna"); // Diubah

} elseif ($act == 'edit') {
    $id = $_GET['id'];
    $user = $conn->query("SELECT * FROM registrasi WHERE id = $id")->fetch_assoc();
    ?>
    <h2>Edit User</h2>
    <form action="index.php?page=pengguna_proses&act=update" method="POST"> <!-- Diubah -->
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru (Kosongkan jika tidak ingin diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-control" required>
                <option value="user" <?php echo ($user['level'] == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo ($user['level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php?page=pengguna" class="btn btn-secondary">Batal</a> <!-- Diubah -->
    </form>
    <?php
} elseif ($act == 'update') {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    if (!empty($password)) {
        // Update dengan password baru
        $stmt = $conn->prepare("UPDATE registrasi SET username = ?, password = ?, level = ? WHERE id = ?");
        $stmt->bind_param("sssi", $username, $password, $level, $id);
    } else {
        // Update tanpa mengubah password
        $stmt = $conn->prepare("UPDATE registrasi SET username = ?, level = ? WHERE id = ?");
        $stmt->bind_param("ssi", $username, $level, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data user berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal update user!";
    }
    $stmt->close();
    header("Location: index.php?page=pengguna"); // Diubah

} elseif ($act == 'delete') {
    $id = $_GET['id'];
    if ($id == $_SESSION['user_id']) {
        $_SESSION['error'] = "Tidak dapat menghapus akun Anda sendiri!";
    } else {
        $conn->query("DELETE FROM registrasi WHERE id = $id");
        $_SESSION['success'] = "User berhasil dihapus!";
    }
    header("Location: index.php?page=pengguna"); // Diubah
}
?>