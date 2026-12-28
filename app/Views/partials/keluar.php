<form method="post" action="<?= site_url('logout') ?>">
    <?= csrf_field() ?>
    <button type="submit">Keluar</button>
</form>
