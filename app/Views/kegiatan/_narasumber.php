<ul class="narasumber">
    <?php foreach ($narasumber as $orang): ?>
        <li>
            <?php if ($orang['foto']): ?>
                <img src="<?= base_url('uploads/narasumber/' . rawurlencode($orang['foto'])) ?>" alt="" width="64" height="64" loading="lazy">
            <?php endif; ?>
            <div>
                <strong><?= esc($orang['nama']) ?></strong>
                <?php if ($orang['jabatan_info']): ?><p class="muted"><?= esc($orang['jabatan_info']) ?></p><?php endif; ?>
            </div>
            <?php if ($hapus ?? false): ?>
                <button type="button" class="btn btn-bahaya btn-kecil" data-dialog="hapus" data-nama="<?= esc($orang['nama'], 'attr') ?>"
                    data-aksi="<?= site_url('narasumber/' . (int) $orang['id'] . '/hapus') ?>" aria-label="Hapus <?= esc($orang['nama'], 'attr') ?>"><?= ikon('hapus') ?>Hapus</button>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
