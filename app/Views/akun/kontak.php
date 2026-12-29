<?php // Satu-satunya tempat peserta mengubah datanya. Mahasiswa hanya kontak, pengunjung luar juga nama dan asal. ?>
<?php $this->extend('layouts/publik') ?>
<?php $siswa = peran() === 'mahasiswa'; ?>
<?php $judul = $siswa ? 'Kontak' : 'Ubah profil'; ?>
<?php $this->section('judul') ?><?= $judul ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('akun/_kepala', ['user' => $user]) ?>
<?php $email = email_akun($user->email); ?>
<?php $isian = (session('isian') ?? []) + ['nama' => $user->nama, 'asal' => $user->asal, 'alamat' => $user->alamat, 'telepon' => $user->telepon]; ?>
<div class="lembar">
<section class="lembar-bagian" aria-labelledby="j-kontak">
    <div><h2 id="j-kontak"><?= $siswa ? 'Alamat dan telepon' : 'Data diri' ?></h2><p class="muted">Alamat dan telepon hanya terlihat olehmu dan admin.</p></div>
    <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil') ?>">
        <?= csrf_field() ?>
        <?php if (! $siswa): ?>
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <span class="petunjuk" id="h-nama">Tercetak di sertifikat.</span>
                <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama" aria-describedby="h-nama" value="<?= esc($isian['nama'], 'attr') ?>">
                <span id="e-nama" class="galat">Isi nama lengkap.</span>
            </div>
            <div class="field">
                <label for="asal">Asal</label>
                <span class="petunjuk" id="h-asal">Sekolah, kampus, atau instansi. Tulis Umum kalau tidak ada.</span>
                <input id="asal" name="asal" autocomplete="organization" maxlength="100" required data-error="e-asal" aria-describedby="h-asal" value="<?= esc($isian['asal'] ?? '', 'attr') ?>">
                <span id="e-asal" class="galat">Isi asalmu, atau tulis Umum.</span>
            </div>
        <?php endif; ?>
        <div class="field">
            <label for="alamat">Alamat <span class="wajib">(boleh kosong)</span></label>
            <input id="alamat" name="alamat" autocomplete="street-address" maxlength="200" value="<?= esc($isian['alamat'] ?? '', 'attr') ?>">
        </div>
        <div class="field">
            <label for="telepon">Nomor telepon <span class="wajib">(boleh kosong)</span></label>
            <input id="telepon" name="telepon" type="tel" autocomplete="tel" maxlength="20" pattern="\+?[0-9 \-]{8,20}" data-error="e-telepon" value="<?= esc($isian['telepon'] ?? '', 'attr') ?>">
            <span id="e-telepon" class="galat">Nomor telepon berisi 8 sampai 15 angka.</span>
        </div>
        <button class="btn" type="submit">Simpan</button>
    </form>
</section>
<section class="lembar-bagian" aria-labelledby="j-email">
        <div><h2 id="j-email">Email</h2><p class="muted patah"><?= $email === null ? 'Belum ditambahkan. Setelah diisi, kamu bisa masuk dengan NIM atau email.' : 'Sekarang ' . esc($email) ?></p></div>
        <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil/email') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email"><?= $email === null ? 'Email' : 'Email baru' ?></label>
                <input id="email" name="email" type="email" autocomplete="email" spellcheck="false" maxlength="190" required data-error="e-email">
                <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
            </div>
            <div class="field">
                <label for="sandi">Kata sandi sekarang</label>
                <span class="petunjuk" id="h-sandi">Untuk memastikan ini memang kamu.</span>
                <input id="sandi" name="sandi" type="password" autocomplete="current-password" required data-error="e-sandi" aria-describedby="h-sandi">
                <span id="e-sandi" class="galat">Isi kata sandi yang sekarang.</span>
            </div>
            <button class="btn" type="submit">Simpan email</button>
        </form>
    </section>
</div>
<?php $this->endSection() ?>
