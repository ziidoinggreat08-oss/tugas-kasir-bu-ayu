<?php
// db.php
 $host = "localhost";
 $user = "root";
 $pass = ""; // Sesuaikan dengan password database Anda
 $db_name = "db_penjualan";

 $conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>