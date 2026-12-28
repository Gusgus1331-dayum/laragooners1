<form method="post" action="<?= site_url('logout') ?>">
    <?= csrf_field() ?>
    <button class="btn btn-tenang keluar" type="submit"><?= ikon('keluar') ?>Keluar</button>
</form>
