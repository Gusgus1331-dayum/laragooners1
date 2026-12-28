<?php $selesai = $item['status_turunan'] === 'selesai'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan <?= esc($item['judul']) ?></title>
<style>
<?= view('pdf/_warna', [], ['debug' => false]) ?>
@page { margin: 20mm 18mm; }
body { margin: 0; color: var(--navy); font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; line-height: 1.5; }
h1, h2 { font-family: 'DejaVu Serif', serif; line-height: 1.25; }
h1 { font-size: 20pt; margin: 0 0 6mm; }
h2 { font-size: 13pt; margin: 8mm 0 2mm; page-break-after: avoid; }
p { margin: 0 0 2mm; }
.asal { margin: 0 0 2mm; }
.draf { border: .5mm solid var(--rose); padding: 2mm 3mm; margin: 0 0 6mm; font-weight: bold; }
.cap { position: fixed; top: 95mm; left: 0; right: 0; text-align: center; font-size: 110pt; font-weight: bold; color: var(--cream); z-index: -1; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; vertical-align: top; padding: 1.5mm 2mm; border-bottom: .2mm solid var(--navy); }
.identitas th { width: 38mm; }
.foto td { width: 33.3%; border: 0; padding: 0 2mm 3mm 0; }
.foto tr { page-break-inside: avoid; }
.foto img { width: 100%; }
</style>
</head>
<body>
<?php if (! $selesai): ?><div class="cap">DRAF</div><?php endif; ?>
<p class="asal">Portal Kegiatan Kampus, STMIK Palangka Raya</p>
<h1>Laporan kegiatan: <?= esc($item['judul']) ?></h1>
<?php if (! $selesai): ?><p class="draf">DRAF. Kegiatan belum selesai, jadi isi laporan masih bisa berubah.</p><?php endif; ?>
<table class="identitas">
    <tr><th>Kategori</th><td><?= esc($item['kategori']) ?></td></tr>
    <tr><th>Mulai</th><td><?= tanggal($item['tanggal_mulai'], 'EEEE, d MMMM yyyy, HH.mm') ?></td></tr>
    <tr><th>Selesai</th><td><?= tanggal($item['tanggal_selesai'], 'EEEE, d MMMM yyyy, HH.mm') ?></td></tr>
    <tr><th>Tempat</th><td><?= esc($item['lokasi'] ?: 'Belum ditentukan') ?></td></tr>
</table>

<h2>Peserta</h2>
<table>
    <tr><th>Kuota</th><th>Terdaftar</th><th>Batal</th><th>Hadir</th></tr>
    <tr><td><?= (int) $item['kuota'] ?></td><td><?= (int) $item['terisi'] ?></td><td><?= (int) $item['batal'] ?></td><td><?= (int) $item['hadir'] ?></td></tr>
</table>

<h2>Deskripsi</h2>
<p><?= nl2br(esc($item['deskripsi'] ?: 'Belum diisi.')) ?></p>

<h2>Narasumber</h2>
<?php if ($narasumber === []): ?>
    <p>Belum diisi.</p>
<?php else: ?>
    <table>
        <tr><th>Nama</th><th>Jabatan atau info</th></tr>
        <?php foreach ($narasumber as $orang): ?>
            <tr><td><?= esc($orang['nama']) ?></td><td><?= esc($orang['jabatan_info'] ?: '-') ?></td></tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Catatan acara</h2>
<p><?= nl2br(esc($item['catatan_acara'] ?: 'Belum diisi.')) ?></p>

<h2>Dokumentasi</h2>
<?php if ($foto === []): ?>
    <p>Belum ada foto.</p>
<?php else: ?>
    <?php if ($jumlahFoto > count($foto)): ?><p>Menampilkan <?= count($foto) ?> dari <?= $jumlahFoto ?> foto.</p><?php endif; ?>
    <table class="foto">
        <?php foreach (array_chunk($foto, 3) as $baris): ?>
            <tr><?php foreach (array_pad($baris, 3, null) as $satu): ?><td><?php if ($satu): ?><img src="<?= $satu ?>" alt=""><?php endif; ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<p>Dibuat <?= tanggal(date('Y-m-d H:i:s'), 'd MMMM yyyy, HH.mm') ?> WIB.</p>
</body>
</html>
