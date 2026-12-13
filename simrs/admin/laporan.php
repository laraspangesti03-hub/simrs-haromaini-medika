<?php
require_once '../config/cek_login.php';
include '../config/koneksi.php';

// MENGHITUNG TOTAL DATA
$total_pasien = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pasien"))['total'];

$total_dokter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM dokter"))['total'];

$total_pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftaran"))['total'];

$total_rekam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rekam_medis"))['total'];

$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'];

// DATA PENDAFTARAN
$pendaftaran = mysqli_query($conn, "
    SELECT pendaftaran.*, pasien.nama_pasien, dokter.nama_dokter, poli.nama_poli
    FROM pendaftaran
    JOIN pasien ON pendaftaran.id_pasien = pasien.id_pasien
    JOIN dokter ON pendaftaran.id_dokter = dokter.id_dokter
    JOIN poli ON pendaftaran.id_poli = poli.id_poli
    ORDER BY pendaftaran.id_pendaftaran DESC
");

// DATA TRANSAKSI
$transaksi = mysqli_query($conn, "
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan SIMRS | Haromaini Medika</title>

    <link rel="stylesheet" href="../css/pasien.css">

    <style>
        body {
            background: #FAF5F5;
        }

        h2 {
            color: #5B1028;
        }

        .laporan-statistik {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 18px;
            margin: 25px 0;
        }

        .laporan-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border-left: 5px solid #A7193F;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .laporan-card p {
            color: #777;
            margin-bottom: 10px;
        }

        .laporan-card h2 {
            font-size: 28px;
        }

        .judul-laporan {
            margin-bottom: 18px;
            color: #5B1028;
        }

        .btn-cetak {
            background: #800F2F;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .btn-cetak:hover {
            background: #5B1028;
        }

        @media print {
            .btn-cetak, .btn-kembali {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Laporan Sistem Informasi Rumah Sakit</h2>

    <p class="subtitle">
        Rekapitulasi data RS Haromaini Medika
    </p>

    <button class="btn-cetak" onclick="window.print()">
        Cetak Laporan
    </button>

    <h3 class="judul-laporan">Ringkasan Data</h3>

    <div class="laporan-statistik">

        <div class="laporan-card">
            <p>Total Pasien</p>
            <h2><?= $total_pasien ?></h2>
        </div>

        <div class="laporan-card">
            <p>Total Dokter</p>
            <h2><?= $total_dokter ?></h2>
        </div>

        <div class="laporan-card">
            <p>Total Pendaftaran</p>
            <h2><?= $total_pendaftaran ?></h2>
        </div>

        <div class="laporan-card">
            <p>Total Rekam Medis</p>
            <h2><?= $total_rekam ?></h2>
        </div>

        <div class="laporan-card">
            <p>Total Transaksi</p>
            <h2><?= $total_transaksi ?></h2>
        </div>

    </div>

    <div class="table-card">

        <h3 class="judul-laporan">Laporan Pendaftaran Pasien</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Dokter</th>
                <th>Poli</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($pendaftaran)) : ?>
            <tr>
                <td><?= $row['id_pendaftaran'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                <td><?= $row['tanggal_daftar'] ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
            <?php endwhile; ?>

        </table>

    </div>

    <br>

    <div class="table-card">

        <h3 class="judul-laporan">Laporan Transaksi Pembayaran</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Tanggal</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($transaksi)) : ?>
            <tr>
                <td><?= $row['id_transaksi'] ?></td>
                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                <td><?= $row['tanggal_transaksi'] ?></td>
                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
            </tr>
            <?php endwhile; ?>

        </table>

    </div>

    <br>

    <a href="../dashboard.php" class="btn-kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>