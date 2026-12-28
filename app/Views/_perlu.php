<?php // Daftar tugas admin di dashboard. $perlu dari KegiatanModel::perluDikerjakan(), $ajuan dari PengajuanDataModel::menunggu().
$jenis = [
    'hadir'  => ['Tandai hadir', 'pendaftar', 'Semua peserta sudah ditandai'],
    'poster' => ['Pasang poster', 'poster', 'Semua kegiatan sudah punya poster'],
    'draft'  => ['Selesaikan draft', 'edit', 'Tidak ada draft'],
];
?>
<section aria-labelledby="judul-perlu">
    <h2 id="judul-perlu">Perlu dikerjakan</h2>
    <div class="perlu">
        <?php foreach ($jenis as $kunci => [$nama, $halaman, $beres]): ?>
            <?php ['total' => $total, 'kegiatan' => $daftar] = $perlu[$kunci]; ?>
            <div class="perlu-kolom">
                <h3><?= $nama ?><?php if ($total > 0): ?> <span class="perlu-jumlah"><?= $total ?></span><?php endif; ?></h3>
                <?php if ($total === 0): ?>
                    <p class="perlu-beres"><?= ikon('centang') ?><?= $beres ?></p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($daftar as $item): ?>
                            <li><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/' . $halaman) ?>"><span><?= esc($item['judul']) ?></span> <small><?= $item['tanggal_mulai'] ? tanggal($item['tanggal_mulai'], 'd MMM yyyy') : 'Belum ada tanggal' ?></small></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ($total > count($daftar)): ?>
                        <p class="perlu-lain">
                            <?php if ($kunci === 'draft'): ?><a href="<?= site_url('kegiatan') ?>?status=draft">Lihat semua draft</a>
                            <?php else: ?>dan <?= $total - count($daftar) ?> kegiatan lainnya<?php endif; ?>
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="perlu-kolom">
            <h3>Cek ubah data<?php if ($ajuan !== []): ?> <span class="perlu-jumlah"><?= count($ajuan) ?></span><?php endif; ?></h3>
            <?php if ($ajuan === []): ?>
                <p class="perlu-beres"><?= ikon('centang') ?>Tidak ada permintaan ubah data</p>
            <?php else: ?>
                <ul>
                    <?php foreach (array_slice($ajuan, 0, 3) as $item): ?>
                        <li><a href="<?= site_url('mahasiswa/' . (int) $item['user_id']) ?>"><span><?= esc($item['nama']) ?></span> <small><?= tanggal($item['created_at'], 'd MMM yyyy') ?></small></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php if (count($ajuan) > 3): ?><p class="perlu-lain"><a href="<?= site_url('mahasiswa') ?>">Lihat semua permintaan</a></p><?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
