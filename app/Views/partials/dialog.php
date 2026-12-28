<?php // Tombol pembukanya memakai data-dialog, data-nama, dan data-aksi. Lihat portal.js. ?>
<dialog class="dialog" id="<?= $id ?>" aria-labelledby="<?= $id ?>-j">
    <h2 id="<?= $id ?>-j"><?= esc($judul) ?></h2>
    <p><strong data-sasaran><?= esc($awal) ?></strong> <?= esc($lanjutan) ?></p>
    <form method="post" class="dialog-aksi">
        <?= csrf_field() ?>
        <button class="btn btn-tenang" formmethod="dialog" autofocus>Tidak jadi</button>
        <button class="btn <?= $kelas ?? 'btn-bahaya' ?>" type="submit"><?= esc($tombol) ?></button>
    </form>
</dialog>
