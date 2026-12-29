<?php // $bagian: datang, riwayat, atau favorit. $kegiatan hanya berisi bagian itu. ?>
<?php $kosong = [
    'datang'  => ['Belum ada kegiatan', 'Kegiatan yang kamu ikuti akan muncul di sini.'],
    'riwayat' => ['Belum ada riwayat', 'Kegiatan yang selesai atau dibatalkan akan muncul di sini, lengkap dengan sertifikatnya kalau ada.'],
    'favorit' => ['Belum ada favorit', 'Tekan tombol hati di kegiatan mana pun untuk menyimpannya di sini.'],
][$bagian]; ?>
<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Kegiatan saya<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <h1>Kegiatan saya</h1>
    <?= view('partials/pesan') ?>
    <nav class="tablist" aria-label="Bagian Kegiatan saya">
        <?php foreach (['datang' => 'Akan datang', 'riwayat' => 'Riwayat', 'favorit' => 'Favorit'] as $kunci => $label): ?>
            <a href="<?= site_url('kegiatan-saya') . ($kunci === 'datang' ? '' : '?bagian=' . $kunci) ?>"<?= $kunci === $bagian ? ' aria-current="page"' : '' ?>><?= $label ?> <span class="tab-jumlah"><?= $jumlah[$kunci] ?></span></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($kegiatan === []): ?>
        <div class="kosong">
            <h2><?= $kosong[0] ?></h2>
            <p><?= $kosong[1] ?></p>
            <a class="btn" href="<?= site_url('kegiatan') ?>">Cari kegiatan</a>
        </div>
    <?php else: ?>
        <?= view('kegiatan/_daftar', ['kegiatan' => $kegiatan, 'berbulan' => true]) ?>
        <?= $pager?->links('default', 'portal') ?>
    <?php endif; ?>
    <?= view('kegiatan/_dialog_batal') ?>
<?php $this->endSection() ?>
