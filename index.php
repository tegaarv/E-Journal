<?php
// index.php (Portal Utama / Daftar Jurnal)

session_start();
include('includes/db_connect.php');
include('includes/header.php');

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['user_role'] : 'guest';
$username_session = $is_logged_in ? $_SESSION['username'] : null;

// --- Data Jurnal FKIP UNILA DENGAN URL SUBMISSION ASLI ---
$journals = [
    [
        'name' => 'Jurnal Pendidikan Progresif (JPP)',
        'scope' => 'Fokus pada pendidikan umum dan metodologi pembelajaran.',
        'status' => 'Pindah ke URL baru. Silakan submit di alamat baru.',
        'sinta' => 'SINTA X', 
        'action_link' => 'articles.php?journal=JPP',
        'external_submit' => 'https://jpp.fkip.unila.ac.id/index.php/jpp' 
    ],
    [
        'name' => 'Jurnal Pendidikan MIPA (JPMIPA)',
        'scope' => 'Hasil penelitian, pengajar, dan pemerhati Pendidikan MIPA.',
        'status' => 'Telah dialihkan ke alamat URL baru.',
        'sinta' => 'SINTA X', 
        'action_link' => 'articles.php?journal=JPMIPA',
        'external_submit' => 'https://jpmipa.fkip.unila.ac.id/index.php/jpmipa' 
    ],
    [
        'name' => 'Jurnal Pembelajaran Fisika (JPF)',
        'scope' => 'High-quality research in the field of physics education.',
        'status' => 'Terbit dua kali setahun (Juni & Desember). Akreditasi SINTA 3.',
        'sinta' => 'SINTA 3',
        'action_link' => 'articles.php?journal=JPF',
        'external_submit' => 'https://jpf.fkip.unila.ac.id/index.php/JPF/index'
    ],
    [
        'name' => 'Jurnal Pengabdian Sosial Indonesia (JPSI)',
        'scope' => 'Artikel ilmiah dari berbagai disiplin ilmu yang diadopsi dalam pengabdian kepada masyarakat (Maret, Juni, Sep, Des).',
        'status' => 'Terbit empat kali setahun.',
        'sinta' => 'SINTA X', 
        'action_link' => 'articles.php?journal=JPSI',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JPSI' // Link OJS ditemukan
    ],
    [
        'name' => 'Jurnal Pendidikan Teknologi Informasi dan Vokasional (JPTIV)',
        'scope' => 'Bidang IT (network, multimedia, software engineering), IT education, TVET.',
        'status' => '2 issues per year (June and December). e-ISSN: 2715-9647.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=JPTIV',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JPVTI' // Link OJS ditemukan
    ],
    [
        'name' => 'Elementary: Jurnal Pendidikan dan Pembelajaran SD',
        'scope' => 'Penelitian dan analisis konten dalam bidang pendidikan dan pembelajaran pada sekolah dasar.',
        'status' => 'Frekuensi: Januari-Juni, dan Juli-Desember.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Elementary',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/jppsd' // Link OJS ditemukan
    ],
    [
        'name' => 'Economic Education and Entrepreneurship Journal (E3J)',
        'scope' => 'Ekonomi, pendidikan ekonomi, akuntansi, kewirausahaan, dan riset inovasi.',
        'status' => 'Terakreditasi SINTA 3. Telah migrasi ke website baru.',
        'sinta' => 'SINTA 3',
        'action_link' => 'articles.php?journal=E3J',
        'external_submit' => 'http://jips.fkip.unila.ac.id/index.php/E3J' 
    ],
    [
        'name' => 'Ruang Pengabdian: Jurnal Pengabdian Kepada Masyarakat',
        'scope' => 'Artikel-artikel hasil kegiatan pengabdian kepada masyarakat (Juni & Desember).',
        'status' => 'Pindah ke website baru.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=RuangPengabdian',
        'external_submit' => 'https://jpkm.fkip.unila.ac.id/index.php/rp/index' 
    ],
    [
        'name' => 'Aksara: Jurnal Bahasa dan Sastra',
        'scope' => 'Linguistics, applied linguistics, arts, and literature (April and October).',
        'status' => 'Terbit dua kali setahun (April dan Oktober).',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Aksara',
        'external_submit' => 'https://aksara.fkip.unila.ac.id/v2' // Link OJS versi baru ditemukan
    ],
    [
        'name' => 'PRANALA (Jurnal Pendidikan Bahasa Prancis)',
        'scope' => 'Bahasa dan sastra Prancis serta penerapannya pada bidang pendidikan dan bidang profesional lainnya.',
        'status' => 'Terbit dua kali setahun (Juni dan Desember).',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Pranala',
        'external_submit' => 'https://jurnal.pbs.fkip.unila.ac.id/index.php/PRANALA' // Link OJS ditemukan
    ],
    [
        'name' => 'JURNAL PENDIDIKAN MATEMATIKA UNIVERSITAS LAMPUNG',
        'scope' => 'Penelitian dan studi mendalam di bidang pendidikan matematika.',
        'status' => 'Pindah ke website baru.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=JPM',
        'external_submit' => 'https://jurnal.pbs.fkip.unila.ac.id/index.php/jpm/' 
    ],
    [
        'name' => 'Jurnal Bioterdidik: Wahana Ekspresi Ilmiah',
        'scope' => 'Scientific publications on the results of research by education practitioners and researchers in the fields of biological and biological education.',
        'status' => 'Terbit 3 kali setahun (April, September, Desember).',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Bioterdidik',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JBT' // Link OJS ditemukan
    ],
    [
        'name' => 'Jurnal Penelitian Geografi (JPG)',
        'scope' => 'Scientific articles on the theme of geography.',
        'status' => 'Terbit dua kali setahun (Maret & September).',
        'sinta' => 'SINTA 4',
        'action_link' => 'articles.php?journal=JPG',
        'external_submit' => 'https://jpips.fkip.unila.ac.id/index.php/JPG/index' // Link migrasi baru ditemukan
    ],
    [
        'name' => 'JURNAL KATA (Bahasa, Sastra, Dan Pembelajarannya)',
        'scope' => 'Research results in the field of language and literature, includes education, linguistics, applied linguistics.',
        'status' => 'Terbit dua kali setahun, di bulan April dan September.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=KATA',
        'external_submit' => 'https://jurnal.pbs.fkip.unila.ac.id/index.php/Kata' // Link OJS ditemukan
    ],
    [
        'name' => 'U-JET (Unila Journal of English Teaching)',
        'scope' => 'English teaching and education, linguistics, applied linguistics, arts, and literature.',
        'status' => 'Telah migrasi ke website baru.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=UJET',
        'external_submit' => 'https://ujet.fkip.unila.ac.id/v2' 
    ],
];

?>

<style>
/* ====== Style yang sudah ada di sini, tidak perlu diubah lagi ====== */
body {
    background: #faf7ff;
    color: #000 !important; 
}

h1, h2, h3, h4, h5 {
    color: #000 !important; 
}

p, label, input, select {
    color: #000 !important;
}

/* ====== CARD ARTICLE ====== */
.journal-card {
    background: #ffffff;
    padding: 22px;
    border-radius: 14px;
    border: 1px solid #e6dbf7;
    border-left: 5px solid #007bff; /* Warna biru untuk jurnal */
    box-shadow: 0 4px 12px rgba(90, 20, 140, 0.08);
    transition: 0.3s ease;
}

.journal-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(90, 20, 140, 0.12);
}

.journal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #007bff !important; /* Judul jurnal dibuat biru */
}

/* ====== SIDEBAR ====== */
.sidebar-card {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(90, 20, 140, 0.07);
    overflow: hidden;
}

.sidebar-header {
    background: linear-gradient(135deg, #4a148c, #6a1b9a);
    color: white;
    padding: 12px 14px;
    font-weight: 600;
    font-size: 0.95rem;
}

/* ====== INPUT STYLE ====== */
.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #d8c7f3;
    font-size: 0.85rem;
}

.form-control:focus, .form-select:focus {
    border-color: #6a1b9a;
    box-shadow: 0 0 0 0.15rem rgba(106, 27, 154, 0.25);
}

/* ====== ALERT LOGIN ====== */
#loginAlert {
    background: #e8d8fa;
    color: #4a148c;
    border-left: 4px solid #4a148c;
    font-size: 0.95rem;
}
</style>

<div class="row mt-3">

    <div class="col-md-9">

        <h2 class="mb-2" style="font-weight:600;">
            Portal Jurnal Ilmiah FKIP Universitas Lampung
        </h2>

        <p class="lead" style="font-size: 14px; opacity: 0.8;">
            Kumpulan jurnal akademik dari berbagai program studi di lingkungan FKIP Unila.
        </p>

        <?php if ($is_logged_in && isset($_SESSION['new_login'])): ?>
        <div id="loginAlert" class="alert shadow-sm">
            Selamat datang kembali, <strong><?= htmlspecialchars($username_session); ?></strong>!
        </div>

        <script>
        setTimeout(function() {
            let alertBox = document.getElementById('loginAlert');
            if (alertBox) {
                alertBox.style.transition = "0.6s";
                alertBox.style.opacity = "0";
                setTimeout(() => alertBox.remove(), 800);
            }
        }, 1200);
        <?php unset($_SESSION['new_login']); ?>
        </script>
        <?php endif; ?>

        <a href="guide.php" class="btn btn-info btn-sm mb-4">
            <i class="fas fa-file-alt"></i> Baca Pedoman Penulis & Etika Publikasi
        </a>

        <h3 class="mb-3">Daftar Jurnal Aktif</h3>

        <?php foreach ($journals as $journal): ?>
            <div class="journal-card mb-4">
                <h4 class="journal-title mb-1">
                    <?= htmlspecialchars($journal['name']); ?>
                </h4>

                <p class="journal-meta text-muted" style="font-size: 0.85rem;">
                    Fokus: <?= htmlspecialchars($journal['scope']); ?> 
                    | Akreditasi: <strong><?= htmlspecialchars($journal['sinta']); ?></strong>
                </p>

                <p style="font-size: 0.9rem;">
                    Status: <?= htmlspecialchars($journal['status']); ?>
                </p>

                <a href="<?= htmlspecialchars($journal['action_link']); ?>" 
                    class="btn btn-sm btn-primary"
                    style="background:#4a148c;border:none;border-radius:6px;">Lihat Artikel</a>
                
                <?php 
                // Cek apakah link dimulai dengan http/https, jika ya, labelnya (Luar)
                $submit_link = $journal['external_submit'];
                $is_external = strpos($submit_link, 'http') === 0;
                ?>
                
                <a href="<?= htmlspecialchars($submit_link); ?>" 
                    class="btn btn-sm btn-outline-success ms-2"
                    <?= $is_external ? 'target="_blank"' : '' ?>
                    style="border-radius:6px;">
                    Submit Naskah (Luar)
                </a>
            </div>
        <?php endforeach; ?>

    </div>

    <div class="col-md-3"> 

        <div class="sidebar-card mb-3">
            <div class="sidebar-header">OPEN JOURNAL SYSTEMS</div>
            <div class="p-3">
                <p class="mb-0">Journal Help & Navigation</p>
            </div>
        </div>
        
        <div class="sidebar-card mb-3">
            <div class="sidebar-header">
                <?= $is_logged_in ? 'STATUS PENGGUNA' : 'USER LOGIN'; ?>
            </div>
            <div class="p-3">
                <?php if ($is_logged_in): ?>
                    <p>Selamat datang, <strong><?= htmlspecialchars($username_session); ?></strong></p>
                    <p>Peran: <strong><?= ucfirst($user_role) ?></strong></p>
                    <a href="logout.php" class="btn btn-danger btn-sm w-100" style="border-radius:8px;">Logout</a>
                <?php else: ?>
                    <form action="login.php" method="GET">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control form-control-sm mb-2" name="username">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control form-control-sm mb-3" name="password">
                        <button type="submit" class="btn btn-primary btn-sm w-100 mb-2" 
                            style="background:#4a148c;border:none;border-radius:8px;">Login</button>
                        <a href="register.php" class="btn btn-outline-secondary btn-sm w-100" 
                            style="border-radius:8px;">Daftar Akun Baru</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="sidebar-card mb-3">
            <div class="sidebar-header">JOURNAL CONTENT</div>
            <div class="p-3">
                <form action="search.php" method="GET">
                    <input type="text" class="form-control form-control-sm mb-2" name="keyword" placeholder="Search...">
                    <select class="form-select form-select-sm mb-2" name="search_type">
                        <option value="all">All</option>
                        <option value="author">Author</option>
                        <option value="title">Title</option>
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm w-100"
                        style="border-radius:8px;">Search</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>