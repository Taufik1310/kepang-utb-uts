<?php

$currentPage = 'divisi';
$data['judul'] = 'Divisi Kami';
$data['subjudul'] = 'Struktur organisasi KEPANG UTB yang solid dengan 6 divisi yang saling mendukung';

$kepengurusan = [
    ['title' => 'Ketua', 'name' => 'Muhammad Mulqi S'],
    ['title' => 'Wakil Ketua', 'name' => 'Nabila Aslih M'],
    ['title' => 'Sekretaris Umum', 'name' => 'Alya Desbila S'],
    ['title' => 'Bendahara Umum', 'name' => 'Listiani Dewi Suci'],
    ['title' => 'Staff Sekretaris', 'name' => 'Rayhan Eri'],
    ['title' => 'Staff Bendahara', 'name' => 'Afrin'],
];

$divisions = [
    [
        "icon" => "bi-people",
        "name" => "Divisi Internal",
        "leader" => "Zahira Alma",

        "description" => "Mengatur dan mengelola kegiatan internal organisasi, membangun kekeluargaan dan kekompakan antar anggota melalui berbagai program bonding dan pengembangan SDM."
    ],
    [
        "icon" => "bi-megaphone",
        "name" => "Divisi Eksternal",
        "leader" => "Nabila Fauziya",

        "description" => "Menjalin hubungan dan kerjasama dengan pihak eksternal, mencari sponsor, dan mengatur kegiatan pertunjukan serta event di luar kampus untuk meningkatkan eksistensi KEPANG."
    ],
    [
        "icon" => "bi-lightbulb",
        "name" => "Divisi Krean (Kreativitas & Inovasi)",
        "leader" => "Syopia Risa",

        "description" => "Mengembangkan ide-ide kreatif dalam aransemen musik, koreografi, dan konsep pertunjukan yang inovatif untuk memperkaya repertoar KEPANG UTB."
    ],
    [
        "icon" => "bi-camera",
        "name" => "Divisi Medkom (Media & Komunikasi)",
        "leader" => "Nayla Maharani",

        "description" => "Mengelola media sosial, dokumentasi kegiatan, desain grafis, dan publikasi untuk membangun citra positif serta meningkatkan engagement KEPANG di media digital."
    ],
    [
        "icon" => "bi-wrench",
        "name" => "Divisi Sarpras (Sarana & Prasarana)",
        "leader" => "Fikri Nasrulloh",

        "description" => "Bertanggung jawab atas pemeliharaan, perawatan, dan pengadaan alat musik Angklung serta perlengkapan pendukung kegiatan organisasi."
    ],
    [
        "icon" => "bi-shield-lock",
        "name" => "Divisi Kewirus (Kewirausahaan)",
        "leader" => "Sheva Nadif",

        "description" => "Mengelola usaha dan mengembangkan kemandirian finansial organisasi melalui berbagai program kewirausahaan yang kreatif dan berkelanjutan."
    ],
];

include __DIR__ . '/./components/header.php';

?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="mx-auto" style="max-width: 900px;">
            <h2 class="text-center fw-bold mb-5">Struktur Kepengurusan 2024/2025</h2>

            <div class="row g-4">
                <?php foreach ($kepengurusan as $member): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border shadow-sm h-100 text-center">
                            <div class="card-body pt-4">
                                <div class="d-flex justify-content-center mb-4">
                                    <div
                                        class="rounded-circle d-flex justify-content-center align-items-center"
                                        style="width: 80px; height: 80px; background: linear-gradient(135deg, #543808, #eaeaea);">
                                        <i class="bi bi-people-fill text-white" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <p class="fw-bold mb-1"><?= $member['title'] ?></p>
                                <p class="text-dark fs-5"><?= $member['name'] ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-3">6 Divisi KEPANG UTB</h2>
        <p class="text-center text-muted mb-5 mx-auto" style="max-width: 600px;">
            Setiap divisi memiliki peran penting dalam menggerakkan roda organisasi menuju visi dan misi KEPANG
        </p>

        <div class="row g-4">

            <?php foreach ($divisions as $division): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">

                        <!-- Warna gradient -->
                        <div
                            style="
                                height: 6px;
                                background: linear-gradient(to right, #543808, #684b1aff);
                            ">
                        </div>

                        <div class="card-body text-center">

                            <!-- Icon -->
                            <div
                                class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 70px; height: 70px; background: #f0f0f0;">
                                <i class="bi <?= $division['icon'] ?> fs-2"></i>
                            </div>

                            <!-- Nama Divisi -->
                            <h5 class="fw-bold"><?= $division['name'] ?></h5>

                            <!-- Leader -->
                            <p class="mb-2">
                                Kepala Divisi: <?= $division['leader'] ?>
                            </p>

                            <!-- Deskripsi -->
                            <p class="text-muted small">
                                <?= $division['description'] ?>
                            </p>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<?php include __DIR__ . '/./components/footer.php'; ?>