<?php // Tombol keluar dari halaman. $ke: halaman induknya. portal.js memakai riwayat browser jika aman, supaya saringan dan posisi baca tidak hilang. ?>
<a class="btn btn-tenang btn-kecil tutup" href="<?= esc($ke, 'attr') ?>" data-tutup><?= ikon('silang') ?>Tutup</a>
