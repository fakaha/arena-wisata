<?php get_header(); ?>

<main>
       <section class="hero">
        <img class="hero-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/img1.jpg" alt="Banner Pelatihan">
        
        <div class="container hero-content">
            <p>Program Pelatihan</p>
            <h2>Kembangkan Kompetensi, Siapkan <br> Diri untuk Tantangan Profesional</h2>
        </div>
    </section>

    <section class="search-section">
        <div class="container">
            <form class="search-form" method="get" action="">
                <div class="search-top">
                    <input type="text" class="search-input" placeholder="Cari Pelatihan atau Kompetensi">
                    <button type="submit" class="btn-search">Cari Pelatihan</button>
                </div>

                <div class="filter-row">
                    <select class="filter-pill">
                        <option value="">Kategori</option>
                    </select>
                    <select class="filter-pill">
                        <option value="">Metode</option>
                    </select>
                    <select class="filter-pill">
                        <option value="">Sertifikasi</option>
                    </select>
                    <select class="filter-pill">
                        <option value="">Lokasi</option>
                    </select>
                    <select class="filter-pill">
                        <option value="">Urutkan</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <section class="catalog-section bg-white">
        <div class="container">
            <h2 class="section-title">Sertifikasi</h2>

            <div class="catalog-grid">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                <a href="<?php echo home_url('/detail-pelatihan'); ?>" class="training-card">
                    <div class="card-thumb">
                        <span class="badge-online">Online</span>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img1.jpg" alt="Pelatihan Ahli K3 Umum">
                    </div>
                    <div class="card-info">
                        <h3 class="card-title">Pelatihan Ahli K3 Umum</h3>
                        <p class="card-category">K3 & Safety <span>|</span> Yogyakarta</p>
                        <p class="card-date">12 September 2025</p>
                    </div>
                </a>
                <?php endfor; ?>
            </div>

            <div class="pagination">
                <a href="#" class="page-btn nav-arrow">&lsaquo;</a>
                <a href="#" class="page-btn">1</a>
                <a href="#" class="page-btn active">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn">4</a>
                <a href="#" class="page-btn">5</a>
                <a href="#" class="page-btn nav-arrow">&rsaquo;</a>
            </div>
        </div>
    </section>

    <section class="catalog-section bg-soft">
        <div class="container">
            <h2 class="section-title">Non Sertifikasi</h2>

            <div class="catalog-grid">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                <a href="<?php echo home_url('/detail-pelatihan'); ?>" class="training-card">
                    <div class="card-thumb">
                        <span class="badge-online">Online</span>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img1.jpg" alt="Pelatihan Ahli K3 Umum">
                    </div>
                    <div class="card-info">
                        <h3 class="card-title">Pelatihan Ahli K3 Umum</h3>
                        <p class="card-category">K3 & Safety <span>|</span> Yogyakarta</p>
                        <p class="card-date"> 12 September 2025</p>
                    </div>
                </a>
                <?php endfor; ?>
            </div>

            <div class="pagination">
                <a href="#" class="page-btn nav-arrow">&lsaquo;</a>
                <a href="#" class="page-btn">1</a>
                <a href="#" class="page-btn active">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn">4</a>
                <a href="#" class="page-btn">5</a>
                <a href="#" class="page-btn nav-arrow">&rsaquo;</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>