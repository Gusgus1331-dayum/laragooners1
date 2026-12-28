<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Kelola kegiatan<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="baris-sebar">
    <h1>Kegiatan</h1>
    <a class="btn" href="<?= site_url('kegiatan/tambah') ?>">Kegiatan baru</a>
</div>
<?= view('partials/pesan') ?>
<?= view('kegiatan/_cari') ?>

<?php if ($kegiatan === []): ?>
    <div class="kosong">
        <h2>Kegiatan tidak ditemukan</h2>
        <p><?= $keyword ? 'Coba kata kunci lain.' : 'Tekan "Kegiatan baru" untuk membuat yang pertama.' ?></p>
    </div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Semua kegiatan</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Kategori</th>
            <th scope="col" class="angka">Kuota</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($kegiatan as $item): ?>
                <?php $url = site_url('kegiatan/' . (int) $item['id']); ?>
                <tr>
                    <th scope="row"><a href="<?= $url ?>"><?= esc($item['judul']) ?></a></th>
                    <td data-label="Kategori"><?= esc($item['kategori']) ?></td>
                    <td class="angka" data-label="Kuota"><?= (int) $item['kuota'] ?></td>
                    <td data-label="Aksi"><div class="aksi-sel">
                        <a class="btn btn-tenang btn-kecil" href="<?= $url ?>/edit" aria-label="Ubah <?= esc($item['judul'], 'attr') ?>">Ubah</a>
                        <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="hapus"
                            data-nama="<?= esc($item['judul'], 'attr') ?>" data-aksi="<?= $url ?>/hapus"
                            aria-label="Hapus <?= esc($item['judul'], 'attr') ?>">Hapus</button>
                    </div></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>

    <dialog class="dialog" id="hapus" aria-labelledby="hapus-j">
        <h2 id="hapus-j">Hapus kegiatan?</h2>
        <p><strong data-sasaran>Kegiatan ini</strong> akan dihapus. Tindakan ini tidak bisa dibatalkan.</p>
        <form method="post" class="dialog-aksi">
            <?= csrf_field() ?>
            <button class="btn btn-tenang" formmethod="dialog" autofocus>Batal</button>
            <button class="btn btn-bahaya" type="submit">Hapus kegiatan</button>
        </form>
    </dialog>
<?php endif; ?>
<?php $this->endSection() ?>
