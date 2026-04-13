<?php
// submit_article.php

session_start();
include('includes/db_connect.php');
include('includes/header.php');

// PROTEKSI HALAMAN: Hanya penulis yang boleh mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'penulis') {
    header("location: login.php");
    exit();
}

$submission_message = '';
$user_id = $_SESSION['user_id'];
$author_name = $_SESSION['username'];

// --- MASTER DAFTAR JURNAL UNTUK DROPDOWN ---
// Gunakan daftar jurnal yang sudah Anda definisikan di index.php
$available_journals = [
    'Jurnal Pendidikan Progresif (JPP)',
    'Jurnal Pendidikan MIPA (JPMIPA)',
    'Jurnal Pembelajaran Fisika (JPF)',
    'Jurnal Pengabdian Sosial Indonesia (JPSI)',
    'Jurnal Pendidikan Teknologi Informasi dan Vokasional (JPTIV)',
    'Elementary: Jurnal Pendidikan dan Pembelajaran Sekolah Dasar',
    'Economic Education and Entrepreneurship Journal (E3J)',
    'Ruang Pengabdian: Jurnal Pengabdian Kepada Masyarakat',
    'Aksara: Jurnal Bahasa dan Sastra',
    'PRANALA (Jurnal Pendidikan Bahasa Prancis)',
    'JURNAL PENDIDIKAN MATEMATIKA UNIVERSITAS LAMPUNG',
    'Jurnal Bioterdidik: Wahana Ekspresi Ilmiah',
    'Jurnal Penelitian Geografi (JPG)',
    'JURNAL KATA (Bahasa, Sastra, Dan Pembelajarannya)',
    'U-JET (Unila Journal of English Teaching)'
];


// LOGIKA PROSES SUBMISSION DAN FILE UPLOAD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Ambil data teks, termasuk JURNAL TUJUAN
    $title = $_POST['title'];
    $abstract = $_POST['abstract'];
    $journal_name_selected = $_POST['journal_name']; // <<< AMBIL DATA JURNAL
    $publish_date = date('Y-m-d'); 
    
    // 2. Proses File Upload
    $target_dir = "uploads/";
    $file_name = basename($_FILES["article_file"]["name"]);
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $file_target_path = $target_dir . uniqid() . "." . $file_extension; // Tambahkan uniqid untuk nama file unik
    
    // Validasi file
    if ($file_extension != "pdf") {
        $submission_message = "<div class='alert alert-danger'>Hanya file PDF yang diizinkan untuk diunggah.</div>";
    } elseif ($_FILES["article_file"]["size"] > 5000000) { // Maks 5MB
        $submission_message = "<div class='alert alert-danger'>Ukuran file terlalu besar (Maksimum 5MB).</div>";
    } elseif (move_uploaded_file($_FILES["article_file"]["tmp_name"], $file_target_path)) {
        
        // 3. Simpan data ke database
        // Query disesuaikan, ditambahkan kolom 'journal_name'
        $sql = "INSERT INTO articles (user_id, title, abstract, author_name, file_path, publish_date, journal_name) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        // Parameter: integer (user_id), string (title, abstract, author_name, file_path, publish_date, journal_name)
        $stmt->bind_param("issssss", $user_id, $title, $abstract, $author_name, $file_target_path, $publish_date, $journal_name_selected);
        
        if ($stmt->execute()) {
            $submission_message = "<div class='alert alert-success'>Artikel berhasil disubmit ke Jurnal <b>" . htmlspecialchars($journal_name_selected) . "</b>! Menunggu proses review.</div>";
        } else {
            $submission_message = "<div class='alert alert-danger'>Error database: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $submission_message = "<div class='alert alert-danger'>Terjadi kesalahan saat mengunggah file Anda.</div>";
    }
}

?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Submit Artikel Jurnal Baru</h2>
        <hr>

        <?= $submission_message; ?>

        <form action="submit_article.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="journal_name" class="form-label">Pilih Jurnal Tujuan <span class="text-danger">*</span></label>
                <select class="form-control" id="journal_name" name="journal_name" required>
                    <option value="">-- Pilih Salah Satu Jurnal --</option>
                    <?php 
                    foreach ($available_journals as $journal) {
                        echo "<option value='" . htmlspecialchars($journal) . "'>" . htmlspecialchars($journal) . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="title" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>

            <div class="mb-3">
                <label for="abstract" class="form-label">Abstrak (Ringkasan) <span class="text-danger">*</span></label>
                <textarea class="form-control" id="abstract" name="abstract" rows="6" required></textarea>
            </div>

            <div class="mb-4">
                <label for="article_file" class="form-label">File Artikel (Hanya PDF, Maks 5MB) <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="article_file" name="article_file" accept=".pdf" required>
            </div>

            <button type="submit" class="btn btn-success me-2">Submit Artikel</button>
            <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </form>

    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>