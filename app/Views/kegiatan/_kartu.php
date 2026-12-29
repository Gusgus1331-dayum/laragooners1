<?php
// Satu baris kegiatan. $berbulan: bulannya sudah tertulis di judul kelompok. `status_daftar` ada di halaman Kegiatan saya.
$url   = site_url('kegiatan/' . (int) $item['id']);
$saya  = isset($item['status_daftar']);
$draft = $item['status_turunan'] === 'draft';
$bisa  = $item['status_turunan'] === 'dibuka' && ! khusus_mahasiswa($item);
?>
<li class="jalur <?= warna_kategori($item['kategori']) ?>" id="kegiatan-<?= (int) $item['id'] ?>">
    <p class="jalur-tanggal"><b><?= tanggal($item['tanggal_mulai'], 'd') ?></b> <small><?= tanggal($item['tanggal_mulai'], ($berbulan ?? false) ? 'EEEE' : 'MMM yyyy') ?></small></p>
    <div class="jalur-isi">
        <?php if ($draft): ?>
            <h3 class="kartu-judul"><?= esc($item['judul']) ?></h3>
            <p class="muted">Sedang disembunyikan panitia</p>
        <?php else: ?>
            <h3 class="kartu-judul"><a href="<?= $url ?>"><?= esc($item['judul']) ?></a></h3>
            <p class="muted"><?= tanggal($item['tanggal_mulai'], 'HH.mm') ?><?= $item['lokasi'] ? ', ' . esc($item['lokasi']) : '' ?><?= $saya ? '' : '. ' . sisa_kursi($item) ?></p>
        <?php endif; ?>
        <?php if ($saya): ?>
            <div class="baris">
                <?= lencana_daftar($item['status_daftar'], $item['hadir']) ?>
                <?php if ($item['status_daftar'] === 'terdaftar' && App\Models\PendaftaranModel::bisaBatal($item)): ?>
                    <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="batal" data-nama="<?= esc($item['judul'], 'attr') ?>"
                        data-aksi="<?= $url ?>/batal" aria-label="Batalkan <?= esc($item['judul'], 'attr') ?>">Batalkan</button>
                <?php endif; ?>
                <?php if (App\Models\SertifikatModel::tersedia($item)): ?>
                    <a class="btn btn-kecil jalur-tautan" href="<?= site_url('sertifikat/' . (int) $item['pendaftaran_id']) ?>" aria-label="Unduh sertifikat <?= esc($item['judul'], 'attr') ?>"><?= ikon('piagam') ?>Unduh sertifikat</a>
                <?php endif; ?>
                <?php if (! $draft): ?><?= view('kegiatan/_favorit', ['item' => $item]) ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="baris">
                <span class="btn btn-kecil <?= $bisa ? '' : 'btn-tenang' ?>" aria-hidden="true"><?= $bisa ? 'Lihat dan daftar' : 'Lihat detail' ?></span>
                <?= view('kegiatan/_favorit', ['item' => $item]) ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="jalur-gambar"><?= gambar_kegiatan($item, kecil: true) ?></div>
</li>
