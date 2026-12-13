<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH OBAT
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_obat']);
    $stok = (int) $_POST['stok'];
    $harga = (float) $_POST['harga'];

    $query = "INSERT INTO obat (nama_obat, jenis_obat, stok, harga)
              VALUES ('$nama', '$jenis', $stok, $harga)";

    mysqli_query($conn, $query);

    header("Location: obat.php");
    exit;
}

// HAPUS OBAT
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM obat WHERE id_obat = $id");

    header("Location: obat.php");
    exit;
}

// AMBIL DATA OBAT
$data = mysqli_query($conn, "SELECT * FROM obat ORDER BY id_obat DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Obat - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Manajemen Obat</h2>
    <p class="subtitle">Pengelolaan persediaan obat RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Tambah Obat Baru</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama_obat"
                           placeholder="Masukkan nama obat" required>
                </div>

                <div class="form-group">
                    <label>Jenis Obat</label>
                    <input type="text" name="jenis_obat"
                           placeholder="Contoh: Tablet, Kapsul, Sirup" required>
                </div>

                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="stok"
                           min="0" placeholder="Masukkan jumlah stok" required>
                </div>

                <div class="form-group">
                    <label>Harga Obat (Rp)</label>
                    <input type="number" name="harga"
                           min="0" step="0.01"
                           placeholder="Masukkan harga obat" required>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Obat
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Daftar Persediaan Obat</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Obat</th>
                <th>Jenis Obat</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_obat'] ?></td>
                <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                <td><?= htmlspecialchars($row['jenis_obat']) ?></td>
                <td><?= htmlspecialchars($row['stok']) ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>

                <td>
                    <a class="btn-hapus"
                       href="obat.php?hapus=<?= $row['id_obat'] ?>"
                       onclick="return confirm('Hapus data obat ini?')">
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