<?php // Baris kegiatan. $berbulan: dikelompokkan per bulan, hanya untuk daftar yang urut tanggal mulai. ?>
<?php if (! $berbulan): ?>
    <ul class="daftar-jalur">
        <?php foreach ($kegiatan as $item): ?><?= view('kegiatan/_kartu', ['item' => $item, 'berbulan' => false]) ?><?php endforeach; ?>
    </ul>
<?php else: ?>
    <?php $bulan = []; foreach ($kegiatan as $item) { $bulan[tanggal($item['tanggal_mulai'], 'MMMM yyyy')][] = $item; } ?>
    <?php foreach ($bulan as $nama => $isi): ?>
        <h2 class="bulan"><?= $nama ?></h2>
        <ul class="daftar-jalur">
            <?php foreach ($isi as $item): ?><?= view('kegiatan/_kartu', ['item' => $item, 'berbulan' => true]) ?><?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
<?php endif; ?>
