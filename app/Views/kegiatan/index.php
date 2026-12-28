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
            <p>Belum ada kegiatan yang cocok. Coba kata kunci atau saringan lain.</p>
            <a class="btn" href="<?= site_url('kegiatan') ?>">Lihat semua kegiatan</a>
        </div>
    <?php else: ?>
        <h2 class="sr-only">Daftar kegiatan</h2>
        <ul class="rak">
            <?php foreach ($kegiatan as $item): ?>
                <?= view('kegiatan/_kartu', ['item' => $item]) ?>
            <?php endforeach; ?>
        </ul>
        <?= $pager->links('default', 'portal') ?>
    <?php endif; ?>
<?php $this->endSection() ?>
