<?php // Halaman galat berdiri sendiri: tidak menyentuh sesi atau database, karena bisa tampil saat keduanya bermasalah. ?>
<!doctype html>
<html lang="id">
<head>
<?php $judul = $judulGalat; include __DIR__ . '/head.php'; ?>
<meta name="robots" content="noindex">
</head>
<body>
<main class="wadah-sempit halaman">
    <div class="kartu-umum">
        <h1><?= esc($judulGalat) ?></h1>
        <p><?= esc($pesanGalat) ?></p>
        <a class="btn" href="<?= site_url('kegiatan') ?>">Kembali ke daftar kegiatan</a>
    </div>
</main>
</body>
</html>
