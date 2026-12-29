<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Dashboard<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="baris-sebar kepala-halaman">
    <div>
        <h1>Dashboard</h1>
        <p class="muted"><?= tanggal(date('Y-m-d H:i:s'), 'EEEE, d MMMM yyyy') ?></p>
    </div>
    <?php if (boleh_kelola()): ?><a class="btn" href="<?= site_url('kegiatan/tambah') ?>"><?= ikon('tambah') ?>Kegiatan baru</a><?php endif; ?>
</div>
<?= view('partials/pesan') ?>
<div class="<?= $perlu === null ? '' : 'dua-sisi' ?>">
    <?php if ($perlu !== null): ?><?= view('_perlu', ['perlu' => $perlu, 'ajuan' => $ajuan]) ?><?php endif; ?>
    <section aria-labelledby="judul-angka">
        <h2 id="judul-angka">Ringkasan</h2>
        <dl class="angka-daftar">
            <div><dt>Kegiatan berjalan</dt><dd><?= $angka['berjalan'] ?></dd></div>
            <div><dt>Pendaftar aktif</dt><dd><?= $angka['pendaftar'] ?></dd></div>
            <div><dt>Perlu tanda hadir</dt><dd><?= $angka['perlu_hadir'] ?></dd></div>
            <?php if (boleh_kelola()): ?><div><dt>Masih draft</dt><dd><?= $angka['draft'] ?></dd></div><?php endif; ?>
            <div><dt>Kegiatan selesai</dt><dd><?= $angka['selesai'] ?></dd></div>
        </dl>
    </section>
</div>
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
