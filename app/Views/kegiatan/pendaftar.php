<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Pendaftar<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<?= view('kegiatan/_remah', ['halaman' => 'Pendaftar']) ?>
<div class="baris-sebar">
    <h1>Pendaftar: <?= esc($item['judul']) ?></h1>
    <div class="baris">
        <?php $tandai = boleh_kelola() && App\Models\PendaftaranModel::bisaTandaiHadir($item); ?>
        <?php if ($tandai && $belum > 0): ?>
            <button type="button" class="btn" data-dialog="semua" data-nama="<?= $belum ?> peserta" data-aksi="<?= site_url('kegiatan/' . (int) $item['id'] . '/hadir-semua') ?>"><?= ikon('centang') ?>Tandai semua hadir</button>
        <?php endif; ?>
        <a class="btn btn-tenang" href="<?= site_url('rekap/peserta.csv?kegiatan=' . (int) $item['id']) ?>"><?= ikon('unduh') ?>Ekspor CSV</a>
        <a class="btn btn-tenang" href="<?= site_url('kegiatan/' . (int) $item['id'] . '/laporan') ?>"><?= ikon('unduh') ?>Laporan PDF</a>
    </div>
</div>
<p class="muted"><?= (int) $item['terisi'] ?> dari <?= (int) $item['kuota'] ?> kursi terisi. <?= $hadir ?> sudah ditandai hadir.</p>
<?= view('partials/pesan') ?>
<?php if (boleh_kelola() && ! $tandai): ?><p class="muted">Kehadiran bisa ditandai setelah kegiatan mulai.</p><?php endif; ?>
<?php if ($pendaftar !== [] || $cari !== ''): ?>
    <form class="filter filter-cari" role="search" aria-label="Cari pendaftar">
        <div class="field">
            <label for="cari">Cari</label>
            <input id="cari" name="cari" type="search" placeholder="Nama atau NIM" value="<?= esc($cari, 'attr') ?>">
        </div>
        <button class="btn btn-tenang" type="submit">Terapkan</button>
    </form>
<?php endif; ?>
<?php if ($pendaftar === []): ?>
    <div class="kosong"><h2><?= $cari === '' ? 'Belum ada pendaftar' : 'Pendaftar tidak ditemukan' ?></h2><p><?= $cari === '' ? 'Yang mendaftar akan muncul di sini.' : 'Coba nama atau NIM lain.' ?></p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Daftar pendaftar</caption>
        <thead><tr>
            <th scope="col">Nama</th>
            <th scope="col">NIM</th>
            <th scope="col">Prodi atau asal</th>
            <th scope="col">Email</th>
            <th scope="col">Daftar pada</th>
            <th scope="col">Status</th>
            <?php if ($tandai): ?><th scope="col">Aksi</th><?php endif; ?>
        </tr></thead>
        <tbody>
            <?php foreach ($pendaftar as $orang): ?>
                <tr id="pendaftar-<?= (int) $orang['id'] ?>">
                    <th scope="row"><?= esc($orang['nama']) ?></th>
                    <td data-label="NIM"><?= esc($orang['nim'] ?? '-') ?></td>
                    <td data-label="Prodi atau asal"><?= esc(asal_peserta($orang)) ?></td>
                    <td data-label="Email" class="patah"><?= esc(email_akun($orang['email']) ?? '-') ?></td>
                    <td data-label="Daftar pada"><?= tanggal($orang['waktu_daftar'], 'd MMM yyyy, HH.mm') ?></td>
                    <td data-label="Status"><?= lencana_daftar($orang['status'], $orang['hadir']) ?></td>
                    <?php if ($tandai): ?>
                        <td data-label="Aksi">
                            <?php if ($orang['status'] === 'terdaftar'): ?>
                                <form method="post" class="aksi-sel" action="<?= site_url('pendaftaran/' . (int) $orang['id'] . '/hadir') ?>">
                                    <?= csrf_field() ?>
                                    <?php if ($orang['hadir'] !== '1'): ?>
                                        <button class="btn btn-ok btn-kecil" name="hadir" value="1" aria-label="Tandai <?= esc($orang['nama'], 'attr') ?> hadir"><?= ikon('centang') ?>Hadir</button>
                                    <?php endif; ?>
                                    <?php if ($orang['hadir'] !== '0'): ?>
                                        <button class="btn btn-bahaya btn-kecil" name="hadir" value="0" aria-label="Tandai <?= esc($orang['nama'], 'attr') ?> tidak hadir"><?= ikon('silang') ?>Tidak hadir</button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $pager->links('default', 'portal') ?>
<?php endif; ?>
<?php if ($tandai): ?>
    <?= view('partials/dialog', ['id' => 'semua', 'judul' => 'Tandai semua hadir?', 'awal' => 'Peserta', 'lanjutan' => 'yang belum ditandai akan tercatat hadir. Yang tidak datang bisa diubah satu per satu setelahnya.', 'tombol' => 'Tandai hadir', 'kelas' => 'btn-ok']) ?>
<?php endif; ?>
<?php $this->endSection() ?>
