<?php 
require '../config.php'; // already correct
if (!isLoggedIn()) {
    redirect('../login.php');
}

$id_buku = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Fetch book
$stmt = $pdo->prepare("SELECT * FROM buku WHERE id_buku = ?");
$stmt->execute([$id_buku]);
$book = $stmt->fetch();

if (!$book || $book['stok'] <= 0) {
    redirect('index.php');
}

if ($_POST) {
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
    $stmt = $pdo->prepare("INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali) VALUES (?, ?, CURDATE(), ?)");
    if ($stmt->execute([$user_id, $id_buku, $tanggal_kembali])) {
        // Update stok
        $pdo->prepare("UPDATE buku SET stok = stok - 1 WHERE id_buku = ?")->execute([$id_buku]);
        $success = "Buku '{$book['judul']}' berhasil dipinjam! Kembali: " . date('d/m/Y', strtotime($tanggal_kembali));
    } else {
        $error = 'Gagal meminjam buku!';
    }
}

$title = 'Pinjam Buku';
include 'include/header.php'; 
?>

<div class="dashboard">
    <div class="form-container" style="max-width: 600px;">
        <h2>📖 Pinjam Buku</h2>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <a href="index.php" class="btn btn-secondary" style="width: 100%;">Kembali</a>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php else: ?>
            <div class="book-card" style="margin-bottom: 2rem;">
                <img src="../assets/sampul/<?= htmlspecialchars($book['gambar']) ?>" class="book-image" onerror="this.src='https://via.placeholder.com/300x250'">
                <div class="book-info" style="padding: 2rem;">
                    <h3><?= htmlspecialchars($book['judul']) ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($book['penulis']) ?></p>
                    <p><strong>Tgl Kembali:</strong> <?= date('d/m/Y', strtotime('+7 days')) ?></p>
                </div>
            </div>
            
            <form method="POST">
                <button type="submit" name="pinjam" class="btn btn-primary" style="width: 100%;">Konfirmasi Pinjam</button>
            </form>
            <a href="index.php" class="btn btn-secondary" style="width: 100%; margin-top: 1rem;">Batal</a>
        <?php endif; ?>
    </div>
</div>

</div>
</body>
</html>

