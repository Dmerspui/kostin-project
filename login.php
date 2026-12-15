<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: ./index.php');
    exit;
}

include "./koneksi.php";

$pesan = $_SESSION['pesan_sukses'] ?? '';
unset($_SESSION['pesan_sukses']);

$remember_username = $_COOKIE['remember_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nokamar'] = $row['nokamar'];

        if (isset($_POST['remember'])) {
            setcookie('remember_user', $username, time() + (60 * 60 * 24 * 7));
        } else {
            setcookie('remember_user', '', time() - 3600);
        }

        header('Location: ./index.php');
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - KOST IN</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/login.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Login ke KOST IN</h1>
            <p class="subtitle">Masukkan kredensial akunmu.</p>

            <?php if($pesan): ?>
                <div class="alert alert-error"><?= $pesan ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($remember_username) ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>
                
                <div class="form-group" style="display: flex; align-items: center; justify-content: flex-start; gap: 8px;">
                    <input type="checkbox" name="remember" id="remember" style="width: auto; margin: 0; cursor: pointer;" <?= $remember_username ? 'checked' : '' ?>>
                    <label for="remember" style="margin-bottom: 0; font-weight: normal; cursor: pointer; white-space: nowrap;">Ingat Username</label>
                </div>

                <button type="submit" class="btn-primary full-width">Login</button>
                <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                    Belum punya akun? <a href="./register.php">Daftar di sini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>