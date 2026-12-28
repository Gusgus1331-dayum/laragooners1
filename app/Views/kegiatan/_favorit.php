<?php // Tamu yang menekan tombol ini diarahkan ke halaman masuk oleh filter role. ?>
<?php if (! adalah_staf()): ?>
<form method="post" action="<?= site_url('kegiatan/' . (int) $item['id'] . '/favorit') ?>" class="kartu-fav">
    <?= csrf_field() ?>
    <button type="submit" class="fav" aria-pressed="<?= ($item['favorit'] ?? 0) ? 'true' : 'false' ?>" aria-label="Favorit: <?= esc($item['judul'], 'attr') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg>
        <span>Favorit</span>
    </button>
</form>
<?php endif; ?>
