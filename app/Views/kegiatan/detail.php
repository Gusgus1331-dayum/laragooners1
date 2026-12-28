<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?><?= esc($item['judul']) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $item['judul']]) ?>
<?= view('partials/pesan') ?>
<div class="detail">
    <div class="detail-poster"><div class="poster">
        <img src="<?= url_poster($item['foto']) ?>" alt="Poster <?= esc($item['judul'], 'attr') ?>" width="300" height="400">
    </div></div>
    <div>
        <h1><?= esc($item['judul']) ?></h1>
        <dl class="fakta">
            <dt>Kategori</dt><dd><?= esc($item['kategori']) ?></dd>
            <dt>Kuota</dt><dd><?= (int) $item['kuota'] ?> orang</dd>
        </dl>
        <?php if (boleh_kelola()): ?>
            <div class="baris">
                <a class="btn" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/edit') ?>">Ubah kegiatan</a>
                <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/foto') ?>">Ganti poster</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $this->endSection() ?>
