<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH PASIEN
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pasien']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $jk = $_POST['jenis_kelamin'];
    $tanggal = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);

    $query = "INSERT INTO pasien
    (nama_pasien, nik, jenis_kelamin, tanggal_lahir, alamat, no_telepon)
    VALUES ('$nama', '$nik', '$jk', '$tanggal', '$alamat', '$telepon')";

    mysqli_query($conn, $query);
    header("Location: pasien.php");
    exit;
}

// HAPUS PASIEN
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pasien WHERE id_pasien = $id");
    header("Location: pasien.php");
    exit;
}

// AMBIL DATA PASIEN
$data = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id_pasien DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien | Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">

    <div class="container">

    <h2>Data Pasien</h2>
    <p class="subtitle">Manajemen data pasien RS Haromaini Medika</p>

    <!-- FORM TAMBAH PASIEN -->
    <div class="form-card">

        <h3>Tambah Pasien Baru</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama_pasien"
                           placeholder="Masukkan nama pasien" required>
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik"
                           placeholder="Masukkan NIK">
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir">
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telepon"
                           placeholder="Masukkan nomor telepon">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              placeholder="Masukkan alamat pasien"></textarea>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Pasien
            </button>

        </form>

    </div>

    <!-- TABEL DAFTAR PASIEN -->
    <div class="table-card">

        <h3>Daftar Pasien</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_pasien'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= htmlspecialchars($row['nik'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['tanggal_lahir'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['no_telepon'] ?? '') ?></td>

                <td>
                    <a class="btn-hapus"
                       href="pasien.php?hapus=<?= $row['id_pasien'] ?>"
                       onclick="return confirm('Hapus data pasien ini?')">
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