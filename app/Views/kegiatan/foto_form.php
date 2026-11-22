<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h5 class="mb-1 fw-bold">Upload Foto</h5>
            <p class="text-muted small mb-4"><?= esc($item['judul']) ?></p>

            <?php if ($errors = session('errors')): ?>
                <div class="alert alert-danger py-2 small"><?= esc($errors['foto'] ?? 'Terjadi kesalahan.') ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" action="<?= site_url('kegiatan/' . $item['id'] . '/foto') ?>">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required>
                    <div class="form-text small">Format: JPG/PNG/WebP. Maks: 2MB.</div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="<?= site_url('kegiatan/' . $item['id']) ?>" class="btn btn-light btn-sm border">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm">Unggah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>