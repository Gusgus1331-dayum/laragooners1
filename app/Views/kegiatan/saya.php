<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Kegiatan saya<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <h1>Kegiatan saya</h1>
    <?= view('partials/pesan') ?>
    <div class="statistik">
        <div class="stat"><p class="stat-angka"><?= count($akanDatang) ?></p><p class="stat-label">Akan datang</p></div>
        <div class="stat"><p class="stat-angka"><?= count(array_filter($riwayat, static fn ($item) => $item['hadir'] === '1')) ?></p><p class="stat-label">Pernah dihadiri</p></div>
        <div class="stat"><p class="stat-angka"><?= $favorit ?></p><p class="stat-label">Favorit</p></div>
    </div>
    <div data-tabs>
        <div class="tablist" role="tablist" aria-label="Isi Kegiatan Saya">
            <button type="button" role="tab" id="t1" aria-selected="true" aria-controls="p-datang" data-panel="p-datang">Akan datang</button>
            <button type="button" role="tab" id="t2" aria-selected="false" tabindex="-1" aria-controls="p-riwayat" data-panel="p-riwayat">Riwayat</button>
            <button type="button" role="tab" id="t3" aria-selected="false" tabindex="-1" aria-controls="p-sertifikat" data-panel="p-sertifikat">Sertifikat</button>
        </div>
        <div role="tabpanel" id="p-datang" aria-labelledby="t1" tabindex="0"><div class="tabpanel-isi">
            <?php if ($akanDatang === []): ?>
                <div class="kosong">
                    <h2>Belum ada kegiatan</h2>
                    <p>Kegiatan yang kamu ikuti akan muncul di sini.</p>
                    <a class="btn" href="<?= site_url('kegiatan') ?>">Cari kegiatan</a>
                </div>
            <?php else: ?>
                <?= view('kegiatan/_tabel_saya', ['daftar' => $akanDatang, 'keterangan' => 'Kegiatan yang akan datang']) ?>
            <?php endif; ?>
        </div></div>
        <div role="tabpanel" id="p-riwayat" aria-labelledby="t2" tabindex="0" hidden><div class="tabpanel-isi">
            <?php if ($riwayat === []): ?>
                <div class="kosong"><h2>Belum ada riwayat</h2><p>Kegiatan yang selesai atau dibatalkan akan muncul di sini.</p></div>
            <?php else: ?>
                <?= view('kegiatan/_tabel_saya', ['daftar' => $riwayat, 'keterangan' => 'Selesai atau dibatalkan']) ?>
            <?php endif; ?>
        </div></div>
        <div role="tabpanel" id="p-sertifikat" aria-labelledby="t3" tabindex="0" hidden><div class="tabpanel-isi">
            <?php foreach ($sertifikat as $item): ?>
                <article class="sertifikat">
                    <div>
                        <h2><?= esc($item['judul']) ?></h2>
                        <p class="muted"><?= rentang_tanggal($item['tanggal_mulai'], $item['tanggal_selesai']) ?></p>
                    </div>
                    <a class="btn btn-kecil" href="<?= site_url('sertifikat/' . (int) $item['pendaftaran_id']) ?>" aria-label="Unduh sertifikat <?= esc($item['judul'], 'attr') ?>">Unduh PDF</a>
                </article>
            <?php endforeach; ?>
            <?php if ($sertifikat === []): ?>
                <div class="kosong"><h2>Belum ada sertifikat</h2><p>Sertifikat terbit setelah kegiatan selesai dan panitia menandai kamu hadir.</p></div>
            <?php endif; ?>
        </div></div>
    </div>
    <?= view('kegiatan/_dialog_batal') ?>
<?php $this->endSection() ?>
