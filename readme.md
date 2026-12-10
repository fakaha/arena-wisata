- Halaman utama (`front-page.php`) dengan hero banner, form pencarian, filter pelatihan (metode, lokasi, urutan), serta katalog program

- Integrasi data pelatihan dinamis menggunakan post WordPress dan Custom Fields

# Cara Install
1. Clone repository
2. Masuk ke wordpress admin dashboard, pilih menu appearance, themes, aktifkan themes (fresh consultant theme)
3. Pilh menu Posts, Categories, beri nama Sertifikasi dengan slug sertifikasi. Lalu tambah juga nnama Non Sertifikasi dengan slug non-sertifikasi.
4. Pilih Add Posts, masukan title, deskripsi dan pilih kategori antara sertifikasi dan non sertifikasi.

# Bagian Bantuan AI
1. Pada awal setup saya dibantu AI seperti file apa saja yang diperlukan, dan kode awal sesuai syntax wordpresss juga dibantu AI karena saya belum pernah pakai wordpress
2. Syntax wordpress beberapa dibantu AI dan juga masih tanya ke AI seperti contohnya :
- get_template_directory_uri
- wp_head
- wp_enqueue_style('fc-style', get_stylesheet_uri());
    wp_enqueue_style('fc-main', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_script('fc-script', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);

- WP_Query
