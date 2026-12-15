<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: ./login.php');
    exit;
}

include "./koneksi.php";

$user_id = $_SESSION['user_id'];
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['bayar'])) {
        $id_tagihan = $_POST['id_tagihan'];
        $metode = $_POST['metode'];
        $tanggal_bayar = date("Y-m-d H:i:s");

        $sql = "UPDATE tagihan SET status = 'Lunas', tanggal_bayar = '$tanggal_bayar', metode_bayar = '$metode'
                WHERE id = '$id_tagihan' AND user_id = '$user_id' AND status = 'Belum Dibayar'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['pesan_sukses_tagihan'] = "Pembayaran berhasil! Terima kasih.";
            header('Location: ./tagihan.php');
            exit;
        }
    }
}

if (isset($_SESSION['pesan_sukses_tagihan'])) {
    $pesan_sukses = $_SESSION['pesan_sukses_tagihan'];
    unset($_SESSION['pesan_sukses_tagihan']);
}

$q_aktif = $conn->query("SELECT * FROM tagihan WHERE user_id = '$user_id' AND status = 'Belum Dibayar' ORDER BY id DESC LIMIT 1");
$d_aktif = $q_aktif->fetch_assoc();

$q_riwayat = $conn->query("SELECT * FROM tagihan WHERE user_id = '$user_id' AND status = 'Lunas' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tagihan - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/tagihan.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="top-box">
            <div>
                <h2>Tagihan Kost</h2>
                <p>Kelola pembayaran bulanan kamu di sini</p>
            </div>
            <div class="status-box" style="background-color: #F5E1E4;">
                <small>Total Tunggakan</small>
                <div style="font-weight: bold; margin-top: 2px;">
                    <?= $d_aktif ? 'Rp ' . number_format($d_aktif['jumlah'], 0, ',', '.') : 'Rp 0' ?>
                </div>
            </div>
        </div>

        <?php if($pesan_sukses): ?>
            <div class="alert alert-success"><?= $pesan_sukses ?></div>
        <?php endif; ?>

        <div class="layout-grid">
            <div class="panel">
                <h3>Detail Tagihan</h3>

                <?php if($d_aktif): ?>
                    <div class="bill-box-full" style="flex-direction: column; align-items: flex-start; padding: 20px;">
                        <span class="bill-label">Tagihan Bulan Ini</span>
                        <div class="bill-amount" style="font-size: 2rem; margin: 10px 0;">Rp <?= number_format($d_aktif['jumlah'], 0, ',', '.') ?></div>
                        <span class="bill-status" style="color: #D97706;">Status: Belum Dibayar</span>
                        <small style="color: #64748B; margin-top: 5px;">Jatuh Tempo: <?= date('d M Y', strtotime($d_aktif['jatuh_tempo'])) ?></small>
                    </div>

                    <form action="" method="POST" style="margin-top: 20px;">
                        <input type="hidden" name="id_tagihan" value="<?= $d_aktif['id'] ?>">
                        <div class="form-group">
                            <label>Pilih Metode Pembayaran</label>
                            <select name="metode" required>
                                <option value="Virtual Account BCA">Virtual Account BCA</option>
                                <option value="Virtual Account Mandiri">Virtual Account Mandiri</option>
                                <option value="QRIS">QRIS (GoPay/OVO/Dana)</option>
                                <option value="Tunai (Datang ke Kantor)">Tunai (Datang ke Kantor)</option>
                            </select>
                        </div>
                        <button type="submit" name="bayar" class="btn-primary full-width">Bayar Sekarang</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-success">Tidak ada tagihan yang belum dibayar.</div>
                <?php endif; ?>
            </div>

            <div class="panel">
                <h3>Riwayat Pembayaran</h3>
                <ul class="riwayat">
                    <?php if($q_riwayat->num_rows == 0): ?>
                        <li>Belum ada riwayat pembayaran.</li>
                    <?php else: ?>
                        <?php while($rt = $q_riwayat->fetch_assoc()): ?>
                            <li>
                                <b>Rp <?= number_format($rt['jumlah'], 0, ',', '.') ?></b>
                                <span style="float: right; color: #065F46; font-weight: bold;">LUNAS</span><br>
                                <small><?= date('d M Y - H:i', strtotime($rt['tanggal_bayar'])) ?> · <?= htmlspecialchars($rt['metode_bayar']) ?></small><br>
                                <small style="font-size: 11px; color: #94A3B8;">ID: <?= $rt['id'] ?></small>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>