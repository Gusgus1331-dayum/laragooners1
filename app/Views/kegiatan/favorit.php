<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Favorit<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <h1>Favorit</h1>
    <?= view('partials/pesan') ?>
    <?php if ($kegiatan === []): ?>
        <div class="kosong">
            <h2>Belum ada favorit</h2>
            <p>Tekan tombol hati di kartu kegiatan untuk menyimpannya di sini.</p>
            <a class="btn" href="<?= site_url('kegiatan') ?>">Lihat kegiatan</a>
        </div>
    <?php else: ?>
        <h2 class="sr-only">Daftar favorit</h2>
        <ul class="rak">
            <?php foreach ($kegiatan as $item): ?>
                <?= view('kegiatan/_kartu', ['item' => $item]) ?>
            <?php endforeach; ?>
        </ul>
        <?= $pager->links('default', 'portal') ?>
    <?php endif; ?>
<?php $this->endSection() ?>
