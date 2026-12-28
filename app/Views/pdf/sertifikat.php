<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Sertifikat <?= esc($data['nomor']) ?></title>
<style>
<?= view('pdf/_warna', [], ['debug' => false]) ?>
@page { margin: 0; }
body { margin: 0; background: var(--muka); color: var(--tinta); font-family: 'DejaVu Sans', sans-serif; text-align: center; }
.bingkai { position: absolute; top: 10mm; left: 10mm; right: 10mm; bottom: 10mm; border: .6mm solid var(--tinta); }
.isi { position: absolute; top: 34mm; left: 34mm; right: 34mm; }
.asal { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; margin: 0 0 10mm; }
h1 { font-size: 34pt; margin: 0 0 9mm; }
p { font-size: 12pt; margin: 0 0 4mm; }
.nama { font-size: <?= mb_strlen($data['nama']) > 40 ? 17 : 26 ?>pt; font-weight: bold; margin: 0 0 2mm; }
.garis { width: 60mm; margin: 0 auto 6mm; border-top: .8mm solid var(--tinta); }
.judul { font-size: <?= mb_strlen($data['judul']) > 70 ? 13 : 18 ?>pt; font-weight: bold; }
.nomor { position: absolute; bottom: 20mm; left: 34mm; right: 34mm; font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; margin: 0; }
</style>
</head>
<body>
<div class="bingkai"></div>
<div class="isi">
    <p class="asal">Portal Kegiatan Kampus, STMIK Palangka Raya</p>
    <h1>Sertifikat</h1>
    <p>Diberikan kepada</p>
    <p class="nama"><?= esc($data['nama']) ?></p>
    <div class="garis"></div>
    <p>yang telah hadir sebagai peserta</p>
    <p class="judul"><?= esc($data['judul']) ?></p>
    <p><?= rentang_tanggal($data['tanggal_mulai'], $data['tanggal_selesai']) ?></p>
</div>
<p class="nomor">Nomor: <?= esc($data['nomor']) ?></p>
</body>
</html>
