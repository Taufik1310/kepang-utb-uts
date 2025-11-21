<?php

$currentPage = 'kegiatan';
$data['judul'] = 'Kegiatan Kami';
$data['subjudul'] = 'Berbagai aktivitas dan program kerja KEPANG UTB sepanjang tahun';

$activities = [
    [
        "icon" => "bi-music-note-beamed",
        "title" => "Latihan Rutin",
        "frequency" => "Setiap Minggu",
        "description" => "Latihan ensemble angklung untuk meningkatkan kemampuan bermain musik bersama, harmonisasi, dan kekompakan tim.",
    ],
    [
        "icon" => "bi-people",
        "title" => "Workshop & Training",
        "frequency" => "Bulanan",
        "description" => "Pelatihan keterampilan musik, aransemen, dan teknik bermain angklung oleh instruktur berpengalaman.",

    ],
    [
        "icon" => "bi-award",
        "title" => "Pertunjukan & Pentas Seni",
        "frequency" => "Event Based",
        "description" => "Tampil di berbagai acara kampus, festival budaya, dan undangan pentas dari instansi luar kampus.",

    ],
    [
        "icon" => "bi-stars",
        "title" => "Open Recruitment",
        "frequency" => "Tahunan",
        "description" => "Penerimaan anggota baru untuk generasi penerus KEPANG UTB dengan seleksi dan orientasi yang menyenangkan.",

    ],
    [
        "icon" => "bi-mortarboard",
        "title" => "Workshop untuk Umum",
        "frequency" => "Periodik",
        "description" => "Mengadakan workshop pengenalan angklung untuk masyarakat umum dan pelajar sebagai upaya pelestarian budaya.",

    ],
    [
        "icon" => "bi-calendar-event",
        "title" => "Perayaan Hari Jadi",
        "frequency" => "22 September",
        "description" => "Peringatan hari jadi KEPANG UTB dengan berbagai kegiatan spesial, pentas seni, dan gathering keluarga besar KEPANG.",

    ]
];

include __DIR__ . '/./components/header.php';

?>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-3">Program Kerja & Kegiatan Reguler</h2>

        <p class="text-center text-muted mb-5 mx-auto" style="max-width: 600px;">
            Kegiatan-kegiatan yang dilaksanakan secara rutin untuk pengembangan organisasi dan anggota
        </p>

        <div class="row g-4">

            <?php foreach ($activities as $activity): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">

                        <!-- Top gradient bar -->
                        <div style="
                            height: 6px;
                            background: linear-gradient(to right, #543808, #684b1aff);
                        "></div>

                        <div class="card-body text-center">

                            <!-- Icon -->
                            <div
                                class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 70px; height: 70px; background: #f5f5f5;">
                                <i class="bi <?= $activity['icon'] ?> fs-2"></i>
                            </div>

                            <!-- Judul -->
                            <h5 class="fw-bold mb-1">
                                <?= $activity['title'] ?>
                            </h5>

                            <!-- Frekuensi -->
                            <p class="mb-2 fw-semibold">
                                <?= $activity['frequency'] ?>
                            </p>

                            <!-- Deskripsi -->
                            <p class="text-muted small">
                                <?= $activity['description'] ?>
                            </p>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<?php include __DIR__ . '/./components/footer.php'; ?>