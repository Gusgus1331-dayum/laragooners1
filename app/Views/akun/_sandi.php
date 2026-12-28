<?php if ($baru = session('sandi')): ?>
    <div class="alert alert-ok" role="status"><div>
        <strong>Kata sandi sementara untuk <?= esc($baru['nama']) ?></strong>
        <p class="sandi-sementara"><?= esc($baru['sandi']) ?></p>
        <p>Catat sekarang, karena hanya tampil sekali. Kata sandi ini wajib diganti saat pertama masuk.</p>
    </div></div>
<?php endif; ?>
