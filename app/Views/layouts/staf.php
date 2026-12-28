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
        <ul>
            <?php foreach (menu_staf() as $path => $label): ?>
                <li><a href="<?= site_url($path) ?>"<?= menu_aktif($path) ?>><?= $label ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php $aku = auth()->user(); ?>
        <div class="sidebar-akun">
            <p class="sidebar-judul orang"><?= foto_profil($aku->id, $aku->nama, $aku->foto) ?><span><?= esc($aku->nama) ?> (<?= esc(peran()) ?>)</span></p>
            <?= view('partials/keluar') ?>
        </div>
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
