<?php

include __DIR__ . '/../../config.php';

$menus = [
    [
        'title' => 'Beranda',
        'slug'  => 'beranda',
        'url'   => BASEURL . '/pages'
    ],
    [
        'title' => 'Tentang Kami',
        'slug'  => 'tentang',
        'url'   => BASEURL . '/pages/tentang'
    ],
    [
        'title' => 'Divisi',
        'slug'  => 'divisi',
        'url'   => BASEURL . '/pages/divisi'
    ],
    [
        'title' => 'Kegiatan',
        'slug'  => 'kegiatan',
        'url'   => BASEURL . '/pages/kegiatan'
    ],
    [
        'title' => 'Kontak',
        'slug'  => 'kontak',
        'url'   => BASEURL . '/pages/kontak'
    ],
];

$iconBoxes = [
    [
        'icon' => 'bi bi-music-note-beamed',
        'title' => 'Seni Tradisional',
        'desc' => 'Melestarikan dan mengembangkan seni musik Angklung sebagai warisan budaya Indonesia'
    ],
    [
        'icon' => 'bi bi-people',
        'title' => 'Kekeluargaan',
        'desc' => 'Keluarga besar mahasiswa yang saling mendukung dalam berkreasi dan berprestasi'
    ],
    [
        'icon' => 'bi bi-calendar-event',
        'title' => 'Kegiatan Rutin',
        'desc' => 'Latihan berkala, workshop, dan penampilan di berbagai acara kampus dan luar kampus'
    ],
];


?>

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>KEPANG UTB</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicon -->
    <link href="<?= BASEURL ?>/assets/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Vendor CSS Files -->
    <link href="<?= BASEURL ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASEURL ?>/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="<?= BASEURL ?>/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?= BASEURL ?>/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="<?= BASEURL ?>/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= BASEURL ?>/assets/css/style.css" rel="stylesheet">

</head>

<body class="index-page">

    <header id="header" class="header sticky-top">

        <div class="topbar d-flex align-items-center">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="contact-info d-flex align-items-center">
                    <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:kepang@utb-univ.ac.id">kepang@utb-univ.ac.id</a></i>
                    <i class="bi bi-buildings d-flex align-items-center ms-4"><span>Universitas Teknologi Bandung</span></i>
                </div>
                <div class="social-links d-none d-md-flex align-items-center">
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="youtube"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="tiktok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>

        <div class="branding d-flex align-items-center">
            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="<?= BASEURL ?>" class="logo d-flex align-items-center me-auto">
                    <img src="<?= BASEURL ?>/assets/img/logo-kepang.png" alt="Logo Kepang" width="80" class=" object-fit-contain">
                    <h6 class="sitename fw-bold">KEPANG UTB</h6>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <?php foreach ($menus as $menu) : ?>
                            <li>
                                <a href="<?= $menu['url'] ?>"
                                    class="<?= $currentPage == $menu['slug'] ? 'active' : '' ?>">
                                    <?= $menu['title'] ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>
            </div>
        </div>

    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section light-background <?= $currentPage != 'beranda' ? 'vh-50' : '' ?>">

            <img src="<?= BASEURL ?>/assets/img/bg-hero.png" alt="BG HERO" data-aos="fade-in">

            <div class="container position-relative">

                <?php if ($currentPage == 'beranda') : ?>

                    <div class="welcome position-relative text-white" data-aos="fade-down" data-aos-delay="100">
                        <h1 class="text-white fw-bold">KEPANG UTB</h1>
                        <p>Keluarga Paduan Angklung Universitas Teknologi Bandung</p>
                    </div>

                <?php else : ?>

                    <div class="welcome position-relative text-white" data-aos="fade-down" data-aos-delay="100">
                        <h1 class="text-white fw-bold text-capitalize">
                            <?= $data['judul'] ?? 'Halaman' ?>
                        </h1>
                        <p><?= $data['subjudul'] ?? '' ?></p>
                    </div>

                <?php endif; ?>



                <!-- Content hanya tampil di beranda -->
                <div class="content row gy-4 <?= $currentPage != 'beranda' ? 'd-none' : '' ?>">

                    <div class="col-lg-4 d-flex align-items-stretch">
                        <div class="why-box" data-aos="zoom-out" data-aos-delay="200">
                            <h3>Mengapa Bergabung dengan KEPANG?</h3>
                            <p>Lebih dari sekadar organisasi, KEPANG adalah keluarga yang tumbuh bersama dalam seni dan budaya</p>
                            <div class="text-center">
                                <a href="<?= BASEURL ?>/pages/tentang" class="more-btn">
                                    <span>Lihat Selengkapnya</span>
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 d-flex align-items-stretch">
                        <div class="d-flex flex-column justify-content-center">
                            <div class="row gy-4">

                                <?php foreach ($iconBoxes as $index => $box) : ?>
                                    <div class="col-xl-4 d-flex align-items-stretch">
                                        <div class="icon-box" data-aos="zoom-out" data-aos-delay="<?= 300 + ($index * 100) ?>">
                                            <i class="<?= $box['icon'] ?>"></i>
                                            <h4><?= $box['title'] ?></h4>
                                            <p><?= $box['desc'] ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- /Hero Section -->