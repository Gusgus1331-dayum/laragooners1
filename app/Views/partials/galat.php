<?php // Halaman galat berdiri sendiri: tidak menyentuh sesi atau database, karena bisa tampil saat keduanya bermasalah. ?>
<!doctype html>
<html lang="id">
<head>
<?php $judul = $judulGalat; include __DIR__ . '/head.php'; ?>
<meta name="robots" content="noindex">
</head>
<body class="layar-penuh">
<main class="wadah halaman auth">
    <canvas class="seni" data-judul="<?= esc($judulGalat, 'attr') ?>" data-kategori="Kunjungan" data-rasio="1/1" aria-hidden="true"></canvas>
    <div class="auth-isi">
        <h1><?= esc($judulGalat) ?></h1>
        <p><?= esc($pesanGalat) ?></p>
        <a class="btn" href="<?= site_url('kegiatan') ?>">Kembali ke daftar kegiatan</a>
    </div>
</main>
<script src="<?= aset('seni.js') ?>" defer></script>
</body>
</html>
