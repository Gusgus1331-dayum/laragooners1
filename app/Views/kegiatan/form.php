<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="mb-4 fw-bold"><?= $mode === 'edit' ? 'Ubah Kegiatan' : 'Tambah Kegiatan' ?></h5>

            <?php if ($errors = session('errors')): ?>
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= esc($action) ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul</label>
                    <input type="text" name="judul" class="form-control form-control-sm" value="<?= esc(old('judul') ?? ($item['judul'] ?? '')) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        // Cek apakah $daftarKategori ada isinya
                        if (!empty($daftarKategori)):
                            $currentKategori = old('kategori') ?? ($item['kategori'] ?? '');
                            foreach ($daftarKategori as $kat):
                        ?>
                                <option value="<?= esc($kat['kategori']) ?>" <?= $currentKategori === $kat['kategori'] ? 'selected' : '' ?>>
                                    <?= esc($kat['kategori']) ?>
                                </option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Kuota</label>
                    <input type="number" name="kuota" class="form-control form-control-sm" value="<?= esc(old('kuota') ?? ($item['kuota'] ?? 0)) ?>" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= site_url('kegiatan') ?>" class="btn btn-light btn-sm border">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>