<?php
// delete_article.php (Tidak ada HTML, hanya logika)

session_start();
include('includes/db_connect.php');

// 1. Cek Login dan ID Artikel
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: dashboard.php?msg=" . urlencode("Akses ditolak atau ID artikel tidak ditemukan."));
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$article_id = (int)$_GET['id'];

$conn->begin_transaction(); // Mulai transaksi database untuk keamanan

try {
    // 2. Ambil path file dan pemilik artikel untuk verifikasi dan penghapusan file fisik
    $file_stmt = $conn->prepare("SELECT file_path, user_id, title FROM articles WHERE id = ?");
    $file_stmt->bind_param("i", $article_id);
    $file_stmt->execute();
    $result = $file_stmt->get_result();

    if ($result->num_rows === 0) {
        $conn->rollback();
        header("Location: dashboard.php?msg=" . urlencode("Artikel tidak ditemukan."));
        exit();
    }

    $article_data = $result->fetch_assoc();
    $file_stmt->close();
    
    $file_to_delete = $article_data['file_path'];
    $article_title = $article_data['title'];

    // 3. PROTEKSI: Hanya penulis pemilik artikel atau admin yang boleh menghapus
    if ($article_data['user_id'] != $user_id && $user_role != 'admin') {
        $conn->rollback();
        header("Location: dashboard.php?msg=" . urlencode("Izin ditolak. Anda bukan pemilik artikel ini."));
        exit();
    }

    // 4. Proses Hapus Data dari Database
    $delete_stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $delete_stmt->bind_param("i", $article_id);

    if (!$delete_stmt->execute()) {
        $conn->rollback(); // Batalkan transaksi jika gagal hapus data
        header("Location: dashboard.php?msg=" . urlencode("Gagal menghapus artikel dari database: " . $conn->error));
        exit();
    }
    $delete_stmt->close();

    // 5. Proses Hapus File Fisik
    if (file_exists($file_to_delete) && is_file($file_to_delete)) {
        if (!unlink($file_to_delete)) {
             // Opsional: Log error penghapusan file tanpa membatalkan hapus data
        }
    }
    
    $conn->commit(); // Commit transaksi jika kedua operasi berhasil
    header("Location: dashboard.php?msg=" . urlencode("Artikel '" . $article_title . "' berhasil dihapus!"));

} catch (Exception $e) {
    $conn->rollback();
    header("Location: dashboard.php?msg=" . urlencode("Terjadi kesalahan fatal saat menghapus: " . $e->getMessage()));
    
} finally {
    if (isset($conn)) $conn->close();
}

exit();
?>