<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: ./index.php');
    exit;
}

include "./koneksi.php";

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nokamar = trim($_POST['nokamar']);
    $password = $_POST['password'];

    if (empty($username) || empty($nokamar) || empty($password)) {
        $pesan = "Semua kolom wajib diisi!";
    } else {
        $cek_user = $conn->query("SELECT * FROM users WHERE username = '$username'");
        
        if ($cek_user->num_rows > 0) {
            $pesan = "Username sudah dipakai, silakan cari yang lain!";
        } else {
            $query_max = $conn->query("SELECT MAX(id) AS max_id FROM users");
            $data_max = $query_max->fetch_assoc();
            
            if ($data_max['max_id']) {
                $angka_terakhir = (int)substr($data_max['max_id'], 2);
                $angka_baru = $angka_terakhir + 1;
            } else {
                $angka_baru = 1;
            }
            
            $id_baru = 'US' . str_pad($angka_baru, 3, '0', STR_PAD_LEFT);

            $sql = "INSERT INTO users (id, username, nokamar, password) VALUES ('$id_baru', '$username', '$nokamar', '$password')";
            
            if ($conn->query($sql) === TRUE) {
                $_SESSION['pesan_sukses'] = "Akun berhasil dibuat. Silakan login.";
                header('Location: ./login.php');
                exit;
            } else {
                $pesan = "Terjadi kesalahan sistem.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/register.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Selamat datang di Kost In!!</h1>
            <p class="subtitle">Daftar akun baru untuk memulai.</p>

            <?php if($pesan): ?>
                <div class="alert alert-error"><?= $pesan ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>No. Kamar</label>
                    <input type="text" name="nokamar" value="<?= htmlspecialchars($_POST['nokamar'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>
                
                <button type="submit" class="btn-primary full-width">Daftar</button>
                <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                    Sudah punya akun? <a href="./login.php">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>