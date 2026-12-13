<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// TAMBAH JADWAL
if (isset($_POST['tambah'])) {
    $dokter = (int) $_POST['id_dokter'];
    $poli = (int) $_POST['id_poli'];
    $hari = mysqli_real_escape_string($conn, $_POST['hari']);
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];

    $query = "INSERT INTO jadwal_dokter
              (id_dokter, id_poli, hari, jam_mulai, jam_selesai)
              VALUES ($dokter, $poli, '$hari', '$mulai', '$selesai')";

    mysqli_query($conn, $query);

    header("Location: jadwal.php");
    exit;
}

// HAPUS JADWAL
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM jadwal_dokter WHERE id_jadwal = $id");

    header("Location: jadwal.php");
    exit;
}

// DATA DOKTER DAN POLI
$dokter = mysqli_query($conn, "SELECT * FROM dokter ORDER BY nama_dokter ASC");
$poli = mysqli_query($conn, "SELECT * FROM poli ORDER BY nama_poli ASC");

// DATA JADWAL
$data = mysqli_query($conn, "
    SELECT jadwal_dokter.*, dokter.nama_dokter, poli.nama_poli
    FROM jadwal_dokter
    JOIN dokter ON jadwal_dokter.id_dokter = dokter.id_dokter
    JOIN poli ON jadwal_dokter.id_poli = poli.id_poli
    ORDER BY jadwal_dokter.id_jadwal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Dokter - RS Haromaini Medika</title>
    <link rel="stylesheet" href="../css/pasien.css">
</head>

<body>

<div class="container">

    <h2>Jadwal Dokter</h2>
    <p class="subtitle">Manajemen jadwal praktik dokter RS Haromaini Medika</p>

    <div class="form-card">

        <h3>Tambah Jadwal Praktik</h3>

        <form method="POST">

            <div class="form-grid">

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
                    <label>Poli</label>
                    <select name="id_poli" required>
                        <option value="">Pilih Poli</option>

                        <?php while ($p = mysqli_fetch_assoc($poli)) : ?>
                            <option value="<?= $p['id_poli'] ?>">
                                <?= htmlspecialchars($p['nama_poli']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Hari Praktik</label>
                    <select name="hari" required>
                        <option value="">Pilih Hari</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                        <option>Minggu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" required>
                </div>

                <div class="form-group">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" required>
                </div>

            </div>

            <button type="submit" name="tambah" class="btn-simpan">
                + Simpan Jadwal
            </button>

        </form>

    </div>

    <div class="table-card">

        <h3>Daftar Jadwal Praktik</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Dokter</th>
                <th>Poli</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $row['id_jadwal'] ?></td>
                <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                <td><?= htmlspecialchars($row['hari']) ?></td>
                <td><?= htmlspecialchars($row['jam_mulai']) ?></td>
                <td><?= htmlspecialchars($row['jam_selesai']) ?></td>

                <td>
                    <a class="btn-hapus"
                       href="jadwal.php?hapus=<?= $row['id_jadwal'] ?>"
                       onclick="return confirm('Hapus jadwal ini?')">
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