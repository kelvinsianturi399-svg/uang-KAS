
<?php
session_start();
include 'config/koneksi.php';

// Menghitung total pemasukan
$query_masuk = mysqli_query($conn,
    "SELECT SUM(jumlah) AS total
     FROM transaksi WHERE jenis='masuk'"
);
$masuk = mysqli_fetch_assoc($query_masuk)['total'] ?? 0;

// Menghitung total pengeluaran
$query_keluar = mysqli_query($conn,
    "SELECT SUM(jumlah) AS total
     FROM transaksi WHERE jenis='keluar'"
);
$keluar = mysqli_fetch_assoc($query_keluar)['total'] ?? 0;

// Menghitung saldo
$saldo = $masuk - $keluar;

// Menghitung jumlah anggota
$query_anggota = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM anggota"
);
$total_anggota = mysqli_fetch_assoc($query_anggota)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Uang Kas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>APLIKASI UANG KAS</h1>
    <p>Selamat datang di sistem informasi uang kas</p>

    <hr>

    <h2>Dashboard</h2>

    <div class="card">
        <h3>Total Pemasukan</h3>
        <h2>Rp <?= number_format($masuk,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Total Pengeluaran</h3>
        <h2>Rp <?= number_format($keluar,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Total Saldo</h3>
        <h2>Rp <?= number_format($saldo,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Jumlah Anggota</h3>
        <h2><?= $total_anggota ?> Orang</h2>
    </div>

    <hr>

    <h2>Menu Aplikasi</h2>

    <p><a href="anggota.php">Data Anggota</a></p>
    <p><a href="pembayaran.php">Pembayaran Kas</a></p>
    <p><a href="pengeluaran.php">Pengeluaran Kas</a></p>
    <p><a href="laporan.php">Laporan Kas</a></p>

</div>

</body>
</html>
