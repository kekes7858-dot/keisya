<?php 
require '../config.php'; // already correct
if (!isLoggedIn()) {
    redirect('../login.php');
}

$title = 'Riwayat Peminjaman';
include 'include/header.php'; 

$stmt = $pdo->prepare("
    SELECT p.*, b.judul, b.penulis 
    FROM peminjaman p 
    JOIN buku b ON p.id_buku = b.id_buku 
    WHERE p.id_user = ? 
    ORDER BY p.tanggal_pinjam DESC
");
$stmt->execute([$_SESSION['user_id']]);
$history = $stmt->fetchAll();
?>

<div class="dashboard">
    <h2>Riwayat Peminjaman Saya</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['judul']) ?></td>
                    <td><?= date('d/m/Y', strtotime($item['tanggal_pinjam'])) ?></td>
                    <td><?= $item['tanggal_kembali'] ? date('d/m/Y', strtotime($item['tanggal_kembali'])) : '-' ?></td>
                    <td>
                        <span style="padding: 0.3rem 0.8rem; border-radius: 20px; font-weight: 600; 
                            <?= $item['status'] == 'dipinjam' ? 'background: #fef3c7; color: #92400e;' : 'background: #d1fae5; color: #065f46;' ?>">
                            <?= ucfirst($item['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (empty($history)): ?>
        <div style="text-align: center; margin-top: 3rem; color: #666;">
            <h3>Belum ada riwayat peminjaman</h3>
            <p>Pilih buku di <a href="index.php">beranda</a> untuk meminjam</p>
        </div>
    <?php endif; ?>
</div>

</div>
</body>
</html>

