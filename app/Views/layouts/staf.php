<!doctype html>
<html lang="id">
<head>
<?= view('partials/head', ['judul' => $this->renderSection('judul')]) ?>
</head>
<body>
<a class="lewati" href="#isi">Lewati ke konten</a>
<div class="app-staf">
<header class="topbar-staf on-navy">
    <?= view('partials/tombol_menu') ?>
    <span class="merek"><?= view('partials/merek') ?></span>
    <?= view('partials/tombol_tema') ?>
</header>
<aside class="sidebar on-navy" aria-label="Navigasi staf">
    <a class="merek" href="<?= site_url('kegiatan') ?>"><?= view('partials/merek') ?></a>
    <nav aria-label="Menu staf" data-nav>
        <ul>
            <li><a href="<?= site_url('kegiatan') ?>"<?= menu_aktif('kegiatan') ?>>Kegiatan</a></li>
            <?php if (boleh_kelola()): ?>
                <li><a href="<?= site_url('kategori') ?>"<?= menu_aktif('kategori') ?>>Kategori</a></li>
            <?php endif; ?>
            <li><a href="<?= site_url('kegiatan/statistik') ?>"<?= menu_aktif('kegiatan/statistik') ?>>Statistik</a></li>
        </ul>
        <p class="sidebar-judul"><?= esc(auth()->user()->nama) ?> (<?= esc(peran()) ?>)</p>
        <ul><li><?= view('partials/keluar') ?></li></ul>
    </nav>
    <?= view('partials/tombol_tema', ['teks' => true]) ?>
</aside>
<main id="isi" class="konten-staf"><div class="isi">
<?= $this->renderSection('konten') ?>
</div></main>
</div>
<script src="<?= aset('portal.js') ?>" defer></script>
</body>
</html>
