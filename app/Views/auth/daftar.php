<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Buat akun<?php $this->endSection() ?>

<?php $this->section('kelas') ?>wadah halaman masuk<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <?php $isian = session('isian') ?? []; ?>
    <div class="masuk-form">
        <div class="baris-sebar"><h1>Buat akun</h1><?= view('partials/tutup', ['ke' => site_url('kegiatan')]) ?></div>
        <?= view('partials/pesan') ?>
        <p>Untuk orang dari luar kampus. Mahasiswa tidak perlu daftar, langsung <a href="<?= site_url('login') ?>">masuk dengan NIM</a>.</p>
        <form data-validasi method="post" action="<?= site_url('daftar') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama"
                    value="<?= esc($isian['nama'] ?? '', 'attr') ?>">
                <span id="e-nama" class="galat">Isi nama lengkap.</span>
            </div>
            <div class="field">
                <label for="asal">Asal</label>
                <span class="petunjuk" id="h-asal">Sekolah, kampus, atau instansi. Tulis Umum kalau tidak ada.</span>
                <input id="asal" name="asal" autocomplete="organization" maxlength="100" required data-error="e-asal" aria-describedby="h-asal"
                    value="<?= esc($isian['asal'] ?? '', 'attr') ?>">
                <span id="e-asal" class="galat">Isi asalmu, atau tulis Umum.</span>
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
            <button class="btn btn-penuh" type="submit">Buat akun</button>
        </form>
        <p class="jarak-atas">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
    <?= view('auth/_samping', ['mendatang' => $mendatang]) ?>
<?php $this->endSection() ?>
