<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Riwayat mahasiswa<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<nav aria-label="Jejak halaman"><ol class="remah">
    <li><a href="<?= site_url('mahasiswa') ?>">Mahasiswa</a></li>
    <li aria-current="page">Riwayat</li>
</ol></nav>
<h1>Riwayat: <?= esc($user->nama) ?></h1>
<dl class="fakta">
    <dt>NIM</dt><dd><?= esc($user->nim ?? '-') ?></dd>
    <dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd>
</dl>
<?php if ($riwayat === []): ?>
    <div class="kosong"><h2>Belum ada riwayat</h2><p>Kegiatan yang diikuti mahasiswa ini akan muncul di sini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Kegiatan yang pernah diikuti</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Mulai</th>
            <th scope="col">Pendaftaran</th>
        </tr></thead>
        <tbody>
            <?php foreach ($riwayat as $item): ?>
                <tr>
                    <th scope="row"><a href="<?= site_url('kegiatan/' . (int) $item['id']) ?>"><?= esc($item['judul']) ?></a></th>
                    <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy') ?></td>
                    <td data-label="Pendaftaran"><?= lencana_daftar($item['status_daftar'], $item['hadir']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php $this->endSection() ?>
