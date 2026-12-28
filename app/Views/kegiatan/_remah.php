<?php // $induk diisi jika halaman ini berada di bawah satu kegiatan. ?>
<nav aria-label="Jejak halaman"><ol class="remah">
    <li><a href="<?= site_url('kegiatan') ?>">Kegiatan</a></li>
    <?php if (isset($induk)): ?><li><a href="<?= site_url('kegiatan/' . (int) $induk['id']) ?>"><?= esc($induk['judul']) ?></a></li><?php endif; ?>
    <li aria-current="page"><?= esc($halaman) ?></li>
</ol></nav>
