<?php
// update_status.php (HANYA LOGIKA PHP)

session_start();
include('includes/db_connect.php');

// 1. PROTEKSI: Hanya Admin yang boleh mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: dashboard.php?msg=" . urlencode("Akses ditolak. Hanya Admin yang boleh mengubah status artikel."));
    exit();
}

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';
$new_status = '';
$message = '';

if ($article_id > 0) {
    if ($action == 'publish') {
        $new_status = 'Published';
        $message = "Artikel berhasil disetujui (Published).";
    } elseif ($action == 'reject') {
        $new_status = 'Rejected';
        $message = "Artikel berhasil ditolak (Rejected).";
    } else {
        $message = "Aksi tidak valid.";
    }

    if ($new_status) {
        // 2. Update Status di Database
        $stmt = $conn->prepare("UPDATE articles SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $article_id);

        if ($stmt->execute()) {
            // Success
            header("Location: dashboard.php?msg=" . urlencode($message));
        } else {
            // Error
            header("Location: dashboard.php?msg=" . urlencode("Gagal mengupdate status: " . $stmt->error));
        }
        $stmt->close();
    }
} else {
    header("Location: dashboard.php?msg=" . urlencode("ID Artikel tidak valid."));
}

if (isset($conn)) $conn->close();
exit();
?>