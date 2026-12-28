<form class="filter filter-cari" role="search" aria-label="Cari kegiatan" action="<?= site_url('kegiatan') ?>">
    <div class="field">
        <label for="cari">Cari</label>
        <input id="cari" name="cari" type="search" placeholder="Judul kegiatan" value="<?= esc($keyword ?? '', 'attr') ?>">
    </div>
    <button class="btn btn-tenang" type="submit">Terapkan</button>
</form>
