<?php
// search.php
session_start();
include('includes/db_connect.php');
include('includes/header.php'); 

// Ambil data user dari sesi (diperlukan untuk sidebar)
$is_logged_in = isset($_SESSION['user_id']);
$username_session = $is_logged_in ? $_SESSION['username'] : null;
$user_role = $is_logged_in ? $_SESSION['user_role'] : 'guest';


$search_results = [];
$search_executed = false;
$message = 'Masukkan kriteria pencarian di formulir di atas untuk menampilkan hasil.';

// Ambil input dari form
$keyword = trim($_GET['keyword'] ?? '');
$author = trim($_GET['author'] ?? '');
$year = trim($_GET['year'] ?? '');


// --- LOGIKA PROSES PENCARIAN (Tidak diubah, sudah berfungsi) ---
if (!empty($keyword) || !empty($author) || !empty($year)) {
    $search_executed = true;
    
    $where_clauses = [];
    $params = [];
    $types = '';

    // Logika filtering
    if (!empty($keyword)) {
        $where_clauses[] = "(title LIKE ? OR abstract LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
        $types .= 'ss';
    }
    if (!empty($author)) {
        $where_clauses[] = "author_name LIKE ?";
        $params[] = "%$author%";
        $types .= 's';
    }
    if (!empty($year) && is_numeric($year)) {
        $where_clauses[] = "YEAR(publish_date) = ?";
        $params[] = $year;
        $types .= 'i';
    }

    if (!empty($where_clauses)) {
        $sql = "SELECT id, title, author_name, publish_date, abstract, journal_name 
                FROM articles 
                WHERE " . implode(" AND ", $where_clauses) . " 
                ORDER BY publish_date DESC";
        
        $stmt = $conn->prepare($sql);
        
        if ($types) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $search_results[] = $row;
            }
            $message = "Ditemukan **" . count($search_results) . "** artikel yang sesuai dengan kriteria pencarian.";
        } else {
            $message = "Tidak ditemukan artikel yang sesuai. Coba kriteria pencarian yang lebih umum.";
        }
        $stmt->close();

    } else {
        $message = "Masukkan setidaknya satu kata kunci atau filter untuk memulai pencarian.";
    }
}
// --- LOGIKA PROSES PENCARIAN SELESAI ---
?>

<div class="row mt-3">
    <div class="col-md-9 ps-4 pe-4">
        
        <h2 class="mb-4" style="font-weight:600;">Pencarian Artikel Ilmiah</h2>
        <hr>

        <form method="GET" action="search.php" class="mb-5 p-4 border rounded shadow-sm" style="background: #f7f3ff;">
            <div class="row g-3">
                
                <div class="col-md-6">
                    <label for="keyword" class="form-label small text-muted">Kata Kunci (Judul/Abstrak)</label>
                    <input type="text" class="form-control" id="keyword" name="keyword" 
                           placeholder="Masukkan kata kunci umum" value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                
                <div class="col-md-3">
                    <label for="author" class="form-label small text-muted">Penulis</label>
                    <input type="text" class="form-control" id="author" name="author" 
                           placeholder="Nama Penulis Lengkap" value="<?php echo htmlspecialchars($author); ?>">
                </div>
                
                <div class="col-md-3">
                    <label for="year" class="form-label small text-muted">Tahun</label>
                    <input type="number" class="form-control" id="year" name="year" 
                           placeholder="Contoh: 2024" value="<?php echo htmlspecialchars($year); ?>">
                </div>
                
            </div>
            <button type="submit" class="btn btn-primary mt-4" style="background:#4a148c;border-radius:8px;">
                <i class="fas fa-search"></i> Cari Sekarang
            </button>
            <?php if ($search_executed): ?>
                <a href="search.php" class="btn btn-outline-secondary mt-4">Reset Pencarian</a>
            <?php endif; ?>
        </form>

        <h3>Hasil Pencarian</h3>
        
        <div class="alert alert-info">
            <?php echo $message; ?>
        </div>
        
        <?php if (!empty($search_results)): ?>
            <table class="table table-striped table-hover mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Judul Artikel</th>
                        <th>Penulis</th>
                        <th>Jurnal Tujuan</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_results as $article): 
                        $abstract_excerpt = substr($article['abstract'], 0, 100) . '...';
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($article['title']); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($abstract_excerpt); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                        <td><?php echo htmlspecialchars($article['journal_name']); ?></td>
                        <td><?php echo date('Y', strtotime($article['publish_date'])); ?></td>
                        <td>
                            <a href="view_article.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-info text-white">
                                Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
    
    <?php include('includes/sidebar.php'); ?>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>