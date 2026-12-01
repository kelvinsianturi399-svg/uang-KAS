
<?php
include 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $anggota = (int) $_POST['anggota'];
    $jumlah = (int) $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $keterangan = "Pembayaran uang kas";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO transaksi
        (anggota_id, jenis, jumlah, keterangan, tanggal)
        VALUES (?, 'masuk', ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "iiss",
        $anggota, $jumlah, $keterangan, $tanggal
    );

    mysqli_stmt_execute($stmt);

    header("Location: pembayaran.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pembayaran Kas</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    background: white;
    width: 100%;
    max-width: 420px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #1e3a8a;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 15px;
    outline: none;
}

input:focus, select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}

button {
    width: 100%;
    padding: 13px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.back {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #2563eb;
    text-decoration: none;
}

.back:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="container">

    <h2>Tambah Pembayaran Kas</h2>
    <p class="subtitle">
        Masukkan data pembayaran kas anggota
    </p>

    <form action="" method="POST">

        <div class="form-group">
            <label>Nama Anggota</label>
            <select name="anggota" required>
                <option value="Andi">Andi</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Pembayaran</label>
            <input type="number" name="jumlah"
                   placeholder="Masukkan jumlah pembayaran"
                   min="1" required>
        </div>

        <div class="form-group">
            <label>Tanggal Pembayaran</label>
            <input type="date" name="tanggal"
                   value="2026-11-30" required>
        </div>

        <button type="submit">
            Simpan Pembayaran
        </button>

    </form>

    <a href="dashboard.php" class="back">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
