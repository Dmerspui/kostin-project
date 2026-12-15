<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: ./login.php');
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include "./koneksi.php";

$sekarang = date('Y-m-d H:i:s');

$sql = "SELECT *, 
        CASE 
            WHEN '$sekarang' >= waktu_mulai AND '$sekarang' <= waktu_selesai THEN 1
            WHEN '$sekarang' < waktu_mulai THEN 2
            ELSE 3
        END as prioritas
        FROM informasi 
        ORDER BY prioritas ASC, waktu_mulai ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/informasi.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="home-banner" style="margin-bottom: 20px;">
            <div class="home-welcome">
                <div>
                    <h1>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
                    <p>Ini yang sedang terjadi di kost hari ini (<?= date('l, d F Y - H:i') ?> WIB)</p>
                </div>
            </div>
        </div>

        <?php if($result->num_rows == 0): ?>
            <div class="alert alert-success">Belum ada informasi terbaru.</div>
        <?php else: ?>
            <?php while($info = $result->fetch_assoc()): ?>
                
                <?php if($info['prioritas'] == 1): ?>
                    <div class="alert alert-error" style="text-align: left; border-left: 5px solid #991B1B; margin-bottom: 20px;">
                        <span style="background-color: #991B1B; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-right: 10px;">SEDANG BERLANGSUNG</span>
                        <b><?= htmlspecialchars($info['judul']) ?></b> 
                        <span style="font-size: 12px;">(<?= date('H:i', strtotime($info['waktu_mulai'])) ?> - <?= date('H:i', strtotime($info['waktu_selesai'])) ?> WIB)</span>
                        <p style="margin-top: 8px; font-size: 14px;"><?= htmlspecialchars($info['isi']) ?></p>
                    </div>
                <?php else: ?>
                    <div class="info-box">
                        <span style="color: #64748B; font-size: 12px; font-weight: bold;">
                            <?= htmlspecialchars($info['tipe']) ?> · 
                            <?= date('d M Y', strtotime($info['waktu_mulai'])) ?>
                            <?php if($info['prioritas'] == 2): ?>
                                (Akan Datang)
                            <?php endif; ?>
                        </span>
                        <h3><?= htmlspecialchars($info['judul']) ?></h3>
                        <p><?= htmlspecialchars($info['isi']) ?></p>
                    </div>
                <?php endif; ?>

            <?php endwhile; ?>
        <?php endif; ?>
    </main>
</body>
</html>