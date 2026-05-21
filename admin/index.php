<?php 
require '../config.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

$title = 'Dashboard Admin';
include 'include/header.php'; 

// Stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM buku");
$total_buku = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'siswa'");
$total_siswa = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'");
$total_dipinjam = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(stok) as total FROM buku WHERE stok > 0");
$stok_tersedia = $stmt->fetch()['total'] ?? 0;
?>

<div class="dashboard">
    <h1>Dashboard Admin</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $total_buku ?></div>
            <div class="stat-label">Total Buku</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $total_siswa ?></div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $total_dipinjam ?></div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stok_tersedia ?></div>
            <div class="stat-label">Stok Tersedia</div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <div class="stat-card" style="text-align: center; padding: 3rem;">
            <h3 style="color: #ae31b0; margin-bottom: 1rem;">📚 Kelola Buku</h3>
            <p>Kelola koleksi buku perpustakaan</p>
            <a href="manage_buku.php" class="btn btn-primary" style="margin-top: 1rem;">Kelola Buku</a>
        </div>
        <div class="stat-card" style="text-align: center; padding: 3rem;">
            <h3 style="color: #10b981; margin-bottom: 1rem;">👥 Kelola Siswa</h3>
            <p>Lihat dan kelola data siswa</p>
            <a href="manage_users.php" class="btn btn-primary" style="margin-top: 1rem;">Kelola Siswa</a>
        </div>
        <div class="stat-card" style="text-align: center; padding: 3rem;">
            <h3 style="color: #f59e0b; margin-bottom: 1rem;">📋 Peminjaman</h3>
            <p>Monitor semua transaksi peminjaman</p>
            <a href="peminjaman.php" class="btn btn-primary" style="margin-top: 1rem;">Lihat Peminjaman</a>
        </div>
    </div>
</div>

</div>
<script>
    // Simple JS for responsiveness
</script>
</body>
</html>

