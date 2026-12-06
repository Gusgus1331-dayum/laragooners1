<?php
$isLoggedIn = (bool) session('logged_in');
$isAdmin = $isLoggedIn && session('role') === 'admin';
?>

<?= view('partials/header', ['judulHalaman' => 'Daftar Kegiatan']) ?>

<h2>Daftar Kegiatan</h2>

<!-- Tampilan Status Login / Logout -->
<?php if ($isLoggedIn): ?>
    <p>Masuk sebagai <strong><?= esc(session('nama')) ?></strong> (<?= esc(session('role')) ?>)</p>
    <form method="post" action="<?= site_url('logout') ?>" style="display:inline">
        <?= csrf_field() ?>
        <button type="submit">Logout</button>
    </form>
<?php else: ?>
    <p><a href="<?= site_url('login') ?>">Login</a></p>
<?php endif; ?>

<hr>

<?php if ($pesan = session('success')): ?>
    <p style="color:green" role="status"><?= esc($pesan) ?></p>
<?php endif; ?>

<!-- Form Pencarian (Bawaan Minggu 6) -->
<form method="get" action="<?= site_url('kegiatan') ?>">
    <input type="text" name="cari" value="<?= esc($keyword ?? '') ?>" placeholder="Cari judul kegiatan...">
    <button type="submit">Cari</button>
    <?php if (!empty($keyword)): ?>
        <a href="<?= site_url('kegiatan') ?>">Reset</a>
    <?php endif; ?>
</form>
<br>

<!-- Tombol Tambah HANYA untuk Admin -->
<?php if ($isAdmin): ?>
    <p><a href="<?= site_url('kegiatan/tambah') ?>">+ Tambah Kegiatan</a></p>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Kuota</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($kegiatan as $item): ?>
            <tr>
                <td><?= esc($item['id']) ?></td>
                <td><?= esc($item['judul']) ?></td>
                <td><?= esc($item['kategori']) ?></td>
                <td><?= esc($item['kuota']) ?></td>
                <td>
                    <a href="<?= site_url('kegiatan/' . $item['id']) ?>">Detail</a>

                    <!-- Tombol Edit & Hapus HANYA untuk Admin -->
                    <?php if ($isAdmin): ?>
                        | <a href="<?= site_url('kegiatan/' . $item['id'] . '/edit') ?>">Ubah</a>
                        <form method="post" action="<?= site_url('kegiatan/' . $item['id'] . '/hapus') ?>" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit">Hapus</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (empty($kegiatan)): ?>
            <tr>
                <td colspan="5">Belum ada kegiatan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<p><a href="<?= site_url('kegiatan/statistik') ?>">Statistik kategori</a></p>

<?= view('partials/footer') ?>