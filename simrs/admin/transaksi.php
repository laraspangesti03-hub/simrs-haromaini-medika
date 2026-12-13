<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH TRANSAKSI
if (isset($_POST['tambah'])) {
    $id_pasien = (int) $_POST['id_pasien'];
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_transaksi']);
    $total = (float) $_POST['total_bayar'];
    $status = mysqli_real_escape_string($conn, $_POST['status_pembayaran']);

    $query = "INSERT INTO transaksi
              (id_pasien, tanggal_transaksi, total_bayar, status_pembayaran)
              VALUES ($id_pasien, '$tanggal', $total, '$status')";

    mysqli_query($conn, $query);

    header("Location: transaksi.php");
    exit;
}

// HAPUS TRANSAKSI
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = $id");

    header("Location: transaksi.php");
    exit;
}

// DATA PASIEN
$pasien = mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama_pasien ASC");

// DATA TRANSAKSI
$data = mysqli_query($conn, "
    SELECT transaksi.*, pasien.nama_pasien
    FROM transaksi
    JOIN pasien ON transaksi.id_pasien = pasien.id_pasien
    ORDER BY transaksi.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Pembayaran - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Transaksi Pembayaran</h2>
    <p class="subtitle">Manajemen pembayaran pasien RS Haromaini Medika</p>

    <div class="form-card">
        <h3>Tambah Transaksi Baru</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Pasien</label>
                    <select name="id_pasien" required>
                        <option value="">-- Pilih Pasien --</option>

                        <?php while ($p = mysqli_fetch_assoc($pasien)) : ?>
                            <option value="<?= $p['id_pasien'] ?>">
                                <?= htmlspecialchars($p['nama_pasien']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi" required>
                </div>

                <div class="form-group">
                    <label>Total Pembayaran (Rp)</label>
                    <input type="number" name="total_bayar"
                           min="0" placeholder="Masukkan total pembayaran" required>
                </div>

                <div class="form-group">
                    <label>Status Pembayaran</label>
                    <select name="status_pembayaran" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Lunas">Belum Lunas</option>
                        <option value="Lunas">Lunas</option>
                    </select>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Transaksi
            </button>

        </form>
    </div>

    <div class="table-card">
        <h3>Daftar Transaksi Pembayaran</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Tanggal</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>
            <tr>
                <td><?= $row['id_transaksi'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= $row['tanggal_transaksi'] ?></td>
                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
                <td>
                    <a class="btn-hapus"
                       href="transaksi.php?hapus=<?= $row['id_transaksi'] ?>"
                       onclick="return confirm('Hapus transaksi ini?')">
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