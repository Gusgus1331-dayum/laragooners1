<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Dashboard<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('partials/pesan') ?>
<?php $foto = foto_kampus('Foto kampus'); ?>
<section class="sampul<?= $foto === '' && ! boleh_kelola() ? ' sampul-polos' : '' ?>" aria-labelledby="judul-dashboard">
    <div class="sampul-isi">
        <p><?= tanggal(date('Y-m-d H:i:s'), 'EEEE, d MMMM yyyy') ?></p>
        <h1 id="judul-dashboard">Dashboard</h1>
        <?php if (boleh_kelola()): ?>
            <div class="baris">
                <a class="btn" href="<?= site_url('kegiatan/tambah') ?>"><?= ikon('tambah') ?>Kegiatan baru</a>
                <?php if ($foto !== ''): ?><a class="btn btn-tenang" href="<?= site_url('foto-kampus') ?>"><?= ikon('gambar') ?>Ganti foto</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($foto !== ''): ?>
        <div class="sampul-foto"><?= $foto ?></div>
    <?php elseif (boleh_kelola()): ?>
        <a class="slot sampul-slot" href="<?= site_url('foto-kampus') ?>"><?= ikon('gambar') ?><span>Tambah foto kampus</span></a>
    <?php endif; ?>
</section>
<div class="statistik">
    <div class="stat"><p class="stat-angka"><?= $angka['berjalan'] ?></p><p class="stat-label">Kegiatan berjalan</p></div>
    <?php if (boleh_kelola()): ?>
        <div class="stat"><p class="stat-angka"><?= $angka['draft'] ?></p><p class="stat-label">Masih draft</p></div>
    <?php endif; ?>
    <div class="stat"><p class="stat-angka"><?= $angka['selesai'] ?></p><p class="stat-label">Kegiatan selesai</p></div>
    <div class="stat"><p class="stat-angka"><?= $angka['pendaftar'] ?></p><p class="stat-label">Pendaftar aktif</p></div>
    <div class="stat"><p class="stat-angka"><?= $angka['perlu_hadir'] ?></p><p class="stat-label">Perlu tanda hadir</p></div>
</div>
<?php if ($perlu !== null): ?><?= view('_perlu', ['perlu' => $perlu, 'ajuan' => $ajuan]) ?><?php endif; ?>
<?php if ($terdekat === []): ?>
    <div class="kosong"><h2>Belum ada kegiatan berjalan</h2><p>Kegiatan yang sudah terbit akan muncul di sini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Lima kegiatan terdekat</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Kategori</th>
            <th scope="col">Mulai</th>
            <th scope="col">Terisi</th>
            <th scope="col">Status</th>
        </tr></thead>
        <tbody>
            <?php foreach ($terdekat as $item): ?>
                <tr>
                    <th scope="row"><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/pendaftar') ?>"><?= esc($item['judul']) ?></a></th>
                    <td data-label="Kategori"><span class="kategori <?= warna_kategori($item['kategori']) ?>"><?= esc($item['kategori']) ?></span></td>
                    <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy') ?></td>
                    <td data-label="Terisi"><?= terisi($item) ?></td>
                    <td data-label="Status"><?= lencana($item['status_turunan']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="jarak-atas"><a href="<?= site_url('kegiatan') ?>">Lihat semua kegiatan</a></p>
<?php endif; ?>
<?php $this->endSection() ?>
