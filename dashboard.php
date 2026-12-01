
<?php
include 'config/koneksi.php';

$masuk = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(jumlah),0) AS total
     FROM transaksi WHERE jenis='masuk'"
))['total'];

$keluar = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(jumlah),0) AS total
     FROM transaksi WHERE jenis='keluar'"
))['total'];

$saldo = $masuk - $keluar;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Uang Kas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>APLIKASI UANG KAS</h1>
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
        <h3>Saldo Kas</h3>
        <h2>Rp <?= number_format($saldo,0,',','.') ?></h2>
    </div>

    <hr>

    <a href="anggota.php">Data Anggota</a><br><br>
    <a href="pembayaran.php">Pembayaran Kas</a><br><br>
    <a href="pengeluaran.php">Pengeluaran Kas</a><br><br>
    <a href="laporan.php">Laporan Kas</a>
</div>

</body>
</html>
