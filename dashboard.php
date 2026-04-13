<?php
// dashboard.php - FINAL DENGAN KONTROL ADMIN

session_start();
include('includes/db_connect.php');
include('includes/header.php');

// PROTEKSI HALAMAN: Harus login
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$username = htmlspecialchars($_SESSION['username']);

$articles = [];
$query_message = '';
$is_admin = ($user_role === 'admin');

// --- LOGIKA QUERY BERDASARKAN PERAN ---
if ($is_admin) {
    $page_title = "Dashboard Admin: Semua Artikel Masuk";
    // ADMIN: Query untuk melihat SEMUA data (termasuk status dan jurnal)
    $sql = "SELECT id, title, author_name, publish_date, file_path, status, journal_name FROM articles ORDER BY publish_date DESC";
    $stmt = $conn->prepare($sql);
    
} else { // Role Penulis
    $page_title = "Daftar Artikel Saya";
    // PENULIS: Query untuk HANYA artikel milik user ini
    $sql = "SELECT id, title, author_name, publish_date, file_path, status, journal_name FROM articles WHERE user_id = ? ORDER BY publish_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

// Eksekusi Kueri
if (isset($stmt)) {
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
    } else {
        $query_message = "Belum ada artikel yang tersedia.";
    }
    $stmt->close();
}
// --- LOGIKA QUERY SELESAI ---
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4"><?php echo $page_title; ?></h2>
        <p class="lead">Selamat datang, <?php echo $username; ?> (Peran: <?php echo ucfirst($user_role); ?>).</p>
        
        <?php if ($user_role === 'penulis'): ?>
            <a href="submit_article.php" class="btn btn-warning mb-3">
                <i class="fas fa-upload"></i> Submit Artikel Baru
            </a>
        <?php endif; ?>

        <?php 
        if (isset($_GET['msg'])): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($articles)): ?>
            <table class="table table-bordered table-striped mt-4">
                <thead class="<?php echo $is_admin ? 'table-danger' : 'table-dark'; ?>">
                    <tr>
                        <th>Judul & Jurnal</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tanggal Submit</th>
                        <th style="width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): 
                        $badge_class = match ($article['status'] ?? 'Submitted') {
                            'Published' => 'badge bg-success',
                            'Submitted' => 'badge bg-warning text-dark',
                            'Rejected' => 'badge bg-danger',
                            default => 'badge bg-secondary',
                        };
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                            <br><small class="text-muted"><?= htmlspecialchars($article['journal_name'] ?? 'Tidak ditentukan'); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                        <td>
                            <span class="<?= $badge_class ?>"><?= htmlspecialchars($article['status'] ?? 'Submitted'); ?></span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($article['publish_date'])); ?></td>
                        <td>
                            <a href="view_article.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-info text-white">Lihat</a>
                            
                            <?php if ($is_admin): ?>
                                <?php if ($article['status'] == 'Submitted'): ?>
                                    <a href="update_status.php?id=<?= $article['id']; ?>&action=publish" 
                                       class="btn btn-sm btn-success">ACC</a>
                                    <a href="update_status.php?id=<?= $article['id']; ?>&action=reject" 
                                       class="btn btn-sm btn-danger">Tolak</a>
                                <?php endif; ?>
                                
                                <a href="delete_article.php?id=<?= $article['id']; ?>" 
                                   class="btn btn-sm btn-danger mt-1" 
                                   onclick="return confirm('ADMIN: Yakin hapus artikel ini secara permanen?');">Hapus</a>

                            <?php else: // Aksi Penulis Biasa ?>
                                <?php if ($article['status'] === 'Submitted'): ?>
                                    <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <?php endif; ?>
                                <a href="delete_article.php?id=<?php echo $article['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Yakin hapus artikel ini?');">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                <?php 
                echo $query_message;
                if (!$is_admin && $user_role === 'penulis') {
                    echo " Silakan klik 'Submit Artikel Baru' di atas untuk memulai.";
                }
                ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>