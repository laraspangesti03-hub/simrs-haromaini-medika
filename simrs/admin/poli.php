<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH POLI
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_poli']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO poli (nama_poli, keterangan)
              VALUES ('$nama', '$keterangan')";

    mysqli_query($conn, $query);

    header("Location: poli.php");
    exit;
}

// HAPUS POLI
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM poli WHERE id_poli = $id");

    header("Location: poli.php");
    exit;
}

// AMBIL DATA POLI
$data = mysqli_query($conn, "SELECT * FROM poli ORDER BY id_poli DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Poli - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Data Poli</h2>
    <p class="subtitle">Manajemen poli RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Tambah Poli Baru</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Poli</label>
                    <input type="text" name="nama_poli"
                           placeholder="Contoh: Poli Umum" required>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              placeholder="Masukkan keterangan poli"></textarea>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Poli
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Daftar Poli</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Poli</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_poli'] ?></td>
                <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                <td><?= htmlspecialchars($row['keterangan']) ?></td>

                <td>
                    <a class="btn-hapus"
                       href="poli.php?hapus=<?= $row['id_poli'] ?>"
                       onclick="return confirm('Hapus data poli ini?')">
                       Hapus
                    </a>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    </div>

    <a class="btn-kembali" href="../dashboard.php">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>