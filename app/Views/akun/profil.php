<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Profil<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="baris-sebar"><h1>Profil</h1><?= view('partials/keluar') ?></div>
<?= view('partials/pesan') ?>
<?php if ($wajibGanti): ?>
    <div class="alert alert-warn" role="alert"><div><strong>Ganti kata sandi dulu</strong><p>Kata sandimu masih sementara. Halaman lain terbuka setelah kamu menggantinya.</p></div></div>
<?php else: ?>
    <?php $siswa = peran() === 'mahasiswa'; ?>
    <div class="kenalan">
        <?= foto_profil($user->id, $user->nama, $user->foto, besar: true) ?>
        <form data-validasi method="post" enctype="multipart/form-data" action="<?= site_url('profil/foto') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="foto">Foto profil</label>
                <span class="petunjuk" id="h-foto">JPG, PNG, atau WebP. Setelah memilih, kamu bisa menggeser dan memperbesarnya. Hanya terlihat olehmu dan admin.</span>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required data-error="e-foto" aria-describedby="h-foto" data-potong="Simpan foto" data-kirim data-maks-satu="<?= 2 * 1024 * 1024 ?>">
                <span id="e-foto" class="galat">Pilih foto paling besar 2 MB.</span>
            </div>
            <div class="baris">
                <button class="btn" type="submit"><?= ikon('unggah') ?><?= $user->foto ? 'Ganti foto' : 'Unggah foto' ?></button>
                <?php if ($user->foto): ?>
                    <button type="button" class="btn btn-bahaya" data-dialog="hapus-foto" data-nama="Foto profilmu" data-aksi="<?= site_url('profil/foto/hapus') ?>"><?= ikon('hapus') ?>Hapus foto</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <?= view('partials/dialog', ['id' => 'hapus-foto', 'judul' => 'Hapus foto profil?', 'awal' => 'Foto profilmu', 'lanjutan' => 'akan dihapus dan tidak bisa dikembalikan.', 'tombol' => 'Hapus foto']) ?>
    <dl class="fakta">
        <?php if (adalah_peserta()): ?><dt>Nama</dt><dd class="patah"><?= esc($user->nama) ?></dd><?php endif; ?>
        <?php if ($siswa): ?>
            <dt>NIM</dt><dd><?= esc($user->nim ?? 'Belum diisi') ?></dd>
            <dt>Prodi</dt><dd><?= App\Models\UserModel::PRODI[$user->prodi] ?? 'Belum diisi' ?></dd>
        <?php endif; ?>
        <dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd>
        <dt>Role</dt><dd><?= peran() === 'pengunjung' ? 'Pengunjung luar' : esc(ucfirst(peran())) ?></dd>
    </dl>
    <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil') ?>">
        <?= csrf_field() ?>
        <?php if (! adalah_peserta()): ?>
            <div class="field">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama" value="<?= esc($user->nama, 'attr') ?>">
                <span id="e-nama" class="galat">Isi nama lengkap.</span>
            </div>
        <?php elseif (! $siswa): ?>
            <div class="field">
                <label for="asal">Asal</label>
                <span class="petunjuk" id="h-asal">Sekolah, kampus, atau instansi. Tulis Umum kalau tidak ada.</span>
                <input id="asal" name="asal" autocomplete="organization" maxlength="100" required data-error="e-asal" aria-describedby="h-asal"
                    value="<?= esc($user->asal ?? '', 'attr') ?>">
                <span id="e-asal" class="galat">Isi asalmu, atau tulis Umum.</span>
            </div>
        <?php endif; ?>
        <?php if (adalah_peserta()): ?>
            <div class="field">
                <label for="telepon">Nomor telepon <span class="wajib">(boleh kosong)</span></label>
                <span class="petunjuk" id="h-telepon">Hanya terlihat olehmu dan admin.</span>
                <input id="telepon" name="telepon" type="tel" autocomplete="tel" maxlength="20" pattern="\+?[0-9 \-]{8,20}" data-error="e-telepon" aria-describedby="h-telepon"
                    value="<?= esc($user->telepon ?? '', 'attr') ?>">
                <span id="e-telepon" class="galat">Nomor telepon berisi 8 sampai 15 angka.</span>
            </div>
        <?php endif; ?>
        <button class="btn" type="submit">Simpan profil</button>
    </form>
    <?php if (adalah_peserta()): ?>
        <?= view('akun/_ubah_data', ['user' => $user, 'ajuan' => $ajuan, 'siswa' => $siswa]) ?>
        <h2 class="jarak-atas-besar">Ganti email</h2>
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
    <?php endif; ?>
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
