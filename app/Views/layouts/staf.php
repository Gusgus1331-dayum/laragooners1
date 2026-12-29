<!doctype html>
<html lang="id">
<head>
<?= view('partials/head', ['judul' => $this->renderSection('judul')]) ?>
</head>
<body>
<a class="lewati" href="#isi">Lewati ke konten</a>
<div class="app-staf">
<header class="topbar-staf">
    <?= view('partials/tombol_menu') ?>
    <span class="merek"><?= view('partials/merek') ?></span>
    <?= view('partials/tombol_tema') ?>
</header>
<aside class="sidebar" aria-label="Navigasi staf">
    <a class="merek" href="<?= beranda() ?>"><?= view('partials/merek') ?></a>
    <nav aria-label="Menu staf" data-nav>
        <?php foreach (menu_staf() as $kelompok => $menu): ?>
            <?php if ($kelompok !== ''): ?><p class="menu-judul" id="menu-<?= url_title($kelompok, '-', true) ?>"><?= $kelompok ?></p><?php endif; ?>
            <ul<?= $kelompok === '' ? '' : ' aria-labelledby="menu-' . url_title($kelompok, '-', true) . '"' ?>>
                <?php foreach ($menu as $path => [$label, $ikon]): ?>
                    <li><a href="<?= site_url($path) ?>"<?= menu_aktif($path) ?>><?= ikon($ikon) ?><?= $label ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
        <?php $aku = auth()->user(); ?>
        <div class="sidebar-akun">
            <a class="orang" href="<?= site_url('profil') ?>"<?= menu_aktif('profil') ?>><?= foto_profil($aku->id, $aku->nama, $aku->foto) ?><span><?= esc($aku->nama) ?><small><?= esc(ucfirst(peran())) ?>, lihat profil</small></span></a>
            <?= view('partials/tombol_tema', ['teks' => true]) ?>
            <?= view('partials/keluar') ?>
        </div>
    </nav>
</aside>
<main id="isi" class="konten-staf"><div class="isi">
<?= $this->renderSection('konten') ?>
</div></main>
</div>
<script src="<?= aset('portal.js') ?>" defer></script>
</body>
</html>
