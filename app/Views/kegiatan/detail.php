<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?><?= esc($item['judul']) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $item['judul']]) ?>
<?= view('partials/pesan') ?>
<div class="detail">
    <div class="detail-poster">
        <?= gambar_kegiatan($item, 'Poster ' . $item['judul']) ?>
        <?php if ($poster = url_poster($item['poster_flyer'])): ?>
            <p class="jarak-atas"><a href="<?= $poster ?>">Lihat poster ukuran penuh</a></p>
        <?php endif; ?>
    </div>
    <div>
        <p><?= lencana($item['status_turunan']) ?></p>
        <h1><?= esc($item['judul']) ?></h1>
        <dl class="fakta">
            <dt>Acara mulai</dt><dd><?= tanggal($item['tanggal_mulai'], 'EEEE, d MMMM yyyy, HH.mm') ?></dd>
            <dt>Acara selesai</dt><dd><?= tanggal($item['tanggal_selesai'], 'EEEE, d MMMM yyyy, HH.mm') ?></dd>
            <dt>Tempat</dt><dd><?= esc($item['lokasi'] ?: 'Belum ditentukan') ?></dd>
            <dt>Kategori</dt><dd><?= esc($item['kategori']) ?></dd>
            <dt>Peserta</dt><dd><?= $item['untuk_umum'] ? 'Mahasiswa dan pengunjung luar' : 'Khusus mahasiswa' ?></dd>
        </dl>
        <?php $kuota = (int) $item['kuota']; $terisi = (int) $item['terisi']; ?>
        <section class="panel <?= warna_kategori($item['kategori']) ?>" id="kegiatan-<?= (int) $item['id'] ?>" aria-label="Pendaftaran">
            <p class="panel-kursi"><b><?= adalah_staf() ? $terisi : max(0, $kuota - $terisi) ?></b> dari <?= $kuota ?> kursi <?= adalah_staf() ? 'terisi' : 'tersisa' ?></p>
            <progress max="<?= max(1, $kuota) ?>" value="<?= $terisi ?>" aria-label="Kursi terisi"></progress>
            <p><?= match ($item['status_turunan']) {
                'dibuka'  => 'Daftar sampai ' . tanggal($item['batas_daftar'], 'EEEE, d MMMM yyyy, HH.mm'),
                'segera'  => 'Pendaftaran dibuka ' . tanggal($item['buka_daftar'], 'EEEE, d MMMM yyyy, HH.mm'),
                'penuh'   => 'Semua kursi sudah terisi',
                'ditutup' => 'Pendaftaran sudah ditutup',
                'selesai' => 'Kegiatan sudah selesai',
                default   => 'Masih draft, belum terlihat peserta',
            } ?></p>
            <div class="baris">
                <?php if (adalah_staf()): ?>
                    <a class="btn" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/pendaftar') ?>"><?= ikon('orang') ?>Lihat pendaftar</a>
                    <?php if (boleh_kelola()): ?><a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/edit') ?>"><?= ikon('ubah') ?>Ubah kegiatan</a><?php endif; ?>
                <?php else: ?>
                    <?php if ($terdaftar): ?>
                        <?= lencana_daftar('terdaftar', null) ?>
                        <?php if (App\Models\PendaftaranModel::bisaBatal($item)): ?>
                            <button type="button" class="btn btn-tenang" data-dialog="batal" data-nama="<?= esc($item['judul'], 'attr') ?>"
                                data-aksi="<?= site_url('kegiatan/' . (int) $item['id'] . '/batal') ?>">Batalkan pendaftaran</button>
                        <?php endif; ?>
                    <?php elseif (khusus_mahasiswa($item)): ?>
                        <p>Kegiatan ini khusus untuk mahasiswa.</p>
                    <?php elseif ($item['status_turunan'] === 'dibuka' && adalah_peserta()): ?>
                        <form method="post" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/daftar') ?>">
                            <?= csrf_field() ?>
                            <button class="btn" type="submit">Daftar kegiatan ini</button>
                        </form>
                    <?php elseif ($item['status_turunan'] === 'dibuka'): ?>
                        <a class="btn" href="<?= site_url('login') ?>">Masuk untuk mendaftar</a>
                    <?php endif; ?>
                    <?= view('kegiatan/_favorit', ['item' => $item]) ?>
                <?php endif; ?>
            </div>
        </section>
        <?php if ($terdaftar): ?><?= view('kegiatan/_dialog_batal') ?><?php endif; ?>
        <?php if (boleh_kelola()): ?>
            <div class="baris">
                <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster') ?>"><?= ikon('unggah') ?>Ganti poster</a>
                <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/narasumber') ?>"><?= ikon('orang') ?>Atur narasumber</a>
            </div>
        <?php endif; ?>
        <?php if ($item['deskripsi']): ?>
            <h2 class="jarak-atas-besar">Tentang kegiatan</h2>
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
