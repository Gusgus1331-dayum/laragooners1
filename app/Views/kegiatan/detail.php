<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="fw-bold mb-1"><?= esc($item['judul']) ?></h3>
                    <span class="badge bg-secondary"><?= esc($item['kategori']) ?></span>
                </div>
                <a href="<?= site_url('kegiatan') ?>" class="btn btn-sm btn-light border">&larr; Kembali</a>
            </div>

            <hr>

            <div class="row mt-4">
                <div class="col-md-6">
                    <?php if (! empty($item['foto'])): ?>
                        <img src="<?= base_url('uploads/kegiatan/' . rawurlencode($item['foto'])) ?>" class="img-fluid rounded border" alt="Foto Kegiatan">
                    <?php else: ?>
                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                            Belum ada foto
                        </div>
                    <?php endif; ?>

                    <?php if (session('role') === 'admin'): ?>
                        <div class="mt-3">
                            <a href="<?= site_url('kegiatan/' . $item['id'] . '/foto') ?>" class="btn btn-sm btn-outline-secondary w-100">
                                <?= empty($item['foto']) ? '+ Unggah Foto' : 'Ganti Foto' ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="30%">Kuota</th>
                            <td>: <?= esc($item['kuota']) ?> Orang</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>: <?= esc($item['kategori']) ?></td>
                        </tr>
                        <tr>
                            <th>ID</th>
                            <td>: <?= esc($item['id']) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>