<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: ./login.php');
    exit;
}

include "./koneksi.php";

$user_id = $_SESSION['user_id'];

$q_user = $conn->query("SELECT sisa_kwh FROM users WHERE id = '$user_id'");
$d_user = $q_user->fetch_assoc();
$sisa_kwh = $d_user['sisa_kwh'];

$q_tagihan = $conn->query("SELECT * FROM tagihan WHERE user_id = '$user_id' AND status = 'Belum Dibayar' ORDER BY id DESC LIMIT 1");
$d_tagihan = $q_tagihan->fetch_assoc();

$q_laundry = $conn->query("SELECT * FROM laundry WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1");
$d_laundry = $q_laundry->fetch_assoc();

$q_perbaikan = $conn->query("SELECT * FROM perbaikan WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1");
$d_perbaikan = $q_perbaikan->fetch_assoc();

$q_lf_total = $conn->query("SELECT COUNT(*) AS total FROM lost_found");
$d_lf_total = $q_lf_total->fetch_assoc();

$q_lf_terbaru = $conn->query("SELECT * FROM lost_found ORDER BY id DESC LIMIT 1");
$d_lf_terbaru = $q_lf_terbaru->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KOST IN - Home</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/home.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <section class="home-banner">
            <div class="home-welcome">
                <div class="welcome-avatar">
                    <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                </div>
                <div>
                    <h1>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
                    <p>Kamar <?= htmlspecialchars($_SESSION['nokamar']) ?> - Kost Bahagia</p>
                </div>
            </div>

            <div class="bill-box">
                <div>
                    <span class="bill-label">Tagihan Bulan Ini</span>
                    <div class="bill-amount">Rp <?= $d_tagihan ? number_format($d_tagihan['jumlah'], 0, ',', '.') : '0' ?></div>
                    <span class="bill-status"><?= $d_tagihan ? 'Belum Dibayar' : 'Lunas' ?></span>
                </div>
                <a href="./tagihan.php" class="btn-primary">Bayar Sekarang</a>
            </div>
        </section>

        <section class="feature-grid">
            <div class="feature-card card-yellow">
                <div class="feature-header">
                    <div class="feature-icon">⚡</div>
                    <h3>Isi Token Listrik</h3>
                </div>
                <div class="feature-body">
                    <strong>Sisa Daya: <?= $sisa_kwh ?> kWh</strong>
                    <span>(Estimasi 3 hari)</span>
                </div>
                <a href="./token-listrik.php" class="btn-primary full-width text-center">Isi Sekarang</a>
            </div>

            <div class="feature-card card-blue">
                <div class="feature-header">
                    <div class="feature-icon">🧺</div>
                    <h3>Layanan Laundry</h3>
                </div>
                <div class="feature-body">
                    <strong><?= $d_laundry ? 'Terakhir: ' . htmlspecialchars($d_laundry['paket']) : 'Belum ada pesanan' ?></strong>
                    <span><?= $d_laundry ? 'Jemput: ' . htmlspecialchars($d_laundry['jadwal_jemput']) : '(Silakan pesan)' ?></span>
                </div>
                <a href="./laundry.php" class="btn-primary full-width text-center">Cek Riwayat</a>
            </div>

            <div class="feature-card card-orange">
                <div class="feature-header">
                    <div class="feature-icon">🔧</div>
                    <h3>Laporan Perbaikan</h3>
                </div>
                <div class="feature-body">
                    <strong>Status: <?= $d_perbaikan ? htmlspecialchars($d_perbaikan['status']) : 'Tidak Ada' ?></strong>
                    <span>Masalah: <?= $d_perbaikan ? htmlspecialchars($d_perbaikan['masalah']) : '-' ?></span>
                </div>
                <a href="./perbaikan.php" class="btn-primary full-width text-center">Lapor Masalah</a>
            </div>

            <div class="feature-card card-pink">
                <div class="feature-header">
                    <div class="feature-icon">🔍</div>
                    <h3>Lost &amp; Found</h3>
                </div>
                <div class="feature-body">
                    <strong>Total Item: <?= $d_lf_total['total'] ?> Item</strong>
                    <span>Terbaru: <?= $d_lf_terbaru ? htmlspecialchars($d_lf_terbaru['nama_barang']) . ' (' . htmlspecialchars($d_lf_terbaru['lokasi']) . ')' : '-' ?></span>
                </div>
                <a href="./lostnfound.php" class="btn-primary full-width text-center">Cek Detail</a>
            </div>
        </section>

        <div style="margin-top: 40px; text-align: center;">
            <form action="./logout.php" method="POST">
                <button type="submit" class="btn-primary" style="background-color: #d9534f; border: none; cursor: pointer;">Logout</button>
            </form>
        </div>
    </main>
</body>
</html>