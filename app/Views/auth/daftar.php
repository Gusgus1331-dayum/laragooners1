<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Buat akun<?php $this->endSection() ?>

<?php $this->section('kelas') ?>wadah halaman auth<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <?php $isian = session('isian') ?? []; ?>
    <?= seni('Buat akun', 'Lomba', '1/1') ?>
    <div class="auth-isi">
        <h1>Buat akun</h1>
        <?= view('partials/pesan') ?>
        <form data-validasi method="post" action="<?= site_url('daftar') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama"
                    value="<?= esc($isian['nama'] ?? '', 'attr') ?>">
                <span id="e-nama" class="galat">Isi nama lengkap.</span>
            </div>
            <div class="field">
                <label for="nim">NIM</label>
                <span class="petunjuk" id="h-nim">Huruf dan angka, tanpa spasi.</span>
                <input id="nim" name="nim" autocomplete="off" autocapitalize="characters" spellcheck="false"
                    pattern="[A-Za-z0-9]{8,20}" required data-error="e-nim" aria-describedby="h-nim"
                    value="<?= esc($isian['nim'] ?? '', 'attr') ?>">
                <span id="e-nim" class="galat">NIM berisi 8 sampai 20 huruf atau angka.</span>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="username" spellcheck="false" maxlength="190" required data-error="e-email"
                    value="<?= esc($isian['email'] ?? '', 'attr') ?>">
                <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <span class="petunjuk" id="h-password">Minimal 8 karakter, berisi huruf dan angka.</span>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8"
                    pattern="(?=.*[A-Za-z])(?=.*[0-9]).*" required data-error="e-password" aria-describedby="h-password">
                <span id="e-password" class="galat">Kata sandi minimal 8 karakter, berisi huruf dan angka.</span>
            </div>
            <div class="field">
                <label for="konfirmasi">Ulangi kata sandi</label>
                <input id="konfirmasi" name="konfirmasi" type="password" autocomplete="new-password" required data-error="e-konfirmasi">
                <span id="e-konfirmasi" class="galat">Ulangi kata sandi yang sama.</span>
            </div>
            <button class="btn btn-penuh" type="submit">Buat akun</button>
        </form>
        <p class="jarak-atas">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
<?php $this->endSection() ?>
