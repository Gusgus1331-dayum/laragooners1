<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Buat akun<?php $this->endSection() ?>

<?php $this->section('kelas') ?>wadah halaman masuk<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <?php $isian = session('isian') ?? []; ?>
    <div class="masuk-form">
        <div class="baris-sebar"><h1>Buat akun</h1><?= view('partials/tutup', ['ke' => site_url('kegiatan')]) ?></div>
        <?= view('partials/pesan') ?>
        <nav class="pilih-jenis" aria-label="Jenis akun">
            <a href="<?= site_url('daftar') ?>"<?= $pengunjung ? '' : ' aria-current="true"' ?>>Mahasiswa</a>
            <a href="<?= site_url('daftar') ?>?jenis=pengunjung"<?= $pengunjung ? ' aria-current="true"' : '' ?>>Pengunjung luar</a>
        </nav>
        <form data-validasi method="post" enctype="multipart/form-data" action="<?= site_url('daftar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="jenis" value="<?= $pengunjung ? 'pengunjung' : 'mahasiswa' ?>">
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama"
                    value="<?= esc($isian['nama'] ?? '', 'attr') ?>">
                <span id="e-nama" class="galat">Isi nama lengkap.</span>
            </div>
            <?php if ($pengunjung): ?>
            <div class="field">
                <label for="asal">Asal</label>
                <span class="petunjuk" id="h-asal">Sekolah, kampus, atau instansi. Tulis Umum kalau tidak ada.</span>
                <input id="asal" name="asal" autocomplete="organization" maxlength="100" required data-error="e-asal" aria-describedby="h-asal"
                    value="<?= esc($isian['asal'] ?? '', 'attr') ?>">
                <span id="e-asal" class="galat">Isi asalmu, atau tulis Umum.</span>
            </div>
            <?php else: ?>
            <div class="field">
                <label for="nim">NIM</label>
                <span class="petunjuk" id="h-nim">Huruf dan angka, tanpa spasi.</span>
                <input id="nim" name="nim" autocomplete="off" autocapitalize="characters" spellcheck="false"
                    pattern="[A-Za-z0-9]{8,20}" required data-error="e-nim" aria-describedby="h-nim"
                    value="<?= esc($isian['nim'] ?? '', 'attr') ?>">
                <span id="e-nim" class="galat">NIM berisi 8 sampai 20 huruf atau angka.</span>
            </div>
            <div class="field">
                <label for="prodi">Program studi</label>
                <select id="prodi" name="prodi" required data-error="e-prodi">
                    <option value="">Pilih program studi</option>
                    <?php foreach (App\Models\UserModel::PRODI as $kode => $namaProdi): ?>
                        <option value="<?= $kode ?>"<?= ($isian['prodi'] ?? '') === $kode ? ' selected' : '' ?>><?= $namaProdi ?></option>
                    <?php endforeach; ?>
                </select>
                <span id="e-prodi" class="galat">Pilih program studi.</span>
            </div>
            <?php endif; ?>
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
            <div class="field">
                <label for="foto">Foto profil <span class="wajib">(boleh kosong)</span></label>
                <span class="petunjuk" id="h-foto">JPG, PNG, atau WebP. Setelah memilih, kamu bisa menggeser dan memperbesarnya. Hanya terlihat olehmu dan admin.</span>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" data-error="e-foto" aria-describedby="h-foto" data-potong="Pakai foto" data-maks-satu="<?= 2 * 1024 * 1024 ?>">
                <span id="e-foto" class="galat">Pilih foto paling besar 2 MB.</span>
            </div>
            <p class="muted">Periksa lagi <?= $pengunjung ? 'namamu' : 'nama, NIM, dan prodimu' ?>. Setelah akun jadi, mengubahnya perlu persetujuan admin.</p>
            <button class="btn btn-penuh" type="submit">Buat akun</button>
        </form>
        <p class="jarak-atas">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
    <?= view('auth/_samping', ['mendatang' => $mendatang]) ?>
<?php $this->endSection() ?>
