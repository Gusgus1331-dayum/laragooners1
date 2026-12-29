<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Masuk<?php $this->endSection() ?>

<?php $this->section('kelas') ?>wadah halaman masuk<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <div class="masuk-form">
        <div class="baris-sebar"><h1>Masuk</h1><?= view('partials/tutup', ['ke' => site_url('kegiatan')]) ?></div>
        <?= view('partials/pesan') ?>
        <form data-validasi method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">NIM atau email</label>
                <span class="petunjuk" id="h-email">Mahasiswa cukup memakai NIM. Dosen, staf, dan pengunjung luar memakai email.</span>
                <input id="email" name="email" autocomplete="username" autocapitalize="none" autocorrect="off" aria-describedby="h-email" spellcheck="false" required data-error="e-email"
                    value="<?= esc(session('email') ?? '', 'attr') ?>">
                <span id="e-email" class="galat">Isi NIM atau email.</span>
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
        <p class="jarak-atas">Dari luar kampus? <a href="<?= site_url('daftar') ?>">Daftar di sini</a></p>
        <p class="muted teks-kecil">Lupa atau belum tahu kata sandi? Hubungi admin kampus untuk mendapat kata sandi sementara.</p>
    </div>
    <?= view('auth/_samping', ['mendatang' => $mendatang]) ?>
<?php $this->endSection() ?>
