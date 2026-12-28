<?php // $saring, $kategori, dan $pilihanStatus dari Kegiatan::index(). ?>
<form class="filter filter-lengkap" role="search" aria-label="Cari kegiatan" action="<?= site_url('kegiatan') ?>">
    <div class="field">
        <label for="cari">Cari</label>
        <input id="cari" name="cari" type="search" placeholder="Judul kegiatan" value="<?= esc($saring['cari'], 'attr') ?>">
    </div>
    <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <option value="">Semua</option>
            <?php foreach ($kategori as $pilihan): ?>
                <option value="<?= (int) $pilihan['id'] ?>"<?= $saring['kategori'] === (string) $pilihan['id'] ? ' selected' : '' ?>><?= esc($pilihan['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach ($pilihanStatus as $kunci => $label): ?>
                <option value="<?= $kunci ?>"<?= $saring['status'] === $kunci ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="urut">Urutan</label>
        <select id="urut" name="urut">
            <?php foreach (['terdekat' => 'Tanggal terdekat', 'terbaru' => 'Baru ditambahkan', 'judul' => 'Judul A sampai Z'] as $kunci => $label): ?>
                <option value="<?= $kunci ?>"<?= $saring['urut'] === $kunci ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (peran() === 'mahasiswa'): ?>
        <div class="cek">
            <input id="favorit" name="favorit" type="checkbox" value="1"<?= $saring['favorit'] ? ' checked' : '' ?>>
            <label for="favorit">Hanya favorit</label>
        </div>
    <?php endif; ?>
    <button class="btn btn-tenang" type="submit">Terapkan</button>
</form>
