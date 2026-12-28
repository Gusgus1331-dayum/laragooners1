<?php
$hadir   = array_slice($bulan, 0, 6, true); // Bulan depan belum punya kehadiran.
$grafik  = [
    ['Kegiatan per bulan', 'Dihitung dari tanggal mulai, sampai 2 bulan ke depan.', array_column($bulan, 'kegiatan', 'awal'), 'kegiatan'],
    ['Peserta hadir per bulan', 'Yang sudah ditandai hadir, 6 bulan terakhir.', array_column($hadir, 'hadir', 'awal'), 'peserta hadir'],
];
$terbanyak = max([1, ...array_column($ringkasan, 'total')]);
?>
<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Statistik<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Statistik kegiatan</h1>
<p class="muted">Makin tinggi atau panjang batangnya, makin banyak jumlahnya.</p>
<div class="grafik-baris">
    <?php foreach ($grafik as $nomor => [$judul, $ket, $isi, $satuan]): ?>
        <?php $puncak = max([1, ...array_values($isi)]); $tahun = ''; ?>
        <section aria-labelledby="grafik-<?= $nomor ?>">
            <h2 id="grafik-<?= $nomor ?>"><?= $judul ?></h2>
            <p class="muted teks-kecil"><?= $ket ?></p>
            <ol class="batang">
                <?php foreach ($isi as $awal => $jumlah): ?>
                    <?php $ganti = $tahun !== substr($awal, 0, 4); $tahun = substr($awal, 0, 4); ?>
                    <li>
                        <span class="sr-only"><?= tanggal($awal, 'MMMM yyyy') ?>: <?= $jumlah ?> <?= $satuan ?></span>
                        <span class="batang-isi" aria-hidden="true"><b><?= $jumlah ?></b><i style="block-size: <?= round($jumlah / $puncak * 100) ?>%"></i></span>
                        <span class="batang-label" aria-hidden="true"><?= tanggal($awal, 'MMM') ?><?php if ($ganti): ?><br><?= $tahun ?><?php endif; ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endforeach; ?>
</div>
<section class="jarak-atas-besar" aria-labelledby="grafik-kategori">
    <h2 id="grafik-kategori">Kegiatan per kategori</h2>
    <p class="muted teks-kecil">Semua kegiatan yang pernah terbit, terbanyak di atas.</p>
    <?php if ($ringkasan === []): ?>
        <p>Belum ada kegiatan.</p>
    <?php else: ?>
        <ul class="batang-datar">
            <?php foreach ($ringkasan as $item): ?>
                <li>
                    <span><?= esc($item['kategori']) ?></span>
                    <span class="batang-jalur"><i style="inline-size: <?= round($item['total'] / $terbanyak * 100) ?>%"></i><b><?= (int) $item['total'] ?></b></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php $this->endSection() ?>
