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
    $jenis = $_POST['jenis'];
    $barang = trim($_POST['barang']);
    $detail = trim($_POST['detail']);
    $lokasi = trim($_POST['lokasi']);
    $kontak = trim($_POST['kontak']);

    $jenis_valid = ['Ditemukan', 'Dicari'];

    if (!in_array($jenis, $jenis_valid)) {
        $pesan = "Jenis laporan tidak valid!";
    } else if (empty($barang) || empty($detail) || empty($lokasi) || empty($kontak)) {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $tanggal_lapor = date("Y-m-d H:i:s");

        $q_max = $conn->query("SELECT MAX(id) AS max_id FROM lost_found");
        $d_max = $q_max->fetch_assoc();
        $angka = $d_max['max_id'] ? (int)substr($d_max['max_id'], 2) + 1 : 1;
        $id_baru = 'LF' . str_pad($angka, 3, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO lost_found (id, user_id, jenis, nama_barang, detail_barang, lokasi, kontak, tanggal_lapor)
                VALUES ('$id_baru', '$user_id', '$jenis', '$barang', '$detail', '$lokasi', '$kontak', '$tanggal_lapor')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['pesan_sukses_lf'] = "Laporan berhasil ditambahkan!";
            header('Location: ./lostnfound.php');
            exit;
        } else {
            $pesan = "Gagal menyimpan laporan.";
        }
    }
}

if (isset($_SESSION['pesan_sukses_lf'])) {
    $pesan_sukses = $_SESSION['pesan_sukses_lf'];
    unset($_SESSION['pesan_sukses_lf']);
}

$q_total = $conn->query("SELECT COUNT(*) AS total FROM lost_found");
$d_total = $q_total->fetch_assoc();

$q_daftar = $conn->query("SELECT lf.*, u.username FROM lost_found lf JOIN users u ON lf.user_id = u.id ORDER BY lf.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lost & Found - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/lostnfound.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="top-box">
            <div>
                <h2>Lost & Found</h2>
                <p>Laporkan barang yang hilang atau ditemukan</p>
            </div>
            <div class="status-box">
                <small>Total Laporan</small>
                <div><?= $d_total['total'] ?> Item</div>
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
                <h3>Buat Laporan Baru</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="jenis" required>
                            <option value="Ditemukan">Saya menemukan barang</option>
                            <option value="Dicari">Saya kehilangan barang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="barang" placeholder="Contoh: Dompet Cokelat" required>
                    </div>
                    <div class="form-group">
                        <label>Detail Barang</label>
                        <textarea name="detail" rows="3" placeholder="Ciri-ciri barang..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Dapur Lantai 1" required>
                    </div>
                    <div class="form-group">
                        <label>Kontak (No. Telp/WA)</label>
                        <input type="text" name="kontak" placeholder="Contoh: 08123456789" required>
                    </div>
                    <button type="submit" class="btn-primary full-width">Simpan Laporan</button>
                </form>
            </div>

            <div class="panel">
                <h3>Daftar Barang</h3>
                <ul class="riwayat">
                    <?php if($q_daftar->num_rows == 0): ?>
                        <li>Belum ada laporan barang.</li>
                    <?php else: ?>
                        <?php while($lf = $q_daftar->fetch_assoc()): ?>
                            <li>
                                <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-bottom: 5px; background-color: <?= $lf['jenis'] === 'Ditemukan' ? '#D1FAE5' : '#FEE2E2' ?>; color: <?= $lf['jenis'] === 'Ditemukan' ? '#065F46' : '#991B1B' ?>;">
                                    <?= htmlspecialchars($lf['jenis']) ?>
                                </span>
                                <br>
                                <b><?= htmlspecialchars($lf['nama_barang']) ?></b> (<?= htmlspecialchars($lf['lokasi']) ?>)<br>
                                <small><?= date('d M Y', strtotime($lf['tanggal_lapor'])) ?> · Oleh: <?= htmlspecialchars($lf['username']) ?> (<?= htmlspecialchars($lf['kontak']) ?>)</small>
                                <p style="margin-top: 5px; font-size: 13px; color: #475569;"><?= htmlspecialchars($lf['detail_barang']) ?></p>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>