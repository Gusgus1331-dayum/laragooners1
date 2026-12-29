<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Riwayat peserta<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="remah-baris">
<nav aria-label="Jejak halaman"><ol class="remah">
    <li><a href="<?= site_url('mahasiswa') ?>">Peserta</a></li>
    <li aria-current="page">Riwayat</li>
</ol></nav>
<?= view('partials/tutup', ['ke' => site_url('mahasiswa')]) ?>
</div>
<h1>Riwayat: <?= esc($user->nama) ?></h1>
<?= view('partials/pesan') ?>
<div class="kenalan">
<?= foto_profil($user->id, $user->nama, $user->foto, besar: true) ?>
<dl class="fakta">
    <dt>Jenis akun</dt><dd><?= $user->inGroup('pengunjung') ? 'Pengunjung luar' : 'Mahasiswa' ?></dd>
    <?php if ($user->nim): ?><dt>NIM</dt><dd><?= esc($user->nim) ?></dd><?php endif; ?>
    <dt><?= $user->inGroup('pengunjung') ? 'Asal' : 'Prodi' ?></dt><dd><?= esc(asal_peserta(['prodi' => $user->prodi, 'asal' => $user->asal])) ?></dd>
    <dt>Email</dt><dd class="patah"><?= esc($user->email) ?></dd>
    <dt>Telepon</dt><dd><?= esc($user->telepon ?? '-') ?></dd>
</dl>
</div>
<?php if ($ajuan !== null): ?><?= view('akun/_pengajuan', ['user' => $user, 'ajuan' => $ajuan]) ?><?php endif; ?>
<?php if ($riwayat === []): ?>
    <div class="kosong"><h2>Belum ada riwayat</h2><p>Kegiatan yang diikuti peserta ini akan muncul di sini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus<?= $ajuan !== null ? ' jarak-atas-besar' : '' ?>"><table>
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
