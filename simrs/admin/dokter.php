<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH DOKTER
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_dokter']);
    $spesialisasi = mysqli_real_escape_string($conn, $_POST['spesialisasi']);
    $telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = "INSERT INTO dokter (nama_dokter, spesialisasi, no_telepon, alamat)
              VALUES ('$nama', '$spesialisasi', '$telepon', '$alamat')";

    mysqli_query($conn, $query);

    header("Location: dokter.php");
    exit;
}

// HAPUS DOKTER
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM dokter WHERE id_dokter = $id");

    header("Location: dokter.php");
    exit;
}

// AMBIL DATA DOKTER
$data = mysqli_query($conn, "SELECT * FROM dokter ORDER BY id_dokter DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Data Dokter</h2>
    <p class="subtitle">Manajemen data dokter RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Tambah Dokter Baru</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Dokter</label>
                    <input type="text" name="nama_dokter"
                           placeholder="Masukkan nama dokter" required>
                </div>

                <div class="form-group">
                    <label>Spesialisasi</label>
                    <input type="text" name="spesialisasi"
                           placeholder="Contoh: Dokter Umum" required>
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telepon"
                           placeholder="Masukkan nomor telepon">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              placeholder="Masukkan alamat dokter"></textarea>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Dokter
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Daftar Dokter</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_dokter'] ?></td>
                <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                <td><?= htmlspecialchars($row['spesialisasi']) ?></td>
                <td><?= htmlspecialchars($row['no_telepon']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>

                <td>
                    <a class="btn-hapus"
                       href="dokter.php?hapus=<?= $row['id_dokter'] ?>"
                       onclick="return confirm('Hapus data dokter ini?')">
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