<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isLoggedIn = (bool) session('logged_in');
$isAdmin = $isLoggedIn && session('role') === 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold m-0">Daftar Kegiatan</h4>
    <?php if ($isAdmin): ?>
        <a href="<?= site_url('kegiatan/tambah') ?>" class="btn btn-success btn-sm">+ Tambah</a>
    <?php endif; ?>
</div>

<?php if ($pesan = session('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc($pesan) ?></div>
<?php endif; ?>

<div class="row mb-3">
    <div class="col-md-5">
        <form method="get" action="<?= site_url('kegiatan') ?>" class="d-flex gap-2">
            <input type="text" name="cari" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Cari judul kegiatan...">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            <?php if (!empty($keyword)): ?>
                <a href="<?= site_url('kegiatan') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th width="10%">Kuota</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1; // Nomor urut rapi
                foreach ($kegiatan as $item):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-bold"><?= esc($item['judul']) ?></td>
                        <td><span class="badge bg-secondary"><?= esc($item['kategori']) ?></span></td>
                        <td><?= esc($item['kuota']) ?></td>
                        <td>
                            <a href="<?= site_url('kegiatan/' . $item['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                            <?php if ($isAdmin): ?>
                                <a href="<?= site_url('kegiatan/' . $item['id'] . '/edit') ?>" class="btn btn-sm btn-outline-warning">Ubah</a>
                                <form method="post" action="<?= site_url('kegiatan/' . $item['id'] . '/hapus') ?>" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($kegiatan)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada kegiatan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <a href="<?= site_url('kegiatan/statistik') ?>" class="text-decoration-none small">Lihat Statistik Kategori &rarr;</a>
</div>

<?= $this->endSection() ?>