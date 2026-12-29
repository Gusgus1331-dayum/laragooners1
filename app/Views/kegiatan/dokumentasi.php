<?php $maks = App\Models\DokumentasiModel::MAKS; ?>
<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Dokumentasi<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => 'Dokumentasi', 'induk' => $item]) ?>
<h1>Dokumentasi: <?= esc($item['judul']) ?></h1>
<?= view('partials/pesan') ?>
<?php if (boleh_kelola() && count($foto) < $maks): ?>
    <form class="wadah-form" method="post" enctype="multipart/form-data" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/dokumentasi') ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="foto">Tambah foto</label>
            <span class="petunjuk" id="h-foto">JPG, PNG, atau WebP, maksimal 2 MB per foto. Sekali unggah paling banyak <?= (int) ini_get('max_file_uploads') ?> foto. Pastikan orang di dalam foto sudah setuju.</span>
            <input id="foto" name="foto[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required aria-describedby="h-foto"
                data-maks-satu="<?= 2 * 1024 * 1024 ?>" data-maks-jumlah="<?= min((int) ini_get('max_file_uploads'), $maks - count($foto)) ?>" data-maks-total="<?= ini_parse_quantity(ini_get('post_max_size')) ?>">
        </div>
        <div class="field">
            <label for="keterangan">Keterangan</label>
            <input id="keterangan" name="keterangan" maxlength="150" value="<?= esc(old('keterangan', '', false), 'attr') ?>">
        </div>
        <button class="btn" type="submit"><?= ikon('unggah') ?>Unggah foto</button>
    </form>
<?php endif; ?>
<?php if ($foto === []): ?>
    <div class="kosong jarak-atas-besar"><h2>Belum ada foto</h2><p>Foto acara akan muncul di sini.</p></div>
<?php else: ?>
    <h2 class="jarak-atas-besar"><?= count($foto) ?> foto</h2>
    <ul class="galeri" data-galeri>
        <?php foreach ($foto as $nomor => $satu): ?>
            <?php $url = site_url('dokumentasi/' . (int) $satu['id']); $teks = $satu['keterangan'] ?: 'Foto ' . ($nomor + 1); ?>
            <li>
                <a href="<?= $url ?>/full" data-lihat="<?= esc($teks, 'attr') ?>"><img src="<?= $url ?>/thumb" alt="<?= esc($teks, 'attr') ?>, lihat ukuran penuh" width="400" height="300" loading="lazy"></a>
                <?php if ($satu['keterangan']): ?><p class="teks-kecil"><?= esc($satu['keterangan']) ?></p><?php endif; ?>
                <?php if (boleh_kelola()): ?>
                    <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="hapus" data-nama="Foto <?= $nomor + 1 ?>"
                        data-aksi="<?= $url ?>/hapus" aria-label="Hapus foto <?= $nomor + 1 ?>"><?= ikon('hapus') ?>Hapus</button>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if (boleh_kelola()): ?>
        <?= view('partials/dialog', ['id' => 'hapus', 'judul' => 'Hapus foto?', 'awal' => 'Foto ini', 'lanjutan' => 'akan dihapus dari galeri dan tidak bisa dikembalikan.', 'tombol' => 'Hapus']) ?>
    <?php endif; ?>
<?php endif; ?>
<?php $this->endSection() ?>
