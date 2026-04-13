<?php
// view_article.php

session_start();
include('includes/db_connect.php');
include('includes/header.php');

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = null; 

if ($article_id > 0) {
    // Ambil data artikel
    $stmt = $conn->prepare("SELECT title, abstract, author_name, publish_date, file_path FROM articles WHERE id = ?");
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $article = $result->fetch_assoc();
    }
    $stmt->close();
}

$current_year = date('Y', strtotime($article['publish_date'] ?? 'now'));
$doi_placeholder = "10.23960/JPP.v" . date('Y', strtotime($article['publish_date'] ?? 'now')) . "i1." . $article_id; // DOI placeholder

?>

<div class="row justify-content-center">
    <?php if ($article): ?>
        <div class="col-md-9">
            <h2 class="mb-3"><?php echo htmlspecialchars($article['title']); ?></h2>
            <p class="text-muted">
                Penulis: **<?php echo htmlspecialchars($article['author_name']); ?>** | 
                Tanggal Publikasi: <?php echo date('d M Y', strtotime($article['publish_date'])); ?>
            </p>
            <hr>

            <div class="mb-4 small">
                <p class="mb-1"><strong>Jurnal:</strong> Jurnal Pendidikan Progresif (JPP)</p>
                <p class="mb-1"><strong>Volume & Nomor:</strong> Vol. 1, No. 1, <?= $current_year; ?> (Placeholder)</p>
                <p class="mb-1"><strong>DOI:</strong> <a href="#" target="_blank"><?= $doi_placeholder; ?></a></p>
                <p class="mb-1"><strong>Lisensi:</strong> Creative Commons Attribution (CC BY-SA 4.0)</p>
            </div>
            
            <h3>Abstrak</h3>
            <div class="card card-body bg-light mb-4">
                <p><?php echo nl2br(htmlspecialchars($article['abstract'])); ?></p>
            </div>

            <div class="mb-5">
                <a href="<?php echo htmlspecialchars($article['file_path']); ?>" 
                   target="_blank" 
                   class="btn btn-lg btn-success">
                    <i class="fas fa-download"></i> Unduh Full Text (PDF)
                </a>
                <a href="index.php" class="btn btn-lg btn-outline-secondary">Kembali ke Beranda</a>
            </div>

        </div>

        <div class="col-md-3">
            <div class="card bg-primary text-white text-center p-3 mb-3">
                <p class="mb-0"><strong>Akreditasi: SINTA 3</strong></p>
            </div>
            <div class="card mt-3 p-3">
                <h6 class="text-primary">Panduan Sitasi (APA Style):</h6>
                <small class="text-muted">
                    <?php echo htmlspecialchars($article['author_name']); ?>. (<?= $current_year; ?>). 
                    <?php echo htmlspecialchars($article['title']); ?>. Jurnal Pendidikan Progresif, Vol. 1(1), 1-10. DOI: <?= $doi_placeholder; ?>
                </small>
            </div>
        </div>

    <?php else: ?>
        <div class="col-md-12">
            <div class="alert alert-danger" role="alert">
                Artikel tidak ditemukan atau ID yang diminta tidak valid.
            </div>
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>