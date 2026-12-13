<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH PENDAFTARAN
if (isset($_POST['tambah'])) {
    $pasien = (int) $_POST['id_pasien'];
    $dokter = (int) $_POST['id_dokter'];
    $poli = (int) $_POST['id_poli'];
    $tanggal = $_POST['tanggal_daftar'];
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $status = "Menunggu";

    $query = "INSERT INTO pendaftaran
              (id_pasien, id_dokter, id_poli, tanggal_daftar, keluhan, status)
              VALUES ($pasien, $dokter, $poli, '$tanggal', '$keluhan', '$status')";

    mysqli_query($conn, $query);

    header("Location: pendaftaran.php");
    exit;
}

// HAPUS PENDAFTARAN
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM pendaftaran WHERE id_pendaftaran = $id");

    header("Location: pendaftaran.php");
    exit;
}

// DATA PASIEN, DOKTER, DAN POLI
$pasien = mysqli_query($conn, "SELECT * FROM pasien ORDER BY nama_pasien ASC");
$dokter = mysqli_query($conn, "SELECT * FROM dokter ORDER BY nama_dokter ASC");
$poli = mysqli_query($conn, "SELECT * FROM poli ORDER BY nama_poli ASC");

// DATA PENDAFTARAN
$data = mysqli_query($conn, "
    SELECT pendaftaran.*,
           pasien.nama_pasien,
           dokter.nama_dokter,
           poli.nama_poli
    FROM pendaftaran
    JOIN pasien ON pendaftaran.id_pasien = pasien.id_pasien
    JOIN dokter ON pendaftaran.id_dokter = dokter.id_dokter
    JOIN poli ON pendaftaran.id_poli = poli.id_poli
    ORDER BY pendaftaran.id_pendaftaran DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Pasien - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Pendaftaran Pasien</h2>
    <p class="subtitle">Manajemen pendaftaran pasien RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Formulir Pendaftaran</h3>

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
                    <label>Poli Tujuan</label>
                    <select name="id_poli" required>
                        <option value="">Pilih Poli</option>

                        <?php while ($pl = mysqli_fetch_assoc($poli)) : ?>
                            <option value="<?= $pl['id_poli'] ?>">
                                <?= htmlspecialchars($pl['nama_poli']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pendaftaran</label>
                    <input type="date" name="tanggal_daftar"
                           value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label>Keluhan Pasien</label>
                    <textarea name="keluhan"
                              placeholder="Masukkan keluhan pasien"></textarea>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Daftarkan Pasien
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Daftar Pendaftaran</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Poli</th>
                <th>Tanggal</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_pendaftaran'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_daftar']) ?></td>
                <td><?= htmlspecialchars($row['keluhan']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>

                <td>
                    <a class="btn-hapus"
                       href="pendaftaran.php?hapus=<?= $row['id_pendaftaran'] ?>"
                       onclick="return confirm('Hapus pendaftaran ini?')">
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