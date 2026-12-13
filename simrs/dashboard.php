<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// MENGHITUNG TOTAL DATA
$total_pasien = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pasien"))['total'];
$total_dokter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM dokter"))['total'];
$total_obat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM obat"))['total'];
$total_pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftaran"))['total'];
$total_rekam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rekam_medis"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Haromaini Medika</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <h2>✚ HAROMAINI</h2>
            <p>MEDIKA HOSPITAL</p>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php" class="active">▦ Dashboard</a>
        <a href="admin/pasien.php">♙ Data Pasien</a>
        <a href="admin/dokter.php">♧ Data Dokter</a>
        <a href="admin/poli.php">✚ Data Poli</a>
        <a href="admin/jadwal.php">▦ Jadwal Dokter</a>

        <p class="menu-title">PELAYANAN</p>

        <a href="admin/pendaftaran.php">▤ Pendaftaran</a>
        <a href="admin/rekam_medis.php">▧ Rekam Medis</a>

        <p class="menu-title">FARMASI & KEUANGAN</p>

        <a href="admin/obat.php">▣ Data Obat</a>
        <a href="admin/transaksi.php">▤ Transaksi Pembayaran</a>
        <a href="admin/laporan.php">▧ Laporan SIMRS</a>

        <div class="sidebar-bottom">
            <a href="index.php">← Kembali ke Website</a>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang di SIMRS Haromaini Medika</p>
            </div>

            <div class="datetime">
                <div id="tanggal"></div>
                <div id="jam"></div>
            </div>

            <div class="admin-profile">
                Administrator
                <a href="logout.php" class="btn-logout"
                   onclick="return confirm('Yakin ingin keluar?')">
                    Logout
                </a>
            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">
            <h2>Selamat Datang, Admin!</h2>
            <p>
                Kelola informasi dan pelayanan rumah sakit
                melalui satu sistem yang terintegrasi.
            </p>
        </section>

        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <p>Total Pasien</p>
                <h2><?= $total_pasien ?></h2>
                <span>Data pasien terdaftar</span>
            </div>

            <div class="stat-card">
                <p>Total Dokter</p>
                <h2><?= $total_dokter ?></h2>
                <span>Dokter rumah sakit</span>
            </div>

            <div class="stat-card">
                <p>Total Pendaftaran</p>
                <h2><?= $total_pendaftaran ?></h2>
                <span>Pendaftaran pasien</span>
            </div>

            <div class="stat-card">
                <p>Total Obat</p>
                <h2><?= $total_obat ?></h2>
                <span>Jenis obat tersedia</span>
            </div>

            <div class="stat-card">
                <p>Total Rekam Medis</p>
                <h2><?= $total_rekam ?></h2>
                <span>Data pemeriksaan pasien</span>
            </div>

            <div class="stat-card">
                <p>Total Transaksi</p>
                <h2><?= $total_transaksi ?></h2>
                <span>Transaksi pembayaran</span>
            </div>

        </section>

        <!-- INFORMASI SISTEM -->
        <section class="dashboard-info">
            <h3>Informasi Sistem</h3>
            <p>
                Sistem Informasi Manajemen Rumah Sakit (SIMRS)
                RS Haromaini Medika digunakan untuk membantu
                pengelolaan administrasi dan pelayanan rumah sakit.
            </p>
        </section>

        <!-- FOOTER -->
        <footer class="dashboard-footer">
            © 2026 RS Haromaini Medika
        </footer>

    </main>

</div>

<script>
function updateWaktu() {
    const sekarang = new Date();

    document.getElementById('tanggal').innerHTML =
        sekarang.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

    document.getElementById('jam').innerHTML =
        sekarang.toLocaleTimeString('id-ID');
}

updateWaktu();
setInterval(updateWaktu, 1000);
</script>

</body>
</html>