<?= view('partials/header', ['judulHalaman' => 'Daftar Kegiatan']) ?>

<?php $isAdmin = (bool) session('logged_in') && session('role') === 'admin'; ?>

<?php if ($pesan = session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc($pesan) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= count($kegiatan) ?></h3>
                <p>Total kegiatan pada halaman ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Portal Kegiatan Kampus</h5>
                <p class="card-text">-Kelola informasi kegiatan dengan tampilan responsif.</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="card-title mb-0">Data Kegiatan</h2>
        <?php if ($isAdmin): ?>
            <a class="btn btn-primary btn-sm" href="<?= site_url('kegiatan/tambah') ?>">
                + Tambah Kegiatan
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kegiatan)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada kegiatan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kegiatan as $item): ?>
                            <?php $id = (int) $item['id']; ?>
                            <tr>
                                <td><?= $id ?></td>
                                <td><?= esc($item['judul']) ?></td>
                                <td><?= esc($item['kategori']) ?></td>
                                <td><?= (int) $item['kuota'] ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-outline-info btn-sm"
                                        href="<?= site_url('kegiatan/' . $id) ?>">Detail</a>
                                    <?php if ($isAdmin): ?>
                                        <a class="btn btn-outline-warning btn-sm"
                                            href="<?= site_url('kegiatan/' . $id . '/edit') ?>">Ubah</a>
                                        <form class="d-inline"
                                            method="post"
                                            action="<?= site_url('kegiatan/' . $id . '/hapus') ?>"
                                            onsubmit="return confirm('Hapus kegiatan ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>