<?php 
require 'config.php'; 

$error = '';
$success = '';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon'] ?? '');
    
    if (empty($username) || empty($password) || empty($nama)) {
        $error = 'Semua field wajib diisi!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Check username exists
        $stmt = $pdo->prepare("SELECT id_user FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah terdaftar!';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, telepon, role) VALUES (?, ?, ?, ?, 'siswa')");
            if ($stmt->execute([$username, $hashed, $nama, $telepon])) {
                $success = 'Registrasi berhasil! Silahkan login.';
            } else {
                $error = 'Terjadi kesalahan. Coba lagi!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>📝 Daftar Akun Baru</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            <div class="form-group">
                <label for="telepon">Telepon (Opsional)</label>
                <input type="tel" id="telepon" name="telepon" value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem;">
            Sudah punya akun? <a href="login.php" style="color: #667eea; font-weight: 600;">Masuk sekarang</a>
        </p>
        <p style="text-align: center; margin-top: 1rem;">
            <a href="index.php">← Kembali ke Beranda</a>
        </p>
    </div>
</body>
</html>

