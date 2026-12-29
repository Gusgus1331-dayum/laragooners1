<?php
$nilai   = static fn (string $kolom, $bawaan = ''): string => esc(old($kolom, $item[$kolom] ?? $bawaan, false), 'attr');
$tanggal = static fn (string $kolom): string => esc(old($kolom, isset($item[$kolom]) ? date('Y-m-d\TH:i', strtotime($item[$kolom])) : '', false), 'attr');
?>
<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?><?= esc($judulHalaman) ?><?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => $judulHalaman]) ?>
<h1><?= esc($judulHalaman) ?></h1>
<?= view('partials/pesan') ?>
<?php if ($kategori === []): ?>
    <div class="alert alert-warn"><div><strong>Belum ada kategori</strong><p><a href="<?= site_url('kategori') ?>">Tambahkan kategori</a> dulu sebelum menyimpan kegiatan.</p></div></div>
<?php endif; ?>
<div class="coba">
<form data-validasi method="post" action="<?= esc($action, 'attr') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="judul">Judul <span class="wajib">(wajib)</span></label>
        <input id="judul" name="judul" minlength="5" maxlength="150" required data-error="e-judul" value="<?= $nilai('judul') ?>">
        <span id="e-judul" class="galat">Isi judul, minimal 5 karakter.</span>
    </div>
    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" maxlength="5000"><?= esc(old('deskripsi', $item['deskripsi'] ?? '', false)) ?></textarea>
    </div>
    <div class="kolom-2">
        <div class="field">
            <label for="kategori_id">Kategori <span class="wajib">(wajib)</span></label>
            <select id="kategori_id" name="kategori_id" required data-error="e-kategori">
                <option value="">Pilih kategori</option>
                <?php foreach ($kategori as $pilihan): ?>
                    <option value="<?= (int) $pilihan['id'] ?>"<?= $nilai('kategori_id') === (string) $pilihan['id'] ? ' selected' : '' ?>><?= esc($pilihan['nama']) ?></option>
                <?php endforeach; ?>
            </select>
            <span id="e-kategori" class="galat">Pilih kategori dari daftar.</span>
        </div>
        <div class="field">
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" name="lokasi" maxlength="150" value="<?= $nilai('lokasi') ?>">
        </div>
        <div class="field">
            <label for="buka_daftar">Pendaftaran dibuka</label>
            <input id="buka_daftar" name="buka_daftar" type="datetime-local" aria-describedby="h-buka" value="<?= $tanggal('buka_daftar') ?>">
            <span class="petunjuk" id="h-buka">Kosongkan kalau langsung dibuka.</span>
        </div>
        <div class="field">
            <label for="batas_daftar">Pendaftaran ditutup <span class="wajib">(wajib)</span></label>
            <input id="batas_daftar" name="batas_daftar" type="datetime-local" required data-setelah="buka_daftar" data-error="e-batas" value="<?= $tanggal('batas_daftar') ?>">
            <span id="e-batas" class="galat">Isi tanggal dan jam, harus setelah pendaftaran dibuka.</span>
        </div>
        <div class="field">
            <label for="tanggal_mulai">Acara mulai <span class="wajib">(wajib)</span></label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="datetime-local" required data-setelah="batas_daftar" data-error="e-mulai" value="<?= $tanggal('tanggal_mulai') ?>">
            <span id="e-mulai" class="galat">Isi tanggal dan jam, tidak boleh sebelum pendaftaran ditutup.</span>
        </div>
        <div class="field">
            <label for="tanggal_selesai">Acara selesai <span class="wajib">(wajib)</span></label>
            <input id="tanggal_selesai" name="tanggal_selesai" type="datetime-local" required data-setelah="tanggal_mulai" data-error="e-selesai" value="<?= $tanggal('tanggal_selesai') ?>">
            <span id="e-selesai" class="galat">Isi tanggal dan jam, tidak boleh sebelum acara mulai.</span>
        </div>
        <div class="field">
            <label for="kuota">Kuota <span class="wajib">(wajib)</span></label>
            <input id="kuota" name="kuota" type="number" min="0" max="1000" required data-error="e-kuota" value="<?= $nilai('kuota') ?>">
            <span id="e-kuota" class="galat">Isi angka 0 sampai 1000.</span>
        </div>
    </div>
    <div class="field">
        <label for="untuk_umum">Siapa yang boleh mendaftar <span class="wajib">(wajib)</span></label>
        <select id="untuk_umum" name="untuk_umum" required data-error="e-umum">
            <?php foreach (['' => 'Pilih peserta', '1' => 'Mahasiswa dan pengunjung luar', '0' => 'Khusus mahasiswa'] as $kunci => $label): ?>
                <option value="<?= $kunci ?>"<?= $nilai('untuk_umum') === (string) $kunci ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <span id="e-umum" class="galat">Pilih siapa yang boleh mendaftar.</span>
    </div>
    <div class="field">
        <label for="bersertifikat">Sertifikat</label>
        <span class="petunjuk" id="h-sertifikat">Kalau ada, peserta yang ditandai hadir bisa mengunduhnya setelah acara selesai.</span>
        <select id="bersertifikat" name="bersertifikat" aria-describedby="h-sertifikat">
            <?php foreach (['0' => 'Tidak ada', '1' => 'Ada, untuk peserta yang hadir'] as $kunci => $label): ?>
                <option value="<?= $kunci ?>"<?= $nilai('bersertifikat', '0') === (string) $kunci ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="status">Status</label>
        <span class="petunjuk" id="h-status">Draft hanya terlihat oleh admin. Terbit terlihat oleh semua orang.</span>
        <select id="status" name="status" aria-describedby="h-status">
            <?php foreach (['draft' => 'Draft', 'terbit' => 'Terbit'] as $kunci => $label): ?>
                <option value="<?= $kunci ?>"<?= $nilai('status', 'draft') === $kunci ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="baris">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-tenang" href="<?= site_url('kegiatan') ?>">Batal</a>
        <?php if (isset($item['id'])): ?>
            <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/poster') ?>"><?= ikon('unggah') ?>Ganti poster</a>
        <?php endif; ?>
    </div>
</form>
<div class="coba-gambar">
    <?php if ($poster = url_poster($item['poster_flyer'] ?? null)): ?>
        <img src="<?= $poster ?>" alt="Poster saat ini" width="300" height="400">
        <p class="muted teks-kecil">Kegiatan ini memakai poster yang diunggah.</p>
    <?php else: ?>
        <div class="slot"><?= ikon('gambar') ?><span>Belum ada poster</span></div>
        <p class="muted teks-kecil"><?= isset($item['id']) ? 'Unggah lewat tombol Ganti poster.' : 'Simpan kegiatan dulu, lalu unggah posternya. Rasio 3:4 paling pas.' ?></p>
    <?php endif; ?>
</div>
</div>
<?php $this->endSection() ?>
