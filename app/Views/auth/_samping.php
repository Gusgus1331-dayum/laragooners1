<?php // Pendamping form masuk dan buat akun: foto kampus (jika ada) dan kegiatan yang masih dibuka. $mendatang dari KegiatanModel::mendatang(). ?>
<aside class="samping" aria-labelledby="judul-samping">
    <?= foto_kampus() ?>
    <div class="samping-isi">
        <?php if ($mendatang === []): ?>
            <h2 id="judul-samping">Semua kegiatan kampus di satu tempat</h2>
            <p>Daftar seminar, lomba, dan pelatihan, lalu simpan riwayat dan sertifikatnya di akunmu.</p>
        <?php else: ?>
            <h2 id="judul-samping">Masih bisa didaftari</h2>
            <ul class="agenda">
                <?php foreach ($mendatang as $item): ?>
                    <li><a class="<?= warna_kategori($item['kategori']) ?>" href="<?= site_url('kegiatan/' . (int) $item['id']) ?>">
                        <span class="agenda-tanggal"><b><?= tanggal($item['tanggal_mulai'], 'd') ?></b> <?= tanggal($item['tanggal_mulai'], 'MMM') ?></span>
                        <span><strong><?= esc($item['judul']) ?></strong><small><?= tanggal($item['tanggal_mulai'], 'EEEE, HH.mm') ?><?= $item['lokasi'] ? ', ' . esc($item['lokasi']) : '' ?></small></span>
                    </a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p><a href="<?= site_url('kegiatan') ?>">Lihat semua kegiatan</a></p>
    </div>
</aside>
