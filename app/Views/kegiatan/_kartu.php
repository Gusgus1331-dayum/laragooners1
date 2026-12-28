<li class="kartu" id="kegiatan-<?= (int) $item['id'] ?>">
    <div class="kartu-rak"><div class="poster">
        <img src="<?= url_poster($item['poster_kartu'] ?? $item['poster_flyer']) ?>" alt="" width="300" height="400" loading="lazy">
    </div></div>
    <div class="kartu-info">
        <h3 class="kartu-judul"><a href="<?= site_url('kegiatan/' . (int) $item['id']) ?>"><?= esc($item['judul']) ?></a></h3>
        <p class="kartu-meta"><?= tanggal($item['tanggal_mulai']) ?></p>
        <?php if ($item['lokasi']): ?><p class="kartu-meta"><?= esc($item['lokasi']) ?></p><?php endif; ?>
        <div class="kartu-baris"><?= lencana($item['status_turunan']) ?><?= view('kegiatan/_favorit', ['item' => $item]) ?></div>
    </div>
</li>
