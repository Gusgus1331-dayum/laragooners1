<h1>Upload Foto: <?= esc($item['judul']) ?></h1>

<?php $errors = session('errors') ?? []; ?>
<?php if (! empty($errors['foto'])): ?>
    <p role="alert" style="color:red"><?= esc($errors['foto']) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" action="<?= site_url('kegiatan/' . $item['id'] . '/foto') ?>">
    <?= csrf_field() ?>
    <label>Foto (JPG/PNG/WebP, maks. 2 MB) <br>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
    </label><br><br>
    <button type="submit">Unggah</button>
</form>

<p><a href="<?= site_url('kegiatan') ?>">Kembali</a></p>