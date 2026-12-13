<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH REKAM MEDIS
if (isset($_POST['tambah'])) {
    $pasien = (int) $_POST['id_pasien'];
    $dokter = (int) $_POST['id_dokter'];
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $tindakan = mysqli_real_escape_string($conn, $_POST['tindakan']);

    $query = "INSERT INTO rekam_medis
              (id_pasien, id_dokter, tanggal_pemeriksaan, diagnosis, tindakan)
              VALUES ($pasien, $dokter, '$tanggal', '$diagnosis', '$tindakan')";

    mysqli_query($conn, $query);

    header("Location: rekam_medis.php");
    exit;
}

// HAPUS REKAM MEDIS
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM rekam_medis WHERE id_rekam_medis = $id");

    header("Location: rekam_medis.php");
    exit;
}

// DATA PASIEN DAN DOKTER
$pasien = mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama_pasien ASC");
$dokter = mysqli_query($conn, "SELECT * FROM dokter ORDER BY nama_dokter ASC");

// DATA REKAM MEDIS
$data = mysqli_query($conn, "
    SELECT rekam_medis.*,
           pasien.nama_pasien,
           dokter.nama_dokter
    FROM rekam_medis
    JOIN pasien ON rekam_medis.id_pasien = pasien.id_pasien
    JOIN dokter ON rekam_medis.id_dokter = dokter.id_dokter
    ORDER BY rekam_medis.id_rekam_medis DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Rekam Medis</h2>
    <p class="subtitle">Pencatatan pemeriksaan RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Tambah Rekam Medis</h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Pasien</label>
                    <select name="id_pasien" required>
                        <option value="">Pilih Pasien</option>

                        <?php while ($p = mysqli_fetch_assoc($pasien)) : ?>
                            <option value="<?= $p['id_pasien'] ?>">
                                <?= htmlspecialchars($p['nama_pasien']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Dokter</label>
                    <select name="id_dokter" required>
                        <option value="">Pilih Dokter</option>

                        <?php while ($d = mysqli_fetch_assoc($dokter)) : ?>
                            <option value="<?= $d['id_dokter'] ?>">
                                <?= htmlspecialchars($d['nama_dokter']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_pemeriksaan"
                           value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label>Diagnosis</label>
                    <textarea name="diagnosis"
                              placeholder="Masukkan diagnosis simulasi" required></textarea>
                </div>

                <div class="form-group">
                    <label>Tindakan Medis</label>
                    <textarea name="tindakan"
                              placeholder="Masukkan tindakan simulasi" required></textarea>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Rekam Medis
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Riwayat Pemeriksaan</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Tanggal</th>
                <th>Diagnosis</th>
                <th>Tindakan</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_rekam_medis'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_pemeriksaan']) ?></td>
                <td><?= htmlspecialchars($row['diagnosis']) ?></td>
                <td><?= htmlspecialchars($row['tindakan']) ?></td>

                <td>
                    <a class="btn-hapus"
                       href="rekam_medis.php?hapus=<?= $row['id_rekam_medis'] ?>"
                       onclick="return confirm('Hapus rekam medis simulasi ini?')">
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