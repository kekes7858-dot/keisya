<?php 
require '../config.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

$title = 'Koleksi Buku';
include 'include/header.php'; 

$message = '';

if ($_POST) {
    if (isset($_POST['tambah'])) {
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $kategori = $_POST['kategori'];
        $penerbit = $_POST['penerbit'];
        $tahun = $_POST['tahun'];
        $stok = $_POST['stok'];
        $gambar = $_FILES['gambar']['name'];
        
        if ($gambar) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/sampul/' . $gambar);
        }
        
        $stmt = $pdo->prepare("INSERT INTO buku (judul, penulis, kategori, penerbit, tahun_terbit, stok, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$judul, $penulis, $kategori, $penerbit, $tahun, $stok, $gambar])) {
            $message = '<div class="alert alert-success">Buku berhasil ditambahkan!</div>';
        }
    }
    
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $stok = $_POST['stok'];
        
        $stmt = $pdo->prepare("UPDATE buku SET judul=?, penulis=?, stok=? WHERE id_buku=?");
        $stmt->execute([$judul, $penulis, $stok, $id]);
        $message = '<div class="alert alert-success">Buku berhasil diupdate!</div>';
    }
    
    if (isset($_POST['hapus'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM buku WHERE id_buku=?");
        $stmt->execute([$id]);
        $message = '<div class="alert alert-success">Buku berhasil dihapus!</div>';
    }
}

// Get all books
$stmt = $pdo->query("SELECT * FROM buku ORDER BY id_buku DESC");
$books = $stmt->fetchAll();
?>

<div class="dashboard">
    <?= $message ?>
    
    <h2>Tambah Buku Baru</h2>
    <form method="POST" enctype="multipart/form-data" class="form-container" style="margin-bottom: 3rem;">
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" required>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis">
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori">
            </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit">
            </div>
            <div class="form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" min="1900" max="2030">
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" min="0" value="1">
            </div>
        </div>
        <div class="form-group">
            <label>Gambar Sampul</label>
            <input type="file" name="gambar" accept="image/*">
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Tambah Buku</button>
    </form>
    
    <h2>Daftar Buku</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td>
                        <img src="../assets/sampul/<?= htmlspecialchars($book['gambar']) ?>" style="width: 60px; height: 80px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://via.placeholder.com/60x80'">
                    </td>
                    <td><?= htmlspecialchars($book['judul']) ?></td>
                    <td><?= htmlspecialchars($book['penulis']) ?></td>
                    <td>
                        <span style="color: <?= $book['stok'] > 0 ? '#10b981' : '#ef4444' ?>">
                            <?= $book['stok'] ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $book['id_buku'] ?>">
                            <button type="submit" name="hapus" class="btn" style="background: #ef4444; color: white; padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                        <button onclick="editBook(<?= $book['id_buku'] ?>)" class="btn" style="background: #3b82f6; color: white; padding: 0.5rem 1rem; font-size: 0.9rem; border: none; border-radius: 6px; cursor: pointer;">Edit</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function editBook(id) {
    // Simple edit modal - fetch data via AJAX or form
    alert('Edit functionality: Update judul/penulis/stok inline');
}
</script>

</div>
</body>
</html>

