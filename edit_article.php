<?php
// edit_article.php
session_start();
include('includes/db_connect.php');
include('includes/header.php');

// --- 1. PROTEKSI HALAMAN ---
// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Ambil ID dari URL
$message = '';
$article = null; // Variabel untuk menyimpan data artikel lama

if ($article_id === 0) {
    die("<div class='container mt-5'><div class='alert alert-danger'>ID Artikel tidak valid.</div></div>");
}

// --- 2. AMBIL DATA LAMA (FETCH) ---
$stmt = $conn->prepare("SELECT user_id, title, abstract, author_name FROM articles WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Artikel tidak ditemukan.</div></div>");
}

$article = $result->fetch_assoc();
$stmt->close();

// Proteksi Tambahan: Hanya penulis yang berhak dan Editor yang boleh edit
if ($article['user_id'] !== $user_id && $user_role !== 'editor') {
    die("<div class='container mt-5'><div class='alert alert-danger'>Anda tidak memiliki izin untuk mengedit artikel ini.</div></div>");
}

// --- 3. PROSES UPDATE DATA (HANDLE POST) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_title = $_POST['title'];
    $new_abstract = $_POST['abstract'];
    
    // Query untuk UPDATE data
    $update_stmt = $conn->prepare("UPDATE articles SET title = ?, abstract = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $new_title, $new_abstract, $article_id);
    
    if ($update_stmt->execute()) {
        $message = "<div class='alert alert-success'>Data artikel **berhasil diperbarui**!</div>";
        // Update variabel $article agar form menampilkan data yang baru
        $article['title'] = $new_title;
        $article['abstract'] = $new_abstract;
    } else {
        $message = "<div class='alert alert-danger'>Gagal memperbarui data. Error: " . $conn->error . "</div>";
    }
    $update_stmt->close();
}

// Catatan: Proses UPDATE FILE PDF lebih kompleks dan tidak disertakan di sini. Kita hanya edit metadata.
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Edit Artikel (ID: <?php echo $article_id; ?>)</h2>
        <p class="text-muted">Penulis: <?php echo htmlspecialchars($article['author_name']); ?></p>
        
        <?php if ($message) echo $message; ?>

        <form method="POST" action="edit_article.php?id=<?php echo $article_id; ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Judul Artikel</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="abstract" class="form-label">Abstrak (Ringkasan)</label>
                <textarea class="form-control" id="abstract" name="abstract" rows="5" required><?php echo htmlspecialchars($article['abstract']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="dashboard.php" class="btn btn-secondary">Batalkan / Kembali ke Dashboard</a>
        </form>
    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>