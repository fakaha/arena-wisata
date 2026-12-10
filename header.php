<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Consultant</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="navbar">
        <div class="container navbar-inner">
            <div class="left">
                <a href="<?php echo home_url('/'); ?>" class="logo">
                FRESH <span>Consultant</span>
            </a>

            <nav class="nav-menu">
                <a href="<?php echo home_url('/'); ?>">Beranda</a>
                <a href="#">Tentang Kami</a>
                <a href="#">Pelatihan</a>
                <a href="#">Artikel</a>
                <a href="#">Aktivitas</a>
                <a href="#">Kontak</a>
            </nav>
            </div>
            

            <div class="nav-actions">
                <a href="<?php echo home_url('/pendaftaran-pelatihan'); ?>" class="btn-primary">Hubungi Kami</a>
            </div>
        </div>
    </header>