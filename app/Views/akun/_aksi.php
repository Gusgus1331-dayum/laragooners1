<?php // $url, $orang, dan $bolehReset. ?>
<?php $id = (int) $orang['id']; $nama = esc($orang['nama'], 'attr'); ?>
<div class="aksi-sel">
    <?php if ($bolehReset): ?>
        <button type="button" class="btn btn-tenang btn-kecil" data-dialog="reset" data-nama="<?= $nama ?>"
            data-aksi="<?= site_url("{$url}/{$id}/reset-password") ?>" aria-label="Reset kata sandi <?= $nama ?>">Reset sandi</button>
    <?php endif; ?>
    <?php if ($id === (int) auth()->id()): ?>
        <span class="muted">Akunmu</span>
    <?php elseif ($orang['active']): ?>
        <button type="button" class="btn btn-tenang btn-kecil" data-dialog="nonaktif" data-nama="<?= $nama ?>"
            data-aksi="<?= site_url("{$url}/{$id}/status") ?>" aria-label="Nonaktifkan <?= $nama ?>">Nonaktifkan</button>
    <?php else: ?>
        <form method="post" action="<?= site_url("{$url}/{$id}/status") ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-tenang btn-kecil" aria-label="Aktifkan <?= $nama ?>">Aktifkan</button>
        </form>
    <?php endif; ?>
</div>
