<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">Statistik Kategori</h4>
                <a href="<?= site_url('kegiatan') ?>" class="btn btn-sm btn-light border">&larr; Kembali</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="70%">Kategori</th>
                            <th width="30%" class="text-center">Total Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ringkasan)): ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ringkasan as $item): ?>
                                <tr>
                                    <td class="fw-bold"><span class="badge bg-secondary"><?= esc($item['kategori']) ?></span></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill"><?= esc($item['total']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>