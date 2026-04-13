<?php
// about.php (Direktori Jurnal FKIP Unila)

session_start();
include('includes/db_connect.php');
include('includes/header.php');

// --- DATA JURNAL (Diambil dari array yang sama di index.php) ---
// Note: Anda bisa memindahkan array ini ke file konfigurasi jika ingin lebih rapi, 
// tapi untuk proyek ini, duplikasi array di sini adalah cara yang cepat.

$journals = [
    [
        'name' => 'Jurnal Pendidikan Progresif (JPP)',
        'scope' => 'Fokus pada pendidikan umum dan metodologi pembelajaran.',
        'status' => 'Pindah ke URL baru.',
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
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JPSI'
    ],
    [
        'name' => 'Jurnal Pendidikan Teknologi Informasi dan Vokasional (JPTIV)',
        'scope' => 'Bidang IT (network, multimedia, software engineering), IT education, TVET.',
        'status' => '2 issues per year (June and December). e-ISSN: 2715-9647.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=JPTIV',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JPVTI'
    ],
    [
        'name' => 'Elementary: Jurnal Pendidikan dan Pembelajaran SD',
        'scope' => 'Penelitian dan analisis konten dalam bidang pendidikan dan pembelajaran pada sekolah dasar.',
        'status' => 'Frekuensi: Januari-Juni, dan Juli-Desember.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Elementary',
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/jppsd'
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
        'external_submit' => 'https://aksara.fkip.unila.ac.id/v2'
    ],
    [
        'name' => 'PRANALA (Jurnal Pendidikan Bahasa Prancis)',
        'scope' => 'Bahasa dan sastra Prancis serta penerapannya pada bidang pendidikan dan bidang profesional lainnya.',
        'status' => 'Terbit dua kali setahun (Juni dan Desember).',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=Pranala',
        'external_submit' => 'https://jurnal.pbs.fkip.unila.ac.id/index.php/PRANALA'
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
        'external_submit' => 'https://jurnal.fkip.unila.ac.id/index.php/JBT'
    ],
    [
        'name' => 'Jurnal Penelitian Geografi (JPG)',
        'scope' => 'Scientific articles on the theme of geography.',
        'status' => 'Terbit dua kali setahun (Maret & September).',
        'sinta' => 'SINTA 4',
        'action_link' => 'articles.php?journal=JPG',
        'external_submit' => 'https://jpips.fkip.unila.ac.id/index.php/JPG/index'
    ],
    [
        'name' => 'JURNAL KATA (Bahasa, Sastra, Dan Pembelajarannya)',
        'scope' => 'Research results in the field of language and literature, includes education, linguistics, applied linguistics.',
        'status' => 'Terbit dua kali setahun, di bulan April dan September.',
        'sinta' => 'SINTA X',
        'action_link' => 'articles.php?journal=KATA',
        'external_submit' => 'https://jurnal.pbs.fkip.unila.ac.id/index.php/Kata'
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

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4" style="font-weight:600;">Direktori Jurnal Ilmiah FKIP Universitas Lampung</h2>
        <p class="lead">Halaman ini menyajikan tautan resmi ke seluruh portal jurnal yang dikelola oleh Fakultas Keguruan dan Ilmu Pendidikan (FKIP) Unila.</p>
        
        <hr class="mb-4">

        <?php foreach ($journals as $journal): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title" style="color:#4a148c; font-weight:600;">
                        <?= htmlspecialchars($journal['name']); ?>
                    </h5>
                    <p class="card-text small text-muted mb-2">
                        <?= htmlspecialchars($journal['scope']); ?>
                    </p>
                    <p class="card-text small mb-2">
                        Status: <?= htmlspecialchars($journal['status']); ?> | Akreditasi: <strong><?= htmlspecialchars($journal['sinta']); ?></strong>
                    </p>

                    <div class="mt-3">
                        <a href="<?= htmlspecialchars($journal['action_link']); ?>" 
                            class="btn btn-sm btn-outline-info">
                            Lihat Artikel di Portal Ini
                        </a>
                        <a href="<?= htmlspecialchars($journal['external_submit']); ?>" 
                            target="_blank"
                            class="btn btn-sm btn-success ms-2">
                            Kunjungi Portal Jurnal Asli (OJS)
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Beranda</a>

    </div>
</div>

<?php
include('includes/footer.php');
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>