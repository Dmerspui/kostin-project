<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: ./login.php');
    exit;
}

include "./koneksi.php";

$user_id = $_SESSION['user_id'];
$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paket = $_POST['paket'];
    $berat = (int)$_POST['berat'];
    $jadwal = trim($_POST['jadwal']);

    $paket_valid = ['Cuci Lipat', 'Cuci Setrika', 'Bedcover'];

    if (!in_array($paket, $paket_valid)) {
        $pesan_error = "Paket laundry tidak valid!";
    } else if ($berat <= 0) {
        $pesan_error = "Berat/Jumlah tidak boleh 0 atau minus!";
    } else {
        $harga_satuan = 0;
        if ($paket === 'Cuci Lipat') $harga_satuan = 6000;
        else if ($paket === 'Cuci Setrika') $harga_satuan = 8000;
        else if ($paket === 'Bedcover') $harga_satuan = 25000;

        $total_biaya = $harga_satuan * $berat;
        $tanggal_pesan = date("Y-m-d H:i:s");

        $q_max = $conn->query("SELECT MAX(id) AS max_id FROM laundry");
        $d_max = $q_max->fetch_assoc();
        $angka = $d_max['max_id'] ? (int)substr($d_max['max_id'], 2) + 1 : 1;
        $id_baru = 'LD' . str_pad($angka, 3, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO laundry (id, user_id, paket, berat, jadwal_jemput, total_biaya, tanggal_pesan)
                VALUES ('$id_baru', '$user_id', '$paket', '$berat', '$jadwal', '$total_biaya', '$tanggal_pesan')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['pesan_sukses_laundry'] = "Pesanan laundry berhasil dibuat!";
            header('Location: ./laundry.php');
            exit;
        } else {
            $pesan_error = "Gagal menyimpan pesanan.";
        }
    }
}

if (isset($_SESSION['pesan_sukses_laundry'])) {
    $pesan_sukses = $_SESSION['pesan_sukses_laundry'];
    unset($_SESSION['pesan_sukses_laundry']);
}

$q_riwayat = $conn->query("SELECT * FROM laundry WHERE user_id = '$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Laundry - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/laundry.css">
</head>
<body>
    <?php include "./includes/header.php"; ?>

    <main class="container main-content">
        <div class="top-box">
            <div>
                <h2>Layanan Laundry</h2>
                <p>Antar-jemput ke Kamar <?= htmlspecialchars($_SESSION['nokamar']) ?></p>
            </div>
            <div class="status-box">
                <small>Status Pesanan Aktif</small>
                <div>Sedang Dikeringkan (15:30)</div>
            </div>
        </div>

        <?php if($pesan_sukses): ?>
            <div class="alert alert-success"><?= $pesan_sukses ?></div>
        <?php endif; ?>

        <?php if($pesan_error): ?>
            <div class="alert alert-error"><?= $pesan_error ?></div>
        <?php endif; ?>

        <div class="layout-grid">
            <div class="panel">
                <h3>Pesan Laundry</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Pilih Paket</label>
                        <select name="paket" required>
                            <option value="Cuci Lipat">Cuci Lipat - Rp 6.000 / kg</option>
                            <option value="Cuci Setrika">Cuci Setrika - Rp 8.000 / kg</option>
                            <option value="Bedcover">Bedcover - Rp 25.000 / pcs</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Perkiraan Berat / Jumlah</label>
                        <input type="number" name="berat" min="1" value="3" required>
                    </div>

                    <div class="form-group">
                        <label>Jadwal Jemput</label>
                        <select name="jadwal" required>
                            <option value="Hari ini, 16:00">Hari ini, 16:00</option>
                            <option value="Besok pagi, 08:30">Besok pagi, 08:30</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary full-width">Pesan Jemput</button>
                </form>
            </div>

            <div class="panel">
                <h3>Riwayat Laundry</h3>
                <ul class="riwayat">
                    <?php if($q_riwayat->num_rows == 0): ?>
                        <li>Belum ada riwayat laundry.</li>
                    <?php else: ?>
                        <?php while($rl = $q_riwayat->fetch_assoc()): ?>
                            <li>
                                <b><?= htmlspecialchars($rl['paket']) ?> (<?= $rl['berat'] ?> <?= $rl['paket'] === 'Bedcover' ? 'pcs' : 'kg' ?>) · Rp <?= number_format($rl['total_biaya'], 0, ',', '.') ?></b><br>
                                <small><?= date('d M Y', strtotime($rl['tanggal_pesan'])) ?> · Jemput: <?= htmlspecialchars($rl['jadwal_jemput']) ?> · Dijadwalkan</small>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>