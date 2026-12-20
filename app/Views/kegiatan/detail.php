<?= view('partials/header', ['judulHalaman' => 'Detail Kegiatan']) ?>

<?php if (! empty($item['foto'])): ?>
    <div class="mb-3">
        <img src="<?= base_url('uploads/kegiatan/' . rawurlencode($item['foto'])) ?>"
            alt="Foto <?= esc($item['judul']) ?>"
            class="img-thumbnail"
            style="max-width:320px;height:auto">
    </div>
<?php endif; ?>

<?php if (session('role') === 'admin'): ?>
    <p>
        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/foto') ?>">
            Unggah / ganti foto
        </a>
    </p>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header">
        <h2 class="card-title mb-0">Detail Kegiatan</h2>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Judul</dt>
            <dd class="col-sm-9"><?= esc($item['judul']) ?></dd>
            <dt class="col-sm-3">Kategori</dt>
            <dd class="col-sm-9"><?= esc($item['kategori']) ?></dd>
            <dt class="col-sm-3">Kuota</dt>
            <dd class="col-sm-9"><?= (int) $item['kuota'] ?></dd>
        </dl>
    </div>
    <div class="card-footer">
        <a href="<?= site_url('kegiatan') ?>" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<?= view('partials/footer') ?>