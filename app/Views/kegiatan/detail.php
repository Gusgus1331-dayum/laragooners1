<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?><?= esc($item['judul']) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $item['judul']]) ?>
<?= view('partials/pesan') ?>
<div class="detail">
    <div class="detail-poster">
        <?php if ($poster = url_poster($item['poster_flyer'])): ?>
            <a class="lihat-besar" href="<?= $poster ?>" data-lihat="Poster <?= esc($item['judul'], 'attr') ?>"><?= gambar_kegiatan($item, 'Poster ' . $item['judul'] . ', lihat ukuran besar') ?></a>
        <?php else: ?>
            <?= gambar_kegiatan($item, 'Poster ' . $item['judul']) ?>
        <?php endif; ?>
        <?php if (boleh_kelola()): ?><p class="jarak-atas"><a class="btn btn-tenang btn-kecil" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster') ?>"><?= ikon('unggah') ?>Ganti poster</a></p><?php endif; ?>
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
            <?php if ($item['bersertifikat']): ?><dt>Sertifikat</dt><dd>Ada, untuk peserta yang hadir</dd><?php endif; ?>
        </dl>
        <?php $kuota = (int) $item['kuota']; $terisi = (int) $item['terisi']; ?>
        <section class="panel <?= warna_kategori($item['kategori']) ?>" id="kegiatan-<?= (int) $item['id'] ?>" aria-label="Pendaftaran">
            <?php if ($item['status_turunan'] === 'selesai'): ?>
                <p class="panel-kursi"><b><?= $terisi ?></b> peserta mendaftar</p>
            <?php else: ?>
                <p class="panel-kursi"><b><?= adalah_staf() ? $terisi : max(0, $kuota - $terisi) ?></b> dari <?= $kuota ?> kursi <?= adalah_staf() ? 'terisi' : 'tersisa' ?></p>
                <progress max="<?= max(1, $kuota) ?>" value="<?= $terisi ?>" aria-label="Kursi terisi"></progress>
            <?php endif; ?>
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
                    <?php if ($ikut !== null): ?>
                        <?= lencana_daftar('terdaftar', $ikut['hadir']) ?>
                        <?php if ($sertifikat): ?><a class="btn" href="<?= site_url('sertifikat/' . (int) $ikut['id']) ?>"><?= ikon('piagam') ?>Unduh sertifikat</a><?php endif; ?>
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
        <?php if ($ikut !== null): ?><?= view('kegiatan/_dialog_batal') ?><?php endif; ?>
    </div>
</div>

<?php
// Isi acara disusun seperti lembar laporan: judul bagian di kiri, isinya langsung terbaca di kanan.
$url    = site_url('kegiatan/' . (int) $item['id']);
$kelola = boleh_kelola();
$mulai  = date('Y-m-d H:i:s') >= $item['tanggal_mulai'];
$masuk  = auth()->loggedIn();
$intip  = 6;
?>
<div class="lembar">
    <?php if ($item['deskripsi']): ?>
        <section class="lembar-bagian" aria-labelledby="j-tentang">
            <h2 id="j-tentang">Tentang kegiatan</h2>
            <div><?= teks_panjang($item['deskripsi']) ?></div>
        </section>
    <?php endif; ?>
    <?php if ($narasumber !== [] || $kelola): ?>
        <section class="lembar-bagian" aria-labelledby="j-narasumber">
            <div class="lembar-judul">
                <h2 id="j-narasumber">Narasumber</h2>
                <?php if ($kelola): ?><a class="btn btn-tenang btn-kecil" href="<?= $url ?>/narasumber"><?= ikon('ubah') ?>Atur narasumber</a><?php endif; ?>
            </div>
            <?= $narasumber !== [] ? view('kegiatan/_narasumber', ['narasumber' => $narasumber, 'hapus' => false]) : '<p class="muted">Belum ada narasumber.</p>' ?>
        </section>
    <?php endif; ?>
    <?php if ($foto !== [] || $mulai || $kelola): ?>
        <section class="lembar-bagian" aria-labelledby="j-dokumentasi">
            <div class="lembar-judul">
                <h2 id="j-dokumentasi">Dokumentasi</h2>
                <?php if ($kelola): ?><a class="btn btn-tenang btn-kecil" href="<?= $url ?>/dokumentasi"><?= ikon('unggah') ?>Atur foto</a><?php endif; ?>
            </div>
            <?php if ($foto === []): ?>
                <p class="muted">Belum ada foto acara.</p>
            <?php elseif (! $masuk): ?>
                <p>Ada <?= count($foto) ?> foto acara. <a href="<?= site_url('login') ?>">Masuk</a> untuk melihatnya.</p>
            <?php else: ?>
                <div>
                    <ul class="galeri galeri-intip" data-galeri>
                        <?php foreach (array_slice($foto, 0, $intip) as $nomor => $satu): ?>
                            <?php $teks = $satu['keterangan'] ?: 'Foto ' . ($nomor + 1); ?>
                            <li><a href="<?= site_url('dokumentasi/' . (int) $satu['id']) ?>/full" data-lihat="<?= esc($teks, 'attr') ?>"><img src="<?= site_url('dokumentasi/' . (int) $satu['id']) ?>/thumb" alt="<?= esc($teks, 'attr') ?>, lihat ukuran besar" width="400" height="300" loading="lazy"></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="jarak-atas"><a href="<?= $url ?>/dokumentasi"><?= count($foto) > $intip ? 'Lihat semua ' . count($foto) . ' foto' : 'Lihat detail dokumentasi' ?></a></p>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <?php if ($masuk && ($item['catatan_acara'] || $kelola)): ?>
        <?php $isian = old('catatan_acara', null, false); ?>
        <section class="lembar-bagian" aria-labelledby="j-catatan">
            <h2 id="j-catatan">Catatan acara</h2>
            <div>
                <?= $item['catatan_acara'] ? teks_panjang($item['catatan_acara']) : '<p class="muted">Belum ada catatan.</p>' ?>
                <?php if ($kelola): ?>
                    <details class="lanjutan"<?= $isian === null ? '' : ' open' ?>>
                        <summary><?= $item['catatan_acara'] ? 'Ubah catatan' : 'Tulis catatan' ?></summary>
                        <form class="wadah-form" method="post" action="<?= $url ?>/catatan">
                            <?= csrf_field() ?>
                            <div class="field">
                                <label for="catatan_acara">Isi catatan</label>
                                <span class="petunjuk" id="h-catatan">Terlihat oleh pengguna yang sudah masuk, dan ikut dalam laporan.</span>
                                <textarea id="catatan_acara" name="catatan_acara" rows="6" maxlength="10000" aria-describedby="h-catatan"><?= esc($isian ?? $item['catatan_acara'] ?? '') ?></textarea>
                            </div>
                            <button class="btn" type="submit">Simpan catatan</button>
                        </form>
                    </details>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php $this->endSection() ?>
