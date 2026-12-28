<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Kelola kegiatan<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<div class="baris-sebar">
    <h1>Kegiatan</h1>
    <?php if (boleh_kelola()): ?>
        <a class="btn" href="<?= site_url('kegiatan/tambah') ?>"><?= ikon('tambah') ?>Kegiatan baru</a>
    <?php endif; ?>
</div>
<?= view('partials/pesan') ?>
<?= view('kegiatan/_cari') ?>

<?php if ($kegiatan === []): ?>
    <div class="kosong">
        <h2>Kegiatan tidak ditemukan</h2>
        <p>Coba kata kunci atau saringan lain.</p>
    </div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Semua kegiatan</caption>
        <thead><tr>
            <th scope="col">Kegiatan</th>
            <th scope="col">Kategori</th>
            <th scope="col">Mulai</th>
            <th scope="col">Terisi</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
        </tr></thead>
        <tbody>
            <?php foreach ($kegiatan as $item): ?>
                <?php $url = site_url('kegiatan/' . (int) $item['id']); ?>
                <tr>
                    <th scope="row"><a href="<?= $url ?>"><?= esc($item['judul']) ?></a><br><small class="muted"><?= $item['untuk_umum'] ? 'Mahasiswa dan pengunjung luar' : 'Khusus mahasiswa' ?></small></th>
                    <td data-label="Kategori"><span class="kategori <?= warna_kategori($item['kategori']) ?>"><?= esc($item['kategori']) ?></span></td>
                    <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy') ?></td>
                    <td data-label="Terisi"><?= terisi($item) ?></td>
                    <td data-label="Status"><?= lencana($item['status_turunan']) ?></td>
                    <td data-label="Aksi"><div class="aksi-sel">
                        <a class="btn btn-tenang btn-kecil" href="<?= $url ?>/pendaftar" aria-label="Pendaftar <?= esc($item['judul'], 'attr') ?>"><?= ikon('orang') ?>Pendaftar</a>
                        <?php if (boleh_kelola()): ?>
                        <a class="btn btn-tenang btn-kecil" href="<?= $url ?>/edit" aria-label="Ubah <?= esc($item['judul'], 'attr') ?>"><?= ikon('ubah') ?>Ubah</a>
                        <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="hapus"
                            data-nama="<?= esc($item['judul'], 'attr') ?>" data-aksi="<?= $url ?>/hapus"
                            aria-label="Hapus <?= esc($item['judul'], 'attr') ?>"><?= ikon('hapus') ?>Hapus</button>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>

    <?= $pager->links('default', 'portal') ?>
    <?php if (boleh_kelola()): ?>
        <?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus kegiatan?', 'awal' => 'Kegiatan ini', 'lanjutan' => 'akan dihapus. Tindakan ini tidak bisa dibatalkan.', 'tombol' => 'Hapus kegiatan']) ?>
    <?php endif; ?>
<?php endif; ?>
<?php $this->endSection() ?>
