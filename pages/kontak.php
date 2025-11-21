<?php

$currentPage = 'kontak';
$data['judul'] = 'Hubungi Kami';
$data['subjudul'] = 'Ada pertanyaan atau ingin bergabung? Jangan ragu untuk menghubungi kami';

$contactInfo = [
    [
        "icon" => "bi-geo-alt",
        "title" => "Alamat",
        "content" => "Universitas Teknologi Bandung\nJl. Soekarno-Hatta No.378, Bandung",

    ],
    [
        "icon" => "bi-envelope",
        "title" => "Email",
        "content" => "kepang@utb-univ.ac.id",
        "link" => "mailto:kepang@utb-univ.ac.id",

    ],
    [
        "icon" => "bi-telephone",
        "title" => "Telepon",
        "content" => "-",
        "link" => "#",

    ],
];

include __DIR__ . '/./components/header.php';

?>

<section class="py-5 bg-light">
    <div class="container">

        <div class="row g-4 mb-4">

            <?php foreach ($contactInfo as $info): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition">

                        <!-- Gradient bar -->
                        <div style="
                            height: 6px;
                            background: linear-gradient(to right, #543808, #684b1aff);
                        "></div>

                        <div class="card-body text-center">

                            <!-- Icon Circle -->
                            <div
                                class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="
                                    width: 70px;
                                    height: 70px;
                                    background: linear-gradient(135deg, #543808, #684b1aff);
                                ">
                                <i class="bi <?= $info['icon'] ?> text-white fs-3"></i>
                            </div>

                            <!-- Judul -->
                            <h5 class="fw-bold mb-2"><?= $info['title'] ?></h5>

                            <!-- Konten (dengan opsional link) -->
                            <?php if (!empty($info['link'])): ?>
                                <a
                                    href="<?= $info['link'] ?>"
                                    class="text-muted text-decoration-none d-block"
                                    style="white-space: pre-line;">
                                    <?= $info['content'] ?>
                                </a>
                            <?php else: ?>
                                <p class="text-muted" style="white-space: pre-line;">
                                    <?= $info['content'] ?>
                                </p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>

    <div class="container my-5">
        <div class="row g-4 justify-content-center">

            <!-- Form -->
            <div class="col-md-8">
                <div class="card border">
                    <div class="card-body p-4">

                        <h2 class="h4 fw-bold mb-4">Kirim Pesan</h2>

                        <form id="contactForm" action="./process/proses-kontak.php" method="POST">

                            <!-- Name + Email -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap *</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="name"
                                        name="name"
                                        placeholder="Masukkan nama Anda"
                                        required />
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email *</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        placeholder="nama@email.com"
                                        required />
                                </div>
                            </div>

                            <!-- Subject -->
                            <div class="mt-3">
                                <label for="subject" class="form-label">Subjek *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="subject"
                                    name="subject"
                                    placeholder="Subjek pesan"
                                    required />
                            </div>

                            <!-- Message -->
                            <div class="mt-3">
                                <label for="message" class="form-label">Pesan *</label>
                                <textarea
                                    class="form-control"
                                    id="message"
                                    name="message"
                                    rows="6"
                                    placeholder="Tulis pesan Anda di sini..."
                                    required></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button
                                type="submit"
                                class="btn w-100 mt-4 d-flex align-items-center justify-content-center text-white"
                                style="background-color: var(--accent-color);">
                                <i class="bi bi-send me-2"></i> Kirim Pesan
                            </button>

                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-4">

                <div class="card border mb-4">
                    <div class="card-body pt-4">
                        <h3 class="h5 fw-bold mb-4">Media Sosial</h3>

                        <div class="d-flex flex-column gap-3">

                            <!-- Instagram -->
                            <a
                                href="https://instagram.com/kepang.utb"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="d-flex align-items-center gap-3 p-3 rounded bg-light text-decoration-none social-item">
                                <div
                                    class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--accent-color), var(--bs-light));">
                                    <i class="bi bi-instagram text-white fs-5"></i>
                                </div>
                                <div>
                                    <p class="fw-semibold mb-0 text-dark">Instagram</p>
                                    <p class="text-muted small mb-0">@kepang.utb</p>
                                </div>
                            </a>

                            <!-- YouTube -->
                            <a
                                href="https://youtube.com/@kepangutb"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="d-flex align-items-center gap-3 p-3 rounded bg-light text-decoration-none social-item">
                                <div
                                    class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--accent-color), var(--bs-light));">
                                    <i class="bi bi-youtube text-white fs-5"></i>
                                </div>
                                <div>
                                    <p class="fw-semibold mb-0 text-dark">YouTube</p>
                                    <p class="text-muted small mb-0">@kepangutb</p>
                                </div>
                            </a>

                        </div>
                    </div>
                </div>

                <div class="card border">
                    <div class="card-body pt-4 text-center">
                        <h3 class="h6 fw-bold mb-4">Lokasi</h3>

                        <div
                            class="rounded bg-light d-flex align-items-center justify-content-center"
                            style="height: 190px;">
                            <i class="bi bi-geo-alt text-secondary" style="font-size: 3rem;"></i>
                        </div>

                        <p class="text-muted small mt-3">
                            Kampus Universitas Teknologi Bandung
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>


<?php include __DIR__ . '/./components/footer.php'; ?>