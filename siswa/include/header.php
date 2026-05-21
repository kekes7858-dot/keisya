<?php require '../config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Siswa - Perpustakaan Digital' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
    <div class="nav-container">

        <!-- LOGO -->
        <a href="index.php" class="logo">📚 Perpustakaan</a>

        <!-- MENU -->
        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="pinjam.php">Pinjam Buku</a></li>
            <li><a href="history.php">Riwayat</a></li>
        </ul>

        <!-- KANAN -->
        <div class="nav-right">

            <!-- SEARCH -->
           <form method="GET" action="index.php" class="search-box">
    <input type="text" name="search" placeholder="Cari buku..." 
           value="<?= $_GET['search'] ?? '' ?>">
    <button type="submit">🔍</button>
</form>

            <!-- USER -->
            <span>Halo, <?= $_SESSION['nama'] ?></span>

            <!-- LOGOUT -->
            <a href="../logout.php">
                <button class="logout-btn">KELUAR</button>
            </a>

        </div>

    </div>
</nav>
    <div class="container">

