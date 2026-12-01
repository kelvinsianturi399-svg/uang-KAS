
<?php
include 'config/koneksi.php';

$query = mysqli_query($conn,
    "SELECT transaksi.*, anggota.nama
     FROM transaksi
     LEFT JOIN anggota
     ON transaksi.anggota_id = anggota.id
     ORDER BY transaksi.tanggal DESC, transaksi.id DESC"
);
?>

<h2>Laporan Keuangan Kas</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Tanggal</th>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['tanggal']) ?></td>
        <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['jenis']) ?></td>
        <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
        <td><?= htmlspecialchars($row['keterangan']) ?></td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="dashboard.php">Kembali ke Dashboard</a>
