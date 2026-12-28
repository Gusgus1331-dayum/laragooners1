<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Kategori<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Kategori</h1>
<?= view('partials/pesan') ?>
<form class="filter filter-cari" data-validasi method="post" action="<?= site_url('kategori') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="nama">Kategori baru</label>
        <input id="nama" name="nama" minlength="3" maxlength="80" required data-error="e-nama">
        <span id="e-nama" class="galat">Isi nama, minimal 3 karakter.</span>
    </div>
    <button class="btn" type="submit"><?= ikon('tambah') ?>Tambah</button>
</form>

<?php if ($kategori === []): ?>
    <div class="kosong"><h2>Belum ada kategori</h2><p>Tambahkan satu kategori dulu sebelum membuat kegiatan.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Semua kategori</caption>
        <thead><tr>
            <th scope="col">Nama</th>
            <th scope="col" class="angka">Kegiatan</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($kategori as $item): ?>
                <?php $id = (int) $item['id']; $nama = esc($item['nama'], 'attr'); ?>
                <tr>
                    <th scope="row">
                        <form class="ubah-nama" method="post" action="<?= site_url("kategori/{$id}/update") ?>">
                            <?= csrf_field() ?>
                            <input name="nama" value="<?= $nama ?>" minlength="3" maxlength="80" required aria-label="Nama kategori <?= $nama ?>">
                            <button class="btn btn-tenang btn-kecil" type="submit" aria-label="Simpan nama <?= $nama ?>">Simpan</button>
                        </form>
                    </th>
                    <td class="angka" data-label="Kegiatan"><?= (int) $item['dipakai'] ?></td>
                    <td data-label="Aksi">
                        <?php if ((int) $item['dipakai'] === 0): ?>
                            <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="hapus" data-nama="<?= $nama ?>"
                                data-aksi="<?= site_url("kategori/{$id}/hapus") ?>" aria-label="Hapus <?= $nama ?>"><?= ikon('hapus') ?>Hapus</button>
                        <?php else: ?>
                            <span class="muted">Sedang dipakai</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus kategori?', 'awal' => 'Kategori ini', 'lanjutan' => 'akan dihapus. Tindakan ini tidak bisa dibatalkan.', 'tombol' => 'Hapus kategori']) ?>
<?php endif; ?>
<?php $this->endSection() ?>
