<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?><?= esc($item['judul']) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $item['judul']]) ?>
<?= view('partials/pesan') ?>
<div class="detail">
    <div class="detail-poster"><div class="poster">
        <img src="<?= url_poster($item['poster_flyer']) ?>" alt="Poster <?= esc($item['judul'], 'attr') ?>" width="300" height="400">
    </div>
    <?php if ($item['poster_flyer']): ?><p class="jarak-atas"><a href="<?= url_poster($item['poster_flyer']) ?>">Lihat poster ukuran penuh</a></p><?php endif; ?>
    </div>
    <div>
        <p><?= lencana($item['status_turunan']) ?></p>
        <h1><?= esc($item['judul']) ?></h1>
        <dl class="fakta">
            <dt>Mulai</dt><dd><?= tanggal($item['tanggal_mulai'], 'EEEE, d MMMM yyyy, HH.mm') ?></dd>
            <dt>Selesai</dt><dd><?= tanggal($item['tanggal_selesai'], 'EEEE, d MMMM yyyy, HH.mm') ?></dd>
            <dt>Tempat</dt><dd><?= esc($item['lokasi'] ?: 'Belum ditentukan') ?></dd>
            <dt>Pendaftaran</dt><dd>Sampai <?= tanggal($item['batas_daftar'], 'd MMMM yyyy, HH.mm') ?></dd>
            <dt>Kategori</dt><dd><?= esc($item['kategori']) ?></dd>
            <dt>Kuota</dt><dd>
                <progress class="kuota" max="<?= max(1, (int) $item['kuota']) ?>" value="<?= (int) $item['terisi'] ?>" aria-label="Kuota terisi"></progress>
                <span class="teks-kecil"><?= (int) $item['terisi'] ?> dari <?= (int) $item['kuota'] ?> kursi terisi</span>
            </dd>
        </dl>
        <?php if (adalah_staf()): ?>
            <div class="baris">
                <a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/pendaftar') ?>">Lihat pendaftar</a>
                <?php if (boleh_kelola()): ?><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/narasumber') ?>">Atur narasumber</a><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="baris" id="kegiatan-<?= (int) $item['id'] ?>">
                <?php if ($terdaftar): ?>
                    <?= lencana_daftar('terdaftar', null) ?>
                    <?php if (App\Models\PendaftaranModel::bisaBatal($item)): ?>
                        <button type="button" class="btn btn-tenang" data-dialog="batal" data-nama="<?= esc($item['judul'], 'attr') ?>"
                            data-aksi="<?= site_url('kegiatan/' . (int) $item['id'] . '/batal') ?>">Batalkan pendaftaran</button>
                    <?php endif; ?>
                <?php elseif ($item['status_turunan'] === 'dibuka' && peran() === 'mahasiswa'): ?>
                    <form method="post" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/daftar') ?>">
                        <?= csrf_field() ?>
                        <button class="btn" type="submit">Daftar kegiatan ini</button>
                    </form>
                <?php elseif ($item['status_turunan'] === 'dibuka'): ?>
                    <a class="btn" href="<?= site_url('login') ?>">Masuk untuk mendaftar</a>
                <?php endif; ?>
                <?= view('kegiatan/_favorit', ['item' => $item]) ?>
            </div>
            <?php if ($terdaftar): ?><?= view('kegiatan/_dialog_batal') ?><?php endif; ?>
        <?php endif; ?>
        <?php if (boleh_kelola()): ?>
            <div class="baris">
                <a class="btn" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/edit') ?>">Ubah kegiatan</a>
                <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster') ?>">Ganti poster</a>
            </div>
        <?php endif; ?>
        <?php if ($item['deskripsi']): ?>
            <hr>
            <h2>Tentang kegiatan</h2>
            <p><?= nl2br(esc($item['deskripsi'])) ?></p>
        <?php endif; ?>
        <?php if ($narasumber !== []): ?>
            <h2 class="jarak-atas-besar">Narasumber</h2>
            <?= view('kegiatan/_narasumber', ['narasumber' => $narasumber]) ?>
        <?php endif; ?>
        <?php if (auth()->loggedIn()): ?>
            <h2 class="jarak-atas-besar">Dokumentasi</h2>
            <p><a href="<?= site_url('kegiatan/' . (int) $item['id'] . '/dokumentasi') ?>">Lihat foto acara</a></p>
            <?php if (boleh_kelola()): ?>
                <h2 class="jarak-atas-besar">Catatan acara</h2>
                <form class="wadah-form" method="post" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/catatan') ?>">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="catatan_acara">Isi catatan</label>
                        <span class="petunjuk" id="h-catatan">Terlihat oleh pengguna yang sudah masuk, dan ikut dalam laporan.</span>
                        <textarea id="catatan_acara" name="catatan_acara" rows="6" maxlength="10000" aria-describedby="h-catatan"><?= esc(old('catatan_acara', $item['catatan_acara'] ?? '', false)) ?></textarea>
                    </div>
                    <button class="btn btn-tenang" type="submit">Simpan catatan</button>
                </form>
            <?php elseif ($item['catatan_acara']): ?>
                <h2 class="jarak-atas-besar">Catatan acara</h2>
                <p><?= nl2br(esc($item['catatan_acara'])) ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $this->endSection() ?>
