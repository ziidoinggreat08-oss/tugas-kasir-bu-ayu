<?php
// login_proses.php
require_once 'db.php';

 $username = $_POST['username'];
 $password = $_POST['password']; // Dalam kasus nyata, gunakan password_hash()

 $sql = "SELECT * FROM registrasi WHERE username = ? AND password = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("ss", $username, $password);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Izinkan login untuk semua level yang valid
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['level'] = $user['level'];
    
    header("Location: index.php?page=beranda"); // Diubah dari 'dashboard'
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: index.php?page=login");
}
 $stmt->close();
?>