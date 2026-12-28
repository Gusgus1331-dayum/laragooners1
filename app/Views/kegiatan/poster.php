<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Ganti poster<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => 'Ganti poster']) ?>
<h1>Ganti poster</h1>
<p><?= esc($item['judul']) ?></p>
<?= view('partials/pesan') ?>
<form class="wadah-form" method="post" enctype="multipart/form-data" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="poster">Berkas poster</label>
        <span class="petunjuk" id="h-poster">JPG, PNG, atau WebP. Maksimal 2 MB. Posternya tampil utuh, rasio 3:4 paling pas.</span>
        <div class="unggah-info">
            <div class="poster"><?= gambar_kegiatan($item, 'Poster saat ini') ?></div>
            <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="h-poster">
        </div>
    </div>
    <div class="baris">
        <button class="btn" type="submit"><?= ikon('unggah') ?>Unggah</button>
        <?php if (url_poster($item['poster_flyer'])): ?>
            <button type="button" class="btn btn-bahaya" data-dialog="hapus" data-nama="Poster <?= esc($item['judul'], 'attr') ?>"
                data-aksi="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster/hapus') ?>"><?= ikon('hapus') ?>Hapus poster</button>
        <?php endif; ?>
        <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id']) ?>">Batal</a>
    </div>
</form>
<?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus poster?', 'awal' => 'Poster ini', 'lanjutan' => 'akan dihapus dan tidak bisa dikembalikan. Kegiatannya tetap ada.', 'tombol' => 'Hapus poster']) ?>
<?php $this->endSection() ?>
