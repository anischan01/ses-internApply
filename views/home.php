
<?php
?>

<?php
$settings = array_merge([
    'hero_title' => 'Mulakan kerjaya anda melalui latihan industri',
    'hero_subtitle' => 'Terokai peluang latihan industri dan timba pengalaman kerja sebenar.'
], $settings ?? []);

$heroImages = [
    'assets/images/hero-1.jpg',
    'assets/images/hero-2.png',
    'assets/images/hero-3.png'
];

$internImages = [
    'assets/images/intern-1.jpeg',
    'assets/images/intern-2.jpeg',
    'assets/images/intern-3.jpeg'
];
?>

  
<!-- HERO IMAGE SLIDER -->
<section class="welcome-hero home-hero-slider mb-5"
         aria-label="Peluang Latihan Industri">

    <div class="hero-slides">
        <?php foreach ($heroImages as $index => $image): ?>
            <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
                 style="background-image: url('<?= h(app_base_path() . '/' . ltrim($image, '/')) ?>')">
            </div>
            
        <?php endforeach; ?>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-copy container">

        <span class="badge rounded-pill text-bg-light text-primary mb-3">
            Peluang Latihan Industri
        </span>

        <h1><?= h($settings['hero_title']) ?></h1>

        <p><?= nl2br(h($settings['hero_subtitle'])) ?></p>

        <a href="#positions" class="btn btn-light btn-lg fw-semibold running-border-btn">
            Mohon Sekarang
            <i class="bi bi-arrow-down ms-1"></i>
        </a>

    </div>

    <div class="hero-indicators">
        <?php foreach ($heroImages as $index => $image): ?>
            <button type="button"
                    class="hero-dot <?= $index === 0 ? 'active' : '' ?>"
                    data-hero-slide="<?= $index ?>"
                    aria-label="Slaid utama <?= $index + 1 ?>">
            </button>
        <?php endforeach; ?>
    </div>

</section>



<!-- MAIN TWO COLUMN SECTION -->
<section class="container py-4" id="positions" >

    <div class="row g-4 align-items-stretch" >

        <!-- LEFT COLUMN: INTERNSHIP POSITIONS -->
        <div class="col-lg-6">

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">

                <div>
                    <span class="text-primary fw-bold small">
                        BINA MASA DEPAN ANDA
                    </span>

                    <h2 class="fw-bold mb-1" style="color: white;">
                        Jawatan Latihan Industri yang Ditawarkan
                    </h2>

                    <p class="text-secondary mb-0">
                        Pilih jawatan untuk memulakan permohonan anda.
                    </p>
                </div>

                <div class="input-group position-search">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input data-position-search
                           class="form-control"
                           type="search"
                           placeholder="Cari jawatan..."
                           aria-label="Cari jawatan latihan industri">
                </div>

            </div>


            <!-- POSITION LIST -->
            <?php foreach ([
                ['title' => 'Jawatan Pilihan', 'items' => $hotPositions ?? []],
                ['title' => 'Jawatan Lain', 'items' => $otherPositions ?? []]
            ] as $section): ?>

                <div class="position-section mb-5">

                    <h3 class="h5 fw-bold mb-3 text-white">
                        <?= h($section['title']) ?>
                    </h3>

                    <div class="d-flex flex-column gap-3 position-grid">

                        <?php foreach ($section['items'] as $position):

                            $open = (int)$position['is_active'] === 1
                                && $position['display_status'] !== 'not_available'
                                && (int)$position['application_count'] < (int)$position['quota'];

                            $searchText = strtolower(
                                $position['title'] . ' ' .
                                $position['department'] . ' ' .
                                $position['description']
                            );

                        $department = strtolower(trim($position['department']));

                        $departmentImages = [
                            'it' => 'it.jpeg',
                            'teknologi maklumat' => 'it.jpeg',
                            'multimedia' => 'multimedia.jpeg',
                            'hr' => 'hr.jpeg',
                            'human resources' => 'hr.jpeg',
                            'marketing' => 'marketing.jpeg',
                            'administration' => 'admin.jpeg',
                            'pentadbiran' => 'admin.jpeg',
                            'finance' => 'finance.jpeg',
                            'accounting' => 'finance.jpeg',
                             ];

                        $image = $departmentImages[$department] ?? 'it.jpeg';
                        $backgroundImage = app_base_path().'/assets/images/departments/' . $image;
                        
                        ?>

                        

                            
                        <div class="data-position-card"
                            data-search="<?= h($searchText) ?>">

                            <article
                                class="card position position-card"
                                style="background-image: url('<?= h($backgroundImage) ?>')"
                            >

                                <div class="position-card-content">

                                    <!-- STATUS BADGE -->
                                    <div class="d-flex flex-wrap gap-2 mb-3">

                                        <?php if (!(int)$position['is_active']): ?>

                                            <span class="badge rounded-pill closed-banner">
                                                Ditutup
                                            </span>

                                        <?php elseif ($position['display_status'] === 'hot_demand'): ?>

                                            <span class="badge rounded-pill text-bg-danger">
                                                <i class="bi bi-fire me-1"></i>
                                                Permintaan Tinggi
                                            </span>

                                        <?php elseif ($position['display_status'] === 'not_available'): ?>

                                            <span class="badge rounded-pill text-bg-secondary">
                                                Tidak Tersedia
                                            </span>

                                        <?php else: ?>

                                            <span class="badge rounded-pill text-bg-success">
                                                Dibuka
                                            </span>

                                        <?php endif; ?>

                                        <span class="badge rounded-pill text-bg-light text-primary">
                                            <?= h($position['department']) ?>
                                        </span>

                                    </div>

                                    <!-- POSITION TITLE -->
                                    <h4 class="h5 fw-bold">
                                        <?= h($position['title']) ?>
                                    </h4>

                                    <!-- QUOTA -->
                                    <div class="quota-box mb-3">

                                        <span class="small text-secondary">
                                            Kuota pengambilan
                                        </span>

                                        <strong>
                                            <?= (int)$position['application_count'] ?>
                                            /
                                            <?= (int)$position['quota'] ?>
                                        </strong>

                                    </div>

                                    <!-- DESCRIPTION -->
                                    <p class="text-secondary flex-grow-1">
                                        <?= h($position['description'] ?: 'Sertai pasukan kami dan timba pengalaman kerja sebenar.') ?>
                                    </p>

                                    <!-- APPLY BUTTON -->
                                    <?php if ($open): ?>

                                        <a
                                            class="btn btn-primary align-self-start running-border-btn"
                                            href="<?= h(url('apply', ['position' => (int)$position['id']])) ?>"
                                        >
                                            Mohon Sekarang
                                            <i class="bi bi-arrow-right ms-1"></i>
                                        </a>

                                    <?php else: ?>

                                        <button
                                            class="btn btn-outline-secondary align-self-start"
                                            disabled
                                        >
                                            <?= (int)$position['application_count'] >= (int)$position['quota']
                                                ? 'Kuota Penuh'
                                                : 'Permohonan Ditutup' ?>
                                        </button>

                                    <?php endif; ?>

                                </div>

                            </article>

                        </div>


                        <?php endforeach; ?>


                        <?php if (!$section['items']): ?>

                            <p class="text-secondary">
                                No positions in this section right now.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>


            <div class="alert alert-light border d-none"
                 data-position-empty>

                No positions match your search.

            </div>

        </div>


        <!-- RIGHT COLUMN: PREVIOUS INTERNS -->
        <div class="col-lg-6">

            <div class="previous-intern-container">

                <div class="mb-4">

                    <span class="text-primary fw-bold small">
                        BEKAS PELAJAR LATIHAN INDUSTRI
                    </span>

                </div>


                <!-- INTERN IMAGE SLIDER -->
                <div class="intern-slider">

                    <div class="intern-slides">

                        <?php foreach ($internImages as $index => $image): ?>

                            <div class="intern-slide <?= $index === 0 ? 'active' : '' ?>">

                                <img src="<?= h($image) ?>"
                                     alt="Pengalaman pelatih terdahulu <?= $index + 1 ?>"
                                     loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">

                                <div class="intern-caption">

                                    <span>PENGALAMAN LATIHAN INDUSTRI</span>

                                    <h3>Melangkah Bersama, Mencipta Masa Depan</h3>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>


                    <button type="button"
                            class="intern-arrow intern-prev"
                            aria-label="Imej sebelumnya">

                        <i class="bi bi-chevron-left"></i>

                    </button>


                    <button type="button"
                            class="intern-arrow intern-next"
                            aria-label="Imej seterusnya">

                        <i class="bi bi-chevron-right"></i>

                    </button>


                    <div class="intern-dots">

                        <?php foreach ($internImages as $index => $image): ?>

                            <button type="button"
                                    class="intern-dot <?= $index === 0 ? 'active' : '' ?>"
                                    data-intern-slide="<?= $index ?>"
                                    aria-label="Imej pelatih <?= $index + 1 ?>">
                            </button>

                        <?php endforeach; ?>

                    </div>

                </div>


            </div>

        </div>

    </div>

</section>


<!-- SLIDER JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // HERO SLIDER
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('[data-hero-slide]');

    let heroIndex = 0;

    function showHero(index) {
        if (!heroSlides.length) return;

        heroIndex = (index + heroSlides.length) % heroSlides.length;

        heroSlides.forEach((slide, i) => {
            slide.classList.toggle('active', i === heroIndex);
        });

        heroDots.forEach((dot, i) => {
            dot.classList.toggle('active', i === heroIndex);
        });
    }

    heroDots.forEach((dot, index) => {
        dot.addEventListener('click', () => showHero(index));
    });

    if (heroSlides.length > 1) {
        setInterval(() => showHero(heroIndex + 1), 5000);
    }


    // PREVIOUS INTERNS SLIDER
    const internSlides = document.querySelectorAll('.intern-slide');
    const internDots = document.querySelectorAll('[data-intern-slide]');

    const prev = document.querySelector('.intern-prev');
    const next = document.querySelector('.intern-next');

    let internIndex = 0;

    function showIntern(index) {
        if (!internSlides.length) return;

        internIndex = (index + internSlides.length) % internSlides.length;

        internSlides.forEach((slide, i) => {
            slide.classList.toggle('active', i === internIndex);
        });

        internDots.forEach((dot, i) => {
            dot.classList.toggle('active', i === internIndex);
        });
    }

    prev?.addEventListener('click', () => showIntern(internIndex - 1));
    next?.addEventListener('click', () => showIntern(internIndex + 1));

    internDots.forEach((dot, index) => {
        dot.addEventListener('click', () => showIntern(index));
    });

    if (internSlides.length > 1) {
        setInterval(() => showIntern(internIndex + 1), 4500);
    }

});
</script>
