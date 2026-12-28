<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Pendaftar<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => 'Pendaftar']) ?>
<h1>Pendaftar: <?= esc($item['judul']) ?></h1>
<p class="muted"><?= (int) $item['terisi'] ?> dari <?= (int) $item['kuota'] ?> kursi terisi.</p>
<?php if ($pendaftar === []): ?>
    <div class="kosong"><h2>Belum ada pendaftar</h2><p>Mahasiswa yang mendaftar akan muncul di sini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Daftar pendaftar</caption>
        <thead><tr>
            <th scope="col">Nama</th>
            <th scope="col">NIM</th>
            <th scope="col">Email</th>
            <th scope="col">Daftar pada</th>
            <th scope="col">Status</th>
        </tr></thead>
        <tbody>
            <?php foreach ($pendaftar as $orang): ?>
                <tr>
                    <th scope="row"><?= esc($orang['nama']) ?></th>
                    <td data-label="NIM"><?= esc($orang['nim'] ?? '-') ?></td>
                    <td data-label="Email" class="patah"><?= esc($orang['email'] ?? '-') ?></td>
                    <td data-label="Daftar pada"><?= tanggal($orang['waktu_daftar'], 'd MMM yyyy, HH.mm') ?></td>
                    <td data-label="Status"><?= lencana_daftar($orang['status'], $orang['hadir']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $pager->links('default', 'portal') ?>
<?php endif; ?>
<?php $this->endSection() ?>
