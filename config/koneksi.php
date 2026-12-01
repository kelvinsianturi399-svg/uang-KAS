
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_uang_kas";

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur charset
mysqli_set_charset($conn, "utf8mb4");
?>
