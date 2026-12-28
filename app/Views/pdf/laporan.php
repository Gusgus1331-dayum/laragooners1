<?php
$selesai  = $item['status_turunan'] === 'selesai';
$kuota    = (int) $item['kuota'];
$terisi   = (int) $item['terisi'];
$hadir    = (int) $item['hadir'];
$persen   = static fn (int $bagian, int $semua): string => $semua === 0 ? '-' : round($bagian / $semua * 100) . '%';
$waktu    = static fn (?string $kapan): string => $kapan === null ? 'Belum ditentukan' : tanggal($kapan, 'EEEE, d MMMM yyyy, HH.mm') . ' WIB';
$nomor    = 0;
$bab      = static function (string $judul) use (&$nomor): string {
    return '<h2>' . ++$nomor . '. ' . $judul . '</h2>';
};
$paragraf = static fn (?string $isi): string => trim((string) $isi) === ''
    ? '<p class="kosong">Belum diisi.</p>'
    : '<p>' . implode('</p><p>', array_map(static fn (string $satu): string => nl2br(esc($satu)), preg_split('/(\r?\n\s*){2,}/', trim($isi)))) . '</p>';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan <?= esc($item['judul']) ?></title>
<style>
<?= view('pdf/_warna', [], ['debug' => false]) ?>
@page { margin: 18mm 18mm 22mm; }
body { margin: 0; color: var(--tinta); font-family: Helvetica, 'DejaVu Sans', sans-serif; font-size: 10.5pt; line-height: 1.45; }
h1, h2 { line-height: 1.2; }
h1 { font-size: 21pt; margin: 1mm 0 0; }
h2 { font-size: 13.5pt; color: var(--kepala); margin: 8mm 0 3mm; padding-bottom: 1.5mm; border-bottom: .4mm solid var(--kepala); page-break-after: avoid; }
.utuh { page-break-inside: avoid; }
p { margin: 0 0 2.5mm; }
table { width: 100%; border-collapse: collapse; page-break-inside: auto; }
tr { page-break-inside: avoid; }
th, td { text-align: left; vertical-align: top; padding: 1.8mm 2.5mm; }
.kop { background: var(--kepala); color: var(--muka); padding: 7mm 8mm; }
.kop p { margin: 0; }
.kop .jenis { font-size: 10pt; font-weight: bold; margin-top: 5mm; }
.info { background: var(--latar); }
.info td { width: 33.3%; padding: 2.5mm 4mm; font-size: 9.5pt; }
.info span { display: block; color: var(--redup); font-size: 8.5pt; }
.draf { border: .5mm solid var(--tinta); padding: 2mm 3mm; margin: 4mm 0 0; font-weight: bold; }
.cap { position: fixed; top: 95mm; left: 0; right: 0; text-align: center; font-size: 110pt; font-weight: bold; color: var(--latar); z-index: -1; }
.kaki { position: fixed; bottom: -11mm; left: 0; right: 32mm; font-size: 8.5pt; color: var(--redup); }
.angka { margin-top: 3mm; }
.angka td { width: 25%; border: .2mm solid var(--garis); text-align: center; padding: 3mm; color: var(--redup); font-size: 9.5pt; }
.angka b { display: block; font-size: 19pt; line-height: 1.2; color: var(--kepala); }
.data th { width: 36mm; color: var(--redup); font-weight: normal; }
.data th, .data td, .isi td { border-bottom: .2mm solid var(--garis); }
.isi thead { background: var(--kepala); }
.isi th { color: var(--muka); }
.isi .kanan { text-align: right; width: 24mm; }
.sampul .rincian { padding: 0; }
.sampul .poster { width: 46mm; padding: 0; text-align: right; }
.poster img { max-width: 42mm; max-height: 56mm; }
.kosong { color: var(--redup); }
.foto td { width: 50%; padding: 0 3mm 5mm 0; text-align: center; font-size: 9pt; }
.foto td + td { padding: 0 0 5mm 3mm; }
.foto img { max-width: 82mm; max-height: 62mm; }
.foto p { margin: 1.5mm 0 0; color: var(--redup); }
</style>
</head>
<body>
<?php if (! $selesai): ?><div class="cap">DRAF</div><?php endif; ?>
<div class="kaki"><?= esc(mb_strimwidth('Laporan kegiatan: ' . $item['judul'], 0, 85, '...')) ?></div>

<div class="kop">
    <p>Portal Kegiatan Kampus, STMIK Palangka Raya</p>
    <p class="jenis">Laporan kegiatan</p>
    <h1><?= esc($item['judul']) ?></h1>
</div>
<table class="info"><tr>
    <td><span>Kategori</span><?= esc($item['kategori']) ?></td>
    <td><span>Status kegiatan</span><?= esc(ucfirst($item['status_turunan'])) ?></td>
    <td><span>Laporan dibuat</span><?= tanggal(date('Y-m-d H:i:s'), 'd MMMM yyyy, HH.mm') ?> WIB</td>
</tr></table>
<?php if (! $selesai): ?><p class="draf">DRAF. Kegiatan belum selesai, jadi isi laporan masih bisa berubah.</p><?php endif; ?>

<?= $bab('Ringkasan') ?>
<p>
    Kegiatan ini <?= $selesai ? 'berlangsung' : 'dijadwalkan' ?> pada <?= tanggal($item['tanggal_mulai'], 'EEEE, d MMMM yyyy') ?>.<?= $item['lokasi'] ? ' Tempat: ' . esc($item['lokasi']) . '.' : '' ?>
    Dari kuota <?= $kuota ?> kursi, <?= $terisi ?> orang terdaftar<?= $terisi > 0 ? " dan {$hadir} orang tercatat hadir (" . $persen($hadir, $terisi) . ')' : '' ?>.
</p>
<table class="angka"><tr>
    <td><b><?= $kuota ?></b>Kuota</td>
    <td><b><?= $terisi ?></b>Terdaftar</td>
    <td><b><?= $hadir ?></b>Hadir</td>
    <td><b><?= (int) $item['batal'] ?></b>Batal</td>
</tr></table>

<div class="utuh">
<?= $bab('Detail acara') ?>
<table class="sampul"><tr>
    <td class="rincian">
        <table class="data">
            <tr><th>Nama kegiatan</th><td><?= esc($item['judul']) ?></td></tr>
            <tr><th>Kategori</th><td><?= esc($item['kategori']) ?></td></tr>
            <tr><th>Tempat</th><td><?= esc($item['lokasi'] ?: 'Belum ditentukan') ?></td></tr>
            <tr><th>Terbuka untuk</th><td><?= $item['untuk_umum'] ? 'Mahasiswa dan pengunjung luar' : 'Khusus mahasiswa' ?></td></tr>
            <tr><th>Kuota</th><td><?= $kuota ?> orang</td></tr>
        </table>
    </td>
    <?php if ($poster !== null): ?><td class="poster"><img src="<?= $poster ?>" alt=""></td><?php endif; ?>
</tr></table>
</div>

<?= $bab('Tema dan deskripsi') ?>
<?= $paragraf($item['deskripsi']) ?>

<div class="utuh">
<?= $bab('Alur waktu') ?>
<table class="isi">
    <thead><tr><th>Tahap</th><th>Waktu</th></tr></thead>
    <tr><td>Pendaftaran dibuka</td><td><?= $item['buka_daftar'] === null ? 'Langsung dibuka setelah kegiatan terbit' : $waktu($item['buka_daftar']) ?></td></tr>
    <tr><td>Pendaftaran ditutup</td><td><?= $waktu($item['batas_daftar']) ?></td></tr>
    <tr><td>Acara mulai</td><td><?= $waktu($item['tanggal_mulai']) ?></td></tr>
    <tr><td>Acara selesai</td><td><?= $waktu($item['tanggal_selesai']) ?></td></tr>
</table>
</div>

<?= $bab('Narasumber') ?>
<?php if ($narasumber === []): ?>
    <p class="kosong">Belum diisi.</p>
<?php else: ?>
    <table class="isi">
        <thead><tr><th>Nama</th><th>Jabatan atau info</th></tr></thead>
        <?php foreach ($narasumber as $orang): ?>
            <tr><td><?= esc($orang['nama']) ?></td><td><?= esc($orang['jabatan_info'] ?: '-') ?></td></tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<div class="utuh">
<?= $bab('Kehadiran peserta') ?>
<table class="isi">
    <thead><tr><th>Keterangan</th><th class="kanan">Jumlah</th><th class="kanan">Persen</th></tr></thead>
    <tr><td>Terdaftar, dari kuota</td><td class="kanan"><?= $terisi ?></td><td class="kanan"><?= $persen($terisi, $kuota) ?></td></tr>
    <tr><td>Hadir, dari yang terdaftar</td><td class="kanan"><?= $hadir ?></td><td class="kanan"><?= $persen($hadir, $terisi) ?></td></tr>
    <tr><td>Tidak hadir atau belum ditandai, dari yang terdaftar</td><td class="kanan"><?= $terisi - $hadir ?></td><td class="kanan"><?= $persen($terisi - $hadir, $terisi) ?></td></tr>
    <tr><td>Batal mendaftar</td><td class="kanan"><?= (int) $item['batal'] ?></td><td class="kanan">-</td></tr>
</table>
</div>

<?= $bab('Catatan acara') ?>
<?= $paragraf($item['catatan_acara']) ?>

<?= $bab('Dokumentasi') ?>
<?php if ($foto === []): ?>
    <p class="kosong">Belum ada foto.</p>
<?php else: ?>
    <?php if ($jumlahFoto > count($foto)): ?><p>Menampilkan <?= count($foto) ?> dari <?= $jumlahFoto ?> foto. Foto lainnya ada di portal.</p><?php endif; ?>
    <table class="foto">
        <?php foreach (array_chunk($foto, 2, true) as $baris): ?>
            <tr>
                <?php foreach ($baris as $urut => $satu): ?>
                    <td><img src="<?= $satu['gambar'] ?>" alt=""><p>Gambar <?= $urut + 1 ?><?= $satu['keterangan'] ? '. ' . esc($satu['keterangan']) : '' ?></p></td>
                <?php endforeach; ?>
                <?php if (count($baris) === 1): ?><td></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
