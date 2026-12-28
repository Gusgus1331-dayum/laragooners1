<?php $judulHalaman = $mode === 'edit' ? 'Ubah kegiatan' : 'Kegiatan baru'; ?>
<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?><?= esc($judulHalaman) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $judulHalaman]) ?>
<h1><?= $judulHalaman ?></h1>
<?= view('partials/pesan') ?>
<form class="wadah-form" data-validasi method="post" action="<?= esc($action, 'attr') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="judul">Judul <span class="wajib">(wajib)</span></label>
        <input id="judul" name="judul" minlength="5" maxlength="150" required data-error="e-judul"
            value="<?= esc(old('judul', $item['judul'] ?? '', false), 'attr') ?>">
        <span id="e-judul" class="galat">Isi judul, minimal 5 karakter.</span>
    </div>
    <div class="kolom-2">
        <div class="field">
            <label for="kategori">Kategori <span class="wajib">(wajib)</span></label>
            <input id="kategori" name="kategori" minlength="3" maxlength="80" required data-error="e-kategori"
                value="<?= esc(old('kategori', $item['kategori'] ?? '', false), 'attr') ?>">
            <span id="e-kategori" class="galat">Isi kategori, minimal 3 karakter.</span>
        </div>
        <div class="field">
            <label for="kuota">Kuota <span class="wajib">(wajib)</span></label>
            <input id="kuota" name="kuota" type="number" min="0" max="1000" required data-error="e-kuota"
                value="<?= esc(old('kuota', $item['kuota'] ?? 0, false), 'attr') ?>">
            <span id="e-kuota" class="galat">Isi angka 0 sampai 1000.</span>
        </div>
    </div>
    <div class="baris">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-tenang" href="<?= site_url('kegiatan') ?>">Batal</a>
    </div>
</form>
<?php $this->endSection() ?>
