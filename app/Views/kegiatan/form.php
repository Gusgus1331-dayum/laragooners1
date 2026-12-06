<?= view('partials/header', ['judulHalaman' => $mode === 'edit' ? 'Ubah Kegiatan' : 'Tambah Kegiatan']) ?>

<h2><?= $mode === 'edit' ? 'Ubah Kegiatan' : 'Tambah Kegiatan' ?></h2>

<!-- 1. TAMPILAN PESAN ERROR -->
<?php $errors = session('errors') ?? []; ?>
<?php if ($errors !== []): ?>
    <div role="alert" style="color:#a10000; border: 1px solid #a10000; padding: 10px; margin-bottom: 15px;">
        <strong>Periksa kembali data:</strong>
        <ul>
            <?php foreach ($errors as $message): ?>
                <li><?= esc($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- TAMBAHAN "novalidate" BIAR BROWSER GAK NGEBLOKIR -->
<form action="<?= esc($action) ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <!-- INPUT JUDUL -->
    <p>
        <label for="judul">Judul Kegiatan</label><br>
        <input id="judul" name="judul" type="text" maxlength="150" value="<?= esc(old('judul') ?? ($item['judul'] ?? '')) ?>">
    </p>

    <!-- INPUT KATEGORI (DROPDOWN) -->
    <p>
        <label for="kategori">Kategori</label><br>
        <select id="kategori" name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <?php
            $list_kategori = ['Teknologi', 'Kreatif', 'Komunikasi', 'UKM'];
            $selected = old('kategori') ?? ($item['kategori'] ?? '');
            foreach ($list_kategori as $kat) {
                $is_selected = ($selected === $kat) ? 'selected' : '';
                echo "<option value='$kat' $is_selected>$kat</option>";
            }
            ?>
        </select>
    </p>

    <!-- INPUT KUOTA -->
    <p>
        <label for="kuota">Kuota</label><br>
        <input id="kuota" name="kuota" type="number" min="0" max="1000" value="<?= esc(old('kuota') ?? ($item['kuota'] ?? 0)) ?>">
    </p>

    <button type="submit">Simpan</button>
    <a href="<?= site_url('kegiatan') ?>">Batal</a>
</form>

<?= view('partials/footer') ?>