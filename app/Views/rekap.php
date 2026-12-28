<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Rekap<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="baris-sebar"><h1>Rekap</h1><a class="btn btn-tenang" href="<?= site_url('rekap/kegiatan.csv') ?>"><?= ikon('unduh') ?>Ekspor CSV</a></div>
<div class="statistik">
    <div class="stat"><p class="stat-angka"><?= $total['kegiatan'] ?></p><p class="stat-label">Kegiatan</p></div>
    <div class="stat"><p class="stat-angka"><?= $total['terdaftar'] ?></p><p class="stat-label">Terdaftar</p></div>
    <div class="stat"><p class="stat-angka"><?= $total['batal'] ?></p><p class="stat-label">Batal</p></div>
    <div class="stat"><p class="stat-angka"><?= $total['hadir'] ?></p><p class="stat-label">Hadir</p></div>
</div>
<?php if ($kegiatan === []): ?>
    <div class="kosong"><h2>Belum ada kegiatan</h2><p>Rekap muncul setelah ada kegiatan.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Rekap per kegiatan</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Mulai</th>
            <th scope="col" class="angka">Terdaftar</th>
            <th scope="col" class="angka">Batal</th>
            <th scope="col" class="angka">Hadir</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($kegiatan as $item): ?>
                <tr>
                    <th scope="row"><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/pendaftar') ?>"><?= esc($item['judul']) ?></a></th>
                    <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy') ?></td>
                    <td class="angka" data-label="Terdaftar"><?= (int) $item['terisi'] ?>/<?= (int) $item['kuota'] ?></td>
                    <td class="angka" data-label="Batal"><?= (int) $item['batal'] ?></td>
                    <td class="angka" data-label="Hadir"><?= (int) $item['hadir'] ?></td>
                    <td data-label="Aksi"><a class="btn btn-tenang btn-kecil" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/laporan') ?>" aria-label="Unduh laporan <?= esc($item['judul'], 'attr') ?>"><?= ikon('unduh') ?>Laporan PDF</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $pager->links('default', 'portal') ?>
<?php endif; ?>
<?php $this->endSection() ?>
