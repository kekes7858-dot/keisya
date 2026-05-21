<?php require '../config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - Perpustakaan Digital' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">📚 Admin Panel</a>
            <ul class="nav-links">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="manage_buku.php">Kelola Buku</a></li>
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="peminjaman.php">Peminjaman</a></li>
                <li><a href="../logout.php" class="btn btn-logout">Keluar</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">

