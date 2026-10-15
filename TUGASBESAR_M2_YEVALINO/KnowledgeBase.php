<?php
include 'koneksi.php';

// Menangkap parameter pencarian dan kategori dari URL
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query SQL dinamis berdasarkan pencarian atau kategori
if ($search != '') {
    $stmt = $pdo->prepare("SELECT * FROM artikel WHERE judul LIKE ? OR deskripsi LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} elseif ($kategori != '') {
    $stmt = $pdo->prepare("SELECT * FROM artikel WHERE kategori = ? ORDER BY id DESC");
    $stmt->execute([$kategori]);
} else {
    $stmt = $pdo->query("SELECT * FROM artikel ORDER BY id DESC");
}
$artikels = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung jumlah total artikel per kategori untuk sidebar
$totalSemua = $pdo->query("SELECT COUNT(*) FROM artikel")->fetchColumn();
$totalJaringan = $pdo->query("SELECT COUNT(*) FROM artikel WHERE kategori = 'Jaringan & Wi-Fi'")->fetchColumn();
$totalHardware = $pdo->query("SELECT COUNT(*) FROM artikel WHERE kategori = 'Hardware'")->fetchColumn();
$totalSoftware = $pdo->query("SELECT COUNT(*) FROM artikel WHERE kategori = 'Software'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Base - IT Helpdesk</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>

    <nav>
        <div class="wrapper">
            <div class="logo">
                <span>IT Helpdesk</span> | <strong>Knowledge Base</strong>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="PengelolaanMasterKnowledgeBase.php">Pengelolaan Master Knowledge Base</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <main class="container grid-layout">
        <div class="pencarian">
            <p>Kolom Pencarian</p>
            <form method="GET" action="KnowledgeBase.php" class="search-box">
                <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Masukkan Masalah Anda">
            </form>
        </div>
        
        <aside class="sidebar">
            <h3>Kategori Masalah</h3>
            <ul>
                <li><a href="KnowledgeBase.php" class="<?= ($kategori == '' && $search == '') ? 'active' : ''; ?>">Semua Kategori <span>(<?= $totalSemua; ?>)</span></a></li>
                <li><a href="KnowledgeBase.php?kategori=Jaringan+%26+Wi-Fi" class="<?= ($kategori == 'Jaringan & Wi-Fi') ? 'active' : ''; ?>">Jaringan & Wi-Fi <span>(<?= $totalJaringan; ?>)</span></a></li>
                <li><a href="KnowledgeBase.php?kategori=Hardware" class="<?= ($kategori == 'Hardware') ? 'active' : ''; ?>">Hardware <span>(<?= $totalHardware; ?>)</span></a></li>
                <li><a href="KnowledgeBase.php?kategori=Software" class="<?= ($kategori == 'Software') ? 'active' : ''; ?>">Software <span>(<?= $totalSoftware; ?>)</span></a></li>
            </ul>
        </aside>

        <section class="content">
            <h2 style="margin-bottom: 1rem;">Artikel Solusi Teknis</h2>

            <?php if (count($artikels) > 0): ?>
                <?php foreach ($artikels as $row): ?>
                <article class="article-card mb-4 p-3 border rounded bg-white">
                    <?php 
                        // Menyesuaikan dengan class CSS di styles.css
                        $badgeClass = 'badge-network';
                        if ($row['kategori'] == 'Hardware') {
                            $badgeClass = 'badge-hardware';
                        } elseif ($row['kategori'] == 'Software') {
                            $badgeClass = 'badge-software';
                        }
                    ?>
                    <span class="badge <?= $badgeClass; ?> mb-2"><?= htmlspecialchars($row['kategori']); ?></span>
                    <h3><?= htmlspecialchars($row['judul']); ?></h3>
                    
                    <p style="white-space: pre-line; margin-top: 10px;" class="text-dark"><?= htmlspecialchars($row['deskripsi']); ?></p>

                    <small class="text-muted d-block mt-3">Ditulis oleh: <?= htmlspecialchars($row['penulis']); ?></small>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak Ditemukan</p>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>
