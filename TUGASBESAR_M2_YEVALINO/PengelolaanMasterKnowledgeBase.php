<?php
include 'koneksi.php';

// Proses Tambah Artikel
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $penulis = $_POST['penulis'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "INSERT INTO artikel (judul, kategori, penulis, deskripsi) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$judul, $kategori, $penulis, $deskripsi]);
    
    header("Location: PengelolaanMasterKnowledgeBase.php");
    exit();
}

// Proses Update / Edit Artikel
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $penulis = $_POST['penulis'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "UPDATE artikel SET judul = ?, kategori = ?, penulis = ?, deskripsi = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$judul, $kategori, $penulis, $deskripsi, $id]);
    
    header("Location: PengelolaanMasterKnowledgeBase.php");
    exit();
}

// Proses Hapus Artikel
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: PengelolaanMasterKnowledgeBase.php");
    exit();
}

// Cek apakah mode sedang Edit atau Tambah
$editData = null;
if (isset($_GET['edit'])) {
    $idEdit = $_GET['edit'];
    $stmtEdit = $pdo->prepare("SELECT * FROM artikel WHERE id = ?");
    $stmtEdit->execute([$idEdit]);
    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);
}

// Ambil data artikel dari database
$stmt = $pdo->query("SELECT * FROM artikel ORDER BY id DESC");
$artikels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Master Knowledge Base - Admin</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>

    <nav class="admin-nav">
        <div class="wrapper">
            <div class="logo">
                <span>Admin</span> | <strong>Pengelolaan Master Knowledge Base</strong>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="KnowledgeBase.php">Knowledge Base</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-4">
        <div class="admin-header d-flex justify-content-between align-items-center mb-4">
            <div class="Kelola-Artikel">
                <h2>Pengelolaan Artikel Solusi</h2>
                <p style="color: #64748b; font-size: 0.9rem;">Kelola master artikel *troubleshooting* dan panduan mandiri</p>
            </div>
            <a href="PengelolaanMasterKnowledgeBase.php?tambah_form=true" class="btn btn-primary">+ Tambah Artikel Baru</a>
        </div>

        <!-- Form Tambah / Edit -->
        <?php if (isset($_GET['tambah_form']) || $editData): ?>
        <div class="card p-4 mb-4 bg-light shadow-sm">
            <h4 class="mb-3"><?= $editData ? 'Edit Artikel Solusi' : 'Tambah Artikel Baru'; ?></h4>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? ''; ?>">
                <div class="mb-2">
                    <label>Judul Masalah</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($editData['judul'] ?? ''); ?>" required>
                </div>
                <div class="mb-2">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <?php $kat = $editData['kategori'] ?? ''; ?>
                        <option value="Jaringan & Wi-Fi" <?= ($kat == 'Jaringan & Wi-Fi') ? 'selected' : ''; ?>>Jaringan & Wi-Fi</option>
                        <option value="Hardware" <?= ($kat == 'Hardware') ? 'selected' : ''; ?>>Hardware</option>
                        <option value="Software" <?= ($kat == 'Software') ? 'selected' : ''; ?>>Software</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($editData['penulis'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi & Langkah-langkah Troubleshooting</label>
                    <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($editData['deskripsi'] ?? ''); ?></textarea>
                </div>
                
                <?php if ($editData): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update Artikel</button>
                    <a href="PengelolaanMasterKnowledgeBase.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success">Simpan Artikel</button>
                    <a href="PengelolaanMasterKnowledgeBase.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </form>
        </div>
        <?php endif; ?>

        <!-- Tabel Daftar Artikel -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Masalah</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($artikels) > 0): ?>
                        <?php $no = 1; foreach ($artikels as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['judul']); ?></strong>
                            </td>
                            <td>
                                <?php 
                                    $badgeClass = 'badge-network';
                                    if ($row['kategori'] == 'Hardware') {
                                        $badgeClass = 'badge-hardware';
                                    } elseif ($row['kategori'] == 'Software') {
                                        $badgeClass = 'badge-software';
                                    }
                                ?>
                                <span class=" <?= $badgeClass; ?>"><?= htmlspecialchars($row['kategori']); ?></span>
                            </td>
                            <td><?= htmlspecialchars($row['penulis']); ?></td>
                            <td>
                                <a href="?edit=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-decoration-none">Edit</a>
                                <a href="?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm text-decoration-none" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada artikel.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
