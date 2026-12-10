<?php get_header(); ?>

<?php
$keyword    = sanitize_text_field($_GET['s_pelatihan'] ?? '');
$kategori   = sanitize_text_field($_GET['kategori'] ?? '');
$metode     = sanitize_text_field($_GET['metode'] ?? '');
$jenis      = sanitize_text_field($_GET['jenis'] ?? '');
$lokasi     = sanitize_text_field($_GET['lokasi'] ?? '');
$order      = ($_GET['urutkan'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

$meta_query = array('relation' => 'AND');
if ($kategori !== '') {
    $meta_query[] = array('key' => 'kategori_topik', 'value' => $kategori, 'compare' => '=');
}
if ($metode !== '') {
    $meta_query[] = array('key' => 'metode', 'value' => $metode, 'compare' => '=');
}
if ($lokasi !== '') {
    $meta_query[] = array('key' => 'lokasi', 'value' => $lokasi, 'compare' => '=');
}
?>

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
            <form class="search-form" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <div class="search-top">
                    <input type="text" class="search-input" placeholder="Cari Pelatihan atau Kompetensi" value="<?php echo esc_attr($_GET['s_pelatihan'] ?? ''); ?>" name="s_pelatihan">
                    <button type="submit" class="btn-search">Cari Pelatihan</button>
                </div>

                <div class="filter-row">
                    <select class="filter-pill">
                        <option value="">Kategori</option>
                    </select>
                    <select class="filter-pill" onchange="this.form.submit()" name="metode">
                        <option value="">Metode</option>
                        <option value="Online" <?php selected($_GET['metode'] ?? '', 'Online'); ?>>Online</option>
                        <option value="Offline" <?php selected($_GET['metode'] ?? '', 'Offline'); ?>>Offline</option>
                    </select>
                    <select class="filter-pill">
                        <option value="">Sertifikasi</option>
                    </select>
                    <select name="lokasi" class="filter-pill" onchange="this.form.submit()">
                        <option value="">Lokasi</option>
                        <option value="Yogyakarta" <?php selected($_GET['lokasi'] ?? '', 'Yogyakarta'); ?>>Yogyakarta</option>
                        <option value="Jakarta" <?php selected($_GET['lokasi'] ?? '', 'Jakarta'); ?>>Jakarta</option>
                    </select>
                    <select name="urutkan" class="filter-pill" onchange="this.form.submit()">
                        <option value="DESC" <?php selected($_GET['urutkan'] ?? '', 'DESC'); ?>>Terbaru</option>
                        <option value="ASC" <?php selected($_GET['urutkan'] ?? '', 'ASC'); ?>>Terlama</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <?php if ($jenis === '' || $jenis === 'sertifikasi') : ?>
    <?php
    $paged_sertif = isset($_GET['paged_sertif']) ? max(1, intval($_GET['paged_sertif'])) : 1;
    $query_sertif = new WP_Query(array(
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'paged'          => $paged_sertif,
        'category_name'  => 'sertifikasi',
        's'              => $keyword,
        'order'          => $order,
        'meta_query'     => $meta_query,
    ));
    ?>

    <section class="catalog-section bg-white">
        <div class="container">
            <h2 class="section-title">Sertifikasi</h2>

            <div class="catalog-grid">
                <?php if ($query_sertif->have_posts()) : ?>
                <?php while ($query_sertif->have_posts()) : $query_sertif->the_post(); ?>
                        <?php
                        $card_metode   = get_post_meta(get_the_ID(), 'metode', true) ?: 'Online';
                        $card_kategori = get_post_meta(get_the_ID(), 'kategori_topik', true) ?: 'K3 & Safety';
                        $card_lokasi   = get_post_meta(get_the_ID(), 'lokasi', true) ?: 'Yogyakarta';
                        $card_tanggal  = get_post_meta(get_the_ID(), 'tanggal_pelatihan', true) ?: get_the_date('d F Y');
                        ?>
                        <a href="<?php the_permalink(); ?>" class="training-card">
                            <div class="card-thumb">
                                <span class="badge-online"><?php echo esc_html($card_metode); ?></span>
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img1.jpg" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="card-info">
                                <h3 class="card-title"><?php the_title(); ?></h3>
                                <p class="card-category"><?php echo esc_html($card_kategori); ?> <span>|</span> <?php echo esc_html($card_lokasi); ?></p>
                                <p class="card-date"><?php echo esc_html($card_tanggal); ?></p>
                            </div>
                        </a>
                    <?php endwhile; ?>
                    <?php else : ?>
                    <p>Tidak ada pelatihan sertifikasi yang sesuai.</p>
                <?php endif; ?>
            </div>

            <?php if ($query_sertif->max_num_pages > 1) : ?>
            <div class="pagination">
                <?php if ($paged_sertif > 1) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_sertif', $paged_sertif - 1)); ?>" class="page-btn nav-arrow">&lsaquo;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $query_sertif->max_num_pages; $i++) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_sertif', $i)); ?>" class="page-btn <?php echo ($i === $paged_sertif) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($paged_sertif < $query_sertif->max_num_pages) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_sertif', $paged_sertif + 1)); ?>" class="page-btn nav-arrow">&rsaquo;</a>
                <?php endif; ?>
            </div>
            <?php endif; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>

    
    <?php if ($jenis === '' || $jenis === 'non-sertifikasi') : ?>
    <?php
    $paged_non = isset($_GET['paged_non']) ? max(1, intval($_GET['paged_non'])) : 1;
    $query_non = new WP_Query(array(
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'paged'          => $paged_non,
        'category_name'  => 'non-sertifikasi',
        's'              => $keyword,
        'order'          => $order,
        'meta_query'     => $meta_query,
    ));
    ?>
    <section class="catalog-section bg-soft">
        <div class="container">
            <h2 class="section-title">Non Sertifikasi</h2>

            <div class="catalog-grid">
                <?php if ($query_non->have_posts()) : ?>
                    <?php while ($query_non->have_posts()) : $query_non->the_post(); ?>
                        <?php
                        $card_metode   = get_post_meta(get_the_ID(), 'metode', true) ?: 'Online';
                        $card_kategori = get_post_meta(get_the_ID(), 'kategori_topik', true) ?: 'K3 & Safety';
                        $card_lokasi   = get_post_meta(get_the_ID(), 'lokasi', true) ?: 'Yogyakarta';
                        $card_tanggal  = get_post_meta(get_the_ID(), 'tanggal_pelatihan', true) ?: get_the_date('d F Y');
                        ?>
                        <a href="<?php the_permalink(); ?>" class="training-card">
                            <div class="card-thumb">
                                <span class="badge-online"><?php echo esc_html($card_metode); ?></span>
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img1.jpg" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="card-info">
                                <h3 class="card-title"><?php the_title(); ?></h3>
                                <p class="card-category"><?php echo esc_html($card_kategori); ?> <span>|</span> <?php echo esc_html($card_lokasi); ?></p>
                                <p class="card-date"><?php echo esc_html($card_tanggal); ?></p>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>Tidak ada pelatihan non-sertifikasi yang sesuai.</p>
                <?php endif; ?>
            </div>

            <?php if ($query_non->max_num_pages > 1) : ?>
            <div class="pagination">
                <?php if ($paged_non > 1) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_non', $paged_non - 1)); ?>" class="page-btn nav-arrow">&lsaquo;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $query_non->max_num_pages; $i++) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_non', $i)); ?>" class="page-btn <?php echo ($i === $paged_non) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($paged_non < $query_non->max_num_pages) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged_non', $paged_non + 1)); ?>" class="page-btn nav-arrow">&rsaquo;</a>
                <?php endif; ?>
            </div>
            <?php endif; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>