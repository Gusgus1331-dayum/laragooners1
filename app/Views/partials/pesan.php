<?php if ($pesan = session('success')): ?>
    <div class="alert alert-ok" role="status"><div><strong>Berhasil</strong><p><?= esc($pesan) ?></p></div></div>
<?php endif; ?>
<?php if ($pesan = session('error')): ?>
    <div class="alert alert-bad" role="alert"><div><strong>Gagal</strong><p><?= esc($pesan) ?></p></div></div>
<?php endif; ?>
<?php if ($daftar = session('errors')): ?>
    <div class="alert alert-bad" role="alert"><div><strong>Periksa kembali isian</strong>
        <ul>
            <?php foreach ((array) $daftar as $pesan): ?>
                <li><?= esc($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    </div></div>
<?php endif; ?>
