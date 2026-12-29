<?php // Pengajuan ubah nama, NIM, dan prodi. Isian yang gagal terkirim ditampilkan lagi. ?>
<?php $this->extend('layouts/publik') ?>
<?php $this->section('judul') ?>Ubah data<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('akun/_kepala', ['user' => $user]) ?>
<?php $siswa = peran() === 'mahasiswa'; ?>
<?php $isian = (session('isian') ?? []) + ['nama' => $user->nama, 'nim' => $user->nim, 'prodi' => $user->prodi, 'alasan' => '']; ?>
<div class="lembar"><section class="lembar-bagian" aria-labelledby="j-ubah">
<h2 id="j-ubah"><?= $siswa ? 'Ubah nama, NIM, atau prodi' : 'Ubah nama' ?></h2>
<div>
<?php if ($ajuan !== null && $ajuan['status'] === 'menunggu'): ?>
    <p>Pengajuanmu sedang menunggu admin.</p>
    <dl class="fakta">
        <dt>Nama</dt><dd class="patah"><?= esc($ajuan['nama']) ?></dd>
        <?php if ($siswa): ?>
            <dt>NIM</dt><dd><?= esc($ajuan['nim']) ?></dd>
            <dt>Prodi</dt><dd><?= App\Models\UserModel::PRODI[$ajuan['prodi']] ?></dd>
        <?php endif; ?>
        <dt>Alasan</dt><dd class="patah"><?= esc($ajuan['alasan']) ?></dd>
    </dl>
    <form method="post" action="<?= site_url('profil/pengajuan/batal') ?>">
        <?= csrf_field() ?>
        <button class="btn btn-tenang" type="submit">Batalkan pengajuan</button>
    </form>
<?php else: ?>
    <?php if ($ajuan !== null && $ajuan['status'] === 'ditolak'): ?>
        <div class="alert alert-warn"><div><strong>Pengajuan terakhir ditolak</strong><p><?= esc($ajuan['catatan']) ?></p></div></div>
    <?php endif; ?>
    <p class="muted"><?= $siswa ? 'Data ini' : 'Nama ini' ?> dipakai di sertifikat dan laporan, jadi perubahannya menunggu persetujuan admin.</p>
    <form class="wadah-form" data-validasi method="post" action="<?= site_url('profil/pengajuan') ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" autocomplete="name" maxlength="100" required data-error="e-nama" value="<?= esc($isian['nama'], 'attr') ?>">
            <span id="e-nama" class="galat">Isi nama lengkap.</span>
        </div>
        <?php if ($siswa): ?>
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" name="nim" autocomplete="off" autocapitalize="characters" spellcheck="false" pattern="[A-Za-z0-9]{8,20}" required data-error="e-nim"
                    value="<?= esc($isian['nim'] ?? '', 'attr') ?>">
                <span id="e-nim" class="galat">NIM berisi 8 sampai 20 huruf atau angka.</span>
            </div>
            <div class="field">
                <label for="prodi">Program studi</label>
                <select id="prodi" name="prodi" required data-error="e-prodi">
                    <option value="">Pilih program studi</option>
                    <?php foreach (App\Models\UserModel::PRODI as $kode => $namaProdi): ?>
                        <option value="<?= $kode ?>"<?= $isian['prodi'] === $kode ? ' selected' : '' ?>><?= $namaProdi ?></option>
                    <?php endforeach; ?>
                </select>
                <span id="e-prodi" class="galat">Pilih program studi.</span>
            </div>
        <?php endif; ?>
        <div class="field">
            <label for="alasan">Alasan</label>
            <span class="petunjuk" id="h-alasan">Contoh: salah ketik waktu daftar.</span>
            <input id="alasan" name="alasan" maxlength="200" required data-error="e-alasan" aria-describedby="h-alasan" value="<?= esc($isian['alasan'], 'attr') ?>">
            <span id="e-alasan" class="galat">Isi alasan perubahan.</span>
        </div>
        <button class="btn" type="submit">Ajukan ke admin</button>
    </form>
<?php endif; ?>
</div>
</section></div>
<?php $this->endSection() ?>
