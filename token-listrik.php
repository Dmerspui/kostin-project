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

$token_baru = $_SESSION['token_baru'] ?? '';
unset($_SESSION['token_baru']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nominal = (int)$_POST['nominal'];
    $kwh_dibeli = 0;

    if ($nominal == 20000) $kwh_dibeli = 13.5;
    else if ($nominal == 50000) $kwh_dibeli = 34.2;
    else if ($nominal == 100000) $kwh_dibeli = 68.5;
    else if ($nominal == 200000) $kwh_dibeli = 137.4;

    if ($kwh_dibeli > 0) {
        $token_baru = rand(1000, 9999) . "-" . rand(1000, 9999) . "-" . rand(1000, 9999) . "-" . rand(1000, 9999);
        $tanggal_beli = date("Y-m-d H:i:s");

        $q_max = $conn->query("SELECT MAX(id) AS max_id FROM token_listrik");
        $d_max = $q_max->fetch_assoc();
        $angka = $d_max['max_id'] ? (int)substr($d_max['max_id'], 2) + 1 : 1;
        $id_baru = 'TK' . str_pad($angka, 3, '0', STR_PAD_LEFT);

        $sql_insert = "INSERT INTO token_listrik (id, user_id, nominal, kwh_didapat, kode_token, tanggal_beli)
                       VALUES ('$id_baru', '$user_id', '$nominal', '$kwh_dibeli', '$token_baru', '$tanggal_beli')";

        $sisa_baru = $sisa_kwh + $kwh_dibeli;
        $sql_update = "UPDATE users SET sisa_kwh = '$sisa_baru' WHERE id = '$user_id'";

        if ($conn->query($sql_insert) === TRUE && $conn->query($sql_update) === TRUE) {
            $_SESSION['token_baru'] = $token_baru;
            header('Location: ./token-listrik.php');
            exit;
        }
    }
}

$q_riwayat = $conn->query("SELECT * FROM token_listrik WHERE user_id = '$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Token Listrik - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/token-listrik.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="top-box">
            <div>
                <h2>Isi Token Listrik</h2>
                <p>No. Meter: 8601-4492-102 · Kamar <?= htmlspecialchars($_SESSION['nokamar']) ?></p>
            </div>
            <div class="sisa-kwh">
                <small>Sisa Daya</small>
                <div><?= $sisa_kwh ?> kWh</div>
            </div>
        </div>

        <div class="layout-grid">
            <div class="panel">
                <h3>Pilih Nominal Token</h3>
                <form action="" method="POST">
                    <div class="pilihan-nominal">
                        <button type="submit" name="nominal" value="20000" class="nominal-btn">
                            Rp 20.000<br><small>± 13,5 kWh</small>
                        </button>
                        <button type="submit" name="nominal" value="50000" class="nominal-btn">
                            Rp 50.000<br><small>± 34,2 kWh</small>
                        </button>
                        <button type="submit" name="nominal" value="100000" class="nominal-btn">
                            Rp 100.000<br><small>± 68,5 kWh</small>
                        </button>
                        <button type="submit" name="nominal" value="200000" class="nominal-btn">
                            Rp 200.000<br><small>± 137,4 kWh</small>
                        </button>
                    </div>
                </form>

                <?php if($token_baru): ?>
                    <div class="kotak-token">
                        <p>Kode Token Berhasil Dibuat:</p>
                        <div><?= $token_baru ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="panel">
                <h3>Riwayat Token</h3>
                <ul class="riwayat">
                    <?php if($q_riwayat->num_rows == 0): ?>
                        <li>Belum ada riwayat pembelian.</li>
                    <?php else: ?>
                        <?php while($rt = $q_riwayat->fetch_assoc()): ?>
                            <li>
                                <b>Rp <?= number_format($rt['nominal'], 0, ',', '.') ?> (± <?= $rt['kwh_didapat'] ?> kWh)</b><br>
                                <small><?= date('d M Y', strtotime($rt['tanggal_beli'])) ?> · <?= htmlspecialchars($rt['kode_token']) ?></small>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>