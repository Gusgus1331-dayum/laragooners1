<?= view('partials/header', ['judulHalaman' => 'Detail Kegiatan']) ?>

<h2><?= esc($item['judul']) ?></h2>
<p>Kategori: <?= esc($item['kategori']) ?></p>
<p>Kuota: <?= esc($item['kuota']) ?> peserta</p>

<a href="<?= site_url('kegiatan') ?>">&larr; Kembali ke daftar</a>

<?= view('partials/footer') ?>
<?php if (! empty($item['foto'])): ?>
    <img src="<?= base_url('uploads/kegiatan/' . rawurlencode($item['foto'])) ?>" alt="Foto <?= esc($item['judul']) ?>" style="max-width:320px;height:auto">
<?php endif; ?>

<?php if (session('role') === 'admin'): ?>
    <p><a href="<?= site_url('kegiatan/' . $item['id'] . '/foto') ?>">Unggah / ganti foto</a></p>
<?php endif; ?>