<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Mahasiswa<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Mahasiswa</h1>
<?= view('partials/pesan') ?>
<?= view('akun/_sandi') ?>
<form class="filter filter-cari" role="search" aria-label="Cari mahasiswa" action="<?= site_url('mahasiswa') ?>">
    <div class="field">
        <label for="cari">Cari</label>
        <input id="cari" name="cari" type="search" placeholder="Nama atau NIM" value="<?= esc($cari, 'attr') ?>">
    </div>
    <button class="btn btn-tenang" type="submit">Terapkan</button>
</form>

<?php if ($akun === []): ?>
    <div class="kosong"><h2>Mahasiswa tidak ditemukan</h2><p>Coba nama atau NIM lain.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Akun mahasiswa</caption>
        <thead><tr>
            <th scope="col">Nama</th>
            <th scope="col">NIM</th>
            <th scope="col">Email</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($akun as $orang): ?>
                <tr>
                    <th scope="row"><a href="<?= site_url('mahasiswa/' . (int) $orang['id']) ?>"><?= esc($orang['nama']) ?></a></th>
                    <td data-label="NIM"><?= esc($orang['nim'] ?? '-') ?></td>
                    <td data-label="Email" class="patah"><?= esc($orang['email']) ?></td>
                    <td data-label="Status"><?= $orang['active'] ? 'Aktif' : 'Nonaktif' ?></td>
                    <td data-label="Aksi"><?= view('akun/_aksi', ['url' => 'mahasiswa', 'orang' => $orang, 'bolehReset' => true]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $pager->links('default', 'portal') ?>
    <?= view('akun/_dialog') ?>
<?php endif; ?>
<?php $this->endSection() ?>
