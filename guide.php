<?php
// guide.php (Pedoman Penulis)

session_start();
include('includes/db_connect.php');
include('includes/header.php');

?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <h2 class="mb-4">Pedoman Penulis & Etika Publikasi</h2>
        <hr>

        <p class="lead">Halaman ini berisi panduan lengkap bagi penulis yang ingin berkontribusi pada jurnal-jurnal di lingkungan FKIP Universitas Lampung.</p>
        
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5>1. Etika Publikasi</h5>
            </div>
            <div class="card-body">
                <h6>A. Orisinalitas dan Plagiasi</h6>
                <ul>
                    <li>Naskah yang dikirimkan harus merupakan karya asli (orisinal) penulis dan belum pernah dipublikasikan di jurnal atau media lain.</li>
                    <li>Penulis menjamin bahwa naskah bebas dari plagiasi. Semua kutipan harus disitasi sesuai standar (misalnya APA Style).</li>
                </ul>
                <h6>B. Konflik Kepentingan</h6>
                <ul>
                    <li>Penulis harus mengungkapkan setiap konflik kepentingan yang mungkin mempengaruhi hasil atau interpretasi data.</li>
                </ul>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5>2. Format Naskah</h5>
            </div>
            <div class="card-body">
                <p>Naskah disubmit dalam format PDF. Beberapa panduan umum:</p>
                <ul>
                    <li>Bahasa: Bahasa Indonesia atau Inggris (tergantung target jurnal).</li>
                    <li>Panjang Artikel: Umumnya antara 4.000 – 7.000 kata (termasuk referensi).</li>
                    <li>Struktur: Judul, Nama Penulis, Afiliasi, Email, Abstrak (Bahasa Indonesia & Inggris), Kata Kunci, Pendahuluan, Metode, Hasil, Pembahasan, Kesimpulan, dan Daftar Pustaka.</li>
                    <li>Sitasi: Menggunakan referensi manajer (Mendeley/Zotero) dengan gaya sitasi APA Style 7th Edition.</li>
                </ul>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5>3. Alur Submission</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li>Penulis melakukan <a href="register.php">Registrasi</a> dan <a href="login.php">Login</a>.</li>
                    <li>Mengakses halaman <a href="submit_article.php">Submit Artikel</a>.</li>
                    <li>Mengisi metadata artikel dan mengunggah file PDF yang sudah bersih (tanpa nama penulis di dalamnya untuk kepentingan *blind review*).</li>
                    <li>Artikel akan melalui proses Desk Review oleh Editor, dilanjutkan Peer Review oleh Reviewer.</li>
                </ol>
            </div>
        </div>

        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Portal Jurnal</a>

    </div>
    
    <div class="col-md-3">
        <?php // Sisipkan sidebar jika diperlukan ?>
    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>