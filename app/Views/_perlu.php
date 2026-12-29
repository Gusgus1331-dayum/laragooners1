<?php // Daftar tugas admin di dashboard. $perlu dari KegiatanModel::perluDikerjakan().
$tugas = [];
$beres = [];

foreach (['hadir' => ['Tandai hadir', 'pendaftar'], 'poster' => ['Pasang poster', 'poster'], 'draft' => ['Selesaikan draft', 'edit']] as $kunci => [$nama, $halaman]) {
    if ($perlu[$kunci]['total'] === 0) {
        $beres[] = $nama;

        continue;
    }

    $sisa    = $perlu[$kunci]['total'] - count($perlu[$kunci]['kegiatan']);
    $tugas[] = [
        'nama'  => $nama,
        'total' => $perlu[$kunci]['total'],
        'isi'   => array_map(static fn (array $item): array => [site_url("kegiatan/{$item['id']}/{$halaman}"), $item['judul'], $item['tanggal_mulai']], $perlu[$kunci]['kegiatan']),
        'lain'  => $sisa === 0 ? '' : ($kunci === 'draft' ? '<a href="' . site_url('kegiatan') . '?status=draft">Lihat semua draft</a>' : "dan {$sisa} kegiatan lainnya"),
    ];
}
?>
<section aria-labelledby="judul-perlu">
    <h2 id="judul-perlu">Perlu dikerjakan</h2>
    <div class="perlu">
        <?php foreach ($tugas as $satu): ?>
            <div class="perlu-kolom">
                <h3><?= $satu['nama'] ?> <span class="perlu-jumlah"><?= $satu['total'] ?></span></h3>
                <ul>
                    <?php foreach ($satu['isi'] as [$url, $nama, $waktu]): ?>
                        <li><a href="<?= $url ?>"><span><?= esc($nama) ?></span> <small><?= $waktu ? tanggal($waktu, 'd MMM yyyy') : 'Belum ada tanggal' ?></small></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($satu['lain'] !== ''): ?><p class="perlu-lain"><?= $satu['lain'] ?></p><?php endif; ?>
            </div>
        <?php endforeach; ?>
        <?php if ($beres !== []): ?>
            <p class="perlu-beres"><?= ikon('centang') ?>Sudah beres: <?= mb_strtolower(implode(', ', $beres)) ?></p>
        <?php endif; ?>
    </div>
</section>
