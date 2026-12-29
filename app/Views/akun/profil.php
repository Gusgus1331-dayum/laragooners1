<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Profil<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?php $siswa = peran() === 'mahasiswa'; ?>
<?= view('akun/_kepala', ['user' => $user]) ?>
<div class="lembar">
    <section class="lembar-bagian" aria-labelledby="j-data">
        <h2 id="j-data">Data diri</h2>
        <div>
            <dl class="fakta">
                <dt>Nama</dt><dd class="patah"><?= esc($user->nama) ?></dd>
                <?php if ($siswa): ?>
                    <dt>NIM</dt><dd><?= esc($user->nim ?? '-') ?></dd>
                    <dt>Prodi</dt><dd><?= App\Models\UserModel::PRODI[$user->prodi] ?? '-' ?></dd>
                <?php elseif (adalah_peserta()): ?>
                    <dt>Asal</dt><dd class="patah"><?= esc($user->asal ?? '-') ?></dd>
                <?php endif; ?>
                <?php if (! $siswa): ?><dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd><?php endif; ?>
            </dl>
            <?php if ($siswa): ?><p class="muted jarak-atas">Data dari kampus, tidak bisa diubah di sini. Kalau ada yang salah, hubungi admin kampus.</p><?php endif; ?>
        </div>
    </section>
    <section class="lembar-bagian" aria-labelledby="j-foto">
        <h2 id="j-foto">Foto profil</h2>
        <form data-validasi method="post" enctype="multipart/form-data" action="<?= site_url('profil/foto') ?>">
            <?= csrf_field() ?>
            <p class="muted" id="h-foto">JPG, PNG, atau WebP. Posisinya bisa digeser setelah kamu memilih. Hanya terlihat olehmu dan admin.</p>
            <div class="baris">
                <span class="pilih-foto">
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="h-foto" data-potong="Simpan foto" data-maks-satu="<?= 2 * 1024 * 1024 ?>">
                    <label class="btn" for="foto"><?= ikon('unggah') ?><?= $user->foto ? 'Ganti foto' : 'Pilih foto' ?></label>
                </span>
                <noscript><button class="btn" type="submit">Unggah</button></noscript>
                <?php if ($user->foto): ?>
                    <button type="button" class="btn btn-bahaya" data-dialog="hapus-foto" data-nama="Foto profilmu" data-aksi="<?= site_url('profil/foto/hapus') ?>"><?= ikon('hapus') ?>Hapus foto</button>
                <?php endif; ?>
            </div>
        </form>
    </section>
    <?php if (! adalah_peserta()): ?>
        <section class="lembar-bagian" aria-labelledby="j-nama">
            <h2 id="j-nama">Nama</h2>
            <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil') ?>">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama" value="<?= esc($user->nama, 'attr') ?>">
                    <span id="e-nama" class="galat">Isi nama lengkap.</span>
                </div>
                <button class="btn" type="submit">Simpan nama</button>
            </form>
        </section>
    <?php endif; ?>
</div>
<?= view('partials/dialog', ['id' => 'hapus-foto', 'judul' => 'Hapus foto profil?', 'awal' => 'Foto profilmu', 'lanjutan' => 'akan dihapus dan tidak bisa dikembalikan.', 'tombol' => 'Hapus foto']) ?>
<?php $this->endSection() ?>
