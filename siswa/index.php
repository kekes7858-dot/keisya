<?php 
require '../config.php';
if (!isLoggedIn() || !isset($_SESSION['user_id'])) {
    redirect('../login.php');
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$_SESSION['nama'] = $user['nama_lengkap'];

$title = 'Dashboard Siswa';
include 'include/header.php'; 
?>

<div class="dashboard">
    <h1>Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h1>
    
    <!-- Stats -->
    <?php 
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE id_user = ? AND status = 'dipinjam'");
    $stmt->execute([$_SESSION['user_id']]);
    $dipinjam = $stmt->fetch()['total'];
    
    $stmt = $pdo->prepare("SELECT SUM(stok) as total FROM buku WHERE stok > 0");
    $stmt->execute();
    $tersedia = $stmt->fetch()['total'];
    ?>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $dipinjam ?></div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $tersedia ?></div>
            <div class="stat-label">Buku Tersedia</div>
        </div>
    </div>
    <!-- Books Grid -->
    <h2>Stok Tersedia</h2>
    <?php
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM buku 
                           WHERE judul LIKE ? 
                           OR penulis LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM buku");
}

$books = $stmt->fetchAll();
?> 
    <div class="books-grid">
        <?php foreach ($books as $book): ?>
        <div class="book-card">
            <img src="assets/sampul/<?= htmlspecialchars($book['gambar']) ?>" alt="<?= htmlspecialchars($book['judul']) ?>" class="book-image" onerror="this.src='https://via.placeholder.com/300x250?text=No+Image'">
            <div class="book-info">
                <h3 class="book-title"><?= htmlspecialchars($book['judul']) ?></h3>
                <p class="book-author">by <?= htmlspecialchars($book['penulis']) ?></p>
                <div class="book-stok">📖 Stok: <?= $book['stok'] ?></div>
                <a href="pinjam.php?id=<?= $book['id_buku'] ?>" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">Pinjam Buku</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'include/footer.php'; // Create if needed ?>

