<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Dashboard<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Dashboard</h1>
<?= view('partials/pesan') ?>
<div class="statistik">
    <div class="stat"><p class="stat-angka"><?= $angka['berjalan'] ?></p><p class="stat-label">Kegiatan berjalan</p></div>
    <?php if (boleh_kelola()): ?>
        <div class="stat"><p class="stat-angka"><?= $angka['draft'] ?></p><p class="stat-label">Masih draft</p></div>
    <?php endif; ?>
    <div class="stat"><p class="stat-angka"><?= $angka['selesai'] ?></p><p class="stat-label">Kegiatan selesai</p></div>
    <div class="stat"><p class="stat-angka"><?= $angka['pendaftar'] ?></p><p class="stat-label">Pendaftar aktif</p></div>
    <div class="stat"><p class="stat-angka"><?= $angka['perlu_hadir'] ?></p><p class="stat-label">Kegiatan perlu tanda hadir</p></div>
</div>
<div class="baris-sebar">
    <h2>Kegiatan terdekat</h2>
    <?php if (boleh_kelola()): ?><a class="btn btn-kecil" href="<?= site_url('kegiatan/tambah') ?>"><?= ikon('tambah') ?>Kegiatan baru</a><?php endif; ?>
</div>
<?php if ($terdekat === []): ?>
    <div class="kosong"><h2>Belum ada kegiatan berjalan</h2><p>Kegiatan yang sudah terbit akan muncul di sini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Lima kegiatan berikutnya</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Mulai</th>
            <th scope="col" class="angka">Terisi</th>
            <th scope="col">Status</th>
        </tr></thead>
        <tbody>
            <?php foreach ($terdekat as $item): ?>
                <tr>
                    <th scope="row"><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/pendaftar') ?>"><?= esc($item['judul']) ?></a></th>
                    <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy') ?></td>
                    <td class="angka" data-label="Terisi"><?= (int) $item['terisi'] ?>/<?= (int) $item['kuota'] ?></td>
                    <td data-label="Status"><?= lencana($item['status_turunan']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php $this->endSection() ?>
