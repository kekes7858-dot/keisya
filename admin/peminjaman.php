<?php 
require '../config.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

$title = 'Data Peminjaman';
include 'include/header.php'; 

$stmt = $pdo->query("
    SELECT p.*, u.nama_lengkap, b.judul 
    FROM peminjaman p 
    JOIN users u ON p.id_user = u.id_user 
    JOIN buku b ON p.id_buku = b.id_buku 
    ORDER BY p.tanggal_pinjam DESC
");
$peminjaman = $stmt->fetchAll();
?>

<div class="dashboard">
    <h2>Semua Transaksi Peminjaman</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($peminjaman as $pinjam): ?>
                <tr>
                    <td><?= $pinjam['id_peminjaman'] ?></td>
                    <td><?= htmlspecialchars($pinjam['nama_lengkap']) ?></td>
                    <td><?= htmlspecialchars($pinjam['judul']) ?></td>
                    <td><?= date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])) ?></td>
                    <td><?= $pinjam['tanggal_kembali'] ? date('d/m/Y', strtotime($pinjam['tanggal_kembali'])) : '-' ?></td>
                    <td>
                        <span style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; 
                            <?= $pinjam['status'] == 'dipinjam' ? 'background: #fef3c7; color: #92400e;' : 'background: #d1fae5; color: #065f46;' ?>">
                            <?= ucfirst($pinjam['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <a href="index.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
</div>

</div>
</body>
</html>

