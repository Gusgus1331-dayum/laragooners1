<?= view('partials/header', [
    'judulHalaman' => $mode === 'edit' ? 'Ubah Kegiatan' : 'Tambah Kegiatan'
]) ?>

<div class="card shadow-sm">
    <div class="card-header">
        <h2 class="card-title mb-0">
            <?= $mode === 'edit' ? 'Form Ubah Kegiatan' : 'Form Tambah Kegiatan' ?>
        </h2>
    </div>
    <div class="card-body">
        <?php if (session('errors')): ?>
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali data:</strong>
                <ul class="mb-0">
                    <?php foreach ((array) session('errors') as $message): ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Kegiatan</label>
                <input type="text" id="judul" name="judul" class="form-control" maxlength="150"
                    value="<?= esc(old('judul') ?? ($item['judul'] ?? ''), 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" id="kategori" name="kategori" class="form-control" maxlength="80"
                    value="<?= esc(old('kategori') ?? ($item['kategori'] ?? ''), 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kuota" class="form-label">Kuota</label>
                <input type="number" id="kuota" name="kuota" class="form-control" min="0" max="1000"
                    value="<?= esc(old('kuota') ?? ($item['kuota'] ?? 0), 'attr') ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <?= $mode === 'edit' ? 'Perbarui' : 'Simpan' ?>
            </button>
            <a href="<?= site_url('kegiatan') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<?= view('partials/footer') ?>