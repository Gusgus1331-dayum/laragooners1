<?php
// $saring, $kategori, dan $pilihanStatus dari Kegiatan::index(). Kategori berupa tautan yang membawa saringan lain.
$alamat = static fn (string $id): string => esc(site_url('kegiatan') . '?' . http_build_query(['kategori' => $id, 'favorit' => $saring['favorit'] ? '1' : ''] + $saring), 'attr');
$tab    = array_column($kategori, 'nama', 'id');
?>
<form class="alat" role="search" aria-label="Cari kegiatan" action="<?= site_url('kegiatan') ?>">
    <input type="hidden" name="kategori" value="<?= esc($saring['kategori'], 'attr') ?>">
    <div class="alat-cari">
        <label class="sr-only" for="cari">Cari</label>
        <input id="cari" name="cari" type="search" placeholder="Judul kegiatan" value="<?= esc($saring['cari'], 'attr') ?>">
    </div>
    <nav class="alat-kategori" aria-label="Kategori">
        <a href="<?= $alamat('') ?>"<?= isset($tab[$saring['kategori']]) ? '' : ' aria-current="true"' ?>>Semua</a>
        <?php foreach ($tab as $id => $nama): ?>
            <a class="<?= warna_kategori($nama) ?>" href="<?= $alamat((string) $id) ?>"<?= $saring['kategori'] === (string) $id ? ' aria-current="true"' : '' ?>><?= esc($nama) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="alat-lain">
        <label for="status">Status
            <select id="status" name="status">
                <?php foreach ($pilihanStatus as $kunci => $label): ?>
                    <option value="<?= $kunci ?>"<?= $saring['status'] === $kunci ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label for="urut">Urutan
            <select id="urut" name="urut">
                <?php foreach (['terdekat' => 'Tanggal terdekat', 'terbaru' => 'Baru ditambahkan', 'judul' => 'Judul A sampai Z'] as $kunci => $label): ?>
                    <option value="<?= $kunci ?>"<?= $saring['urut'] === $kunci ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label for="umum"><input id="umum" name="umum" type="checkbox" value="1"<?= $saring['umum'] ? ' checked' : '' ?>> Terbuka untuk umum</label>
        <?php if (adalah_peserta()): ?>
            <label for="favorit"><input id="favorit" name="favorit" type="checkbox" value="1"<?= $saring['favorit'] ? ' checked' : '' ?>> Hanya favorit</label>
        <?php endif; ?>
        <button class="btn btn-tenang btn-kecil" type="submit">Terapkan</button>
    </div>
</form>
