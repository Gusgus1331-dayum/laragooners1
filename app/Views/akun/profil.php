<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Profil<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?php $siswa = peran() === 'mahasiswa'; ?>
<?= view('akun/_kepala', ['user' => $user]) ?>
<?php if ($ajuan !== null && $ajuan['status'] !== 'disetujui'): ?>
    <div class="alert alert-warn"><div>
        <strong><?= $ajuan['status'] === 'menunggu' ? 'Perubahan datamu menunggu admin' : 'Perubahan datamu ditolak' ?></strong>
        <p><?= $ajuan['status'] === 'menunggu' ? '' : esc($ajuan['catatan']) . '. ' ?><a href="<?= site_url('profil/ubah-data') ?>">Buka Ubah data</a></p>
    </div></div>
<?php endif; ?>
<div class="lembar">
    <section class="lembar-bagian" aria-labelledby="j-data">
        <h2 id="j-data">Data diri</h2>
        <dl class="fakta">
            <dt>Nama</dt><dd class="patah"><?= esc($user->nama) ?></dd>
            <?php if ($siswa): ?>
                <dt>NIM</dt><dd><?= esc($user->nim ?? 'Belum diisi') ?></dd>
                <dt>Prodi</dt><dd><?= App\Models\UserModel::PRODI[$user->prodi] ?? 'Belum diisi' ?></dd>
            <?php endif; ?>
            <dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd>
        </dl>
    </section>
    <section class="lembar-bagian" aria-labelledby="j-foto">
        <h2 id="j-foto">Foto profil</h2>
        <form data-validasi method="post" enctype="multipart/form-data" action="<?= site_url('profil/foto') ?>">
            <?= csrf_field() ?>
            <p class="muted" id="h-foto">JPG, PNG, atau WebP. Posisinya bisa digeser setelah kamu memilih. Hanya terlihat olehmu dan admin.</p>
            <div class="baris">
                <span class="pilih-foto">
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="h-foto" data-potong="Simpan foto" data-kirim data-maks-satu="<?= 2 * 1024 * 1024 ?>">
                    <label class="btn" for="foto"><?= ikon('unggah') ?><?= $user->foto ? 'Ganti foto' : 'Pilih foto' ?></label>
                </span>
                <noscript><button class="btn" type="submit">Unggah</button></noscript>
                <?php if ($user->foto): ?>
                    <button type="button" class="btn btn-bahaya" data-dialog="hapus-foto" data-nama="Foto profilmu" data-aksi="<?= site_url('profil/foto/hapus') ?>"><?= ikon('hapus') ?>Hapus foto</button>
                <?php endif; ?>
            </div>
        </form>
    </section>
    <section class="lembar-bagian" aria-labelledby="j-isian">
        <h2 id="j-isian"><?= adalah_peserta() ? 'Kontak' : 'Nama' ?></h2>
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
    </section>
</div>
<?= view('partials/dialog', ['id' => 'hapus-foto', 'judul' => 'Hapus foto profil?', 'awal' => 'Foto profilmu', 'lanjutan' => 'akan dihapus dan tidak bisa dikembalikan.', 'tombol' => 'Hapus foto']) ?>
<?php $this->endSection() ?>
