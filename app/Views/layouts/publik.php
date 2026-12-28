<!doctype html>
<html lang="id">
<head>
<?= view('partials/head', ['judul' => $this->renderSection('judul')]) ?>
</head>
<body class="layar-penuh">
<a class="lewati" href="#isi">Lewati ke konten</a>
<header class="nav-top">
    <div class="wadah">
        <a class="merek" href="<?= site_url('kegiatan') ?>"><?= view('partials/merek') ?></a>
        <nav aria-label="Menu utama" data-nav>
            <ul class="nav-links">
                <li><a href="<?= site_url('kegiatan') ?>"<?= menu_aktif('kegiatan') ?>>Beranda</a></li>
                <?php if (peran() === null): ?>
                    <li><a href="<?= site_url('kegiatan/statistik') ?>"<?= menu_aktif('kegiatan/statistik') ?>>Statistik</a></li>
                    <li><a href="<?= site_url('login') ?>"<?= menu_aktif('login') ?>>Masuk</a></li>
                    <li><a class="btn btn-kecil" href="<?= site_url('daftar') ?>"<?= menu_aktif('daftar') ?>>Daftar</a></li>
                <?php else: ?>
                    <li><a href="<?= site_url('favorit') ?>"<?= menu_aktif('favorit') ?>>Favorit</a></li>
                    <li><a href="<?= site_url('kegiatan-saya') ?>"<?= menu_aktif('kegiatan-saya') ?>>Kegiatan saya</a></li>
                    <li><a href="<?= site_url('profil') ?>"<?= menu_aktif('profil') ?>>Profil</a></li>
                    <li><?= view('partials/keluar') ?></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (peran() !== null): ?>
            <?php $aku = auth()->user(); ?>
            <a class="nav-aksi" href="<?= site_url('profil') ?>" aria-label="Profil <?= esc($aku->nama, 'attr') ?>"><?= foto_profil($aku->id, $aku->nama, $aku->foto) ?><span class="teks-kecil"><?= esc($aku->nama) ?></span></a>
        <?php endif; ?>
        <?= view('partials/tombol_tema') ?>
        <?= view('partials/tombol_menu') ?>
    </div>
</header>
<main id="isi" class="<?= $this->renderSection('kelas') ?: 'wadah halaman' ?>">
<?= $this->renderSection('konten') ?>
</main>
<footer class="footer">
    <div class="wadah"><p>Portal Kegiatan Kampus. Tugas Pemrograman Framework, STMIK Palangka Raya.</p></div>
</footer>
<script src="<?= aset('portal.js') ?>" defer></script>
</body>
</html>
