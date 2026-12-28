<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Peserta<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Peserta</h1>
<p>Akun mahasiswa dan pengunjung luar.</p>
<?= view('partials/pesan') ?>
<?= view('akun/_sandi') ?>
<?php if ($ajuan !== []): ?>
    <section class="perlu" aria-label="Permintaan ubah data"><div class="perlu-kolom">
        <h2>Minta ubah data <span class="perlu-jumlah"><?= count($ajuan) ?></span></h2>
        <ul>
            <?php foreach ($ajuan as $item): ?>
                <li><a href="<?= site_url('mahasiswa/' . (int) $item['user_id']) ?>"><span><?= esc($item['nama']) ?></span> <small><?= tanggal($item['created_at'], 'd MMM yyyy') ?></small></a></li>
            <?php endforeach; ?>
        </ul>
    </div></section>
<?php endif; ?>
<form class="filter filter-cari" role="search" aria-label="Cari peserta" action="<?= site_url('mahasiswa') ?>">
    <div class="field">
        <label for="cari">Cari</label>
        <input id="cari" name="cari" type="search" placeholder="Nama, NIM, atau email" value="<?= esc($cari, 'attr') ?>">
    </div>
    <button class="btn btn-tenang" type="submit">Terapkan</button>
</form>

<?php if ($akun === []): ?>
    <div class="kosong"><h2>Peserta tidak ditemukan</h2><p>Coba nama, NIM, atau email lain.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Akun peserta</caption>
        <thead><tr>
            <th scope="col">Nama</th>
            <th scope="col">NIM</th>
            <th scope="col">Prodi atau asal</th>
            <th scope="col">Email</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($akun as $orang): ?>
                <tr>
                    <th scope="row"><span class="orang"><?= foto_profil($orang['id'], $orang['nama'], $orang['foto']) ?><a href="<?= site_url('mahasiswa/' . (int) $orang['id']) ?>"><?= esc($orang['nama']) ?></a></span></th>
                    <td data-label="NIM"><?= esc($orang['nim'] ?? '-') ?></td>
                    <td data-label="Prodi atau asal"><?= esc(asal_peserta($orang)) ?></td>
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
