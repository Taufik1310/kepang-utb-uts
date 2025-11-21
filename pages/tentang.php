<?php

$currentPage = 'tentang';
$data['judul'] = 'Tentang Kami';
$data['subjudul'] = 'Mengenal lebih dekat Keluarga Paduan Angklung Universitas Teknologi Bandung';

$data['sejarah'] = [
    [
        'tahun' => '2014',
        'deskripsi' => 'KEPANG UTB didirikan pada bulan Desember 2014 dengan nama Angklung STT Bandung oleh: Neliana Raivani Trestianti, S.T., Rika Andriyanti Dinata, S.T., dan Mega Andriyanti Dinata, S.T.',
    ],
    [
        'tahun' => '2016',
        'deskripsi' => 'Diresmikan dengan nama KEPANG STT Bandung pada tanggal 22 September 2016, yang selanjutnya diperingati sebagai hari jadi KEPANG UTB.',
    ],
];

$data['visi'] = "Meningkatkan dan mempererat hubungan keluarga paduan angklung Universitas Teknologi Bandung baik secara internal maupun eksternal, melalui semangat kebersamaan, kolaborasi dan mendukung pengembangan kemampuan musikal.";

$data['misi'] = [
    "Meningkatkan frekuensi dan kualitas komunikasi serta kerjasama antara anggota dan pengurus untuk menciptakan lingkungan yang solid dan harmonis.",
    "Mengadakan kegiatan rutin, seperti Nganjang (Sharing bersama alumni), Kunjus (Kunjungan rumah pengurus).",
    "Mengadakan kegiatan kolaboratif, baik di lingkungan kampus maupun di luar, untuk memperluas jejaring dan memperkenalkan warisan seni budaya kepada masyarakat yang lebih luas.",
    "Menyediakan ruang belajar yang mendukung pengembangan kemampuan musikal, kepemimpinan, dan kerjasama tim.",
];

$data['nilai'] = [
    "Kekeluargaan",
    "Kreativitas",
    "Pelestarian",
    "Prestasi"
];

include __DIR__ . '/./components/header.php';

?>

<section class="about section">
    <div class="container-fluid">

        <!-- Sejarah -->
        <div class="row gy-4 gx-5 mb-5">
            <div class="col-lg-8 mx-auto content" data-aos="fade-up" data-aos-delay="100">
                <h3>Sejarah</h3>
                <ul>
                    <?php foreach ($data['sejarah'] as $item): ?>
                        <li>
                            <a class="cta-btn d-none d-sm-block pe-none fw-bold me-4" href="#"><?= $item['tahun']; ?></a>
                            <p class="fw-medium"><?= $item['deskripsi']; ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="row gy-4 gx-5 bg-light p-5 mb-5">
            <div class="col-lg-6 mx-auto content" data-aos="fade-up" data-aos-delay="100">
                <h3>Visi</h3>
                <p class="fw-medium"><?= $data['visi']; ?></p>
            </div>
            <div class="col-lg-6 mx-auto content" data-aos="fade-up" data-aos-delay="100">
                <h3>Misi</h3>
                <ol type="1">
                    <?php foreach ($data['misi'] as $misi): ?>
                        <li>
                            <p class="fw-medium"><?= $misi; ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>

        <!-- Nilai-Nilai -->
        <div class="row gy-4 gx-5 mb-5">
            <div class="col-lg-10 mx-auto content" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-center mb-4">Nilai-Nilai Kami</h3>
                <div class="row p-2">
                    <?php foreach ($data['nilai'] as $nilai): ?>
                        <div class="col-lg-2 bg-white p-4 shadow-lg mx-auto mb-3">
                            <p class="fw-semibold text-center"><?= $nilai; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include __DIR__ . '/./components/footer.php'; ?>