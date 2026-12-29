<?php // Kepala halaman profil: tombol keluar dari halaman, foto, nama, dan submenu. ?>
<?php $menu = ['profil' => 'Data diri'] + (adalah_peserta() ? ['profil/ubah-data' => 'Ubah data'] : []) + ['profil/keamanan' => 'Email dan sandi']; ?>
<?php if (! adalah_peserta()) { $menu['profil/keamanan'] = 'Kata sandi'; } ?>
<header class="profil-kepala">
    <?= foto_profil($user->id, $user->nama, $user->foto, besar: true) ?>
    <div>
        <h1><?= esc($user->nama) ?></h1>
        <p class="muted"><?= peran() === 'pengunjung' ? 'Pengunjung luar' : esc(ucfirst(peran())) ?><?= $user->nim ? ', NIM ' . esc($user->nim) : '' ?></p>
    </div>
    <div class="profil-tombol"><?= view('partials/tutup', ['ke' => beranda()]) ?><?= view('partials/keluar') ?></div>
</header>
<nav class="tablist" aria-label="Bagian profil">
    <?php foreach ($menu as $path => $label): ?>
        <a href="<?= site_url($path) ?>"<?= menu_aktif($path) ?>><?= $label ?></a>
    <?php endforeach; ?>
</nav>
<?= view('partials/pesan') ?>
