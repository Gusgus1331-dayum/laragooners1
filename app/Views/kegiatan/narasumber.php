<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Narasumber<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => 'Narasumber', 'induk' => $item]) ?>
<h1>Narasumber: <?= esc($item['judul']) ?></h1>
<?= view('partials/pesan') ?>
<?php if ($narasumber === []): ?>
    <div class="kosong"><h2>Belum ada narasumber</h2><p>Isi form di bawah untuk menambahkan yang pertama.</p></div>
<?php else: ?>
    <?= view('kegiatan/_narasumber', ['narasumber' => $narasumber, 'hapus' => true]) ?>
    <?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus narasumber?', 'awal' => 'Narasumber ini', 'lanjutan' => 'akan dihapus beserta fotonya.', 'tombol' => 'Hapus']) ?>
<?php endif; ?>

<h2 class="jarak-atas-besar">Tambah narasumber</h2>
<form class="wadah-form" data-validasi method="post" enctype="multipart/form-data" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/narasumber') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="nama">Nama <span class="wajib">(wajib)</span></label>
        <input id="nama" name="nama" autocomplete="off" maxlength="100" required data-error="e-nama" value="<?= esc(old('nama', '', false), 'attr') ?>">
        <span id="e-nama" class="galat">Isi nama narasumber.</span>
    </div>
    <div class="field">
        <label for="jabatan_info">Jabatan atau info</label>
        <input id="jabatan_info" name="jabatan_info" autocomplete="off" maxlength="150" value="<?= esc(old('jabatan_info', '', false), 'attr') ?>">
    </div>
    <div class="field">
        <label for="foto">Foto</label>
        <span class="petunjuk" id="h-foto">Boleh kosong. JPG, PNG, atau WebP, maksimal 2 MB. Fotonya terlihat semua orang, jadi minta izin dulu.</span>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="h-foto" data-maks-satu="<?= 2 * 1024 * 1024 ?>">
    </div>
    <button class="btn" type="submit"><?= ikon('tambah') ?>Tambah</button>
</form>
<?php $this->endSection() ?>
