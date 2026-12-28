<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Masuk<?php $this->endSection() ?>

<?php $this->section('kelas') ?>wadah halaman auth<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <?= seni('Masuk', 'Kunjungan', '1/1') ?>
    <div class="auth-isi">
        <h1>Masuk</h1>
        <?= view('partials/pesan') ?>
        <form data-validasi method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="username" spellcheck="false" required data-error="e-email"
                    value="<?= esc(session('email') ?? '', 'attr') ?>">
                <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required data-error="e-password">
                <span id="e-password" class="galat">Isi kata sandi.</span>
            </div>
            <div class="cek">
                <input id="ingat" name="ingat" type="checkbox" value="1">
                <label for="ingat">Ingat saya selama 7 hari (khusus mahasiswa)</label>
            </div>
            <button class="btn btn-penuh" type="submit">Masuk</button>
        </form>
        <p class="jarak-atas">Belum punya akun? <a href="<?= site_url('daftar') ?>">Daftar</a></p>
    </div>
<?php $this->endSection() ?>
