<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Profil<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Profil</h1>
<?= view('partials/pesan') ?>
<?php if ($wajibGanti): ?>
    <div class="alert alert-warn" role="alert"><div><strong>Ganti kata sandi dulu</strong><p>Kata sandimu masih sementara. Halaman lain terbuka setelah kamu menggantinya.</p></div></div>
<?php else: ?>
    <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil') ?>">
        <?= csrf_field() ?>
        <dl class="fakta">
            <dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd>
            <?php if ($user->nim): ?><dt>NIM</dt><dd><?= esc($user->nim) ?></dd><?php endif; ?>
            <dt>Role</dt><dd><?= esc(ucfirst(peran())) ?></dd>
        </dl>
        <div class="field">
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama" value="<?= esc($user->nama, 'attr') ?>">
            <span id="e-nama" class="galat">Isi nama lengkap.</span>
        </div>
        <button class="btn" type="submit">Simpan nama</button>
    </form>
<?php endif; ?>

<h2 class="jarak-atas-besar">Ganti kata sandi</h2>
<form class="wadah-form" data-validasi method="post" action="<?= site_url('profil/password') ?>">
    <?= csrf_field() ?>
    <input type="email" name="username" value="<?= esc($user->email, 'attr') ?>" autocomplete="username" hidden>
    <div class="field">
        <label for="lama"><?= $wajibGanti ? 'Kata sandi sementara' : 'Kata sandi lama' ?></label>
        <input id="lama" name="lama" type="password" autocomplete="current-password" required data-error="e-lama">
        <span id="e-lama" class="galat">Isi kata sandi yang sekarang.</span>
    </div>
    <div class="field">
        <label for="password">Kata sandi baru</label>
        <span class="petunjuk" id="h-password">Minimal 8 karakter, berisi huruf dan angka.</span>
        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8"
            pattern="(?=.*[A-Za-z])(?=.*[0-9]).*" required data-error="e-password" aria-describedby="h-password">
        <span id="e-password" class="galat">Kata sandi minimal 8 karakter, berisi huruf dan angka.</span>
    </div>
    <div class="field">
        <label for="konfirmasi">Ulangi kata sandi baru</label>
        <input id="konfirmasi" name="konfirmasi" type="password" autocomplete="new-password" required data-error="e-konfirmasi">
        <span id="e-konfirmasi" class="galat">Ulangi kata sandi yang sama.</span>
    </div>
    <button class="btn" type="submit">Ganti kata sandi</button>
</form>
<?php $this->endSection() ?>
