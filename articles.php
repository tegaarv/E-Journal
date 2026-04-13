<?php
// articles.php (Daftar Artikel Jurnal Tertentu)

session_start();
include('includes/db_connect.php');
include('includes/header.php');

$is_logged_in = isset($_SESSION['user_id']);
// KOREKSI: Menggunakan 'role'
$user_role = $_SESSION['role'] ?? 'guest';
$username_session = $_SESSION['username'] ?? null;

// --- MASTER DAFTAR JURNAL untuk mapping URL ke nama lengkap ---
$journal_mapping = [
    'JPP' => 'Jurnal Pendidikan Progresif (JPP)',
    'JPMIPA' => 'Jurnal Pendidikan MIPA (JPMIPA)',
    'JPF' => 'Jurnal Pembelajaran Fisika (JPF)',
    'JPSI' => 'Jurnal Pengabdian Sosial Indonesia (JPSI)',
    'JPTIV' => 'Jurnal Pendidikan Teknologi Informasi dan Vokasional (JPTIV)',
    'Elementary' => 'Elementary: Jurnal Pendidikan dan Pembelajaran Sekolah Dasar',
    'E3J' => 'Economic Education and Entrepreneurship Journal (E3J)',
    'RuangPengabdian' => 'Ruang Pengabdian: Jurnal Pengabdian Kepada Masyarakat',
    'Aksara' => 'Aksara: Jurnal Bahasa dan Sastra',
    'Pranala' => 'PRANALA (Jurnal Pendidikan Bahasa Prancis)',
    'JPM' => 'JURNAL PENDIDIKAN MATEMATIKA UNIVERSITAS LAMPUNG',
    'Bioterdidik' => 'Jurnal Bioterdidik: Wahana Ekspresi Ilmiah',
    'JPG' => 'Jurnal Penelitian Geografi (JPG)',
    'KATA' => 'JURNAL KATA (Bahasa, Sastra, Dan Pembelajarannya)',
    'UJET' => 'U-JET (Unila Journal of English Teaching)'
];

$journal_param = isset($_GET['journal']) ? htmlspecialchars($_GET['journal']) : null;
$full_journal_name = 'Semua Jurnal FKIP'; 

if ($journal_param && array_key_exists($journal_param, $journal_mapping)) {
    $full_journal_name = $journal_mapping[$journal_param];
}

$display_journal_title = ($full_journal_name == 'Semua Jurnal FKIP') ? $full_journal_name : $full_journal_name;

// --- LOGIKA QUERY: HANYA ARTIKEL STATUS 'Published' ---
$articles = [];
$query_message = '';

if ($full_journal_name != 'Semua Jurnal FKIP') {
    // FILTERING JURNAL SPESIFIK + STATUS PUBLISHED
    $sql = "SELECT id, title, abstract, author_name, publish_date, journal_name 
            FROM articles 
            WHERE journal_name = ? AND status = 'Published'
            ORDER BY publish_date DESC 
            LIMIT 10";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $full_journal_name);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    // DEFAULT: Ambil 10 artikel terbaru dari SEMUA jurnal yang sudah dipublikasi
    $sql = "SELECT id, title, abstract, author_name, publish_date, journal_name 
            FROM articles 
            WHERE status = 'Published'
            ORDER BY publish_date DESC 
            LIMIT 10";
    $result = $conn->query($sql);
}

if (isset($result) && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
    if (isset($stmt)) $stmt->close();
} else {
    $query_message = "Belum ada artikel yang dipublikasikan di " . $display_journal_title . ".";
}

?>

<div class="row mt-3">
    <div class="col-md-9 ps-4 pe-4"> 
        <h2 class="mb-2" style="font-weight:600;">Artikel Terbaru dari Jurnal <?= $display_journal_title; ?></h2>
        
        <p class="lead" style="font-size: 14px; opacity: 0.8;">
            Daftar artikel terbaru yang tersedia untuk dibaca dan diunduh.
        </p>

        <a href="index.php" class="btn btn-sm btn-outline-primary mb-3">
            <i class="fas fa-arrow-left"></i> Kembali ke Portal Jurnal
        </a>
        
        <h3 class="mb-3">Daftar Artikel</h3>

        <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $article): 
                $abstract_excerpt = substr($article['abstract'], 0, 200) . (strlen($article['abstract']) > 200 ? '...' : '');
            ?>
            <div class="journal-card mb-4">
                <h5 class="journal-title mb-1">
                    <?= htmlspecialchars($article['title']); ?>
                </h5>
                <p class="journal-meta text-muted" style="font-size: 0.85rem;">
                    Penulis: <?= htmlspecialchars($article['author_name']); ?> • 
                    <?= date('d M Y', strtotime($article['publish_date'])); ?>
                </p>
                <p style="font-size: 0.9rem;">
                    <?= htmlspecialchars($abstract_excerpt); ?>
                </p>
                <a href="view_article.php?id=<?= $article['id']; ?>" 
                    class="btn btn-sm btn-primary"
                    style="background:#4a148c;border:none;border-radius:6px;">Baca Selengkapnya</a>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <?= $query_message; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php include('includes/sidebar.php'); ?>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>