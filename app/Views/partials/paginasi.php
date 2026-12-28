<?php
/** @var CodeIgniter\Pager\PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<?php if ($pager->getPageCount() > 1): ?>
<nav aria-label="Halaman daftar"><ul class="paginasi">
    <li><?php if ($pager->hasPreviousPage()): ?><a href="<?= esc($pager->getPreviousPage()) ?>">Sebelumnya</a><?php else: ?><span class="mati" aria-disabled="true">Sebelumnya</span><?php endif; ?></li>
    <?php foreach ($pager->links() as $link): ?>
        <li><a href="<?= esc($link['uri']) ?>"<?= $link['active'] ? ' aria-current="page"' : '' ?>><?= $link['title'] ?></a></li>
    <?php endforeach; ?>
    <li><?php if ($pager->hasNextPage()): ?><a href="<?= esc($pager->getNextPage()) ?>">Berikutnya</a><?php else: ?><span class="mati" aria-disabled="true">Berikutnya</span><?php endif; ?></li>
</ul></nav>
<?php endif; ?>
