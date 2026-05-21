<?php 
require '../config.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

$title = 'Kelola Pengguna';
include 'include/header.php'; 

if (isset($_POST['hapus_user'])) {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id_user = ? AND role != 'admin'");
    $stmt->execute([$id]);
    $message = '<div class="alert alert-success">User berhasil dihapus!</div>';
}

// Get users
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'siswa' ORDER BY id_user DESC");
$users = $stmt->fetchAll();
?>

<div class="dashboard">
    <?php if (isset($message)) echo $message; ?>
    
    <h2>Daftar Pengguna Siswa</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id_user'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                    <td><?= htmlspecialchars($user['telepon'] ?? '-') ?></td>
                    <td>
                        <span style="color: #10b981; font-weight: 600;">Aktif</span>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus user ini?')">
                            <input type="hidden" name="id" value="<?= $user['id_user'] ?>">
                            <button type="submit" name="hapus_user" class="btn" style="background: #ef4444; color: white; padding: 0.5rem 1rem; font-size: 0.9rem; border: none; border-radius: 6px;">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 3rem; text-align: center;">
        <p>Total Siswa: <?= count($users) ?></p>
        <a href="index.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
</div>

</div>
</body>
</html>

