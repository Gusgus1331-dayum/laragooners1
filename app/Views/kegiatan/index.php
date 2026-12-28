<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Kegiatan<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <div class="hero">
        <h1>Kegiatan kampus</h1>
        <p>Seminar, lomba, dan pelatihan di kampus. Pilih satu untuk melihat detailnya.</p>
    </div>
    <?= view('partials/pesan') ?>
    <?= view('kegiatan/_cari') ?>

    <?php if ($kegiatan === []): ?>
        <div class="kosong">
            <div class="poster"><img src="<?= aset('poster/placeholder.svg') ?>" alt="" width="300" height="400"></div>
            <h2>Kegiatan tidak ditemukan</h2>
            <p><?= $keyword ? 'Coba kata kunci lain, atau lihat semua kegiatan.' : 'Belum ada kegiatan. Coba lihat lagi nanti.' ?></p>
            <a class="btn" href="<?= site_url('kegiatan') ?>">Lihat semua kegiatan</a>
        </div>
    <?php else: ?>
        <h2 class="sr-only">Daftar kegiatan</h2>
        <ul class="rak">
            <?php foreach ($kegiatan as $item): ?>
                <li class="kartu">
                    <div class="kartu-rak"><div class="poster">
                        <img src="<?= url_poster($item['foto']) ?>" alt="" width="300" height="400" loading="lazy">
                    </div></div>
                    <div class="kartu-info">
                        <h3 class="kartu-judul"><a href="<?= site_url('kegiatan/' . (int) $item['id']) ?>"><?= esc($item['judul']) ?></a></h3>
                        <p class="kartu-meta"><?= tanggal($item['tanggal_mulai']) ?></p>
                        <?php if ($item['lokasi']): ?><p class="kartu-meta"><?= esc($item['lokasi']) ?></p><?php endif; ?>
                        <div class="kartu-baris"><?= lencana($item['status_turunan']) ?></div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php $this->endSection() ?>
