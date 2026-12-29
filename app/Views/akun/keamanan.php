<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Kata sandi<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?php if ($wajibGanti): ?>
    <div class="baris-sebar"><h1>Profil</h1><?= view('partials/keluar') ?></div>
    <?= view('partials/pesan') ?>
    <div class="alert alert-warn" role="alert"><div><strong>Ganti kata sandi dulu</strong><p>Kata sandimu masih sementara. Halaman lain terbuka setelah kamu menggantinya.</p></div></div>
<?php else: ?>
    <?= view('akun/_kepala', ['user' => $user]) ?>
<?php endif; ?>
<div class="lembar">
<section class="lembar-bagian" aria-labelledby="j-sandi">
<div><h2 id="j-sandi">Ganti kata sandi</h2><p class="muted">Perangkat lain yang masih masuk akan ikut dikeluarkan.</p></div>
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
</section>
<?php if (! $wajibGanti && adalah_peserta()): ?>
    <section class="lembar-bagian" aria-labelledby="j-email">
        <div><h2 id="j-email">Ganti email</h2><p class="muted patah">Sekarang <?= esc($user->email) ?></p></div>
        <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil/email') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email baru</label>
                <input id="email" name="email" type="email" autocomplete="email" spellcheck="false" maxlength="190" required data-error="e-email">
                <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
            </div>
            <div class="field">
                <label for="sandi">Kata sandi sekarang</label>
                <span class="petunjuk" id="h-sandi">Untuk memastikan ini memang kamu.</span>
                <input id="sandi" name="sandi" type="password" autocomplete="current-password" required data-error="e-sandi" aria-describedby="h-sandi">
                <span id="e-sandi" class="galat">Isi kata sandi yang sekarang.</span>
            </div>
            <button class="btn" type="submit">Ganti email</button>
        </form>
    </section>
<?php endif; ?>
</div>
<?php $this->endSection() ?>
