<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Foto kampus<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?php $maks = \App\Libraries\PengolahGambar::maksKampus(); ?>
<h1>Foto kampus</h1>
<p>Jadi latar halaman masuk dan buat akun, dan tampil di dashboard.</p>
<?= view('partials/pesan') ?>
<div class="pratinjau"><?= foto_kampus('Foto kampus saat ini') ?: '<div class="slot">' . ikon('gambar') . '<span>Belum ada foto</span></div>' ?></div>
<form class="wadah-form" method="post" enctype="multipart/form-data" action="<?= site_url('foto-kampus') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="foto">Berkas foto</label>
        <span class="petunjuk" id="h-foto">JPG, PNG, atau WebP. Maksimal <?= $maks ?> MB. Supaya tidak buram, pakai foto melebar yang lebarnya minimal 1920 piksel. Fotonya tampil utuh di dashboard. Di halaman masuk, tepinya bisa terpotong supaya memenuhi layar.</span>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="h-foto" data-maks-satu="<?= $maks * 1024 * 1024 ?>">
    </div>
    <div class="baris">
        <button class="btn" type="submit"><?= ikon('unggah') ?>Unggah foto</button>
        <?php if (berkas_foto_kampus() !== []): ?>
            <button type="button" class="btn btn-bahaya" data-dialog="hapus" data-nama="Foto kampus" data-aksi="<?= site_url('foto-kampus/hapus') ?>"><?= ikon('hapus') ?>Hapus foto</button>
        <?php endif; ?>
        <a class="btn btn-tenang" href="<?= site_url('dashboard') ?>">Batal</a>
    </div>
</form>
<?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus foto kampus?', 'awal' => 'Foto ini', 'lanjutan' => 'akan dihapus dari semua halaman.', 'tombol' => 'Hapus foto']) ?>
<?php $this->endSection() ?>
