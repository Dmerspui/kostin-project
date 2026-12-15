<?php
$username = $_SESSION['username'] ?? 'Guest';
$nokamar = $_SESSION['nokamar'] ?? '-';
?>
<header class="header">
    <div class="logo">KOST IN</div>
    <div class="user">
        <b><?= htmlspecialchars($username) ?></b><br>
        <small>Kamar <?= htmlspecialchars($nokamar) ?> · Kost Bahagia</small>
    </div>
</header>
<nav class="menu">
    <a href="./index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'aktif' : '' ?>">Home</a>
    <a href="./informasi.php" class="<?= basename($_SERVER['PHP_SELF']) == 'informasi.php' ? 'aktif' : '' ?>">Informasi</a>
    <a href="./tagihan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'tagihan.php' ? 'aktif' : '' ?>">Tagihan</a>
</nav>