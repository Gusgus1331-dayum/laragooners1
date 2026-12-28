<?php
$kini  = date('Y-m-d');
$kelas = static fn (array $hari): string => $hari['akan'] ? 'akan' : 'k' . match (true) {
    $hari['hadir'] <= 25 => 1,
    $hari['hadir'] <= 50 => 2,
    $hari['hadir'] <= 75 => 3,
    default              => 4,
};
?>
<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Statistik<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Statistik kegiatan</h1>
<p class="muted">Satu kotak untuk satu hari. Makin pekat hijaunya, makin banyak yang hadir. Kotak jingga adalah kegiatan yang akan datang.</p>
<div class="graf" role="img" aria-label="Kotak kegiatan per hari selama 30 minggu. Isinya sama dengan tabel di bawah.">
    <div class="graf-bulan">
        <?php for ($minggu = 0, $lama = ''; $minggu < 30; $minggu++): ?>
            <?php $bulan = tanggal($awal->addDays($minggu * 7)->toDateTimeString(), 'MMM'); ?>
            <span><?= $bulan !== $lama && $minggu < 28 ? $bulan : '' ?></span>
            <?php $lama = $bulan; ?>
        <?php endfor; ?>
    </div>
    <div class="graf-hari"><span></span><span>Sen</span><span></span><span>Rab</span><span></span><span>Jum</span><span></span></div>
    <div class="graf-kotak">
        <?php for ($i = 0; $i < 210; $i++): ?>
            <?php
            $tanggal = $awal->addDays($i);
            $kunci   = $tanggal->toDateString();
            $isi     = $hari[$kunci] ?? null;
            $ket     = $isi === null ? '' : ': ' . implode(', ', $isi['judul']) . ($isi['akan'] ? '' : '. ' . $isi['hadir'] . ' hadir');
            ?>
            <i class="<?= $isi === null ? '' : $kelas($isi) ?><?= $kunci === $kini ? ' kini' : '' ?>" title="<?= esc(tanggal($kunci, 'd MMMM yyyy') . ($kunci === $kini ? ', hari ini' : '') . $ket, 'attr') ?>"></i>
        <?php endfor; ?>
    </div>
</div>
<ul class="graf-kunci" aria-label="Arti warna">
    <li><i></i>Kosong</li><li><i class="k1"></i>Sampai 25 hadir</li><li><i class="k2"></i>Sampai 50</li><li><i class="k3"></i>Sampai 75</li><li><i class="k4"></i>Lebih dari 75</li><li><i class="akan"></i>Akan datang</li>
</ul>
<?php if ($hari !== []): ?>
    <details class="jarak-atas">
        <summary>Lihat sebagai tabel</summary>
        <div class="tabel-bungkus"><table>
            <caption>Kegiatan per hari</caption>
            <thead><tr><th scope="col">Tanggal</th><th scope="col">Kegiatan</th><th scope="col" class="angka">Hadir</th></tr></thead>
            <tbody>
                <?php foreach ($hari as $kunci => $isi): ?>
                    <tr>
                        <th scope="row"><?= tanggal($kunci, 'd MMMM yyyy') ?></th>
                        <td data-label="Kegiatan"><?= esc(implode(', ', $isi['judul'])) ?></td>
                        <td class="angka" data-label="Hadir"><?= $isi['akan'] ? 'Akan datang' : $isi['hadir'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </details>
<?php endif; ?>

<div class="tabel-bungkus jarak-atas-besar"><table>
    <caption>Jumlah kegiatan per kategori</caption>
    <thead><tr><th scope="col">Kategori</th><th scope="col" class="angka">Jumlah kegiatan</th></tr></thead>
    <tbody>
        <?php foreach ($ringkasan as $item): ?>
            <tr>
                <th scope="row"><?= esc($item['kategori']) ?></th>
                <td class="angka" data-label="Jumlah kegiatan"><?= (int) $item['total'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php $this->endSection() ?>
