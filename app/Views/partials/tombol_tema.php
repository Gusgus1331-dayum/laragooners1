<?php // Dua pilihan selalu ada, CSS menampilkan yang bisa dituju: "Mode terang" saat gelap, dan sebaliknya. $teks: tulisannya terlihat. ?>
<?php $kelas = empty($teks) ? 'sr-only' : ''; ?>
<button type="button" class="<?= empty($teks) ? 'ikon-btn ' : '' ?>tema-btn" data-tema>
<span class="ke-gelap"><?= ikon('bulan') ?><span class="<?= $kelas ?>">Mode gelap</span></span>
<span class="ke-terang"><?= ikon('matahari') ?><span class="<?= $kelas ?>">Mode terang</span></span>
</button>
