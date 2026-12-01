
<?php
include 'config/koneksi.php';

// Tambah anggota
if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO anggota (nama, kelas) VALUES (?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "ss", $nama, $kelas);
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

// Hapus anggota
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM anggota WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

// Ambil data untuk diedit
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM anggota WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $edit = mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    );
}

// Update anggota
if (isset($_POST['update'])) {

    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    $stmt = mysqli_prepare($conn,
        "UPDATE anggota SET nama = ?, kelas = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ssi", $nama, $kelas, $id);
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

// Tampilkan anggota
$data = mysqli_query($conn,
    "SELECT * FROM anggota ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>DATA ANGGOTA</h1>

    <h3><?= $edit ? 'Edit Anggota' : 'Tambah Anggota' ?></h3>

    <form method="POST">

        <?php if ($edit) { ?>
            <input type="hidden" name="id"
                value="<?= $edit['id'] ?>">
        <?php } ?>

        <label>Nama Anggota</label>
        <input type="text" name="nama"
            placeholder="Masukkan nama"
            value="<?= htmlspecialchars($edit['nama'] ?? '') ?>"
            required>

        <br><br>

        <label>Kelas</label>
        <input type="text" name="kelas"
            placeholder="Masukkan kelas"
            value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>"
            required>

        <br><br>

        <?php if ($edit) { ?>

            <button type="submit" name="update">
                Update Anggota
            </button>

            <a href="anggota.php">Batal</a>

        <?php } else { ?>

            <button type="submit" name="tambah">
                Tambah Anggota
            </button>

        <?php } ?>

    </form>

    <hr>

    <h3>Daftar Anggota</h3>

    <table border="1" cellpadding="10" width="100%">

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?= htmlspecialchars($row['nama']) ?>
            </td>

            <td>
                <?= htmlspecialchars($row['kelas']) ?>
            </td>

            <td>
                <a href="anggota.php?edit=<?= $row['id'] ?>">
                    Edit
                </a>

                |

                <a href="anggota.php?hapus=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Kembali ke Dashboard</a>

</div>

</body>
</html>
