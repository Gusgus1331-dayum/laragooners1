<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Kegiatan<?php $this->endSection() ?>

<?php $this->section('konten') ?>
    <?= view('partials/pesan') ?>
    <?php if ($utama): ?>
        <section class="utama <?= warna_kategori($utama['kategori']) ?>" aria-labelledby="judul-utama">
            <?php if (url_poster($utama['poster_flyer']) !== null): ?><div class="utama-gambar"><?= gambar_kegiatan($utama) ?></div><?php endif; ?>
            <div class="utama-isi">
                <p>Berikutnya, masih dibuka</p>
                <h1 id="judul-utama"><?= esc($utama['judul']) ?></h1>
                <p class="kapan"><?= tanggal($utama['tanggal_mulai'], 'EEEE, d MMMM yyyy, HH.mm') ?></p>
                <p><?= $utama['lokasi'] ? esc($utama['lokasi']) . '. ' : '' ?><?= sisa_kursi($utama) ?></p>
                <a class="btn" href="<?= site_url('kegiatan/' . (int) $utama['id']) ?>"><?= khusus_mahasiswa($utama) ? 'Lihat detail' : 'Lihat dan daftar' ?></a>
            </div>
        </section>
    <?php else: ?>
        <h1>Kegiatan kampus</h1>
    <?php endif; ?>
    <?= view('kegiatan/_cari') ?>

    <?php if ($kegiatan === []): ?>
        <div class="kosong">
            <h2>Kegiatan tidak ditemukan</h2>
            <p>Belum ada kegiatan yang cocok. Coba kata kunci atau saringan lain.</p>
            <a class="btn" href="<?= site_url('kegiatan') ?>">Lihat semua kegiatan</a>
        </div>
    <?php else: ?>
        <?php if ($saring['urut'] !== 'terdekat'): ?><h2 class="sr-only">Daftar kegiatan</h2><?php endif; ?>
        <?= view('kegiatan/_daftar', ['kegiatan' => $kegiatan, 'berbulan' => $saring['urut'] === 'terdekat']) ?>
        <?= $pager->links('default', 'portal') ?>
    <?php endif; ?>
<?php $this->endSection() ?>
