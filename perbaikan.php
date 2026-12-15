<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: ./login.php');
    exit;
}

include "./koneksi.php";

$user_id = $_SESSION['user_id'];
$pesan = '';
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $masalah = trim($_POST['masalah']);
    $lokasi = trim($_POST['lokasi']);
    $detail = trim($_POST['detail']);

    if (empty($masalah) || empty($lokasi) || empty($detail)) {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $tanggal_lapor = date("Y-m-d H:i:s");

        $q_max = $conn->query("SELECT MAX(id) AS max_id FROM perbaikan");
        $d_max = $q_max->fetch_assoc();
        $angka = $d_max['max_id'] ? (int)substr($d_max['max_id'], 2) + 1 : 1;
        $id_baru = 'PB' . str_pad($angka, 3, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO perbaikan (id, user_id, masalah, lokasi, detail, status, tanggal_lapor)
                VALUES ('$id_baru', '$user_id', '$masalah', '$lokasi', '$detail', 'Menunggu', '$tanggal_lapor')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['pesan_sukses_perbaikan'] = "Laporan perbaikan berhasil dikirim!";
            header('Location: ./perbaikan.php');
            exit;
        } else {
            $pesan = "Gagal mengirim laporan.";
        }
    }
}

if (isset($_SESSION['pesan_sukses_perbaikan'])) {
    $pesan_sukses = $_SESSION['pesan_sukses_perbaikan'];
    unset($_SESSION['pesan_sukses_perbaikan']);
}

$q_riwayat = $conn->query("SELECT * FROM perbaikan WHERE user_id = '$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perbaikan - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/perbaikan.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="top-box">
            <div>
                <h2>Laporan Perbaikan</h2>
                <p>Laporkan fasilitas kost yang rusak</p>
            </div>
            <div class="status-box">
                <small>Status Laporan Terakhir</small>
                <div>Menunggu</div>
            </div>
        </div>

        <?php if($pesan_sukses): ?>
            <div class="alert alert-success"><?= $pesan_sukses ?></div>
        <?php endif; ?>

        <?php if($pesan): ?>
            <div class="alert alert-error"><?= $pesan ?></div>
        <?php endif; ?>

        <div class="layout-grid">
            <div class="panel">
                <h3>Form Laporan</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Masalah</label>
                        <input type="text" name="masalah" placeholder="Contoh: AC rusak" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Kamar 102" required>
                    </div>
                    <div class="form-group">
                        <label>Detail Kerusakan</label>
                        <textarea name="detail" rows="4" placeholder="Jelaskan detail kerusakan..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary full-width">Kirim Laporan</button>
                </form>
            </div>

            <div class="panel">
                <h3>Riwayat Laporan</h3>
                <ul class="riwayat">
                    <?php if($q_riwayat->num_rows == 0): ?>
                        <li>Belum ada laporan perbaikan.</li>
                    <?php else: ?>
                        <?php while($rp = $q_riwayat->fetch_assoc()): ?>
                            <li>
                                <b><?= htmlspecialchars($rp['masalah']) ?> (<?= htmlspecialchars($rp['lokasi']) ?>)</b><br>
                                <small><?= date('d M Y', strtotime($rp['tanggal_lapor'])) ?> · Status: <b><?= htmlspecialchars($rp['status']) ?></b></small>
                                <p style="margin-top: 5px; font-size: 13px; color: #475569;"><?= htmlspecialchars($rp['detail']) ?></p>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>