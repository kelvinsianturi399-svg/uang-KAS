 
<?php
include 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $jumlah = (int) $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);
    $tanggal = $_POST['tanggal'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO transaksi
        (anggota_id, jenis, jumlah, keterangan, tanggal)
        VALUES (NULL, 'keluar', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "iss",
        $jumlah, $keterangan, $tanggal
    );

    mysqli_stmt_execute($stmt);

    header("Location: pengeluaran.php");
    exit;
}
?>

<h2>Pengeluaran Kas</h2>

<form method="POST">
    Jumlah Pengeluaran:
    <input type="number" name="jumlah" min="1" required>

    <br><br>

    Keterangan:
    <input type="text" name="keterangan" required>

    <br><br>

    Tanggal:
    <input type="date" name="tanggal"
           value="<?= date('Y-m-d') ?>" required>

    <br><br>

    <button type="submit" name="simpan">
        Simpan Pengeluaran
    </button>
</form>

<a href="dashboard.php">Kembali</a>
